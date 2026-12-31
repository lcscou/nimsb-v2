<?php

/**
 * Clippings blocks, archive support, and single external redirect:
 * - `nimsb/clipping-card`: reusable single clipping card (standalone or inside Query Loop)
 * - `nimsb/clippings`: masonry list of clippings with ordering and appearance controls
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
function nimsb_clippings_get_field(string $field_name, int $post_id)
{
	if (function_exists('get_field')) {
		return get_field($field_name, $post_id);
	}
	return get_post_meta($post_id, $field_name, true);
}

/**
 * Resolves the raw validated HTTP/HTTPS external URL for a Clipping post.
 * Supports both plain URL strings (`type: url`) and ACF Link arrays (`['url' => ...]`).
 */
function nimsb_clippings_resolve_raw_url(int $post_id): string
{
	$link    = nimsb_clippings_get_field('link', $post_id);
	$raw_url = '';

	if (is_string($link)) {
		$raw_url = trim($link);
	} elseif (is_array($link) && !empty($link['url']) && is_string($link['url'])) {
		$raw_url = trim($link['url']);
	}

	if ($raw_url === '') {
		return '';
	}

	$scheme = strtolower((string) wp_parse_url($raw_url, PHP_URL_SCHEME));
	if (!in_array($scheme, array('http', 'https'), true)) {
		return '';
	}

	return esc_url_raw($raw_url, array('http', 'https'));
}

/**
 * Resolves the HTML-escaped external URL for a Clipping post.
 */
function nimsb_clippings_resolve_url(int $post_id): string
{
	$raw_url = nimsb_clippings_resolve_raw_url($post_id);
	if ($raw_url === '') {
		return '';
	}

	return esc_url($raw_url, array('http', 'https'));
}

/**
 * Resolves the media source/publication name (`fonte` SCF field with `source` fallback).
 */
function nimsb_clippings_resolve_source(int $post_id): string
{
	$source = nimsb_clippings_get_field('fonte', $post_id);
	if (is_string($source) && trim($source) !== '') {
		return trim($source);
	}

	$fallback = nimsb_clippings_get_field('source', $post_id);
	if (is_string($fallback) && trim($fallback) !== '') {
		return trim($fallback);
	}

	return '';
}

/**
 * Redirects single Clipping views to their configured external SCF URL when present.
 */
function nimsb_clipping_single_external_redirect(): void
{
	if (is_admin() || is_preview() || !is_singular('clipping')) {
		return;
	}

	$post_id = get_queried_object_id();
	if (!$post_id) {
		return;
	}

	$raw_url = nimsb_clippings_resolve_raw_url($post_id);
	if ($raw_url !== '') {
		wp_redirect($raw_url, 302);
		exit;
	}
}
add_action('template_redirect', 'nimsb_clipping_single_external_redirect');

/**
 * Renders a single Clipping card matching the legacy masonry card design.
 *
 * @param WP_Post|int          $post    Post object or ID.
 * @param array<string, mixed> $options Rendering options.
 */
function nimsb_render_clipping_card_html($post, array $options = array()): string
{
	$post_obj = $post instanceof WP_Post ? $post : get_post((int) $post);
	if (!$post_obj instanceof WP_Post) {
		return '';
	}

	$post_id      = (int) $post_obj->ID;
	$title        = get_the_title($post_id);
	$display_date = get_the_date('', $post_id);
	$iso_date     = get_the_date('c', $post_id);
	$source       = nimsb_clippings_resolve_source($post_id);
	$url          = nimsb_clippings_resolve_url($post_id);
	$is_preview   = !empty($options['isEditorPreview']);

	$style_vars = array();
	if (isset($options['cardRadius'])) {
		$radius = max(0, min(60, (int) $options['cardRadius']));
		if ($radius !== 30) {
			$style_vars[] = '--nimsb-clipping-card-radius:' . $radius . 'px';
		}
	}

	$parts = array();
	if (is_string($display_date) && $display_date !== '') {
		$datetime_attr = is_string($iso_date) && $iso_date !== ''
			? sprintf(' datetime="%s"', esc_attr($iso_date))
			: '';
		$parts[] = sprintf(
			'<time class="nimsb-clipping-card__date"%1$s>%2$s</time>',
			$datetime_attr,
			esc_html($display_date)
		);
	}

	$parts[] = sprintf(
		'<h2 class="nimsb-clipping-card__title">%s</h2>',
		esc_html($title)
	);

	if ($source !== '') {
		$parts[] = sprintf(
			'<span class="nimsb-clipping-card__source">%s</span>',
			esc_html($source)
		);
	}

	$inner_content = implode('', $parts);

	$card_classes = array('nimsb-clipping-card');
	if ($url === '') {
		$card_classes[] = 'nimsb-clipping-card--static';
	}

	$extra_attrs = array(
		'class' => implode(' ', $card_classes),
	);
	if (!empty($style_vars)) {
		$extra_attrs['style'] = implode(';', $style_vars);
	}

	if (!$is_preview && $url !== '') {
		$body_html = sprintf(
			'<a class="nimsb-clipping-card__link" href="%1$s" target="_blank" rel="noopener noreferrer">%2$s<span class="screen-reader-text">%3$s</span></a>',
			esc_url($url, array('http', 'https')),
			$inner_content,
			esc_html__(' (opens in a new tab)', 'nimsb')
		);
	} else {
		$body_html = sprintf(
			'<div class="nimsb-clipping-card__inner">%s</div>',
			$inner_content
		);
	}

	if (!empty($options['useBlockWrapper'])) {
		$attr_string = get_block_wrapper_attributes($extra_attrs);
		return sprintf('<article %1$s>%2$s</article>', $attr_string, $body_html);
	}

	$attr_parts = array();
	foreach ($extra_attrs as $attr_name => $attr_value) {
		$attr_parts[] = sprintf('%s="%s"', esc_attr($attr_name), esc_attr((string) $attr_value));
	}

	return sprintf('<article %1$s>%2$s</article>', implode(' ', $attr_parts), $body_html);
}

/**
 * Render callback for `nimsb/clipping-card`.
 *
 * @param array<string, mixed> $attributes
 */
function nimsb_render_clipping_card_block(array $attributes, string $content = '', ?WP_Block $block = null): string
{
	$is_editor_preview = defined('REST_REQUEST') && REST_REQUEST;
	$post_id           = absint($attributes['postId'] ?? 0);

	if ($post_id === 0 && $block instanceof WP_Block) {
		$context_post_id   = absint($block->context['postId'] ?? 0);
		$context_post_type = (string) ($block->context['postType'] ?? '');
		if ($context_post_id > 0 && ($context_post_type === '' || $context_post_type === 'clipping')) {
			$post_id = $context_post_id;
		}
	}

	$post = $post_id > 0 ? get_post($post_id) : null;
	if (!$post instanceof WP_Post || $post->post_type !== 'clipping' || (!$is_editor_preview && $post->post_status !== 'publish')) {
		if ($is_editor_preview) {
			$wrapper_attributes = get_block_wrapper_attributes(array(
				'class' => 'nimsb-clipping-card nimsb-clipping-card--placeholder',
			));
			return sprintf(
				'<div %1$s><span class="nimsb-clipping-card__empty-preview">%2$s</span></div>',
				$wrapper_attributes,
				esc_html__('Select a Clipping in the block settings (or place inside a Query Loop).', 'nimsb')
			);
		}
		return '';
	}

	return nimsb_render_clipping_card_html(
		$post,
		array(
			'cardRadius'      => (int) ($attributes['cardRadius'] ?? 30),
			'isEditorPreview' => $is_editor_preview,
			'useBlockWrapper' => true,
		)
	);
}

/**
 * Queries Clipping posts according to block attributes.
 *
 * @param array<string, mixed> $attributes
 * @return WP_Post[]
 */
function nimsb_clippings_query_posts(array $attributes): array
{
	$allowed_orderby = array('date', 'title');
	$order_by        = in_array($attributes['orderBy'] ?? 'date', $allowed_orderby, true)
		? (string) $attributes['orderBy']
		: 'date';
	$order           = strtoupper((string) ($attributes['order'] ?? 'DESC')) === 'ASC' ? 'ASC' : 'DESC';
	$limit           = absint($attributes['limit'] ?? 0);

	$query_args = array(
		'post_type'              => 'clipping',
		'post_status'            => 'publish',
		'posts_per_page'         => $limit > 0 ? min($limit, 100) : -1,
		'orderby'                => array(
			$order_by => $order,
		),
		'no_found_rows'          => true,
		'update_post_meta_cache' => true,
		'update_post_term_cache' => false,
	);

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
 * Render callback for `nimsb/clippings`.
 *
 * @param array<string, mixed> $attributes
 */
function nimsb_render_clippings_block(array $attributes): string
{
	$is_editor_preview = defined('REST_REQUEST') && REST_REQUEST;
	$posts             = nimsb_clippings_query_posts($attributes);
	$empty_message     = trim((string) ($attributes['emptyMessage'] ?? __('No clippings found.', 'nimsb')));
	$column_min_width  = max(220, min(520, (int) ($attributes['columnMinWidth'] ?? 350)));
	$card_radius       = max(0, min(60, (int) ($attributes['cardRadius'] ?? 30)));

	$wrapper_styles = array();
	if ($column_min_width !== 350) {
		$wrapper_styles[] = '--nimsb-clippings-column-width:' . $column_min_width . 'px';
	}
	if ($card_radius !== 30) {
		$wrapper_styles[] = '--nimsb-clipping-card-radius:' . $card_radius . 'px';
	}

	$extra_attrs = array(
		'class' => 'nimsb-clippings',
	);
	if (!empty($wrapper_styles)) {
		$extra_attrs['style'] = implode(';', $wrapper_styles);
	}

	$wrapper_attributes = get_block_wrapper_attributes($extra_attrs);

	if (empty($posts)) {
		$empty_text = $empty_message !== '' ? $empty_message : __('No clippings found.', 'nimsb');
		return sprintf(
			'<div %1$s><p class="nimsb-clippings__empty">%2$s</p></div>',
			$wrapper_attributes,
			esc_html($empty_text)
		);
	}

	$card_options = array(
		'cardRadius'      => $card_radius,
		'isEditorPreview' => $is_editor_preview,
		'useBlockWrapper' => false,
	);

	$cards_html = '';
	foreach ($posts as $post_obj) {
		$cards_html .= nimsb_render_clipping_card_html($post_obj, $card_options);
	}

	return sprintf(
		'<div %1$s><div class="nimsb-clippings__masonry">%2$s</div></div>',
		$wrapper_attributes,
		$cards_html
	);
}

/**
 * Registers `nimsb/clipping-card` and `nimsb/clippings` in `nimsb-layout`.
 */
function nimsb_register_clippings_blocks(): void
{
	$theme_version = wp_get_theme()->get('Version');

	wp_register_script(
		'nimsb-clippings-editor',
		get_theme_file_uri('assets/js/clippings-blocks.js'),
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
	wp_set_script_translations('nimsb-clippings-editor', 'nimsb');

	$clippings_post_type = get_post_type_object('clipping');
	$clippings_rest_base = ($clippings_post_type && !empty($clippings_post_type->rest_base))
		? $clippings_post_type->rest_base
		: 'clipping';

	$config = array(
		'restBase' => $clippings_rest_base,
	);

	wp_add_inline_script(
		'nimsb-clippings-editor',
		'window.nimsbClippingsConfig = ' . wp_json_encode($config) . ';',
		'before'
	);

	register_block_type(
		'nimsb/clipping-card',
		array(
			'api_version'     => 3,
			'category'        => 'nimsb-layout',
			'editor_script'   => 'nimsb-clippings-editor',
			'uses_context'    => array('postId', 'postType'),
			'attributes'      => array(
				'postId' => array(
					'type'    => 'number',
					'default' => 0,
				),
				'cardRadius' => array(
					'type'    => 'number',
					'default' => 30,
				),
			),
			'supports'        => array(
				'anchor'          => true,
				'customClassName' => true,
				'html'            => false,
			),
			'render_callback' => 'nimsb_render_clipping_card_block',
		)
	);

	register_block_type(
		'nimsb/clippings',
		array(
			'api_version'     => 3,
			'category'        => 'nimsb-layout',
			'editor_script'   => 'nimsb-clippings-editor',
			'attributes'      => array(
				'orderBy' => array(
					'type'    => 'string',
					'enum'    => array('date', 'title'),
					'default' => 'date',
				),
				'order' => array(
					'type'    => 'string',
					'enum'    => array('DESC', 'ASC'),
					'default' => 'DESC',
				),
				'limit' => array(
					'type'    => 'number',
					'default' => 0,
				),
				'columnMinWidth' => array(
					'type'    => 'number',
					'default' => 350,
				),
				'cardRadius' => array(
					'type'    => 'number',
					'default' => 30,
				),
				'emptyMessage' => array(
					'type'    => 'string',
					'default' => 'No clippings found.',
				),
			),
			'supports'        => array(
				'align'           => array('wide', 'full'),
				'anchor'          => true,
				'customClassName' => true,
				'html'            => false,
			),
			'render_callback' => 'nimsb_render_clippings_block',
		)
	);
}
add_action('init', 'nimsb_register_clippings_blocks');
