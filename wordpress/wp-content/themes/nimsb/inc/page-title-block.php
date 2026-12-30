<?php

function nimsb_register_page_title_meta(): void
{
	register_post_meta('page', 'nimsb_page_title_color', array(
		'type'              => 'string',
		'single'            => true,
		'default'           => '',
		'revisions_enabled' => true,
		'show_in_rest'      => array('schema' => array('pattern' => '^(|#[0-9a-fA-F]{3}([0-9a-fA-F]{3})?)$')),
		'sanitize_callback' => static function ($value): string {
			return sanitize_hex_color($value) ?: '';
		},
		'auth_callback'     => 'nimsb_can_edit_page_title_meta',
	));
	register_post_meta('page', 'nimsb_page_title_size', array(
		'type'              => 'integer',
		'single'            => true,
		'default'           => 0,
		'revisions_enabled' => true,
		'show_in_rest'      => array('schema' => array('minimum' => 0, 'maximum' => 300)),
		'auth_callback'     => 'nimsb_can_edit_page_title_meta',
	));
	register_post_meta('page', 'nimsb_page_title_weight', array(
		'type'              => 'string',
		'single'            => true,
		'default'           => '',
		'revisions_enabled' => true,
		'show_in_rest'      => array('schema' => array('enum' => array('', '100', '200', '300', '400', '500', '600', '700', '800', '900'))),
		'auth_callback'     => 'nimsb_can_edit_page_title_meta',
	));
	register_post_meta('page', 'nimsb_page_title_markup', array(
		'type'              => 'string',
		'single'            => true,
		'default'           => '',
		'revisions_enabled' => true,
		'show_in_rest'      => true,
		'sanitize_callback' => 'nimsb_sanitize_page_title_markup',
		'auth_callback'     => 'nimsb_can_edit_page_title_meta',
	));
}
add_action('init', 'nimsb_register_page_title_meta');

function nimsb_sanitize_page_title_markup($markup): string
{
	$markup = wp_kses($markup, array(
		'span' => array('class' => true, 'style' => true),
		'br'   => array(),
	));
	$tags = new WP_HTML_Tag_Processor($markup);
	while ($tags->next_tag('span')) {
		$styles = array();
		foreach (explode(';', $tags->get_attribute('style') ?: '') as $declaration) {
			$parts = explode(':', $declaration, 2);
			if (count($parts) !== 2) {
				continue;
			}
			$property = strtolower(trim($parts[0]));
			$value = trim($parts[1]);
			if ($property === 'color' && sanitize_hex_color($value)) {
				$styles['color'] = 'color:' . sanitize_hex_color($value);
			} elseif ($property === 'font-size' && preg_match('/^([1-9][0-9]{0,2})px$/', $value, $match) && (int) $match[1] <= 300) {
				$styles['font-size'] = 'font-size:' . $match[1] . 'px';
			} elseif ($property === 'font-weight' && in_array($value, array('100', '200', '300', '400', '500', '600', '700', '800', '900'), true)) {
				$styles['font-weight'] = 'font-weight:' . $value;
			}
		}
		$tags->set_attribute('class', 'nimsb-title-style');
		if ($styles) {
			$tags->set_attribute('style', implode(';', $styles));
		} else {
			$tags->remove_attribute('style');
		}
	}
	return $tags->get_updated_html();
}

function nimsb_page_title_markup_text(string $markup): string
{
	$markup = preg_replace('/<br\s*\/?>/i', "\n", $markup);
	return html_entity_decode(strip_tags($markup), ENT_QUOTES | ENT_HTML5, get_bloginfo('charset'));
}

function nimsb_can_edit_page_title_meta($allowed, $meta_key, $post_id): bool
{
	return current_user_can('edit_post', $post_id);
}

function nimsb_render_page_title_block(array $attributes, string $content = '', ?WP_Block $block = null): string
{
	$post_id = $block instanceof WP_Block ? absint($block->context['postId'] ?? 0) : 0;
	if (!$post_id) {
		$post_id = get_the_ID();
	}

	$title = get_the_title($post_id);
	if (!is_string($title) || trim($title) === '') {
		return '';
	}

	$styles = array();
	$color = sanitize_hex_color(get_post_meta($post_id, 'nimsb_page_title_color', true));
	$size = (int) get_post_meta($post_id, 'nimsb_page_title_size', true);
	$weight = get_post_meta($post_id, 'nimsb_page_title_weight', true);
	if ($color) {
		$styles[] = 'color:' . $color;
	}
	if ($size >= 1 && $size <= 300) {
		$styles[] = 'font-size:' . $size . 'px';
	}
	if (in_array($weight, array('100', '200', '300', '400', '500', '600', '700', '800', '900'), true)) {
		$styles[] = 'font-weight:' . $weight;
	}

	$wrapper = array('class' => 'nimsb-page-title');
	if ($styles) {
		$wrapper['style'] = implode(';', $styles);
	}

	$title_html = esc_html($title);
	$markup = nimsb_sanitize_page_title_markup(get_post_meta($post_id, 'nimsb_page_title_markup', true));
	$raw_title = get_post_field('post_title', $post_id, 'raw');
	if ($markup !== '' && nimsb_page_title_markup_text($markup) === $raw_title && apply_filters('the_title', $raw_title, $post_id) === $title) {
		$title_html = nimsb_sanitize_page_title_markup(apply_filters('the_title', $markup, $post_id));
	}

	return sprintf('<h1 %1$s>%2$s</h1>', get_block_wrapper_attributes($wrapper), $title_html);
}

function nimsb_register_page_title_block(): void
{
	wp_register_script(
		'nimsb-page-title-block',
		get_theme_file_uri('assets/js/page-title-block.js'),
		array('wp-blocks', 'wp-block-editor', 'wp-components', 'wp-element', 'wp-data', 'wp-hooks', 'wp-i18n', 'wp-rich-text'),
		filemtime(get_theme_file_path('assets/js/page-title-block.js')),
		true
	);
	wp_set_script_translations('nimsb-page-title-block', 'nimsb');

	register_block_type('nimsb/page-title', array(
		'api_version'     => 3,
		'category'        => 'nimsb-layout',
		'editor_script'   => 'nimsb-page-title-block',
		'uses_context'    => array('postId', 'postType'),
		'render_callback' => 'nimsb_render_page_title_block',
		'supports'        => array('html' => false, 'inserter' => false),
	));
}
add_action('init', 'nimsb_register_page_title_block');

function nimsb_enqueue_page_title_editor(): void
{
	wp_enqueue_script('nimsb-page-title-block');

	$screen = get_current_screen();
	if (!$screen || $screen->base !== 'post' || $screen->post_type !== 'page') {
		return;
	}

	wp_enqueue_script(
		'nimsb-page-title-settings',
		get_theme_file_uri('assets/js/page-title-settings.js'),
		array('wp-block-editor', 'wp-components', 'wp-data', 'wp-editor', 'wp-element', 'wp-i18n', 'wp-plugins'),
		filemtime(get_theme_file_path('assets/js/page-title-settings.js')),
		true
	);
	wp_set_script_translations('nimsb-page-title-settings', 'nimsb');
}
add_action('enqueue_block_editor_assets', 'nimsb_enqueue_page_title_editor');
