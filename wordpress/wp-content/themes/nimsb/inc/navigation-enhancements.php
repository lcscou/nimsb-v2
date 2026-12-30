<?php
/**
 * Navigation menu enhancements for linkless submenu triggers,
 * mega menu column titles, and per-item style controls.
 *
 * @package nimsb
 */

if (!defined('ABSPATH')) {
	exit;
}

/**
 * Custom attributes added to core/navigation-submenu and core/navigation-link.
 *
 * @return array<string, array<string, mixed>>
 */
function nimsb_get_navigation_item_attributes(): array
{
	return array(
		'nimsbNoLink' => array(
			'type'    => 'boolean',
			'default' => false,
		),
		'nimsbItemRole' => array(
			'type'    => 'string',
			'default' => '',
		),
		'nimsbTextColor' => array(
			'type'    => 'string',
			'default' => '',
		),
		'nimsbHoverColor' => array(
			'type'    => 'string',
			'default' => '',
		),
		'nimsbFontFamily' => array(
			'type'    => 'string',
			'default' => '',
		),
		'nimsbFontSize' => array(
			'type'    => 'string',
			'default' => '',
		),
		'nimsbFontWeight' => array(
			'type'    => 'string',
			'default' => '',
		),
		'nimsbLetterSpacing' => array(
			'type'    => 'string',
			'default' => '',
		),
		'nimsbTextTransform' => array(
			'type'    => 'string',
			'default' => '',
		),
		'nimsbSpacingBottom' => array(
			'type'    => 'string',
			'default' => '',
		),
	);
}

/**
 * Extend core/navigation-submenu and core/navigation-link block type args
 * with NIMSB attributes and submenu nesting context.
 *
 * @param array  $args       Block type registration arguments.
 * @param string $block_name Registered block name.
 * @return array
 */
function nimsb_register_navigation_item_block_args(array $args, string $block_name): array
{
	if (!in_array($block_name, array('core/navigation-submenu', 'core/navigation-link'), true)) {
		return $args;
	}

	if (!isset($args['attributes']) || !is_array($args['attributes'])) {
		$args['attributes'] = array();
	}

	$args['attributes'] = array_merge($args['attributes'], nimsb_get_navigation_item_attributes());

	if (!isset($args['uses_context']) || !is_array($args['uses_context'])) {
		$args['uses_context'] = array();
	}

	if (!in_array('core/isInsideSubmenu', $args['uses_context'], true)) {
		$args['uses_context'][] = 'core/isInsideSubmenu';
	}

	return $args;
}
add_filter('register_block_type_args', 'nimsb_register_navigation_item_block_args', 10, 2);

/**
 * Register server-side variations on core/navigation-submenu for linkless
 * submenus and mega menu column titles.
 *
 * @param array         $variations Existing block variations.
 * @param WP_Block_Type $block_type Block type object.
 * @return array
 */
function nimsb_register_navigation_submenu_variations(array $variations, WP_Block_Type $block_type): array
{
	if ('core/navigation-submenu' !== $block_type->name) {
		return $variations;
	}

	$custom_variations = array(
		array(
			'name'        => 'nimsb-submenu-no-link',
			'title'       => __('Submenu (No link)', 'nimsb'),
			'description' => __('Add a submenu container without a page or URL link.', 'nimsb'),
			'attributes'  => array(
				'label'       => __('Submenu', 'nimsb'),
				'url'         => '#',
				'kind'        => 'custom',
				'nimsbNoLink' => true,
			),
			'scope'       => array('inserter', 'transform'),
		),
		array(
			'name'        => 'nimsb-column-title',
			'title'       => __('Mega Menu Column Title', 'nimsb'),
			'description' => __('Add a non-link column heading to organize mega menu items.', 'nimsb'),
			'attributes'  => array(
				'label'         => __('Column Title', 'nimsb'),
				'url'           => '#',
				'kind'          => 'custom',
				'nimsbNoLink'   => true,
				'nimsbItemRole' => 'column-title',
			),
			'scope'       => array('inserter', 'transform'),
		),
	);

	return array_merge($custom_variations, $variations);
}
add_filter('get_block_type_variations', 'nimsb_register_navigation_submenu_variations', 10, 2);

/**
 * Sanitize a CSS color value (hex, rgb/rgba, hsl/hsla, or WP color preset var).
 *
 * @param mixed $value Raw color value.
 * @return string
 */
function nimsb_sanitize_nav_css_color($value): string
{
	if (!is_string($value)) {
		return '';
	}

	$value = trim($value);
	if ('' === $value) {
		return '';
	}

	if (preg_match('/^#(?:[0-9a-fA-F]{3}|[0-9a-fA-F]{4}|[0-9a-fA-F]{6}|[0-9a-fA-F]{8})$/', $value)) {
		return $value;
	}

	if (preg_match('/^(?:rgb|rgba|hsl|hsla)\(\s*[0-9.%\s,\/-]+\s*\)$/', $value)) {
		return $value;
	}

	if (preg_match('/^var\(--wp--preset--color--[a-z0-9-]+\)$/', $value)) {
		return $value;
	}

	return '';
}

/**
 * Sanitize a CSS length / spacing value (e.g., 13px, 0.875rem, 0.2em, 0).
 *
 * @param mixed $value          Raw CSS length.
 * @param bool  $allow_negative Whether negative values are permitted.
 * @return string
 */
function nimsb_sanitize_nav_css_length($value, bool $allow_negative = false): string
{
	if (!is_string($value) && !is_numeric($value)) {
		return '';
	}

	$value = trim((string) $value);
	if ('' === $value) {
		return '';
	}

	$sign = $allow_negative ? '-?' : '';
	if (preg_match('/^' . $sign . '(?:0|[0-9]*\.?[0-9]+(?:px|rem|em|%|vw|vh|ch))$/i', $value)) {
		return strtolower($value);
	}

	return '';
}

/**
 * Build scoped CSS custom properties string for a navigation item.
 *
 * @param array $attributes Block attributes.
 * @return string
 */
function nimsb_build_navigation_item_custom_styles(array $attributes): string
{
	$declarations = array();

	$text_color = nimsb_sanitize_nav_css_color($attributes['nimsbTextColor'] ?? '');
	if ('' !== $text_color) {
		$declarations[] = '--nimsb-nav-item-color: ' . $text_color;
	}

	$hover_color = nimsb_sanitize_nav_css_color($attributes['nimsbHoverColor'] ?? '');
	if ('' !== $hover_color) {
		$declarations[] = '--nimsb-nav-item-hover-color: ' . $hover_color;
	}

	$font_family_map = array(
		'body'    => 'var(--wp--preset--font-family--body)',
		'display' => 'var(--wp--preset--font-family--display)',
	);
	$font_family_key = isset($attributes['nimsbFontFamily']) && is_string($attributes['nimsbFontFamily'])
		? trim($attributes['nimsbFontFamily'])
		: '';
	if (isset($font_family_map[$font_family_key])) {
		$declarations[] = '--nimsb-nav-item-font-family: ' . $font_family_map[$font_family_key];
	}

	$font_size = nimsb_sanitize_nav_css_length($attributes['nimsbFontSize'] ?? '');
	if ('' !== $font_size) {
		$declarations[] = '--nimsb-nav-item-font-size: ' . $font_size;
	}

	$font_weight = isset($attributes['nimsbFontWeight']) ? trim((string) $attributes['nimsbFontWeight']) : '';
	if (in_array($font_weight, array('100', '200', '300', '400', '500', '600', '700', '800', '900'), true)) {
		$declarations[] = '--nimsb-nav-item-font-weight: ' . $font_weight;
	}

	$letter_spacing = nimsb_sanitize_nav_css_length($attributes['nimsbLetterSpacing'] ?? '', true);
	if ('' !== $letter_spacing) {
		$declarations[] = '--nimsb-nav-item-letter-spacing: ' . $letter_spacing;
	}

	$text_transform = isset($attributes['nimsbTextTransform']) && is_string($attributes['nimsbTextTransform'])
		? strtolower(trim($attributes['nimsbTextTransform']))
		: '';
	if (in_array($text_transform, array('uppercase', 'lowercase', 'capitalize', 'none'), true)) {
		$declarations[] = '--nimsb-nav-item-text-transform: ' . $text_transform;
	}

	$spacing_bottom = nimsb_sanitize_nav_css_length($attributes['nimsbSpacingBottom'] ?? '');
	if ('' !== $spacing_bottom) {
		$declarations[] = '--nimsb-nav-item-spacing-bottom: ' . $spacing_bottom;
	}

	if (empty($declarations)) {
		return '';
	}

	return implode('; ', $declarations) . ';';
}

/**
 * Determine whether a navigation item should render without a hyperlink.
 *
 * @param array  $attributes Block attributes.
 * @param string $block_name Block name.
 * @return bool
 */
function nimsb_navigation_item_is_no_link(array $attributes, string $block_name): bool
{
	if (!empty($attributes['nimsbNoLink'])) {
		return true;
	}

	if ('core/navigation-submenu' === $block_name) {
		$url = isset($attributes['url']) && is_string($attributes['url']) ? trim($attributes['url']) : '';
		if ('' === $url) {
			return true;
		}
	}

	return false;
}

/**
 * Enhance outer <li> classes/styles and rewrite non-link markup for
 * core/navigation-submenu and core/navigation-link blocks.
 *
 * @param string   $block_content Rendered block HTML.
 * @param array    $parsed_block  Parsed block array.
 * @param WP_Block $block         Block instance.
 * @return string
 */
function nimsb_filter_navigation_item_render(string $block_content, array $parsed_block, WP_Block $block): string
{
	if ('' === trim($block_content)) {
		return $block_content;
	}

	$block_name = $block->name;
	$attributes = is_array($block->attributes) ? $block->attributes : array();

	$is_no_link  = nimsb_navigation_item_is_no_link($attributes, $block_name);
	$item_role   = isset($attributes['nimsbItemRole']) && is_string($attributes['nimsbItemRole'])
		? trim($attributes['nimsbItemRole'])
		: '';
	$is_col_role = 'column-title' === $item_role;
	$custom_css  = nimsb_build_navigation_item_custom_styles($attributes);

	if (!$is_no_link && !$is_col_role && '' === $custom_css) {
		return $block_content;
	}

	$is_inside_submenu = !empty($block->context['core/isInsideSubmenu']);
	$has_submenu       = false;
	$is_open_on_click  = false;

	// Apply wrapper classes and CSS variables ONLY to the outermost <li>.
	$tags = new WP_HTML_Tag_Processor($block_content);
	if ($tags->next_tag('LI')) {
		$li_class = (string) $tags->get_attribute('class');
		$has_submenu      = false !== strpos(' ' . $li_class . ' ', ' has-child ');
		$is_open_on_click = false !== strpos(' ' . $li_class . ' ', ' open-on-click ');

		if ($is_no_link) {
			$tags->add_class('nimsb-nav-item--no-link');
		}
		if ($is_col_role) {
			$tags->add_class('is-nimsb-column-title');
		}
		if ('' !== $custom_css) {
			$tags->add_class('has-nimsb-nav-custom-style');
			$existing_style = trim((string) $tags->get_attribute('style'));
			if ('' !== $existing_style && ';' !== substr($existing_style, -1)) {
				$existing_style .= ';';
			}
			$tags->set_attribute('style', trim($existing_style . ' ' . $custom_css));
		}

		$block_content = $tags->get_updated_html();
	}

	if (!$is_no_link) {
		return $block_content;
	}

	// Only rewrite the direct item content immediately after the opening <li> tag.
	if ('core/navigation-submenu' === $block_name && !$is_inside_submenu && $has_submenu && !$is_col_role) {
		// Top-level linkless submenu (e.g., "ABOUT US >"):
		// In hover mode, merge the anchor + submenu toggle icon into a single accessible <button>
		// so hover, click, Enter/Space, and WP Interactivity API directives all work seamlessly.
		if (!$is_open_on_click) {
			$merged_pattern = '/^(\s*<li\b[^>]*>)\s*<a\b[^>]*class="[^"]*\bwp-block-navigation-item__content\b[^"]*"[^>]*>(.*?)<\/a>\s*<button\b([^>]*class="[^"]*\bwp-block-navigation-submenu__toggle\b[^"]*"[^>]*)>(.*?)<\/button>/is';
			$merged_count   = 0;
			$updated        = preg_replace_callback(
				$merged_pattern,
				static function (array $matches): string {
					$li_open      = $matches[1];
					$label_inner  = $matches[2];
					$icon_inner   = $matches[4];
					$icon_markup  = '' !== trim($icon_inner)
						? '<span class="wp-block-navigation__submenu-icon" aria-hidden="true">' . $icon_inner . '</span>'
						: '';

					return $li_open
						. '<button type="button" class="wp-block-navigation-item__content wp-block-navigation-submenu__toggle nimsb-nav-item__trigger" aria-expanded="false">'
						. $label_inner
						. $icon_markup
						. '</button>';
				},
				$block_content,
				1,
				$merged_count
			);

			if ($merged_count > 0 && is_string($updated)) {
				return $updated;
			}

			// Fallback when showSubmenuIcon is disabled (no separate toggle button was rendered).
			$anchor_only_pattern = '/^(\s*<li\b[^>]*>)\s*<a\b[^>]*class="[^"]*\bwp-block-navigation-item__content\b[^"]*"[^>]*>(.*?)<\/a>/is';
			$anchor_count        = 0;
			$updated             = preg_replace(
				$anchor_only_pattern,
				'$1<button type="button" class="wp-block-navigation-item__content wp-block-navigation-submenu__toggle nimsb-nav-item__trigger" aria-expanded="false">$2</button>',
				$block_content,
				1,
				$anchor_count
			);

			if ($anchor_count > 0 && is_string($updated)) {
				return $updated;
			}
		}

		return $block_content;
	}

	// Nested linkless submenu (mega menu column title), explicit column-title role,
	// submenu without children, or linkless core/navigation-link:
	// Replace the direct <a class="wp-block-navigation-item__content"> with a non-link <span>.
	if (!$is_open_on_click) {
		$span_pattern = '/^(\s*<li\b[^>]*>)\s*<a\b[^>]*class="[^"]*\bwp-block-navigation-item__content\b[^"]*"[^>]*>(.*?)<\/a>/is';
		$span_count   = 0;
		$updated      = preg_replace(
			$span_pattern,
			'$1<span class="wp-block-navigation-item__content nimsb-nav-item__label-only">$2</span>',
			$block_content,
			1,
			$span_count
		);

		if ($span_count > 0 && is_string($updated)) {
			$block_content = $updated;
		}

		// For nested linkless submenus that still carry the core toggle button
		// (kept in DOM so block_core_navigation_add_directives_to_submenu stays aligned),
		// hide it from assistive technology and keyboard focus; CSS hides it visually.
		if ('core/navigation-submenu' === $block_name && $has_submenu && ($is_inside_submenu || $is_col_role)) {
			$toggle_pattern = '/^(\s*<li\b[^>]*>\s*<span\b[^>]*class="[^"]*\bnimsb-nav-item__label-only\b[^"]*"[^>]*>.*?<\/span>\s*<button\b)([^>]*class="[^"]*\bwp-block-navigation-submenu__toggle\b[^"]*"[^>]*>)/is';
			$toggle_updated = preg_replace_callback(
				$toggle_pattern,
				static function (array $matches): string {
					$prefix = $matches[1];
					$attrs  = $matches[2];
					if (false === stripos($attrs, 'tabindex=')) {
						$attrs = ' tabindex="-1"' . $attrs;
					}
					if (false === stripos($attrs, 'aria-hidden=')) {
						$attrs = ' aria-hidden="true"' . $attrs;
					}
					return $prefix . $attrs;
				},
				$block_content,
				1
			);

			if (is_string($toggle_updated)) {
				$block_content = $toggle_updated;
			}
		}
	}

	return $block_content;
}
add_filter('render_block_core/navigation-submenu', 'nimsb_filter_navigation_item_render', 10, 3);
add_filter('render_block_core/navigation-link', 'nimsb_filter_navigation_item_render', 10, 3);

/**
 * Enqueue block editor script for navigation item variations, linkless toggle,
 * and mega menu column title styling controls.
 *
 * @return void
 */
function nimsb_enqueue_navigation_editor(): void
{
	wp_enqueue_script(
		'nimsb-navigation-editor',
		get_theme_file_uri('assets/js/navigation-editor.js'),
		array(
			'wp-block-editor',
			'wp-blocks',
			'wp-components',
			'wp-compose',
			'wp-data',
			'wp-element',
			'wp-hooks',
			'wp-i18n',
		),
		wp_get_theme()->get('Version'),
		true
	);
	wp_set_script_translations('nimsb-navigation-editor', 'nimsb');
}
add_action('enqueue_block_editor_assets', 'nimsb_enqueue_navigation_editor');
