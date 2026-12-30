<?php
/**
 * Per-page layout settings for the unified Page template (title banner
 * visibility, banner height, content width, fixed header offset, and
 * content padding/margin).
 *
 * @package nimsb
 */

if (!defined('ABSPATH')) {
	exit;
}

function nimsb_can_edit_page_layout_meta($allowed, $meta_key, $post_id): bool
{
	return current_user_can('edit_post', $post_id);
}

function nimsb_sanitize_page_layout_enum($value, array $allowed): string
{
	if (!is_string($value) && !is_numeric($value)) {
		return '';
	}
	$normalized = strtolower(trim((string) $value));
	return in_array($normalized, $allowed, true) ? $normalized : '';
}

function nimsb_sanitize_page_layout_css_length($value, bool $allow_negative = false, bool $allow_auto = false): string
{
	if (!is_string($value) && !is_numeric($value)) {
		return '';
	}
	$value = trim((string) $value);
	if ($value === '') {
		return '';
	}
	if ($allow_auto && strtolower($value) === 'auto') {
		return 'auto';
	}
	$sign = $allow_negative ? '-?' : '';
	if (preg_match('/^' . $sign . '(?:0|(?:[0-9]+(?:\.[0-9]+)?|\.[0-9]+)(?:px|rem|em|%|vw|vh|svh|dvh))$/i', $value)) {
		return strtolower($value);
	}
	return '';
}

function nimsb_register_page_layout_meta(): void
{
	register_post_meta('page', 'nimsb_page_show_banner', array(
		'type'              => 'string',
		'single'            => true,
		'default'           => '',
		'revisions_enabled' => true,
		'show_in_rest'      => array('schema' => array('enum' => array('', 'show', 'hide'))),
		'sanitize_callback' => static function ($value): string {
			return nimsb_sanitize_page_layout_enum($value, array('show', 'hide'));
		},
		'auth_callback'     => 'nimsb_can_edit_page_layout_meta',
	));

	register_post_meta('page', 'nimsb_page_banner_height', array(
		'type'              => 'string',
		'single'            => true,
		'default'           => '',
		'revisions_enabled' => true,
		'show_in_rest'      => true,
		'sanitize_callback' => static function ($value): string {
			return nimsb_sanitize_page_layout_css_length($value, false, false);
		},
		'auth_callback'     => 'nimsb_can_edit_page_layout_meta',
	));

	register_post_meta('page', 'nimsb_page_content_width', array(
		'type'              => 'string',
		'single'            => true,
		'default'           => '',
		'revisions_enabled' => true,
		'show_in_rest'      => array('schema' => array('enum' => array('', 'container', 'full', 'narrow'))),
		'sanitize_callback' => static function ($value): string {
			return nimsb_sanitize_page_layout_enum($value, array('container', 'full', 'narrow'));
		},
		'auth_callback'     => 'nimsb_can_edit_page_layout_meta',
	));

	register_post_meta('page', 'nimsb_page_header_offset', array(
		'type'              => 'string',
		'single'            => true,
		'default'           => '',
		'revisions_enabled' => true,
		'show_in_rest'      => array('schema' => array('enum' => array('', 'on', 'off'))),
		'sanitize_callback' => static function ($value): string {
			return nimsb_sanitize_page_layout_enum($value, array('on', 'off'));
		},
		'auth_callback'     => 'nimsb_can_edit_page_layout_meta',
	));

	$padding_sides = array('top', 'right', 'bottom', 'left');
	foreach ($padding_sides as $side) {
		register_post_meta('page', 'nimsb_page_content_padding_' . $side, array(
			'type'              => 'string',
			'single'            => true,
			'default'           => '',
			'revisions_enabled' => true,
			'show_in_rest'      => true,
			'sanitize_callback' => static function ($value): string {
				return nimsb_sanitize_page_layout_css_length($value, false, false);
			},
			'auth_callback'     => 'nimsb_can_edit_page_layout_meta',
		));

		register_post_meta('page', 'nimsb_page_content_margin_' . $side, array(
			'type'              => 'string',
			'single'            => true,
			'default'           => '',
			'revisions_enabled' => true,
			'show_in_rest'      => true,
			'sanitize_callback' => static function ($value): string {
				return nimsb_sanitize_page_layout_css_length($value, true, true);
			},
			'auth_callback'     => 'nimsb_can_edit_page_layout_meta',
		));
	}
}
add_action('init', 'nimsb_register_page_layout_meta');

/**
 * Resolve legacy template fallback defaults for pages that were previously
 * assigned to removed page templates (e.g. page-full-width, page-narrow).
 *
 * @param int $post_id Page post ID.
 * @return array{show_banner: bool, content_width: string}
 */
function nimsb_get_legacy_page_layout_defaults(int $post_id): array
{
	$template = (string) get_post_meta($post_id, '_wp_page_template', true);
	$slug = preg_replace('/^nimsb\/\//', '', $template);

	$bannerless_templates = array('page-full-width', 'page-wide', 'page-narrow', 'page-blank');
	$full_templates = array('page-full-width', 'page-blank');

	$show_banner = !in_array($slug, $bannerless_templates, true);
	if (in_array($slug, $full_templates, true)) {
		$content_width = 'full';
	} elseif ($slug === 'page-narrow') {
		$content_width = 'narrow';
	} else {
		$content_width = 'container';
	}

	return array(
		'show_banner'   => $show_banner,
		'content_width' => $content_width,
	);
}

/**
 * Get effective sanitized page layout settings for a given page ID.
 *
 * @param int $post_id Page post ID.
 * @return array<string, mixed>
 */
function nimsb_get_page_layout_settings(int $post_id): array
{
	$legacy = nimsb_get_legacy_page_layout_defaults($post_id);

	$saved_banner = nimsb_sanitize_page_layout_enum(
		get_post_meta($post_id, 'nimsb_page_show_banner', true),
		array('show', 'hide')
	);
	if ($saved_banner === 'show') {
		$show_banner = true;
	} elseif ($saved_banner === 'hide') {
		$show_banner = false;
	} else {
		$show_banner = $legacy['show_banner'];
	}

	$saved_width = nimsb_sanitize_page_layout_enum(
		get_post_meta($post_id, 'nimsb_page_content_width', true),
		array('container', 'full', 'narrow')
	);
	$content_width = $saved_width !== '' ? $saved_width : $legacy['content_width'];

	$header_offset = nimsb_sanitize_page_layout_enum(
		get_post_meta($post_id, 'nimsb_page_header_offset', true),
		array('on', 'off')
	);
	if ($header_offset === 'on') {
		$apply_header_offset = !$show_banner;
	} elseif ($header_offset === 'off') {
		$apply_header_offset = false;
	} else {
		$apply_header_offset = !$show_banner && $content_width !== 'full';
	}

	$banner_height = nimsb_sanitize_page_layout_css_length(
		get_post_meta($post_id, 'nimsb_page_banner_height', true),
		false,
		false
	);

	$padding = array();
	$margin = array();
	foreach (array('top', 'right', 'bottom', 'left') as $side) {
		$padding[$side] = nimsb_sanitize_page_layout_css_length(
			get_post_meta($post_id, 'nimsb_page_content_padding_' . $side, true),
			false,
			false
		);
		$margin[$side] = nimsb_sanitize_page_layout_css_length(
			get_post_meta($post_id, 'nimsb_page_content_margin_' . $side, true),
			true,
			true
		);
	}

	return array(
		'show_banner'         => $show_banner,
		'banner_height'       => $banner_height,
		'content_width'       => $content_width,
		'header_offset'       => $header_offset,
		'apply_header_offset' => $apply_header_offset,
		'padding'             => $padding,
		'margin'              => $margin,
	);
}

function nimsb_block_has_class(array $block, string $class_name): bool
{
	$raw = isset($block['attrs']['className']) && is_string($block['attrs']['className'])
		? $block['attrs']['className']
		: '';
	if ($raw === '') {
		return false;
	}
	$classes = preg_split('/\s+/', trim($raw));
	return is_array($classes) && in_array($class_name, $classes, true);
}

function nimsb_append_inline_styles(string $existing, array $declarations): string
{
	$parts = array();
	$trimmed = rtrim(trim($existing), ';');
	if ($trimmed !== '') {
		$parts[] = $trimmed;
	}
	foreach ($declarations as $declaration) {
		$parts[] = $declaration;
	}
	return implode(';', $parts);
}

/**
 * Filter core/cover to hide the page title banner or apply custom banner height.
 *
 * @param string $block_content Rendered block HTML.
 * @param array  $block         Parsed block array.
 * @return string
 */
function nimsb_filter_page_banner_block(string $block_content, array $block): string
{
	if (is_admin() || !is_page() || !nimsb_block_has_class($block, 'nimsb-page-banner')) {
		return $block_content;
	}

	$post_id = get_queried_object_id();
	if (!$post_id) {
		return $block_content;
	}

	$settings = nimsb_get_page_layout_settings($post_id);
	if (!$settings['show_banner']) {
		return '';
	}

	if ($settings['banner_height'] !== '') {
		$tags = new WP_HTML_Tag_Processor($block_content);
		if ($tags->next_tag()) {
			$existing_style = (string) ($tags->get_attribute('style') ?: '');
			$tags->set_attribute(
				'style',
				nimsb_append_inline_styles($existing_style, array('min-height:' . $settings['banner_height']))
			);
			return $tags->get_updated_html();
		}
	}

	return $block_content;
}
add_filter('render_block_core/cover', 'nimsb_filter_page_banner_block', 10, 2);

/**
 * Filter core/group to apply page layout modifiers, content width classes,
 * and per-page padding/margin on the unified Page template.
 *
 * @param string $block_content Rendered block HTML.
 * @param array  $block         Parsed block array.
 * @return string
 */
function nimsb_filter_page_layout_group(string $block_content, array $block): string
{
	if (is_admin() || !is_page()) {
		return $block_content;
	}

	$is_main = nimsb_block_has_class($block, 'nimsb-template-default');
	$is_content = nimsb_block_has_class($block, 'nimsb-template-default__content');
	if (!$is_main && !$is_content) {
		return $block_content;
	}

	$post_id = get_queried_object_id();
	if (!$post_id) {
		return $block_content;
	}

	$settings = nimsb_get_page_layout_settings($post_id);
	$tags = new WP_HTML_Tag_Processor($block_content);
	if (!$tags->next_tag()) {
		return $block_content;
	}

	if ($is_main) {
		if (!$settings['show_banner']) {
			$tags->add_class('nimsb-page--banner-hidden');
		}
		if ($settings['apply_header_offset']) {
			$tags->add_class('nimsb-page--header-offset');
		}
		$tags->add_class('nimsb-page--content-' . $settings['content_width']);
		return $tags->get_updated_html();
	}

	if ($settings['content_width'] === 'full') {
		$tags->remove_class('container');
		$tags->remove_class('container-narrow');
		$tags->add_class('nimsb-template-default__content--full');
	} elseif ($settings['content_width'] === 'narrow') {
		$tags->remove_class('container');
		$tags->add_class('container-narrow');
		$tags->add_class('nimsb-template-default__content--narrow');
	} else {
		$tags->remove_class('container-narrow');
		$tags->add_class('container');
	}

	$declarations = array();
	foreach (array('top', 'right', 'bottom', 'left') as $side) {
		if ($settings['padding'][$side] !== '') {
			$declarations[] = 'padding-' . $side . ':' . $settings['padding'][$side];
		}
		if ($settings['margin'][$side] !== '') {
			$declarations[] = 'margin-' . $side . ':' . $settings['margin'][$side];
		}
	}

	if ($declarations) {
		$existing_style = (string) ($tags->get_attribute('style') ?: '');
		$tags->set_attribute('style', nimsb_append_inline_styles($existing_style, $declarations));
	}

	return $tags->get_updated_html();
}
add_filter('render_block_core/group', 'nimsb_filter_page_layout_group', 10, 2);

/**
 * Adjust core/post-content layout inside the Page template wrapper so Full width
 * and Narrow modes match native WordPress layout constraints without CSS hacks.
 *
 * @param array         $parsed_block The block being rendered.
 * @param array         $source_block Original un-filtered block.
 * @param WP_Block|null $parent_block Parent block instance, if any.
 * @return array
 */
function nimsb_filter_page_post_content_layout(array $parsed_block, array $source_block, ?WP_Block $parent_block = null): array
{
	if (is_admin() || !is_page() || ($parsed_block['blockName'] ?? '') !== 'core/post-content') {
		return $parsed_block;
	}

	if (
		!($parent_block instanceof WP_Block) ||
		!nimsb_block_has_class($parent_block->parsed_block, 'nimsb-template-default__content')
	) {
		return $parsed_block;
	}

	$post_id = get_queried_object_id();
	if (!$post_id) {
		return $parsed_block;
	}

	$settings = nimsb_get_page_layout_settings($post_id);
	if ($settings['content_width'] === 'full') {
		$parsed_block['attrs']['layout'] = array('type' => 'default');
	} elseif ($settings['content_width'] === 'narrow') {
		$parsed_block['attrs']['layout'] = array(
			'type'        => 'constrained',
			'contentSize' => '760px',
			'wideSize'    => '760px',
		);
	}

	return $parsed_block;
}
add_filter('render_block_data', 'nimsb_filter_page_post_content_layout', 10, 3);

function nimsb_enqueue_page_layout_editor(): void
{
	$screen = get_current_screen();
	if (!$screen || $screen->base !== 'post' || $screen->post_type !== 'page') {
		return;
	}

	wp_enqueue_script(
		'nimsb-page-layout-settings',
		get_theme_file_uri('assets/js/page-layout-settings.js'),
		array('wp-components', 'wp-data', 'wp-editor', 'wp-element', 'wp-i18n', 'wp-plugins'),
		filemtime(get_theme_file_path('assets/js/page-layout-settings.js')),
		true
	);
	wp_set_script_translations('nimsb-page-layout-settings', 'nimsb');

	$post_id = absint($_GET['post'] ?? 0);
	if (!$post_id) {
		$post_id = (int) get_the_ID();
	}

	$legacy_defaults = $post_id ? nimsb_get_legacy_page_layout_defaults($post_id) : array(
		'show_banner'   => true,
		'content_width' => 'container',
	);
	wp_add_inline_script(
		'nimsb-page-layout-settings',
		'window.nimsbPageLayoutContext = ' . wp_json_encode(array(
			'legacyShowBanner'   => $legacy_defaults['show_banner'],
			'legacyContentWidth' => $legacy_defaults['content_width'],
		)) . ';',
		'before'
	);
}
add_action('enqueue_block_editor_assets', 'nimsb_enqueue_page_layout_editor');
