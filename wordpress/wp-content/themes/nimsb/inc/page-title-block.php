<?php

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

	$accent_color = sanitize_hex_color($attributes['andColor'] ?? '') ?: '#00D1D4';
	$title_html = esc_html($title);

	if (preg_match('/^(.+?)\s+(and)\s+(.+)$/i', $title, $matches)) {
		$title_html = sprintf(
			'%1$s<br><span class="nimsb-page-title__and" style="color:%2$s">%3$s</span> %4$s',
			esc_html($matches[1]),
			esc_attr($accent_color),
			esc_html($matches[2]),
			esc_html($matches[3])
		);
	}

	return sprintf(
		'<h1 %1$s>%2$s</h1>',
		get_block_wrapper_attributes(array('class' => 'nimsb-page-title')),
		$title_html
	);
}

function nimsb_register_page_title_block(): void
{
	wp_register_script(
		'nimsb-page-title-block',
		get_theme_file_uri('assets/js/page-title-block.js'),
		array('wp-blocks', 'wp-block-editor', 'wp-components', 'wp-element', 'wp-data', 'wp-i18n'),
		wp_get_theme()->get('Version'),
		true
	);
	wp_set_script_translations('nimsb-page-title-block', 'nimsb');

	register_block_type('nimsb/page-title', array(
		'api_version'     => 3,
		'editor_script'   => 'nimsb-page-title-block',
		'attributes'      => array(
			'andColor' => array(
				'type'    => 'string',
				'default' => '#00D1D4',
			),
		),
		'uses_context'    => array('postId', 'postType'),
		'render_callback' => 'nimsb_render_page_title_block',
		'supports'        => array(
			'html'        => false,
			'color'       => array('text' => true),
			'typography'  => array(
				'fontSize'                      => true,
				'lineHeight'                    => true,
				'textAlign'                     => true,
				'__experimentalFontFamily'      => true,
				'__experimentalFontStyle'       => true,
				'__experimentalFontWeight'      => true,
				'__experimentalLetterSpacing'   => true,
				'__experimentalTextDecoration'  => true,
				'__experimentalTextTransform'   => true,
				'__experimentalDefaultControls' => array('fontSize' => true),
			),
		),
	));
}
add_action('init', 'nimsb_register_page_title_block');
