<?php

/**
 * Reads an SCF/ACF field value with a safe post meta fallback for Associate Partners.
 *
 * @return mixed
 */
function nimsb_associate_partners_get_field(string $field_name, int $post_id)
{
	if (function_exists('get_field')) {
		return get_field($field_name, $post_id);
	}
	return get_post_meta($post_id, $field_name, true);
}

/**
 * Sanitizes an external HTTP(S) URL for an Associate Partner card.
 */
function nimsb_associate_partners_sanitize_url(string $raw_url): string
{
	$url = trim($raw_url);
	if ($url === '') {
		return '';
	}
	$scheme = strtolower((string) wp_parse_url($url, PHP_URL_SCHEME));
	if (!in_array($scheme, array('http', 'https'), true)) {
		return '';
	}
	if (!filter_var($url, FILTER_VALIDATE_URL)) {
		return '';
	}
	return esc_url($url, array('http', 'https'));
}

/**
 * Registers the `nimsb/associate-partners` dynamic block and its editor script.
 */
function nimsb_associate_partners_register_block(): void
{
	$theme_version = wp_get_theme()->get('Version');

	wp_register_script(
		'nimsb-associate-partners-editor',
		get_theme_file_uri('assets/js/associate-partners-block.js'),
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
	wp_set_script_translations('nimsb-associate-partners-editor', 'nimsb');

	$partner_post_type = get_post_type_object('associate-partner');
	$rest_base = ($partner_post_type && !empty($partner_post_type->rest_base))
		? $partner_post_type->rest_base
		: 'associate-partner';

	$config = array(
		'restBase' => $rest_base,
	);
	wp_add_inline_script(
		'nimsb-associate-partners-editor',
		'window.nimsbAssociatePartnersConfig = ' . wp_json_encode($config) . ';',
		'before'
	);

	register_block_type('nimsb/associate-partners', array(
		'api_version'     => 3,
		'category'        => 'nimsb-layout',
		'editor_script'   => 'nimsb-associate-partners-editor',
		'attributes'      => array(
			'source' => array(
				'type'    => 'string',
				'enum'    => array('manual', 'all'),
				'default' => 'manual',
			),
			'partnerIds' => array(
				'type'    => 'array',
				'items'   => array('type' => 'number'),
				'default' => array(),
			),
			'orderBy' => array(
				'type'    => 'string',
				'enum'    => array('title', 'menu_order', 'date'),
				'default' => 'title',
			),
			'order' => array(
				'type'    => 'string',
				'enum'    => array('ASC', 'DESC'),
				'default' => 'ASC',
			),
			'limit' => array(
				'type'    => 'number',
				'default' => 0,
			),
			'columns' => array(
				'type'    => 'number',
				'default' => 4,
			),
			'boxRadius' => array(
				'type'    => 'number',
				'default' => 30,
			),
			'showTitle' => array(
				'type'    => 'boolean',
				'default' => true,
			),
			'titleUppercase' => array(
				'type'    => 'boolean',
				'default' => true,
			),
			'grayscaleLogo' => array(
				'type'    => 'boolean',
				'default' => false,
			),
			'linkMode' => array(
				'type'    => 'string',
				'enum'    => array('field', 'permalink', 'none'),
				'default' => 'field',
			),
			'openInNewTab' => array(
				'type'    => 'boolean',
				'default' => true,
			),
			'boxBackgroundColor' => array(
				'type'    => 'string',
				'default' => '',
			),
			'boxBorderColor' => array(
				'type'    => 'string',
				'default' => '',
			),
			'titleBackgroundColor' => array(
				'type'    => 'string',
				'default' => '',
			),
			'titleTextColor' => array(
				'type'    => 'string',
				'default' => '',
			),
			'hoverBorderColor' => array(
				'type'    => 'string',
				'default' => '',
			),
			'hoverTitleBackgroundColor' => array(
				'type'    => 'string',
				'default' => '',
			),
			'hoverTitleTextColor' => array(
				'type'    => 'string',
				'default' => '',
			),
		),
		'supports'        => array(
			'align'           => array('wide', 'full'),
			'anchor'          => true,
			'customClassName' => true,
			'html'            => false,
		),
		'render_callback' => 'nimsb_render_associate_partners_block',
	));
}
add_action('init', 'nimsb_associate_partners_register_block');

/**
 * Resolves the list of published `associate-partner` posts to render.
 *
 * @param array<string, mixed> $attributes
 * @return WP_Post[]
 */
function nimsb_associate_partners_query_posts(array $attributes): array
{
	$source = ($attributes['source'] ?? 'manual') === 'all' ? 'all' : 'manual';

	if ($source === 'manual') {
		$raw_ids = is_array($attributes['partnerIds'] ?? null) ? $attributes['partnerIds'] : array();
		$ids = array();
		foreach ($raw_ids as $id) {
			$int_id = absint($id);
			if ($int_id > 0 && !in_array($int_id, $ids, true)) {
				$ids[] = $int_id;
			}
		}

		if (empty($ids)) {
			return array();
		}

		$posts = get_posts(array(
			'post_type'              => 'associate-partner',
			'post_status'            => 'publish',
			'post__in'               => $ids,
			'orderby'                => 'post__in',
			'posts_per_page'         => count($ids),
			'no_found_rows'          => true,
			'update_post_term_cache' => false,
		));

		return is_array($posts) ? $posts : array();
	}

	$allowed_orderby = array('title', 'menu_order', 'date');
	$orderby = in_array($attributes['orderBy'] ?? 'title', $allowed_orderby, true)
		? $attributes['orderBy']
		: 'title';
	$order = strtoupper((string) ($attributes['order'] ?? 'ASC')) === 'DESC' ? 'DESC' : 'ASC';
	$limit = absint($attributes['limit'] ?? 0);
	$posts_per_page = $limit > 0 ? min($limit, 100) : 100;

	$posts = get_posts(array(
		'post_type'              => 'associate-partner',
		'post_status'            => 'publish',
		'orderby'                => $orderby,
		'order'                  => $order,
		'posts_per_page'         => $posts_per_page,
		'no_found_rows'          => true,
		'update_post_term_cache' => false,
	));

	return is_array($posts) ? $posts : array();
}

/**
 * Resolves the target URL for an Associate Partner card according to `linkMode`.
 */
function nimsb_associate_partners_resolve_link(int $partner_id, string $link_mode): string
{
	if ($link_mode === 'none') {
		return '';
	}

	if ($link_mode === 'permalink') {
		return esc_url((string) get_permalink($partner_id));
	}

	$raw_link = nimsb_associate_partners_get_field('link', $partner_id);
	if (is_array($raw_link)) {
		$raw_link = (string) ($raw_link['url'] ?? '');
	}
	return nimsb_associate_partners_sanitize_url((string) $raw_link);
}

/**
 * Renders the `nimsb/associate-partners` block.
 *
 * @param array<string, mixed> $attributes
 */
function nimsb_render_associate_partners_block(array $attributes): string
{
	$is_editor_preview = defined('REST_REQUEST') && REST_REQUEST;
	$partners = nimsb_associate_partners_query_posts($attributes);

	if (empty($partners)) {
		if ($is_editor_preview) {
			return '<div class="nimsb-associate-partners nimsb-associate-partners--empty"><p>'
				. esc_html__('No published associate partners found for the current selection.', 'nimsb')
				. '</p></div>';
		}
		return '';
	}

	$columns = max(1, min(6, (int) ($attributes['columns'] ?? 4)));
	$box_radius = max(0, min(60, (int) ($attributes['boxRadius'] ?? 30)));
	$show_title = array_key_exists('showTitle', $attributes) ? (bool) $attributes['showTitle'] : true;
	$title_uppercase = array_key_exists('titleUppercase', $attributes) ? (bool) $attributes['titleUppercase'] : true;
	$grayscale_logo = !empty($attributes['grayscaleLogo']);
	$link_mode = in_array($attributes['linkMode'] ?? 'field', array('field', 'permalink', 'none'), true)
		? $attributes['linkMode']
		: 'field';
	$open_in_new_tab = array_key_exists('openInNewTab', $attributes) ? (bool) $attributes['openInNewTab'] : true;

	$box_bg = sanitize_hex_color((string) ($attributes['boxBackgroundColor'] ?? '')) ?: '';
	$box_border = sanitize_hex_color((string) ($attributes['boxBorderColor'] ?? '')) ?: '';
	$title_bg = sanitize_hex_color((string) ($attributes['titleBackgroundColor'] ?? '')) ?: '';
	$title_color = sanitize_hex_color((string) ($attributes['titleTextColor'] ?? '')) ?: '';
	$hover_border = sanitize_hex_color((string) ($attributes['hoverBorderColor'] ?? '')) ?: '';
	$hover_title_bg = sanitize_hex_color((string) ($attributes['hoverTitleBackgroundColor'] ?? '')) ?: '';
	$hover_title_color = sanitize_hex_color((string) ($attributes['hoverTitleTextColor'] ?? '')) ?: '';

	$wrapper_styles = array(
		'--nimsb-partner-cols:' . $columns,
		'--nimsb-partner-radius:' . $box_radius . 'px',
	);
	if ($box_bg !== '') {
		$wrapper_styles[] = '--nimsb-partner-box-bg:' . $box_bg;
	}
	if ($box_border !== '') {
		$wrapper_styles[] = '--nimsb-partner-border:' . $box_border;
	}
	if ($title_bg !== '') {
		$wrapper_styles[] = '--nimsb-partner-title-bg:' . $title_bg;
	}
	if ($title_color !== '') {
		$wrapper_styles[] = '--nimsb-partner-title-color:' . $title_color;
	}
	if ($hover_border !== '') {
		$wrapper_styles[] = '--nimsb-partner-hover-border:' . $hover_border;
	}
	if ($hover_title_bg !== '') {
		$wrapper_styles[] = '--nimsb-partner-hover-title-bg:' . $hover_title_bg;
	}
	if ($hover_title_color !== '') {
		$wrapper_styles[] = '--nimsb-partner-hover-title-color:' . $hover_title_color;
	}

	$wrapper_classes = array(
		'nimsb-associate-partners',
		'nimsb-associate-partners--cols-' . $columns,
	);
	if ($title_uppercase) {
		$wrapper_classes[] = 'is-title-uppercase';
	}
	if ($grayscale_logo) {
		$wrapper_classes[] = 'is-grayscale';
	}

	$wrapper_attributes = get_block_wrapper_attributes(array(
		'class' => implode(' ', $wrapper_classes),
		'style' => implode(';', $wrapper_styles),
	));

	$items_html = '';
	foreach ($partners as $partner) {
		$partner_id = (int) $partner->ID;
		$partner_title = get_the_title($partner_id);
		$partner_link = nimsb_associate_partners_resolve_link($partner_id, $link_mode);

		$thumb_id = (int) get_post_thumbnail_id($partner_id);
		$logo_html = '';
		if ($thumb_id > 0) {
			$logo_html = wp_get_attachment_image(
				$thumb_id,
				'medium_large',
				false,
				array(
					'class'    => 'nimsb-partner-card__logo',
					'alt'      => $partner_title,
					'loading'  => 'lazy',
					'decoding' => 'async',
				)
			);
		}

		$figure_html = '<div class="nimsb-partner-card__figure">' . $logo_html . '</div>';
		$title_html = ($show_title && $partner_title !== '')
			? '<p class="nimsb-partner-card__title">' . esc_html($partner_title) . '</p>'
			: '';

		$card_inner = $figure_html . $title_html;

		if ($partner_link !== '' && !$is_editor_preview) {
			$target_attrs = $open_in_new_tab ? ' target="_blank" rel="noopener noreferrer"' : '';
			$card_html = sprintf(
				'<a class="nimsb-partner-card" href="%1$s"%2$s>%3$s</a>',
				esc_url($partner_link),
				$target_attrs,
				$card_inner
			);
		} else {
			$card_html = sprintf(
				'<article class="nimsb-partner-card">%1$s</article>',
				$card_inner
			);
		}

		$items_html .= '<div class="nimsb-associate-partners__item">' . $card_html . '</div>';
	}

	return sprintf(
		'<div %1$s><div class="nimsb-associate-partners__grid">%2$s</div></div>',
		$wrapper_attributes,
		$items_html
	);
}
