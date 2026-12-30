<?php

/**
 * Registry of available Card block styles.
 * Add new card variations here so both PHP rendering and the editor selector stay in sync.
 */
function nimsb_card_styles(): array
{
	return array(
		'call-card' => array(
			'label'       => __('Call Card (Image + Box)', 'nimsb'),
			'description' => __('Rounded image container paired with a solid rounded title box.', 'nimsb'),
			'isDefault'   => true,
		),
	);
}

/**
 * Returns public, REST-enabled post types selectable as a card content source.
 */
function nimsb_card_post_types(): array
{
	$types   = get_post_types(array('public' => true, 'show_in_rest' => true), 'objects');
	$options = array();

	foreach ($types as $slug => $object) {
		if ($slug === 'attachment') {
			continue;
		}
		$options[] = array(
			'slug'     => $slug,
			'restBase' => $object->rest_base ? $object->rest_base : $slug,
			'label'    => $object->labels->name ? $object->labels->name : $slug,
		);
	}

	return $options;
}

function nimsb_card_register_block(): void
{
	$theme_version = wp_get_theme()->get('Version');

	wp_register_style(
		'nimsb-card-block',
		get_theme_file_uri('inc/card-block.css'),
		array(),
		$theme_version
	);

	wp_register_script(
		'nimsb-card-block-editor',
		get_theme_file_uri('assets/js/card-block.js'),
		array(
			'wp-blocks',
			'wp-block-editor',
			'wp-components',
			'wp-element',
			'wp-i18n',
			'wp-api-fetch',
			'wp-html-entities',
		),
		$theme_version,
		true
	);
	wp_set_script_translations('nimsb-card-block-editor', 'nimsb');

	$config = array(
		'styles'    => nimsb_card_styles(),
		'postTypes' => nimsb_card_post_types(),
	);
	wp_add_inline_script(
		'nimsb-card-block-editor',
		'window.nimsbCardBlockConfig = ' . wp_json_encode($config) . ';',
		'before'
	);

	$allowed_styles = array_keys(nimsb_card_styles());

	register_block_type('nimsb/card', array(
		'api_version'     => 3,
		'category'        => 'nimsb-layout',
		'editor_script'   => 'nimsb-card-block-editor',
		'style'           => 'nimsb-card-block',
		'editor_style'    => 'nimsb-card-block',
		'attributes'      => array(
			'cardStyle' => array(
				'type'    => 'string',
				'enum'    => $allowed_styles,
				'default' => 'call-card',
			),
			'linkUrl' => array(
				'type'    => 'string',
				'default' => '',
			),
			'linkTarget' => array(
				'type'    => 'string',
				'enum'    => array('_self', '_blank'),
				'default' => '_self',
			),
			'linkRel' => array(
				'type'    => 'string',
				'default' => '',
			),
			'linkTitle' => array(
				'type'    => 'string',
				'default' => '',
			),
			'linkAriaLabel' => array(
				'type'    => 'string',
				'default' => '',
			),
			'sourceType' => array(
				'type'    => 'string',
				'enum'    => array('manual', 'post'),
				'default' => 'manual',
			),
			'postType' => array(
				'type'    => 'string',
				'default' => 'news',
			),
			'postId' => array(
				'type'    => 'number',
				'default' => 0,
			),
			'showImage' => array(
				'type'    => 'boolean',
				'default' => true,
			),
			'imageId' => array(
				'type'    => 'number',
				'default' => 0,
			),
			'imageUrl' => array(
				'type'    => 'string',
				'default' => '',
			),
			'imageAlt' => array(
				'type'    => 'string',
				'default' => '',
			),
			'title' => array(
				'type'    => 'string',
				'default' => '',
			),
			'titleTag' => array(
				'type'    => 'string',
				'enum'    => array('h2', 'h3', 'h4', 'p', 'div'),
				'default' => 'h3',
			),
			'boxBackgroundColor' => array(
				'type'    => 'string',
				'default' => '',
			),
			'boxTextColor' => array(
				'type'    => 'string',
				'default' => '',
			),
		),
		'supports'        => array(
			'anchor'          => true,
			'customClassName' => true,
			'html'            => false,
		),
		'render_callback' => 'nimsb_render_card_block',
	));
}
add_action('init', 'nimsb_card_register_block');

/**
 * Sanitizes and builds the rel attribute value, enforcing noopener noreferrer for _blank links.
 */
function nimsb_card_build_rel(string $target, string $raw_rel): string
{
	$tokens = array();

	foreach (preg_split('/\s+/', trim($raw_rel)) ?: array() as $token) {
		$clean = preg_replace('/[^a-zA-Z0-9-]/', '', $token);
		if ($clean !== '') {
			$tokens[strtolower($clean)] = strtolower($clean);
		}
	}

	if ($target === '_blank') {
		$tokens['noopener']   = 'noopener';
		$tokens['noreferrer'] = 'noreferrer';
	}

	return implode(' ', array_values($tokens));
}

/**
 * Resolves card data from manual attributes and, when selected, a published WordPress post.
 */
function nimsb_card_resolve_data(array $attributes): array
{
	$source_type = ($attributes['sourceType'] ?? 'manual') === 'post' ? 'post' : 'manual';
	$post_id     = absint($attributes['postId'] ?? 0);
	$post        = null;

	if ($source_type === 'post' && $post_id > 0) {
		$candidate = get_post($post_id);
		if ($candidate instanceof WP_Post && $candidate->post_status === 'publish') {
			$post = $candidate;
		}
	}

	$raw_title = (string) ($attributes['title'] ?? '');
	if (trim(wp_strip_all_tags($raw_title)) === '' && $post instanceof WP_Post) {
		$raw_title = get_the_title($post);
	}
	$title_html = wp_kses($raw_title, array('br' => array()));

	$link_url = trim((string) ($attributes['linkUrl'] ?? ''));
	if ($link_url === '' && $post instanceof WP_Post) {
		$link_url = (string) get_permalink($post);
	}
	$link_url = esc_url($link_url);

	$image_id  = absint($attributes['imageId'] ?? 0);
	$image_url = trim((string) ($attributes['imageUrl'] ?? ''));
	$image_alt = trim((string) ($attributes['imageAlt'] ?? ''));

	if ($image_id === 0 && $image_url === '' && $post instanceof WP_Post) {
		$image_id = (int) get_post_thumbnail_id($post);
	}

	if ($image_alt === '' && $image_id > 0) {
		$image_alt = trim((string) get_post_meta($image_id, '_wp_attachment_image_alt', true));
	}

	if ($image_alt === '' && $raw_title !== '') {
		$image_alt = wp_strip_all_tags($raw_title);
	}

	$link_target = ($attributes['linkTarget'] ?? '_self') === '_blank' ? '_blank' : '_self';
	$link_rel    = nimsb_card_build_rel($link_target, (string) ($attributes['linkRel'] ?? ''));

	return array(
		'linkUrl'            => $link_url,
		'linkTarget'         => $link_target,
		'linkRel'            => $link_rel,
		'linkTitle'          => trim((string) ($attributes['linkTitle'] ?? '')),
		'linkAriaLabel'      => trim((string) ($attributes['linkAriaLabel'] ?? '')),
		'showImage'          => array_key_exists('showImage', $attributes) ? (bool) $attributes['showImage'] : true,
		'imageId'            => $image_id,
		'imageUrl'           => esc_url($image_url),
		'imageAlt'           => $image_alt,
		'titleHtml'          => $title_html,
		'titleTag'           => in_array($attributes['titleTag'] ?? 'h3', array('h2', 'h3', 'h4', 'p', 'div'), true)
			? $attributes['titleTag']
			: 'h3',
		'boxBackgroundColor' => sanitize_hex_color((string) ($attributes['boxBackgroundColor'] ?? '')) ?: '',
		'boxTextColor'       => sanitize_hex_color((string) ($attributes['boxTextColor'] ?? '')) ?: '',
	);
}

/**
 * Renders the inner markup for the "call-card" style.
 */
function nimsb_render_card_call_card(array $data): string
{
	$image_markup = '';
	if ($data['showImage'] && ($data['imageId'] > 0 || $data['imageUrl'] !== '')) {
		$img_html = '';
		if ($data['imageId'] > 0) {
			$img_html = wp_get_attachment_image(
				$data['imageId'],
				'large',
				false,
				array(
					'class'    => 'img-bg-col',
					'alt'      => $data['imageAlt'],
					'loading'  => 'lazy',
					'decoding' => 'async',
				)
			);
		}
		if ($img_html === '' && $data['imageUrl'] !== '') {
			$img_html = sprintf(
				'<img class="img-bg-col" src="%1$s" alt="%2$s" loading="lazy" decoding="async" />',
				$data['imageUrl'],
				esc_attr($data['imageAlt'])
			);
		}
		if ($img_html !== '') {
			$image_markup = '<div class="call-before-bg-img"><div class="inner-container call-bg-image position-relative d-block">' . $img_html . '</div></div>';
		}
	}

	$content_markup = '';
	if ($data['titleHtml'] !== '') {
		$tag = $data['titleTag'];
		$content_markup = sprintf(
			'<div class="content nimsb-card__content"><%1$s class="call__card--title fs-6 unl-card-heading h-fit">%2$s</%1$s></div>',
			$tag,
			$data['titleHtml']
		);
	}

	return $image_markup . $content_markup;
}

function nimsb_render_card_block(array $attributes): string
{
	$styles = nimsb_card_styles();
	$style  = isset($attributes['cardStyle'], $styles[$attributes['cardStyle']])
		? $attributes['cardStyle']
		: 'call-card';

	$data = nimsb_card_resolve_data($attributes);

	$has_custom_colors = $data['boxBackgroundColor'] !== '' || $data['boxTextColor'] !== '';
	$classes = array(
		'nimsb-card',
		'nimsb-card--' . $style,
		'call__card--link',
		'd-block',
		'text-decoration-none',
	);
	if ($has_custom_colors) {
		$classes[] = 'has-custom-colors';
	}

	$inline_styles = array();
	if ($data['boxBackgroundColor'] !== '') {
		$inline_styles[] = '--nimsb-card-box-bg:' . $data['boxBackgroundColor'];
	}
	if ($data['boxTextColor'] !== '') {
		$inline_styles[] = '--nimsb-card-box-text:' . $data['boxTextColor'];
	}

	$extra_attrs = array(
		'class' => implode(' ', $classes),
	);
	if ($inline_styles) {
		$extra_attrs['style'] = implode(';', $inline_styles);
	}

	$is_link = $data['linkUrl'] !== '';
	if ($is_link) {
		$extra_attrs['href'] = $data['linkUrl'];
		if ($data['linkTarget'] === '_blank') {
			$extra_attrs['target'] = '_blank';
		}
		if ($data['linkRel'] !== '') {
			$extra_attrs['rel'] = $data['linkRel'];
		}
		if ($data['linkTitle'] !== '') {
			$extra_attrs['title'] = $data['linkTitle'];
		}
		if ($data['linkAriaLabel'] !== '') {
			$extra_attrs['aria-label'] = $data['linkAriaLabel'];
		}
	}

	$inner = '';
	if ($style === 'call-card') {
		$inner = nimsb_render_card_call_card($data);
	}

	if ($inner === '') {
		return '';
	}

	$wrapper_attributes = get_block_wrapper_attributes($extra_attrs);
	$tag                = $is_link ? 'a' : 'div';

	return sprintf('<%1$s %2$s>%3$s</%1$s>', $tag, $wrapper_attributes, $inner);
}
