<?php

/**
 * Technology Platforms blocks and archive support:
 * - `nimsb/technology-platform-card`: reusable single platform banner-card (standalone or inside Query Loop)
 * - `nimsb/technology-platforms`: list of platform cards with ordering, category/research-areas filters, and external link handling
 *
 * @package NIMSB
 */

if (!defined('ABSPATH')) {
	exit;
}

/**
 * Reads an SCF/ACF field value with a safe post meta fallback.
 *
 * @return mixed
 */
function nimsb_tech_platforms_get_field(string $field_name, int $post_id)
{
	if (function_exists('get_field')) {
		return get_field($field_name, $post_id);
	}
	return get_post_meta($post_id, $field_name, true);
}

/**
 * Allowed category choices matching the SCF `category` select field (`group_6a1994e544c95.json`).
 *
 * @return array<string, string>
 */
function nimsb_tech_platforms_category_choices(): array
{
	return array(
		'omics-and-data-analysis' => __('OMICS & DATA ANALYSIS', 'nimsb'),
		'disease-models'          => __('DISEASE MODELS', 'nimsb'),
	);
}

/**
 * Resolves the target URL, target attribute, and rel attribute for a Technology Platform card.
 * Honors SCF `is_external` + `link` array when configured, falling back to the post permalink.
 *
 * @return array{url: string, target: string, rel: string}
 */
function nimsb_tech_platforms_resolve_card_link(int $post_id): array
{
	$is_external = (bool) nimsb_tech_platforms_get_field('is_external', $post_id);
	$link        = nimsb_tech_platforms_get_field('link', $post_id);

	if ($is_external && is_array($link) && !empty($link['url'])) {
		$raw_url = trim((string) $link['url']);
		$scheme  = strtolower((string) wp_parse_url($raw_url, PHP_URL_SCHEME));
		if (in_array($scheme, array('http', 'https'), true)) {
			$target = !empty($link['target']) ? sanitize_text_field((string) $link['target']) : '';
			$rel    = $target === '_blank' ? 'noopener noreferrer' : '';
			return array(
				'url'    => esc_url($raw_url, array('http', 'https')),
				'target' => $target,
				'rel'    => $rel,
			);
		}
	}

	return array(
		'url'    => esc_url((string) get_permalink($post_id)),
		'target' => '',
		'rel'    => '',
	);
}

/**
 * Renders a single Technology Platform card matching the reference horizontal masked-image design.
 *
 * @param WP_Post|int          $post    Post object or ID.
 * @param array<string, mixed> $options Rendering options.
 */
function nimsb_render_technology_platform_card_html($post, array $options = array()): string
{
	$post_obj = $post instanceof WP_Post ? $post : get_post((int) $post);
	if (!$post_obj instanceof WP_Post) {
		return '';
	}

	$post_id    = (int) $post_obj->ID;
	$title      = get_the_title($post_id);
	$thumb_id   = (int) get_post_thumbnail_id($post_id);
	$is_preview = !empty($options['isEditorPreview']);
	$link_data  = nimsb_tech_platforms_resolve_card_link($post_id);

	$style_vars = array();
	if (isset($options['cardMinHeight']) && (int) $options['cardMinHeight'] > 0) {
		$min_height = max(80, min(300, (int) $options['cardMinHeight']));
		if ($min_height !== 130) {
			$style_vars[] = '--nimsb-tp-card-min-height:' . $min_height . 'px';
		}
	}
	if (isset($options['cardRadius']) && (int) $options['cardRadius'] >= 0) {
		$radius = max(0, min(60, (int) $options['cardRadius']));
		if ($radius !== 28) {
			$style_vars[] = '--nimsb-tp-card-radius:' . $radius . 'px';
		}
	}

	$image_html = '';
	if ($thumb_id > 0) {
		$image_html = wp_get_attachment_image(
			$thumb_id,
			'large',
			false,
			array(
				'class'    => 'nimsb-tp-card__image',
				'alt'      => '',
				'loading'  => 'lazy',
				'decoding' => 'async',
			)
		);
	}

	$inner_html = $image_html
		. '<span class="nimsb-tp-card__title">' . esc_html($title) . '</span>';

	$extra_attrs = array(
		'class' => 'nimsb-tp-card',
	);
	if (!empty($style_vars)) {
		$extra_attrs['style'] = implode(';', $style_vars);
	}

	if (!$is_preview && $link_data['url'] !== '') {
		$tag                 = 'a';
		$extra_attrs['href'] = $link_data['url'];
		if ($link_data['target'] !== '') {
			$extra_attrs['target'] = $link_data['target'];
		}
		if ($link_data['rel'] !== '') {
			$extra_attrs['rel'] = $link_data['rel'];
		}
	} else {
		$tag = 'article';
	}

	if (!empty($options['useBlockWrapper'])) {
		$attr_string = get_block_wrapper_attributes($extra_attrs);
		return sprintf('<%1$s %2$s>%3$s</%1$s>', $tag, $attr_string, $inner_html);
	}

	$attr_parts = array();
	foreach ($extra_attrs as $attr_name => $attr_value) {
		if ($attr_name === 'href') {
			$attr_parts[] = sprintf('href="%s"', esc_url((string) $attr_value));
		} else {
			$attr_parts[] = sprintf('%s="%s"', esc_attr($attr_name), esc_attr((string) $attr_value));
		}
	}

	return sprintf('<%1$s %2$s>%3$s</%1$s>', $tag, implode(' ', $attr_parts), $inner_html);
}

/**
 * Render callback for `nimsb/technology-platform-card`.
 *
 * @param array<string, mixed> $attributes
 */
function nimsb_render_technology_platform_card_block(array $attributes, string $content = '', ?WP_Block $block = null): string
{
	$is_editor_preview = defined('REST_REQUEST') && REST_REQUEST;
	$post_id           = absint($attributes['postId'] ?? 0);

	if ($post_id === 0 && $block instanceof WP_Block) {
		$context_post_id   = absint($block->context['postId'] ?? 0);
		$context_post_type = (string) ($block->context['postType'] ?? '');
		if ($context_post_id > 0 && ($context_post_type === '' || $context_post_type === 'technology-platform')) {
			$post_id = $context_post_id;
		}
	}

	$post = $post_id > 0 ? get_post($post_id) : null;
	if (!$post instanceof WP_Post || $post->post_type !== 'technology-platform' || (!$is_editor_preview && $post->post_status !== 'publish')) {
		if ($is_editor_preview) {
			$wrapper_attributes = get_block_wrapper_attributes(array(
				'class' => 'nimsb-tp-card nimsb-tp-card--placeholder',
			));
			return sprintf(
				'<div %1$s><span class="nimsb-tp-card__empty-preview">%2$s</span></div>',
				$wrapper_attributes,
				esc_html__('Select a Technology Platform in the block settings (or place inside a Query Loop).', 'nimsb')
			);
		}
		return '';
	}

	return nimsb_render_technology_platform_card_html(
		$post,
		array(
			'cardMinHeight'   => (int) ($attributes['cardMinHeight'] ?? 130),
			'cardRadius'      => (int) ($attributes['cardRadius'] ?? 28),
			'isEditorPreview' => $is_editor_preview,
			'useBlockWrapper' => true,
		)
	);
}

/**
 * Queries Technology Platform posts according to block attributes.
 *
 * @param array<string, mixed> $attributes
 * @return WP_Post[]
 */
function nimsb_tech_platforms_query_posts(array $attributes): array
{
	$allowed_orderby = array('title', 'order', 'date');
	$order_by        = in_array($attributes['orderBy'] ?? 'title', $allowed_orderby, true)
		? (string) $attributes['orderBy']
		: 'title';
	$order           = strtoupper((string) ($attributes['order'] ?? 'ASC')) === 'DESC' ? 'DESC' : 'ASC';
	$limit           = absint($attributes['limit'] ?? 0);
	$category        = sanitize_key((string) ($attributes['category'] ?? ''));
	$research_area   = sanitize_title((string) ($attributes['researchArea'] ?? ''));

	$query_args = array(
		'post_type'              => 'technology-platform',
		'post_status'            => 'publish',
		'posts_per_page'         => $limit > 0 ? min($limit, 100) : -1,
		'no_found_rows'          => true,
		'update_post_meta_cache' => true,
		'update_post_term_cache' => false,
	);

	$meta_clauses = array();

	if ($order_by === 'order') {
		$meta_clauses['nimsb_tp_order_clause'] = array(
			'relation' => 'OR',
			'nimsb_tp_order_value' => array(
				'key'     => 'order',
				'compare' => 'EXISTS',
				'type'    => 'NUMERIC',
			),
			array(
				'key'     => 'order',
				'compare' => 'NOT EXISTS',
			),
		);
		$query_args['orderby'] = array(
			'nimsb_tp_order_value' => $order,
			'title'                => 'ASC',
		);
	} else {
		$query_args['orderby'] = array(
			$order_by => $order,
		);
	}

	$allowed_categories = array_keys(nimsb_tech_platforms_category_choices());
	if ($category !== '' && in_array($category, $allowed_categories, true)) {
		$meta_clauses[] = array(
			'key'     => 'category',
			'value'   => $category,
			'compare' => '=',
		);
	}

	if (!empty($meta_clauses)) {
		if (count($meta_clauses) > 1) {
			$meta_clauses['relation'] = 'AND';
		}
		$query_args['meta_query'] = $meta_clauses;
	}

	if ($research_area !== '') {
		$query_args['tax_query'] = array(
			array(
				'taxonomy' => 'research-areas',
				'field'    => 'slug',
				'terms'    => $research_area,
			),
		);
	}

	$query = new WP_Query($query_args);
	$posts = array();
	foreach ($query->posts as $post_item) {
		$post_obj = $post_item instanceof WP_Post ? $post_item : get_post((int) $post_item);
		if ($post_obj instanceof WP_Post) {
			$posts[] = $post_obj;
		}
	}

	return $posts;
}

/**
 * Render callback for `nimsb/technology-platforms`.
 *
 * @param array<string, mixed> $attributes
 */
function nimsb_render_technology_platforms_block(array $attributes): string
{
	$is_editor_preview = defined('REST_REQUEST') && REST_REQUEST;
	$posts             = nimsb_tech_platforms_query_posts($attributes);
	$empty_message     = trim((string) ($attributes['emptyMessage'] ?? __('No technology platforms found.', 'nimsb')));
	$card_min_height   = max(80, min(300, (int) ($attributes['cardMinHeight'] ?? 130)));
	$card_radius       = max(0, min(60, (int) ($attributes['cardRadius'] ?? 28)));

	$wrapper_styles = array();
	if ($card_min_height !== 130) {
		$wrapper_styles[] = '--nimsb-tp-card-min-height:' . $card_min_height . 'px';
	}
	if ($card_radius !== 28) {
		$wrapper_styles[] = '--nimsb-tp-card-radius:' . $card_radius . 'px';
	}

	$extra_attrs = array(
		'class' => 'nimsb-tech-platforms',
	);
	if (!empty($wrapper_styles)) {
		$extra_attrs['style'] = implode(';', $wrapper_styles);
	}

	$wrapper_attributes = get_block_wrapper_attributes($extra_attrs);

	if (empty($posts)) {
		$empty_text = $empty_message !== '' ? $empty_message : __('No technology platforms found.', 'nimsb');
		return sprintf(
			'<div %1$s><p class="nimsb-tech-platforms__empty">%2$s</p></div>',
			$wrapper_attributes,
			esc_html($empty_text)
		);
	}

	$card_options = array(
		'cardMinHeight'   => $card_min_height,
		'cardRadius'      => $card_radius,
		'isEditorPreview' => $is_editor_preview,
		'useBlockWrapper' => false,
	);

	$cards_html = '';
	foreach ($posts as $post_obj) {
		$cards_html .= nimsb_render_technology_platform_card_html($post_obj, $card_options);
	}

	return sprintf(
		'<div %1$s><div class="nimsb-tech-platforms__list">%2$s</div></div>',
		$wrapper_attributes,
		$cards_html
	);
}

/**
 * Registers `nimsb/technology-platform-card` and `nimsb/technology-platforms` in `nimsb-layout`.
 */
function nimsb_register_technology_platforms_blocks(): void
{
	$theme_version = wp_get_theme()->get('Version');

	wp_register_script(
		'nimsb-technology-platforms-editor',
		get_theme_file_uri('assets/js/technology-platforms-blocks.js'),
		array(
			'wp-blocks',
			'wp-block-editor',
			'wp-components',
			'wp-element',
			'wp-i18n',
			'wp-api-fetch',
			'wp-html-entities',
			'wp-server-side-render',
		),
		$theme_version,
		true
	);
	wp_set_script_translations('nimsb-technology-platforms-editor', 'nimsb');

	$tp_post_type = get_post_type_object('technology-platform');
	$tp_rest_base = ($tp_post_type && !empty($tp_post_type->rest_base))
		? $tp_post_type->rest_base
		: 'technology-platform';

	$areas_tax       = get_taxonomy('research-areas');
	$areas_rest_base = ($areas_tax && !empty($areas_tax->rest_base))
		? $areas_tax->rest_base
		: 'research-areas';

	$config = array(
		'restBase'      => $tp_rest_base,
		'areasRestBase' => $areas_rest_base,
		'categories'    => nimsb_tech_platforms_category_choices(),
	);

	wp_add_inline_script(
		'nimsb-technology-platforms-editor',
		'window.nimsbTechPlatformsConfig = ' . wp_json_encode($config) . ';',
		'before'
	);

	register_block_type(
		'nimsb/technology-platform-card',
		array(
			'api_version'     => 3,
			'category'        => 'nimsb-layout',
			'editor_script'   => 'nimsb-technology-platforms-editor',
			'uses_context'    => array('postId', 'postType'),
			'attributes'      => array(
				'postId' => array(
					'type'    => 'number',
					'default' => 0,
				),
				'cardMinHeight' => array(
					'type'    => 'number',
					'default' => 130,
				),
				'cardRadius' => array(
					'type'    => 'number',
					'default' => 28,
				),
			),
			'supports'        => array(
				'anchor'          => true,
				'customClassName' => true,
				'html'            => false,
			),
			'render_callback' => 'nimsb_render_technology_platform_card_block',
		)
	);

	register_block_type(
		'nimsb/technology-platforms',
		array(
			'api_version'     => 3,
			'category'        => 'nimsb-layout',
			'editor_script'   => 'nimsb-technology-platforms-editor',
			'attributes'      => array(
				'orderBy' => array(
					'type'    => 'string',
					'enum'    => array('title', 'order', 'date'),
					'default' => 'title',
				),
				'order' => array(
					'type'    => 'string',
					'enum'    => array('ASC', 'DESC'),
					'default' => 'ASC',
				),
				'category' => array(
					'type'    => 'string',
					'default' => '',
				),
				'researchArea' => array(
					'type'    => 'string',
					'default' => '',
				),
				'limit' => array(
					'type'    => 'number',
					'default' => 0,
				),
				'cardMinHeight' => array(
					'type'    => 'number',
					'default' => 130,
				),
				'cardRadius' => array(
					'type'    => 'number',
					'default' => 28,
				),
				'emptyMessage' => array(
					'type'    => 'string',
					'default' => 'No technology platforms found.',
				),
			),
			'supports'        => array(
				'align'           => array('wide', 'full'),
				'anchor'          => true,
				'customClassName' => true,
				'html'            => false,
			),
			'render_callback' => 'nimsb_render_technology_platforms_block',
		)
	);
}
add_action('init', 'nimsb_register_technology_platforms_blocks');
