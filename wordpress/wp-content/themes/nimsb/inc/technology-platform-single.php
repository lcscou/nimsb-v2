<?php

/**
 * Single Technology Platform support (`templates/single-technology-platform.html`):
 * - 302 redirect for external platforms (`is_external` + `link` SCF fields)
 * - Dynamic blocks (`nimsb-layout`):
 *   - `nimsb/technology-platform-banner`
 *   - `nimsb/technology-platform-back-link`
 *   - `nimsb/technology-platform-team`
 *
 * @package NIMSB
 */

if (!defined('ABSPATH')) {
	exit;
}

/**
 * Redirects external Technology Platforms to their configured SCF URL when visited directly.
 */
function nimsb_tech_platform_single_external_redirect(): void
{
	if (is_admin() || is_preview() || !is_singular('technology-platform')) {
		return;
	}

	$post_id = get_queried_object_id();
	if (!$post_id) {
		return;
	}

	$is_external = (bool) nimsb_tech_platforms_get_field('is_external', $post_id);
	$link        = nimsb_tech_platforms_get_field('link', $post_id);

	if ($is_external && is_array($link) && !empty($link['url'])) {
		$raw_url = trim((string) $link['url']);
		$scheme  = strtolower((string) wp_parse_url($raw_url, PHP_URL_SCHEME));
		if (in_array($scheme, array('http', 'https'), true)) {
			wp_redirect(esc_url_raw($raw_url, array('http', 'https')), 302);
			exit;
		}
	}
}
add_action('template_redirect', 'nimsb_tech_platform_single_external_redirect');

/**
 * Resolves the target Technology Platform post ID from block context, current query,
 * or the latest published Technology Platform when previewing the template in the Site Editor.
 */
function nimsb_tp_single_resolve_post_id(?WP_Block $block, bool $is_editor_preview): int
{
	$post_id = 0;

	if ($block instanceof WP_Block) {
		$context_id   = absint($block->context['postId'] ?? 0);
		$context_type = (string) ($block->context['postType'] ?? '');
		if ($context_id > 0 && ($context_type === '' || $context_type === 'technology-platform')) {
			$post_id = $context_id;
		}
	}

	if ($post_id === 0) {
		$queried = get_queried_object();
		if ($queried instanceof WP_Post && $queried->post_type === 'technology-platform') {
			$post_id = (int) $queried->ID;
		}
	}

	if ($post_id === 0) {
		$current_id = absint(get_the_ID());
		if ($current_id > 0 && get_post_type($current_id) === 'technology-platform') {
			$post_id = $current_id;
		}
	}

	if ($post_id === 0 && $is_editor_preview) {
		$sample = get_posts(array(
			'post_type'              => 'technology-platform',
			'post_status'            => 'publish',
			'posts_per_page'         => 1,
			'orderby'                => 'date',
			'order'                  => 'DESC',
			'fields'                 => 'ids',
			'no_found_rows'          => true,
			'update_post_meta_cache' => false,
			'update_post_term_cache' => false,
		));
		if (!empty($sample)) {
			$post_id = absint($sample[0]);
		}
	}

	return $post_id;
}

/**
 * Resolves the SCF `banner` image markup for a single Technology Platform.
 */
function nimsb_tp_single_render_banner_image(int $post_id, bool $fallback_to_featured): string
{
	$title      = trim(wp_strip_all_tags((string) get_the_title($post_id)));
	$raw_banner = nimsb_tech_platforms_get_field('banner', $post_id);

	if (is_array($raw_banner) && !empty($raw_banner['url'])) {
		$alt = trim((string) ($raw_banner['alt'] ?? ''));
		$alt = $alt !== '' ? $alt : $title;
		$id  = absint($raw_banner['ID'] ?? $raw_banner['id'] ?? 0);

		if ($id > 0) {
			$html = wp_get_attachment_image(
				$id,
				'full',
				false,
				array(
					'class'         => 'nimsb-tp-single-banner__image',
					'alt'           => $alt,
					'loading'       => 'eager',
					'decoding'      => 'async',
					'fetchpriority' => 'high',
				)
			);
			if ($html !== '') {
				return $html;
			}
		}

		return sprintf(
			'<img class="nimsb-tp-single-banner__image" src="%1$s" alt="%2$s" loading="eager" decoding="async" fetchpriority="high" />',
			esc_url((string) $raw_banner['url']),
			esc_attr($alt)
		);
	}

	if (is_numeric($raw_banner) && (int) $raw_banner > 0) {
		$attachment_id = (int) $raw_banner;
		$alt           = trim((string) get_post_meta($attachment_id, '_wp_attachment_image_alt', true));
		$html          = wp_get_attachment_image(
			$attachment_id,
			'full',
			false,
			array(
				'class'         => 'nimsb-tp-single-banner__image',
				'alt'           => $alt !== '' ? $alt : $title,
				'loading'       => 'eager',
				'decoding'      => 'async',
				'fetchpriority' => 'high',
			)
		);
		if ($html !== '') {
			return $html;
		}
	}

	if (is_string($raw_banner) && trim($raw_banner) !== '') {
		return sprintf(
			'<img class="nimsb-tp-single-banner__image" src="%1$s" alt="%2$s" loading="eager" decoding="async" fetchpriority="high" />',
			esc_url(trim($raw_banner)),
			esc_attr($title)
		);
	}

	if ($fallback_to_featured) {
		$thumb_id = (int) get_post_thumbnail_id($post_id);
		if ($thumb_id > 0) {
			return wp_get_attachment_image(
				$thumb_id,
				'full',
				false,
				array(
					'class'         => 'nimsb-tp-single-banner__image',
					'alt'           => $title,
					'loading'       => 'eager',
					'decoding'      => 'async',
					'fetchpriority' => 'high',
				)
			);
		}
	}

	return '';
}

/**
 * Render callback for `nimsb/technology-platform-banner`.
 *
 * @param array<string, mixed> $attributes
 */
function nimsb_render_tp_single_banner_block(array $attributes, string $content = '', ?WP_Block $block = null): string
{
	$is_editor_preview    = defined('REST_REQUEST') && REST_REQUEST;
	$post_id              = nimsb_tp_single_resolve_post_id($block, $is_editor_preview);
	$fallback_to_featured = !empty($attributes['fallbackToFeaturedImage']);

	$img_html = $post_id > 0 ? nimsb_tp_single_render_banner_image($post_id, $fallback_to_featured) : '';

	if ($img_html === '') {
		if ($is_editor_preview) {
			$wrapper_attributes = get_block_wrapper_attributes(array(
				'class' => 'nimsb-tp-single-banner nimsb-tp-single-banner--placeholder',
			));
			return sprintf(
				'<div %1$s><p class="nimsb-tp-single-banner__placeholder">%2$s</p></div>',
				$wrapper_attributes,
				esc_html__('Technology Platform banner (populated from the SCF "Banner" field).', 'nimsb')
			);
		}
		return '';
	}

	$wrapper_attributes = get_block_wrapper_attributes(array(
		'class' => 'nimsb-tp-single-banner',
	));

	return sprintf('<div %1$s>%2$s</div>', $wrapper_attributes, $img_html);
}

/**
 * Render callback for `nimsb/technology-platform-back-link`.
 *
 * @param array<string, mixed> $attributes
 */
function nimsb_render_tp_single_back_link_block(array $attributes): string
{
	$is_editor_preview = defined('REST_REQUEST') && REST_REQUEST;
	$label             = trim((string) ($attributes['label'] ?? __('Back to Technology Platforms List', 'nimsb')));
	if ($label === '') {
		$label = __('Back to Technology Platforms List', 'nimsb');
	}

	$raw_url = trim((string) ($attributes['url'] ?? '/technology-platforms/'));
	if ($raw_url === '') {
		$archive_url = home_url('/technology-platforms/');
	} elseif (strpos($raw_url, '/') === 0) {
		$archive_url = home_url($raw_url);
	} else {
		$scheme      = strtolower((string) wp_parse_url($raw_url, PHP_URL_SCHEME));
		$archive_url = in_array($scheme, array('http', 'https'), true)
			? esc_url($raw_url, array('http', 'https'))
			: home_url('/technology-platforms/');
	}

	$chevron = function_exists('nimsb_rg_single_chevron_left_svg')
		? nimsb_rg_single_chevron_left_svg()
		: '<svg class="nimsb-tp-single-back__icon" width="14" height="14" viewBox="0 0 16 16" fill="currentColor" aria-hidden="true" focusable="false"><path fill-rule="evenodd" d="M11.354 1.646a.5.5 0 0 1 0 .708L5.707 8l5.647 5.646a.5.5 0 0 1-.708.708l-6-6a.5.5 0 0 1 0-.708l6-6a.5.5 0 0 1 .708 0"/></svg>';

	$wrapper_attributes = get_block_wrapper_attributes(array(
		'class' => 'nimsb-tp-single-back',
	));

	$tag  = $is_editor_preview ? 'span' : 'a';
	$href = $is_editor_preview ? '' : sprintf(' href="%s"', esc_url($archive_url));

	return sprintf(
		'<div %1$s><%2$s%3$s class="nimsb-tp-single-back__btn">%4$s<span>%5$s</span></%2$s></div>',
		$wrapper_attributes,
		$tag,
		$href,
		$chevron,
		esc_html($label)
	);
}

/**
 * Render callback for `nimsb/technology-platform-team`.
 *
 * @param array<string, mixed> $attributes
 */
function nimsb_render_tp_single_team_block(array $attributes, string $content = '', ?WP_Block $block = null): string
{
	static $rendering_member_ids = array();

	$is_editor_preview = defined('REST_REQUEST') && REST_REQUEST;
	$post_id           = nimsb_tp_single_resolve_post_id($block, $is_editor_preview);

	$columns         = max(2, min(4, (int) ($attributes['columns'] ?? 4)));
	$default_title   = trim((string) ($attributes['defaultTitle'] ?? ''));
	$show_pattern    = array_key_exists('showPattern', $attributes) ? (bool) $attributes['showPattern'] : true;
	$hide_when_empty = array_key_exists('hideWhenEmpty', $attributes) ? (bool) $attributes['hideWhenEmpty'] : true;

	$section_team = $post_id > 0 ? nimsb_tech_platforms_get_field('section_team', $post_id) : array();
	if (!is_array($section_team)) {
		$section_team = array();
	}

	$team_title   = trim((string) ($section_team['section_title'] ?? ''));
	$team_text    = trim((string) ($section_team['section_text'] ?? ''));
	$team_members = is_array($section_team['team'] ?? null) ? $section_team['team'] : array();

	$member_ids = array();
	foreach ($team_members as $member_item) {
		$mid = $member_item instanceof WP_Post ? (int) $member_item->ID : absint($member_item);
		if ($mid > 0 && get_post_status($mid) === 'publish' && !in_array($mid, $member_ids, true)) {
			$member_ids[] = $mid;
		}
	}

	if ($team_title === '' && !empty($member_ids) && $default_title !== '') {
		$team_title = $default_title;
	}

	$is_empty = ($team_title === '' && $team_text === '' && empty($member_ids));
	if ($is_empty) {
		if ($is_editor_preview) {
			$wrapper_attributes = get_block_wrapper_attributes(array(
				'id'    => 'teams',
				'class' => 'nimsb-tp-single-team',
			));
			$preview_heading = $default_title !== '' ? $default_title : __('Team', 'nimsb');
			return sprintf(
				'<section %1$s><div class="container">'
				. '<h2 class="nimsb-tp-single-team__title"><span class="nimsb-tp-single-team__bullet" aria-hidden="true"></span>%2$s</h2>'
				. '<hr class="nimsb-tp-single-team__divider" />'
				. '<p class="nimsb-tp-single-team__placeholder">%3$s</p>'
				. '</div></section>',
				$wrapper_attributes,
				esc_html($preview_heading),
				esc_html__('Team title, intro text, and linked members will appear here from SCF "Section Team".', 'nimsb')
			);
		}
		if ($hide_when_empty) {
			return '';
		}
	}

	$plus_svg = function_exists('nimsb_rg_single_plus_svg')
		? nimsb_rg_single_plus_svg()
		: '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 37 36" fill="none" aria-hidden="true" focusable="false"><path d="M1.95605 18.0312L35.7506 17.8846" stroke="currentColor" stroke-width="5" stroke-linecap="round"></path><path d="M18.7783 1.20898L18.9275 35.0009" stroke="currentColor" stroke-width="5" stroke-linecap="round"></path></svg>';

	$cards_html    = '';
	$modals_html   = '';
	$has_any_modal = false;

	foreach ($member_ids as $member_id) {
		$member_name = get_the_title($member_id);
		$member_role = trim((string) nimsb_tech_platforms_get_field('role', $member_id));

		$bio_html = '';
		if (!isset($rendering_member_ids[$member_id])) {
			$rendering_member_ids[$member_id] = true;
			$raw_content = (string) get_post_field('post_content', $member_id);
			if (trim($raw_content) !== '') {
				$bio_html = (string) apply_filters('the_content', $raw_content);
			}
			unset($rendering_member_ids[$member_id]);
		}

		$has_bio       = trim(wp_strip_all_tags($bio_html)) !== '';
		$contact_links = function_exists('nimsb_team_members_collect_links')
			? nimsb_team_members_collect_links($member_id)
			: array();
		$has_modal     = $has_bio || !empty($contact_links);
		$modal_id      = $has_modal ? wp_unique_id('nimsb-tp-team-modal-') : '';

		if (function_exists('nimsb_team_members_render_photo')) {
			$photo_html       = nimsb_team_members_render_photo($member_id, $member_name, 'nimsb-tp-single-member__photo', 'medium_large');
			$modal_photo_html = nimsb_team_members_render_photo($member_id, $member_name, 'nimsb-team-modal__photo', 'medium_large');
		} else {
			$thumb_url        = (string) get_the_post_thumbnail_url($member_id, 'medium_large');
			$photo_html       = $thumb_url !== ''
				? sprintf('<img class="nimsb-tp-single-member__photo" src="%1$s" alt="%2$s" loading="lazy" decoding="async" />', esc_url($thumb_url), esc_attr($member_name))
				: '';
			$modal_photo_html = $thumb_url !== ''
				? sprintf('<img class="nimsb-team-modal__photo" src="%1$s" alt="%2$s" loading="lazy" decoding="async" />', esc_url($thumb_url), esc_attr($member_name))
				: '';
		}

		$card_inner = '<div class="nimsb-tp-single-member__media">' . $photo_html . '</div>'
			. '<div class="nimsb-tp-single-member__body">'
			. '<div class="nimsb-tp-single-member__info">'
			. ($member_name !== '' ? '<p class="nimsb-tp-single-member__name">' . esc_html($member_name) . '</p>' : '')
			. ($member_role !== '' ? '<p class="nimsb-tp-single-member__role">' . esc_html($member_role) . '</p>' : '')
			. '</div>'
			. ($has_modal ? '<span class="nimsb-tp-single-member__plus" aria-hidden="true">' . $plus_svg . '</span>' : '')
			. '</div>';

		if ($has_modal && !$is_editor_preview) {
			$has_any_modal = true;
			$aria_label    = sprintf(
				/* translators: %s: Team member name. */
				__('Open %s profile', 'nimsb'),
				$member_name
			);
			$cards_html .= sprintf(
				'<button type="button" class="nimsb-tp-single-member nimsb-tp-single-member--interactive" data-nimsb-team-modal-trigger="%1$s" aria-haspopup="dialog" aria-controls="%1$s" aria-label="%2$s">%3$s</button>',
				esc_attr($modal_id),
				esc_attr($aria_label),
				$card_inner
			);

			if (function_exists('nimsb_rg_single_render_bio_modal')) {
				$modals_html .= nimsb_rg_single_render_bio_modal(array(
					'id'           => $modal_id,
					'photo_html'   => $modal_photo_html,
					'name'         => $member_name,
					'role'         => $member_role,
					'links'        => $contact_links,
					'bio_html'     => $bio_html,
					'show_pattern' => $show_pattern,
				));
			}
		} else {
			$cards_html .= sprintf(
				'<article class="nimsb-tp-single-member%1$s">%2$s</article>',
				$has_modal ? ' nimsb-tp-single-member--interactive' : '',
				$card_inner
			);
		}
	}

	if ($has_any_modal && !is_admin()) {
		wp_enqueue_script('nimsb-team-members-view');
	}

	$extra_attrs = array(
		'id'    => 'teams',
		'class' => 'nimsb-tp-single-team',
		'style' => '--nimsb-tp-team-cols:' . $columns,
	);
	if ($show_pattern && $has_any_modal && !$is_editor_preview && function_exists('nimsb_team_members_pattern_urls')) {
		$extra_attrs['data-nimsb-team-patterns'] = wp_json_encode(nimsb_team_members_pattern_urls());
	}

	$wrapper_attributes = get_block_wrapper_attributes($extra_attrs);

	$title_html = '';
	if ($team_title !== '') {
		$title_html = '<h2 class="nimsb-tp-single-team__title">'
			. '<span class="nimsb-tp-single-team__bullet" aria-hidden="true"></span>'
			. esc_html($team_title)
			. '</h2>'
			. '<hr class="nimsb-tp-single-team__divider" />';
	}

	$text_html = '';
	if ($team_text !== '') {
		$formatted_text = stripos($team_text, '<p') === false ? wpautop($team_text) : $team_text;
		$text_html      = '<div class="nimsb-tp-single-team__text">' . wp_kses_post($formatted_text) . '</div>';
	}

	$grid_html = $cards_html !== ''
		? '<div class="nimsb-tp-single-team__grid">' . $cards_html . '</div>'
		: '';

	return sprintf(
		'<section %1$s><div class="container">%2$s%3$s%4$s</div>%5$s</section>',
		$wrapper_attributes,
		$title_html,
		$text_html,
		$grid_html,
		$modals_html
	);
}

/**
 * Registers the 3 Single Technology Platform dynamic blocks in `nimsb-layout`.
 */
function nimsb_register_tp_single_blocks(): void
{
	$theme_version = wp_get_theme()->get('Version');

	wp_register_script(
		'nimsb-technology-platform-single-editor',
		get_theme_file_uri('assets/js/technology-platform-single-blocks.js'),
		array(
			'wp-blocks',
			'wp-block-editor',
			'wp-components',
			'wp-element',
			'wp-i18n',
			'wp-server-side-render',
		),
		$theme_version,
		true
	);
	wp_set_script_translations('nimsb-technology-platform-single-editor', 'nimsb');

	register_block_type(
		'nimsb/technology-platform-banner',
		array(
			'api_version'     => 3,
			'category'        => 'nimsb-layout',
			'editor_script'   => 'nimsb-technology-platform-single-editor',
			'uses_context'    => array('postId', 'postType'),
			'attributes'      => array(
				'fallbackToFeaturedImage' => array(
					'type'    => 'boolean',
					'default' => false,
				),
			),
			'supports'        => array(
				'anchor'          => true,
				'customClassName' => true,
				'html'            => false,
			),
			'render_callback' => 'nimsb_render_tp_single_banner_block',
		)
	);

	register_block_type(
		'nimsb/technology-platform-back-link',
		array(
			'api_version'     => 3,
			'category'        => 'nimsb-layout',
			'editor_script'   => 'nimsb-technology-platform-single-editor',
			'attributes'      => array(
				'label' => array(
					'type'    => 'string',
					'default' => 'Back to Technology Platforms List',
				),
				'url' => array(
					'type'    => 'string',
					'default' => '/technology-platforms/',
				),
			),
			'supports'        => array(
				'anchor'          => true,
				'customClassName' => true,
				'html'            => false,
			),
			'render_callback' => 'nimsb_render_tp_single_back_link_block',
		)
	);

	register_block_type(
		'nimsb/technology-platform-team',
		array(
			'api_version'     => 3,
			'category'        => 'nimsb-layout',
			'editor_script'   => 'nimsb-technology-platform-single-editor',
			'uses_context'    => array('postId', 'postType'),
			'attributes'      => array(
				'columns' => array(
					'type'    => 'number',
					'default' => 4,
				),
				'defaultTitle' => array(
					'type'    => 'string',
					'default' => '',
				),
				'showPattern' => array(
					'type'    => 'boolean',
					'default' => true,
				),
				'hideWhenEmpty' => array(
					'type'    => 'boolean',
					'default' => true,
				),
			),
			'supports'        => array(
				'anchor'          => true,
				'customClassName' => true,
				'html'            => false,
			),
			'render_callback' => 'nimsb_render_tp_single_team_block',
		)
	);
}
add_action('init', 'nimsb_register_tp_single_blocks');
