<?php

/**
 * Registers the `nimsb/accordion-controls` block ("Open all tabs" / "Close all tabs")
 * for expanding or collapsing WordPress core Accordion blocks within the active tab
 * panel, containing section, or an explicit target ID.
 */
function nimsb_accordion_controls_register_block(): void
{
	$theme_version = wp_get_theme()->get('Version');

	wp_register_script(
		'nimsb-accordion-controls-view',
		get_theme_file_uri('assets/js/accordion-controls.js'),
		array(),
		$theme_version,
		true
	);

	wp_register_script(
		'nimsb-accordion-controls-editor',
		get_theme_file_uri('assets/js/accordion-controls-block.js'),
		array(
			'wp-blocks',
			'wp-block-editor',
			'wp-components',
			'wp-element',
			'wp-i18n',
		),
		$theme_version,
		true
	);
	wp_set_script_translations('nimsb-accordion-controls-editor', 'nimsb');

	register_block_type('nimsb/accordion-controls', array(
		'api_version'     => 3,
		'category'        => 'nimsb-layout',
		'editor_script'   => 'nimsb-accordion-controls-editor',
		'attributes'      => array(
			'openLabel' => array(
				'type'    => 'string',
				'default' => 'Open all tabs',
			),
			'closeLabel' => array(
				'type'    => 'string',
				'default' => 'Close all tabs',
			),
			'alignment' => array(
				'type'    => 'string',
				'enum'    => array('left', 'center', 'right'),
				'default' => 'right',
			),
			'showOpenButton' => array(
				'type'    => 'boolean',
				'default' => true,
			),
			'showCloseButton' => array(
				'type'    => 'boolean',
				'default' => true,
			),
			'targetAccordionId' => array(
				'type'    => 'string',
				'default' => '',
			),
		),
		'supports'        => array(
			'anchor'          => true,
			'customClassName' => true,
			'html'            => false,
			'spacing'         => array(
				'margin' => array('top', 'bottom'),
			),
		),
		'render_callback' => 'nimsb_render_accordion_controls_block',
	));
}
add_action('init', 'nimsb_accordion_controls_register_block');

/**
 * Sanitizes an optional HTML ID entered by the editor.
 */
function nimsb_accordion_controls_sanitize_target_id(string $raw_target): string
{
	$trimmed = ltrim(trim($raw_target), '#');
	if ($trimmed === '') {
		return '';
	}
	return (string) preg_replace('/[^a-zA-Z0-9_-]/', '', $trimmed);
}

/**
 * Renders the `nimsb/accordion-controls` block on the frontend.
 *
 * @param array<string, mixed> $attributes
 */
function nimsb_render_accordion_controls_block(array $attributes): string
{
	$show_open  = array_key_exists('showOpenButton', $attributes) ? (bool) $attributes['showOpenButton'] : true;
	$show_close = array_key_exists('showCloseButton', $attributes) ? (bool) $attributes['showCloseButton'] : true;

	if (!$show_open && !$show_close) {
		return '';
	}

	$open_label = trim(wp_strip_all_tags((string) ($attributes['openLabel'] ?? '')));
	if ($open_label === '') {
		$open_label = __('Open all tabs', 'nimsb');
	}

	$close_label = trim(wp_strip_all_tags((string) ($attributes['closeLabel'] ?? '')));
	if ($close_label === '') {
		$close_label = __('Close all tabs', 'nimsb');
	}

	$alignment = in_array($attributes['alignment'] ?? 'right', array('left', 'center', 'right'), true)
		? $attributes['alignment']
		: 'right';

	$target_id = nimsb_accordion_controls_sanitize_target_id((string) ($attributes['targetAccordionId'] ?? ''));

	$extra_attrs = array(
		'class'                       => 'nimsb-accordion-controls is-align-' . $alignment,
		'data-nimsb-accordion-controls' => '1',
	);

	if ($target_id !== '') {
		$extra_attrs['data-nimsb-accordion-target'] = $target_id;
	}

	if (!is_admin()) {
		wp_enqueue_script('nimsb-accordion-controls-view');
	}

	$buttons_html = '';

	if ($show_open) {
		$buttons_html .= sprintf(
			'<button type="button" class="nimsb-accordion-controls__btn nimsb-accordion-controls__btn--open" data-nimsb-accordion-action="open">%s</button>',
			esc_html($open_label)
		);
	}

	if ($show_close) {
		$buttons_html .= sprintf(
			'<button type="button" class="nimsb-accordion-controls__btn nimsb-accordion-controls__btn--close" data-nimsb-accordion-action="close">%s</button>',
			esc_html($close_label)
		);
	}

	$wrapper_attributes = get_block_wrapper_attributes($extra_attrs);

	return sprintf('<div %1$s>%2$s</div>', $wrapper_attributes, $buttons_html);
}
