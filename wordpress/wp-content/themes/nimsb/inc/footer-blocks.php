<?php

function nimsb_footer_options(): array
{
	if (!function_exists('get_field')) {
		return array();
	}

	$footer = get_field('footer', 'option');
	return is_array($footer) ? $footer : array();
}

function nimsb_enqueue_footer_block_assets(): void
{
	wp_enqueue_style('dashicons');
}
add_action('enqueue_block_assets', 'nimsb_enqueue_footer_block_assets');

function nimsb_render_footer_logos(): string
{
	$footer = nimsb_footer_options();
	$logos = $footer['logos'] ?? array();
	if (!is_array($logos)) {
		return '';
	}

	$items = '';
	foreach ($logos as $row) {
		if (!is_array($row) || !is_array($row['logo'] ?? null)) {
			continue;
		}

		$name = is_string($row['name'] ?? null) ? trim($row['name']) : '';
		$website = is_string($row['website'] ?? null) ? esc_url($row['website']) : '';
		$image_id = (int) ($row['logo']['ID'] ?? 0);
		$attributes = array('class' => 'nimsb-footer__logo');
		if ($name !== '') {
			$attributes['alt'] = $name;
		}
		if ($image_id && get_post_mime_type($image_id) === 'image/svg+xml') {
			$attributes['width'] = 0;
			$attributes['height'] = 0;
		}
		$image = $image_id ? wp_get_attachment_image($image_id, 'full', false, $attributes) : '';
		if (!$image) {
			continue;
		}

		if ($website !== '') {
			$image = sprintf(
				'<a href="%s"%s>%s</a>',
				$website,
				$name !== '' ? ' title="' . esc_attr($name) . '"' : '',
				$image
			);
		} elseif ($name !== '') {
			$image = '<span title="' . esc_attr($name) . '">' . $image . '</span>';
		}
		$items .= '<li>' . $image . '</li>';
	}

	return $items === '' ? '' : '<ul ' . get_block_wrapper_attributes(array('class' => 'nimsb-footer__logos')) . '>' . $items . '</ul>';
}

function nimsb_render_footer_social(): string
{
	$footer = nimsb_footer_options();
	$social_medias = $footer['social_medias'] ?? array();
	if (!is_array($social_medias)) {
		return '';
	}

	$labels = array(
		'linkedin'  => 'LinkedIn',
		'instagram' => 'Instagram',
		'youtube'   => 'YouTube',
		'facebook'  => 'Facebook',
	);
	$items = '';
	foreach ($social_medias as $row) {
		if (!is_array($row)) {
			continue;
		}

		$network = is_string($row['social_media'] ?? null) ? $row['social_media'] : '';
		$url = is_string($row['url'] ?? null) ? esc_url($row['url']) : '';
		$icon = is_string($row['icon'] ?? null) ? $row['icon'] : '';
		if ($url === '' || !isset($labels[$network])) {
			continue;
		}

		if (preg_match('/^dashicons-[a-z0-9-]+$/', $icon)) {
			$icon_markup = '<span class="dashicons ' . esc_attr($icon) . '" aria-hidden="true"></span>';
		} elseif (esc_url($icon) !== '') {
			$icon_markup = '<img src="' . esc_url($icon) . '" alt="" />';
		} else {
			$icon_markup = '<span aria-hidden="true">' . esc_html($labels[$network]) . '</span>';
		}

		$items .= sprintf(
			'<li><a href="%s" aria-label="%s" title="%s">%s</a></li>',
			$url,
			esc_attr($labels[$network]),
			esc_attr($labels[$network]),
			$icon_markup
		);
	}

	return $items === '' ? '' : '<ul ' . get_block_wrapper_attributes(array('class' => 'nimsb-footer__social')) . '>' . $items . '</ul>';
}

function nimsb_render_footer_copyright(array $attributes): string
{
	$html = sprintf(
		'<p %s>%s <a href="%s">%s</a></p>',
		get_block_wrapper_attributes(array('class' => 'nimsb-footer__copyright')),
		esc_html(sprintf(
			/* translators: %s: current year. */
			__('© NOVA IMSB %s - All rights reserved · Developed by', 'nimsb'),
			wp_date('Y')
		)),
		esc_url('https://yomoc.com'),
		esc_html__('YOMOC', 'nimsb')
	);

	// The theme's "text" palette slug collides with WordPress's generic color class.
	if (($attributes['textColor'] ?? '') !== 'text') {
		$tag = new WP_HTML_Tag_Processor($html);
		if ($tag->next_tag('p')) {
			$tag->remove_class('has-text-color');
			$html = $tag->get_updated_html();
		}
	}

	return $html;
}

function nimsb_register_footer_blocks(): void
{
	wp_register_script(
		'nimsb-footer-blocks',
		get_theme_file_uri('assets/js/footer-blocks.js'),
		array('wp-blocks', 'wp-block-editor', 'wp-element', 'wp-i18n', 'wp-server-side-render'),
		wp_get_theme()->get('Version'),
		true
	);
	wp_set_script_translations('nimsb-footer-blocks', 'nimsb');

	foreach (array(
		'nimsb/footer-logos'     => 'nimsb_render_footer_logos',
		'nimsb/footer-social'   => 'nimsb_render_footer_social',
		'nimsb/footer-copyright' => 'nimsb_render_footer_copyright',
	) as $name => $callback) {
		$supports = array('html' => false);
		if ($name === 'nimsb/footer-copyright') {
			$supports['color'] = array('text' => true, 'background' => true);
			$supports['typography'] = array(
				'fontSize'                     => true,
				'lineHeight'                   => true,
				'textAlign'                    => true,
				'__experimentalFontFamily'     => true,
				'__experimentalFontStyle'      => true,
				'__experimentalFontWeight'     => true,
				'__experimentalLetterSpacing'  => true,
				'__experimentalTextDecoration' => true,
				'__experimentalTextTransform'  => true,
				'__experimentalDefaultControls' => array('fontSize' => true),
			);
		}

		register_block_type($name, array(
			'api_version'     => 3,
			'category'        => 'nimsb-layout',
			'editor_script'   => 'nimsb-footer-blocks',
			'render_callback' => $callback,
			'supports'        => $supports,
		));
	}
}
add_action('init', 'nimsb_register_footer_blocks');
