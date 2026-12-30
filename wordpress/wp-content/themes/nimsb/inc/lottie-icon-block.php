<?php

if (!defined('NIMSB_DOTLOTTIE_WC_URL')) {
	define(
		'NIMSB_DOTLOTTIE_WC_URL',
		'https://cdn.jsdelivr.net/npm/@lottiefiles/dotlottie-wc@latest/dist/dotlottie-wc.js'
	);
}

/**
 * Returns public, REST-enabled post types selectable as a LottieIcon link source.
 */
function nimsb_lottie_icon_post_types(): array
{
	if (function_exists('nimsb_card_post_types')) {
		return nimsb_card_post_types();
	}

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

/**
 * Allows administrators to upload .json and .lottie animation files via the Media Library.
 */
function nimsb_lottie_icon_upload_mimes(array $mimes): array
{
	if (current_user_can('manage_options')) {
		$mimes['json']   = 'application/json';
		$mimes['lottie'] = 'application/zip';
	}

	return $mimes;
}
add_filter('upload_mimes', 'nimsb_lottie_icon_upload_mimes');

/**
 * Verifies .json and .lottie file types during WordPress upload checks for administrators.
 *
 * @param array<string, mixed> $data
 * @param string               $file
 * @param string               $filename
 * @param array<string, string>|null $mimes
 * @param string|false         $real_mime
 * @return array<string, mixed>
 */
function nimsb_lottie_icon_check_filetype_and_ext(
	array $data,
	string $file,
	string $filename,
	$mimes,
	$real_mime = false
): array {
	if (!empty($data['ext']) && !empty($data['type'])) {
		return $data;
	}

	if (!current_user_can('manage_options')) {
		return $data;
	}

	$ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));

	if ($ext === 'json') {
		$allowed_json_mimes = array('application/json', 'text/plain', 'text/json');
		if ($real_mime === false || in_array($real_mime, $allowed_json_mimes, true)) {
			$data['ext']  = 'json';
			$data['type'] = 'application/json';
		}
	} elseif ($ext === 'lottie') {
		$allowed_zip_mimes = array('application/zip', 'application/x-zip-compressed', 'application/octet-stream');
		if ($real_mime === false || in_array($real_mime, $allowed_zip_mimes, true)) {
			$data['ext']  = 'lottie';
			$data['type'] = 'application/zip';
		}
	}

	return $data;
}
add_filter('wp_check_filetype_and_ext', 'nimsb_lottie_icon_check_filetype_and_ext', 10, 5);

function nimsb_lottie_icon_register_block(): void
{
	$theme_version = wp_get_theme()->get('Version');

	if (function_exists('wp_register_script_module')) {
		wp_register_script_module(
			'nimsb-dotlottie-wc',
			NIMSB_DOTLOTTIE_WC_URL,
			array(),
			null
		);
	}

	wp_register_script(
		'nimsb-lottie-icon-view',
		get_theme_file_uri('assets/js/lottie-icon.js'),
		array(),
		$theme_version,
		true
	);

	wp_register_script(
		'nimsb-lottie-icon-editor',
		get_theme_file_uri('assets/js/lottie-icon-block.js'),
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
	wp_set_script_translations('nimsb-lottie-icon-editor', 'nimsb');

	$config = array(
		'postTypes'         => nimsb_lottie_icon_post_types(),
		'dotLottieScriptUrl' => NIMSB_DOTLOTTIE_WC_URL,
	);
	wp_add_inline_script(
		'nimsb-lottie-icon-editor',
		'window.nimsbLottieIconConfig = ' . wp_json_encode($config) . ';',
		'before'
	);

	register_block_type('nimsb/lottie-icon', array(
		'api_version'     => 3,
		'category'        => 'nimsb-layout',
		'editor_script'   => 'nimsb-lottie-icon-editor',
		'attributes'      => array(
			'src' => array(
				'type'    => 'string',
				'default' => '',
			),
			'mediaId' => array(
				'type'    => 'number',
				'default' => 0,
			),
			'iconSize' => array(
				'type'    => 'number',
				'default' => 120,
			),
			'label' => array(
				'type'    => 'string',
				'default' => '',
			),
			'labelTag' => array(
				'type'    => 'string',
				'enum'    => array('span', 'p', 'h2', 'h3', 'h4', 'h5', 'h6'),
				'default' => 'span',
			),
			'color' => array(
				'type'    => 'string',
				'default' => '#FFFFFF',
			),
			'sourceType' => array(
				'type'    => 'string',
				'enum'    => array('manual', 'post'),
				'default' => 'manual',
			),
			'postType' => array(
				'type'    => 'string',
				'default' => 'page',
			),
			'postId' => array(
				'type'    => 'number',
				'default' => 0,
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
			'speed' => array(
				'type'    => 'number',
				'default' => 0.6,
			),
			'loop' => array(
				'type'    => 'boolean',
				'default' => true,
			),
			'playMode' => array(
				'type'    => 'string',
				'enum'    => array('hover', 'autoplay'),
				'default' => 'hover',
			),
		),
		'supports'        => array(
			'anchor'          => true,
			'customClassName' => true,
			'html'            => false,
		),
		'render_callback' => 'nimsb_render_lottie_icon_block',
	));
}
add_action('init', 'nimsb_lottie_icon_register_block');

/**
 * Ensures the dotlottie-wc module script is enqueued cleanly on the frontend when needed.
 */
function nimsb_lottie_icon_enqueue_frontend_assets(): void
{
	if (function_exists('wp_enqueue_script_module')) {
		wp_enqueue_script_module('nimsb-dotlottie-wc');
	}
	wp_enqueue_script('nimsb-lottie-icon-view');
}

/**
 * Sanitizes a Lottie source URL or root-relative path.
 */
function nimsb_lottie_icon_sanitize_src(string $raw_src): string
{
	$src = trim($raw_src);
	if ($src === '') {
		return '';
	}

	if (strpos($src, '/') === 0 && strpos($src, '//') !== 0) {
		return esc_url($src);
	}

	$sanitized = esc_url($src, array('http', 'https'));
	return $sanitized;
}

/**
 * Sanitizes and builds the rel attribute, enforcing noopener noreferrer for _blank links.
 */
function nimsb_lottie_icon_build_rel(string $target, string $raw_rel): string
{
	if (function_exists('nimsb_card_build_rel')) {
		return nimsb_card_build_rel($target, $raw_rel);
	}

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
 * Resolves attributes and post fallbacks for rendering a LottieIcon block.
 */
function nimsb_lottie_icon_resolve_data(array $attributes): array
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

	$src      = nimsb_lottie_icon_sanitize_src((string) ($attributes['src'] ?? ''));
	$media_id = absint($attributes['mediaId'] ?? 0);
	if ($src === '' && $media_id > 0) {
		$attachment_url = wp_get_attachment_url($media_id);
		if (is_string($attachment_url)) {
			$src = nimsb_lottie_icon_sanitize_src($attachment_url);
		}
	}

	$raw_label = (string) ($attributes['label'] ?? '');
	if (trim(wp_strip_all_tags($raw_label)) === '' && $post instanceof WP_Post) {
		$raw_label = get_the_title($post);
	}
	$label_html = wp_kses($raw_label, array('br' => array()));

	$allowed_tags = array('span', 'p', 'h2', 'h3', 'h4', 'h5', 'h6');
	$label_tag    = in_array($attributes['labelTag'] ?? 'span', $allowed_tags, true)
		? $attributes['labelTag']
		: 'span';

	$link_url = trim((string) ($attributes['linkUrl'] ?? ''));
	if ($link_url === '' && $post instanceof WP_Post) {
		$link_url = (string) get_permalink($post);
	}
	$link_url = esc_url($link_url);

	$link_target = ($attributes['linkTarget'] ?? '_self') === '_blank' ? '_blank' : '_self';
	$link_rel    = nimsb_lottie_icon_build_rel($link_target, (string) ($attributes['linkRel'] ?? ''));

	$icon_size = (int) ($attributes['iconSize'] ?? 120);
	$icon_size = max(48, min(320, $icon_size));

	$color = sanitize_hex_color((string) ($attributes['color'] ?? '')) ?: '#ffffff';

	$speed = (float) ($attributes['speed'] ?? 0.6);
	$speed = max(0.1, min(3.0, round($speed, 2)));

	$loop      = array_key_exists('loop', $attributes) ? (bool) $attributes['loop'] : true;
	$play_mode = ($attributes['playMode'] ?? 'hover') === 'autoplay' ? 'autoplay' : 'hover';

	return array(
		'src'           => $src,
		'iconSize'      => $icon_size,
		'labelHtml'     => $label_html,
		'labelTag'      => $label_tag,
		'color'         => $color,
		'linkUrl'       => $link_url,
		'linkTarget'    => $link_target,
		'linkRel'       => $link_rel,
		'linkTitle'     => trim((string) ($attributes['linkTitle'] ?? '')),
		'linkAriaLabel' => trim((string) ($attributes['linkAriaLabel'] ?? '')),
		'speed'         => $speed,
		'loop'          => $loop,
		'playMode'      => $play_mode,
	);
}

function nimsb_render_lottie_icon_block(array $attributes): string
{
	$data = nimsb_lottie_icon_resolve_data($attributes);

	if ($data['src'] === '' && $data['labelHtml'] === '') {
		return '';
	}

	if ($data['src'] !== '') {
		nimsb_lottie_icon_enqueue_frontend_assets();
	}

	$inline_styles = array(
		'--nimsb-lottie-size:' . $data['iconSize'] . 'px',
		'--nimsb-lottie-color:' . $data['color'],
	);

	$extra_attrs = array(
		'class'                      => 'nimsb-lottie-icon lottie-hover-trigger',
		'style'                      => implode(';', $inline_styles),
		'data-nimsb-lottie-play-mode' => $data['playMode'],
	);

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

	$player_markup = '';
	if ($data['src'] !== '') {
		$player_attrs = array(
			sprintf('class="nimsb-lottie-icon__player"'),
			sprintf('src="%s"', $data['src']),
			sprintf('speed="%s"', esc_attr((string) $data['speed'])),
		);
		if ($data['loop']) {
			$player_attrs[] = 'loop';
		}
		if ($data['playMode'] === 'autoplay') {
			$player_attrs[] = 'autoplay';
		}
		$player_markup = '<dotlottie-wc ' . implode(' ', $player_attrs) . '></dotlottie-wc>';
	}

	$box_markup = sprintf(
		'<span class="nimsb-lottie-icon__box" aria-hidden="true">%s</span>',
		$player_markup
	);

	$label_markup = '';
	if ($data['labelHtml'] !== '') {
		$label_markup = sprintf(
			'<span class="nimsb-lottie-icon__connector" aria-hidden="true"></span><%1$s class="nimsb-lottie-icon__label">%2$s</%1$s>',
			$data['labelTag'],
			$data['labelHtml']
		);
	}

	$wrapper_attributes = get_block_wrapper_attributes($extra_attrs);
	$tag                = $is_link ? 'a' : 'div';

	return sprintf('<%1$s %2$s>%3$s%4$s</%1$s>', $tag, $wrapper_attributes, $box_markup, $label_markup);
}
