<?php

/**
 * Single Research Group dynamic blocks (`templates/single-research-groups.html`):
 * - `nimsb/research-group-header`: banner (title, research area, back link) + overlapping featured image
 * - `nimsb/research-group-about`: About box, PI card + bio modal, email/ORCID/Know Better buttons
 * - `nimsb/research-group-team`: Meet Our Team cards + native <dialog> profile modals
 * - `nimsb/research-group-publications`: Selected Publications bulleted list
 *
 * @package NIMSB
 */

if (!defined('ABSPATH')) {
	exit;
}

/**
 * Resolves the target Research Group post ID from block context, current loop,
 * or latest published Research Group when rendering a Site Editor template preview.
 */
function nimsb_rg_single_resolve_post_id(?WP_Block $block, bool $is_editor_preview): int
{
	$post_id = 0;

	if ($block instanceof WP_Block) {
		$context_id   = absint($block->context['postId'] ?? 0);
		$context_type = (string) ($block->context['postType'] ?? '');
		if ($context_id > 0 && ($context_type === '' || $context_type === 'research-groups')) {
			$post_id = $context_id;
		}
	}

	if ($post_id === 0) {
		$queried = get_queried_object();
		if ($queried instanceof WP_Post && $queried->post_type === 'research-groups') {
			$post_id = (int) $queried->ID;
		}
	}

	if ($post_id === 0) {
		$current_id = absint(get_the_ID());
		if ($current_id > 0 && get_post_type($current_id) === 'research-groups') {
			$post_id = $current_id;
		}
	}

	if ($post_id === 0 && $is_editor_preview) {
		$sample = get_posts(array(
			'post_type'              => 'research-groups',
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
 * Returns the left chevron inline SVG for the hollow back button.
 */
function nimsb_rg_single_chevron_left_svg(): string
{
	return '<svg class="nimsb-rg-single-banner__back-icon" width="14" height="14" viewBox="0 0 16 16" fill="currentColor" xmlns="http://www.w3.org/2000/svg" aria-hidden="true" focusable="false">'
		. '<path fill-rule="evenodd" d="M11.354 1.646a.5.5 0 0 1 0 .708L5.707 8l5.647 5.646a.5.5 0 0 1-.708.708l-6-6a.5.5 0 0 1 0-.708l6-6a.5.5 0 0 1 .708 0"/>'
		. '</svg>';
}

/**
 * Returns the rounded `+` inline SVG used on the PI and Team cards.
 */
function nimsb_rg_single_plus_svg(): string
{
	return '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 37 36" fill="none" aria-hidden="true" focusable="false">'
		. '<path d="M1.95605 18.0312L35.7506 17.8846" stroke="currentColor" stroke-width="5" stroke-linecap="round"></path>'
		. '<path d="M18.7783 1.20898L18.9275 35.0009" stroke="currentColor" stroke-width="5" stroke-linecap="round"></path>'
		. '</svg>';
}

/**
 * Renders the decorative section heading `{Lab Title} {suffix}` with lilac dot marker.
 */
function nimsb_rg_single_section_heading(string $lab_title, string $suffix): string
{
	$suffix_html = trim($suffix) !== ''
		? ' <span class="nimsb-rg-single-section__title-suffix">' . esc_html($suffix) . '</span>'
		: '';

	return sprintf(
		'<h2 class="nimsb-rg-single-section__title"><span class="nimsb-rg-single-section__title-lab">%1$s</span>%2$s</h2>',
		esc_html($lab_title),
		$suffix_html
	);
}

/**
 * Builds a native accessible `<dialog>` profile modal reusing the theme's `nimsb-team-modal` styling and JS.
 *
 * @param array{
 *   id: string,
 *   photo_html: string,
 *   name: string,
 *   role: string,
 *   links: array<int, array<string, string>>,
 *   bio_html: string,
 *   show_pattern: bool
 * } $data
 */
function nimsb_rg_single_render_bio_modal(array $data): string
{
	$modal_id       = (string) ($data['id'] ?? '');
	$modal_title_id = $modal_id . '-title';
	$name           = (string) ($data['name'] ?? '');
	$role           = (string) ($data['role'] ?? '');
	$photo_html     = (string) ($data['photo_html'] ?? '');
	$bio_html       = (string) ($data['bio_html'] ?? '');
	$links          = is_array($data['links'] ?? null) ? $data['links'] : array();
	$show_pattern   = !empty($data['show_pattern']);

	$links_html = '';
	if (!empty($links)) {
		$links_html .= '<div class="nimsb-team-modal__links">';
		foreach ($links as $link) {
			$target_attrs = ($link['external'] ?? '0') === '1'
				? ' target="_blank" rel="noopener noreferrer"'
				: '';

			if (($link['type'] ?? '') === 'orcid') {
				$links_html .= sprintf(
					'<a class="nimsb-team-modal__link nimsb-team-modal__link--orcid" href="%1$s" title="%2$s" aria-label="%2$s"%3$s><img src="%4$s" alt="" aria-hidden="true" loading="lazy" decoding="async" /></a>',
					esc_url((string) $link['url']),
					esc_attr((string) $link['label']),
					$target_attrs,
					esc_url((string) $link['icon'])
				);
			} elseif (in_array($link['type'] ?? '', array('email', 'linkedin'), true)) {
				$links_html .= sprintf(
					'<a class="nimsb-team-modal__link nimsb-team-modal__link--badge" href="%1$s" title="%2$s" aria-label="%2$s"%3$s><img src="%4$s" alt="" aria-hidden="true" loading="lazy" decoding="async" /></a>',
					esc_url((string) $link['url']),
					esc_attr((string) $link['label']),
					$target_attrs,
					esc_url((string) $link['icon'])
				);
			} else {
				$links_html .= sprintf(
					'<a class="nimsb-team-modal__link nimsb-team-modal__link--pill" href="%1$s" title="%2$s"%3$s>%4$s</a>',
					esc_url((string) $link['url']),
					esc_attr((string) $link['label']),
					$target_attrs,
					esc_html((string) $link['label'])
				);
			}
		}
		$links_html .= '</div>';
	}

	$pattern_html = '';
	if ($show_pattern && function_exists('nimsb_team_members_random_pattern')) {
		$pattern_html = sprintf(
			'<img class="nimsb-team-modal__pattern" src="%s" alt="" aria-hidden="true" loading="lazy" decoding="async" />',
			esc_url(nimsb_team_members_random_pattern())
		);
	}

	$close_svg = function_exists('nimsb_team_members_close_svg')
		? nimsb_team_members_close_svg()
		: '&times;';

	return sprintf(
		'<dialog id="%1$s" class="nimsb-team-modal nimsb-rg-single-modal" aria-modal="true" aria-labelledby="%2$s">'
		. '<div class="nimsb-team-modal__content">'
		. '<div class="nimsb-team-modal__header">'
		. '<button type="button" class="nimsb-team-modal__close" data-nimsb-team-modal-close aria-label="%3$s">%4$s</button>'
		. '</div>'
		. '<div class="nimsb-team-modal__body">'
		. '<div class="nimsb-team-modal__top">'
		. '<div class="nimsb-team-modal__meta">'
		. '%5$s'
		. '<div class="nimsb-team-modal__identity">'
		. '<h2 id="%2$s" class="nimsb-team-modal__name">%6$s</h2>'
		. '%7$s'
		. '</div>'
		. '%8$s'
		. '</div>'
		. '%9$s'
		. '</div>'
		. '%10$s'
		. '</div>'
		. '</div>'
		. '</dialog>',
		esc_attr($modal_id),
		esc_attr($modal_title_id),
		esc_attr__('Close profile dialog', 'nimsb'),
		$close_svg,
		$photo_html,
		esc_html($name),
		$role !== '' ? '<p class="nimsb-team-modal__role">' . esc_html($role) . '</p>' : '',
		$links_html,
		$pattern_html,
		$bio_html !== '' ? '<div class="nimsb-team-modal__bio">' . wp_kses_post($bio_html) . '</div>' : ''
	);
}

/**
 * Render callback for `nimsb/research-group-header`.
 *
 * @param array<string, mixed> $attributes
 */
function nimsb_render_rg_single_header_block(array $attributes, string $content = '', ?WP_Block $block = null): string
{
	$is_editor_preview = defined('REST_REQUEST') && REST_REQUEST;
	$post_id           = nimsb_rg_single_resolve_post_id($block, $is_editor_preview);

	$show_area     = array_key_exists('showResearchArea', $attributes) ? (bool) $attributes['showResearchArea'] : true;
	$show_back     = array_key_exists('showBackButton', $attributes) ? (bool) $attributes['showBackButton'] : true;
	$show_featured = array_key_exists('showFeaturedImage', $attributes) ? (bool) $attributes['showFeaturedImage'] : true;
	$back_label    = trim((string) ($attributes['backLabel'] ?? __('Back to Research Groups List', 'nimsb')));
	if ($back_label === '') {
		$back_label = __('Back to Research Groups List', 'nimsb');
	}

	$title      = $post_id > 0 ? get_the_title($post_id) : __('Research Group Name', 'nimsb');
	$area_name  = '';
	$thumb_html = '';

	if ($post_id > 0) {
		$terms = get_the_terms($post_id, 'research-area');
		if (!empty($terms) && !is_wp_error($terms) && isset($terms[0]->name)) {
			$area_name = (string) $terms[0]->name;
		}

		$thumb_id = (int) get_post_thumbnail_id($post_id);
		if ($thumb_id > 0) {
			$thumb_html = wp_get_attachment_image(
				$thumb_id,
				'full',
				false,
				array(
					'class'         => 'nimsb-rg-single-hero__image',
					'alt'           => $title,
					'loading'       => 'eager',
					'decoding'      => 'async',
					'fetchpriority' => 'high',
				)
			);
		}
	} elseif ($is_editor_preview) {
		$area_name = __('Research Area', 'nimsb');
	}

	$archive_url = (string) get_post_type_archive_link('research-groups');
	if ($archive_url === '') {
		$archive_url = home_url('/research-groups/');
	}

	$subtitle_html = ($show_area && $area_name !== '')
		? sprintf('<p class="nimsb-rg-single-banner__subtitle">%s</p>', esc_html($area_name))
		: '';

	$back_html = '';
	if ($show_back) {
		$back_tag = $is_editor_preview ? 'span' : 'a';
		$back_href = $is_editor_preview ? '' : sprintf(' href="%s"', esc_url($archive_url));
		$back_html = sprintf(
			'<div class="nimsb-rg-single-banner__actions"><%1$s class="nimsb-rg-single-banner__back"%2$s>%3$s<span>%4$s</span></%1$s></div>',
			$back_tag,
			$back_href,
			nimsb_rg_single_chevron_left_svg(),
			esc_html($back_label)
		);
	}

	$featured_html = '';
	if ($show_featured) {
		$featured_html = '<div class="container nimsb-rg-single-hero">'
			. '<div class="nimsb-rg-single-hero__frame">'
			. $thumb_html
			. '</div>'
			. '</div>';
	}

	$wrapper_attributes = get_block_wrapper_attributes(array(
		'class' => 'nimsb-rg-single-header' . ($show_featured ? ' has-featured-frame' : ''),
	));

	return sprintf(
		'<header %1$s>'
		. '<div class="nimsb-rg-single-banner">'
		. '<div class="container">'
		. '<div class="nimsb-rg-single-banner__meta">'
		. '<div class="nimsb-rg-single-banner__titles">'
		. '<h1 class="nimsb-rg-single-banner__title">%2$s</h1>'
		. '%3$s'
		. '</div>'
		. '%4$s'
		. '</div>'
		. '</div>'
		. '</div>'
		. '%5$s'
		. '</header>',
		$wrapper_attributes,
		esc_html($title),
		$subtitle_html,
		$back_html,
		$featured_html
	);
}

/**
 * Render callback for `nimsb/research-group-about`.
 *
 * @param array<string, mixed> $attributes
 */
function nimsb_render_rg_single_about_block(array $attributes, string $content = '', ?WP_Block $block = null): string
{
	$is_editor_preview = defined('REST_REQUEST') && REST_REQUEST;
	$post_id           = nimsb_rg_single_resolve_post_id($block, $is_editor_preview);

	$title_suffix     = (string) ($attributes['titleSuffix'] ?? __('about', 'nimsb'));
	$send_email_label = trim((string) ($attributes['sendEmailLabel'] ?? __('Send Email', 'nimsb')));
	$pub_btn_label    = trim((string) ($attributes['publicationsButtonLabel'] ?? __('Full list of publications', 'nimsb')));
	$know_btn_label   = trim((string) ($attributes['knowBetterButtonLabel'] ?? __('Know better our research', 'nimsb')));
	$show_pattern     = array_key_exists('showPattern', $attributes) ? (bool) $attributes['showPattern'] : true;

	if ($post_id === 0) {
		if ($is_editor_preview) {
			$wrapper_attributes = get_block_wrapper_attributes(array(
				'class' => 'nimsb-rg-single-section nimsb-rg-single-about',
			));
			return sprintf(
				'<section %1$s><div class="container">%2$s<div class="nimsb-rg-single-about__box"><p class="nimsb-rg-single-empty-preview">%3$s</p></div></div></section>',
				$wrapper_attributes,
				nimsb_rg_single_section_heading(__('Research Group', 'nimsb'), $title_suffix),
				esc_html__('Publish a Research Group post to preview its About section, Principal Investigator profile, and action buttons here.', 'nimsb')
			);
		}
		return '';
	}

	$lab_title = get_the_title($post_id);
	$lab_about = nimsb_research_groups_get_field('lab_about', $post_id);
	if (!is_array($lab_about)) {
		$lab_about = array();
	}

	$profile_name   = trim((string) ($lab_about['profile_name'] ?? ''));
	$profile_role   = trim((string) ($lab_about['profile_role'] ?? ''));
	$bio_text       = (string) ($lab_about['bio_text'] ?? '');
	$email          = sanitize_email((string) ($lab_about['email'] ?? ''));
	$orcid_raw      = (string) ($lab_about['orcid'] ?? '');
	$linkedin_raw   = (string) ($lab_about['linkedin'] ?? '');
	$lab_about_text = (string) ($lab_about['lab_about_text'] ?? '');

	$orcid_url = function_exists('nimsb_team_members_normalize_orcid')
		? nimsb_team_members_normalize_orcid($orcid_raw)
		: esc_url($orcid_raw, array('http', 'https'));
	$linkedin_url = function_exists('nimsb_team_members_sanitize_http_url')
		? nimsb_team_members_sanitize_http_url($linkedin_raw)
		: esc_url($linkedin_raw, array('http', 'https'));

	$hide_know_better = (bool) nimsb_research_groups_get_field('hide_know_better_our_research_button', $post_id);
	$know_better_url  = trailingslashit((string) get_permalink($post_id)) . 'know-better-our-research/';

	$image_data = nimsb_research_groups_get_card_image($post_id);
	$photo_alt  = $profile_name !== '' ? $profile_name : $lab_title;

	$pi_photo_html    = '';
	$modal_photo_html = '';
	if ($image_data && !empty($image_data['url'])) {
		if (!empty($image_data['id'])) {
			$pi_photo_html = wp_get_attachment_image(
				(int) $image_data['id'],
				'large',
				false,
				array(
					'class'    => 'nimsb-rg-single-pi__photo',
					'alt'      => $photo_alt,
					'loading'  => 'lazy',
					'decoding' => 'async',
				)
			);
			$modal_photo_html = wp_get_attachment_image(
				(int) $image_data['id'],
				'medium_large',
				false,
				array(
					'class'    => 'nimsb-team-modal__photo',
					'alt'      => $photo_alt,
					'loading'  => 'lazy',
					'decoding' => 'async',
				)
			);
		}
		if ($pi_photo_html === '') {
			$pi_photo_html = sprintf(
				'<img class="nimsb-rg-single-pi__photo" src="%1$s" alt="%2$s" loading="lazy" decoding="async" />',
				esc_url($image_data['url']),
				esc_attr($photo_alt)
			);
		}
		if ($modal_photo_html === '') {
			$modal_photo_html = sprintf(
				'<img class="nimsb-team-modal__photo" src="%1$s" alt="%2$s" loading="lazy" decoding="async" />',
				esc_url($image_data['url']),
				esc_attr($photo_alt)
			);
		}
	} elseif (function_exists('nimsb_team_members_avatar_fallback_url')) {
		$fallback_url     = nimsb_team_members_avatar_fallback_url('male');
		$pi_photo_html    = sprintf(
			'<img class="nimsb-rg-single-pi__photo" src="%1$s" alt="%2$s" loading="lazy" decoding="async" />',
			esc_url($fallback_url),
			esc_attr($photo_alt)
		);
		$modal_photo_html = sprintf(
			'<img class="nimsb-team-modal__photo" src="%1$s" alt="%2$s" loading="lazy" decoding="async" />',
			esc_url($fallback_url),
			esc_attr($photo_alt)
		);
	}

	$pi_links = array();
	if ($orcid_url !== '') {
		$pi_links[] = array(
			'type'     => 'orcid',
			'url'      => $orcid_url,
			'label'    => __('ORCID Profile', 'nimsb'),
			'icon'     => get_theme_file_uri('assets/images/icons/orcid-svgrepo-com.svg'),
			'external' => '1',
		);
	}
	if ($email !== '') {
		$pi_links[] = array(
			'type'     => 'email',
			'url'      => 'mailto:' . $email,
			'label'    => __('Email', 'nimsb'),
			'icon'     => get_theme_file_uri('assets/images/icons/paper-plane-icon.svg'),
			'external' => '0',
		);
	}
	if ($linkedin_url !== '') {
		$pi_links[] = array(
			'type'     => 'linkedin',
			'url'      => $linkedin_url,
			'label'    => __('LinkedIn', 'nimsb'),
			'icon'     => get_theme_file_uri('assets/images/icons/brand-linkedin.svg'),
			'external' => '1',
		);
	}

	$has_bio_text = trim(wp_strip_all_tags($bio_text)) !== '';
	$has_modal    = $has_bio_text;
	$modal_id     = $has_modal ? wp_unique_id('nimsb-rg-pi-modal-') : '';

	$pi_card_inner = '<div class="nimsb-rg-single-pi__media">' . $pi_photo_html . '</div>'
		. '<div class="nimsb-rg-single-pi__info">'
		. ($profile_name !== '' ? '<h3 class="nimsb-rg-single-pi__name">' . esc_html($profile_name) . '</h3>' : '')
		. ($profile_role !== '' ? '<p class="nimsb-rg-single-pi__role">' . esc_html($profile_role) . '</p>' : '')
		. ($has_modal ? '<span class="nimsb-rg-single-pi__plus" aria-hidden="true">' . nimsb_rg_single_plus_svg() . '</span>' : '')
		. '</div>';

	if ($has_modal && !$is_editor_preview) {
		$aria_label = sprintf(
			/* translators: %s: Principal investigator name. */
			__('Open %s profile', 'nimsb'),
			$profile_name !== '' ? $profile_name : $lab_title
		);
		$pi_card_html = sprintf(
			'<button type="button" class="nimsb-rg-single-pi nimsb-rg-single-pi--interactive" data-nimsb-team-modal-trigger="%1$s" aria-haspopup="dialog" aria-controls="%1$s" aria-label="%2$s">%3$s</button>',
			esc_attr($modal_id),
			esc_attr($aria_label),
			$pi_card_inner
		);
	} else {
		$pi_card_html = sprintf(
			'<div class="nimsb-rg-single-pi%1$s">%2$s</div>',
			$has_modal ? ' nimsb-rg-single-pi--interactive' : '',
			$pi_card_inner
		);
	}

	$email_btn_html = '';
	if ($email !== '') {
		$btn_tag  = $is_editor_preview ? 'span' : 'a';
		$btn_href = $is_editor_preview ? '' : sprintf(' href="mailto:%s"', esc_attr($email));
		$email_btn_html = sprintf(
			'<%1$s%2$s class="nimsb-rg-single-btn nimsb-rg-single-btn--outline">%3$s</%1$s>',
			$btn_tag,
			$btn_href,
			esc_html($send_email_label !== '' ? $send_email_label : __('Send Email', 'nimsb'))
		);
	}

	$actions_html = '';
	if ($orcid_url !== '') {
		$btn_tag  = $is_editor_preview ? 'span' : 'a';
		$btn_attr = $is_editor_preview ? '' : sprintf(' href="%s" target="_blank" rel="noopener noreferrer"', esc_url($orcid_url));
		$actions_html .= sprintf(
			'<%1$s%2$s class="nimsb-rg-single-btn nimsb-rg-single-btn--pink">%3$s</%1$s>',
			$btn_tag,
			$btn_attr,
			esc_html($pub_btn_label !== '' ? $pub_btn_label : __('Full list of publications', 'nimsb'))
		);
	}
	if (!$hide_know_better) {
		$btn_tag  = $is_editor_preview ? 'span' : 'a';
		$btn_attr = $is_editor_preview ? '' : sprintf(' href="%s"', esc_url($know_better_url));
		$actions_html .= sprintf(
			'<%1$s%2$s class="nimsb-rg-single-btn nimsb-rg-single-btn--pink">%3$s</%1$s>',
			$btn_tag,
			$btn_attr,
			esc_html($know_btn_label !== '' ? $know_btn_label : __('Know better our research', 'nimsb'))
		);
	}

	$modal_html = '';
	if ($has_modal && !$is_editor_preview) {
		$formatted_bio = stripos($bio_text, '<p') === false ? wpautop($bio_text) : $bio_text;
		$modal_html = nimsb_rg_single_render_bio_modal(array(
			'id'           => $modal_id,
			'photo_html'   => $modal_photo_html,
			'name'         => $profile_name,
			'role'         => $profile_role,
			'links'        => $pi_links,
			'bio_html'     => $formatted_bio,
			'show_pattern' => $show_pattern,
		));
		if (!is_admin()) {
			wp_enqueue_script('nimsb-team-members-view');
		}
	}

	$extra_attrs = array(
		'class' => 'nimsb-rg-single-section nimsb-rg-single-about',
	);
	if ($show_pattern && $has_modal && !$is_editor_preview && function_exists('nimsb_team_members_pattern_urls')) {
		$extra_attrs['data-nimsb-team-patterns'] = wp_json_encode(nimsb_team_members_pattern_urls());
	}

	$wrapper_attributes = get_block_wrapper_attributes($extra_attrs);

	$formatted_about = trim($lab_about_text) !== '' && stripos($lab_about_text, '<p') === false
		? wpautop($lab_about_text)
		: $lab_about_text;

	return sprintf(
		'<section %1$s>'
		. '<div class="container">'
		. '%2$s'
		. '<div class="nimsb-rg-single-about__box">'
		. '<div class="nimsb-rg-single-about__left">%3$s%4$s</div>'
		. '<div class="nimsb-rg-single-about__right">'
		. '<div class="nimsb-rg-single-about__text">%5$s</div>'
		. '%6$s'
		. '</div>'
		. '</div>'
		. '</div>'
		. '%7$s'
		. '</section>',
		$wrapper_attributes,
		nimsb_rg_single_section_heading($lab_title, $title_suffix),
		$pi_card_html,
		$email_btn_html,
		wp_kses_post($formatted_about),
		$actions_html !== '' ? '<div class="nimsb-rg-single-about__actions">' . $actions_html . '</div>' : '',
		$modal_html
	);
}

/**
 * Render callback for `nimsb/research-group-team`.
 *
 * @param array<string, mixed> $attributes
 */
function nimsb_render_rg_single_team_block(array $attributes, string $content = '', ?WP_Block $block = null): string
{
	static $rendering_member_ids = array();

	$is_editor_preview = defined('REST_REQUEST') && REST_REQUEST;
	$post_id           = nimsb_rg_single_resolve_post_id($block, $is_editor_preview);

	$title_suffix    = (string) ($attributes['titleSuffix'] ?? __('team', 'nimsb'));
	$subtitle        = trim((string) ($attributes['subtitle'] ?? __('Meet Our Team', 'nimsb')));
	$hide_when_empty = array_key_exists('hideWhenEmpty', $attributes) ? (bool) $attributes['hideWhenEmpty'] : true;
	$show_pattern    = array_key_exists('showPattern', $attributes) ? (bool) $attributes['showPattern'] : true;

	$lab_title = $post_id > 0 ? get_the_title($post_id) : __('Research Group', 'nimsb');
	$teams     = $post_id > 0 ? nimsb_research_groups_get_field('teams', $post_id) : array();
	if (!is_array($teams)) {
		$teams = array();
	}

	$member_ids = array();
	foreach ($teams as $team_item) {
		$tid = $team_item instanceof WP_Post ? (int) $team_item->ID : absint($team_item);
		if ($tid > 0 && get_post_status($tid) === 'publish' && !in_array($tid, $member_ids, true)) {
			$member_ids[] = $tid;
		}
	}

	if (empty($member_ids)) {
		if ($is_editor_preview) {
			$wrapper_attributes = get_block_wrapper_attributes(array(
				'class' => 'nimsb-rg-single-section nimsb-rg-single-team',
			));
			return sprintf(
				'<section %1$s><div class="container">%2$s<div class="nimsb-rg-single-team__box"><p class="nimsb-rg-single-empty-preview">%3$s</p></div></div></section>',
				$wrapper_attributes,
				nimsb_rg_single_section_heading($lab_title, $title_suffix),
				esc_html__('No team members linked to this Research Group yet. Assign members in the SCF "Teams" field.', 'nimsb')
			);
		}
		if ($hide_when_empty) {
			return '';
		}
	}

	$cards_html    = '';
	$modals_html   = '';
	$has_any_modal = false;

	foreach ($member_ids as $member_id) {
		$member_name = get_the_title($member_id);
		$member_role = trim((string) nimsb_research_groups_get_field('role', $member_id));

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
		$modal_id      = $has_modal ? wp_unique_id('nimsb-rg-team-modal-') : '';

		if (function_exists('nimsb_team_members_render_photo')) {
			$photo_html       = nimsb_team_members_render_photo($member_id, $member_name, 'nimsb-rg-single-member__photo', 'medium_large');
			$modal_photo_html = nimsb_team_members_render_photo($member_id, $member_name, 'nimsb-team-modal__photo', 'medium_large');
		} else {
			$thumb_url        = (string) get_the_post_thumbnail_url($member_id, 'medium_large');
			$photo_html       = $thumb_url !== ''
				? sprintf('<img class="nimsb-rg-single-member__photo" src="%1$s" alt="%2$s" loading="lazy" decoding="async" />', esc_url($thumb_url), esc_attr($member_name))
				: '';
			$modal_photo_html = $thumb_url !== ''
				? sprintf('<img class="nimsb-team-modal__photo" src="%1$s" alt="%2$s" loading="lazy" decoding="async" />', esc_url($thumb_url), esc_attr($member_name))
				: '';
		}

		$card_inner = '<div class="nimsb-rg-single-member__media">' . $photo_html . '</div>'
			. '<div class="nimsb-rg-single-member__body">'
			. '<div class="nimsb-rg-single-member__info">'
			. ($member_name !== '' ? '<p class="nimsb-rg-single-member__name">' . esc_html($member_name) . '</p>' : '')
			. ($member_role !== '' ? '<p class="nimsb-rg-single-member__role">' . esc_html($member_role) . '</p>' : '')
			. '</div>'
			. ($has_modal ? '<span class="nimsb-rg-single-member__plus" aria-hidden="true">' . nimsb_rg_single_plus_svg() . '</span>' : '')
			. '</div>';

		if ($has_modal && !$is_editor_preview) {
			$has_any_modal = true;
			$aria_label    = sprintf(
				/* translators: %s: Team member name. */
				__('Open %s profile', 'nimsb'),
				$member_name
			);
			$cards_html .= sprintf(
				'<button type="button" class="nimsb-rg-single-member nimsb-rg-single-member--interactive" data-nimsb-team-modal-trigger="%1$s" aria-haspopup="dialog" aria-controls="%1$s" aria-label="%2$s">%3$s</button>',
				esc_attr($modal_id),
				esc_attr($aria_label),
				$card_inner
			);

			$modals_html .= nimsb_rg_single_render_bio_modal(array(
				'id'           => $modal_id,
				'photo_html'   => $modal_photo_html,
				'name'         => $member_name,
				'role'         => $member_role,
				'links'        => $contact_links,
				'bio_html'     => $bio_html,
				'show_pattern' => $show_pattern,
			));
		} else {
			$cards_html .= sprintf(
				'<article class="nimsb-rg-single-member%1$s">%2$s</article>',
				$has_modal ? ' nimsb-rg-single-member--interactive' : '',
				$card_inner
			);
		}
	}

	if ($has_any_modal && !is_admin()) {
		wp_enqueue_script('nimsb-team-members-view');
	}

	$extra_attrs = array(
		'class' => 'nimsb-rg-single-section nimsb-rg-single-team',
	);
	if ($show_pattern && $has_any_modal && !$is_editor_preview && function_exists('nimsb_team_members_pattern_urls')) {
		$extra_attrs['data-nimsb-team-patterns'] = wp_json_encode(nimsb_team_members_pattern_urls());
	}

	$wrapper_attributes = get_block_wrapper_attributes($extra_attrs);

	$box_html = '';
	if ($cards_html !== '') {
		$subtitle_html = $subtitle !== ''
			? '<h3 class="nimsb-rg-single-team__subtitle">' . esc_html($subtitle) . '</h3>'
			: '';
		$box_html = '<div class="nimsb-rg-single-team__box">'
			. $subtitle_html
			. '<div class="nimsb-rg-single-team__grid">' . $cards_html . '</div>'
			. '</div>';
	}

	return sprintf(
		'<section %1$s><div class="container">%2$s%3$s</div>%4$s</section>',
		$wrapper_attributes,
		nimsb_rg_single_section_heading($lab_title, $title_suffix),
		$box_html,
		$modals_html
	);
}

/**
 * Render callback for `nimsb/research-group-publications`.
 *
 * @param array<string, mixed> $attributes
 */
function nimsb_render_rg_single_publications_block(array $attributes, string $content = '', ?WP_Block $block = null): string
{
	$is_editor_preview = defined('REST_REQUEST') && REST_REQUEST;
	$post_id           = nimsb_rg_single_resolve_post_id($block, $is_editor_preview);

	$title_suffix    = (string) ($attributes['titleSuffix'] ?? __('Selected Publications', 'nimsb'));
	$hide_when_empty = array_key_exists('hideWhenEmpty', $attributes) ? (bool) $attributes['hideWhenEmpty'] : true;

	$lab_title    = $post_id > 0 ? get_the_title($post_id) : __('Research Group', 'nimsb');
	$lab_about    = $post_id > 0 ? nimsb_research_groups_get_field('lab_about', $post_id) : array();
	$publications = (is_array($lab_about) && !empty($lab_about['publications']) && is_array($lab_about['publications']))
		? $lab_about['publications']
		: array();

	$allowed_html = array(
		'p'      => array(),
		'br'     => array(),
		'strong' => array(),
		'b'      => array(),
		'em'     => array(),
		'i'      => array(),
		'sub'    => array(),
		'sup'    => array(),
		'a'      => array(
			'href'   => array(),
			'target' => array(),
			'rel'    => array(),
		),
	);

	$items_html = '';
	foreach ($publications as $row) {
		$raw_pub = is_array($row) ? trim((string) ($row['publication'] ?? '')) : '';
		if ($raw_pub === '') {
			continue;
		}
		$items_html .= '<li class="nimsb-rg-single-publications__item">' . wp_kses($raw_pub, $allowed_html) . '</li>';
	}

	if ($items_html === '') {
		if ($is_editor_preview) {
			$wrapper_attributes = get_block_wrapper_attributes(array(
				'id'    => 'publications',
				'class' => 'nimsb-rg-single-section nimsb-rg-single-publications',
			));
			return sprintf(
				'<section %1$s><div class="container">%2$s<div class="nimsb-rg-single-publications__box"><p class="nimsb-rg-single-empty-preview">%3$s</p></div></div></section>',
				$wrapper_attributes,
				nimsb_rg_single_section_heading($lab_title, $title_suffix),
				esc_html__('No selected publications added to this Research Group yet. Add rows in SCF "Lab about → Publications".', 'nimsb')
			);
		}
		if ($hide_when_empty) {
			return '';
		}
	}

	$wrapper_attributes = get_block_wrapper_attributes(array(
		'id'    => 'publications',
		'class' => 'nimsb-rg-single-section nimsb-rg-single-publications',
	));

	$box_html = $items_html !== ''
		? '<div class="nimsb-rg-single-publications__box"><ul class="nimsb-rg-single-publications__list">' . $items_html . '</ul></div>'
		: '';

	return sprintf(
		'<section %1$s><div class="container">%2$s%3$s</div></section>',
		$wrapper_attributes,
		nimsb_rg_single_section_heading($lab_title, $title_suffix),
		$box_html
	);
}

/**
 * Registers the 4 Single Research Group dynamic blocks in `nimsb-layout`.
 */
function nimsb_register_rg_single_blocks(): void
{
	$theme_version = wp_get_theme()->get('Version');

	wp_register_script(
		'nimsb-research-group-single-editor',
		get_theme_file_uri('assets/js/research-group-single-blocks.js'),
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
	wp_set_script_translations('nimsb-research-group-single-editor', 'nimsb');

	register_block_type(
		'nimsb/research-group-header',
		array(
			'api_version'     => 3,
			'category'        => 'nimsb-layout',
			'editor_script'   => 'nimsb-research-group-single-editor',
			'uses_context'    => array('postId', 'postType'),
			'attributes'      => array(
				'backLabel' => array(
					'type'    => 'string',
					'default' => 'Back to Research Groups List',
				),
				'showResearchArea' => array(
					'type'    => 'boolean',
					'default' => true,
				),
				'showBackButton' => array(
					'type'    => 'boolean',
					'default' => true,
				),
				'showFeaturedImage' => array(
					'type'    => 'boolean',
					'default' => true,
				),
			),
			'supports'        => array(
				'anchor'          => true,
				'customClassName' => true,
				'html'            => false,
			),
			'render_callback' => 'nimsb_render_rg_single_header_block',
		)
	);

	register_block_type(
		'nimsb/research-group-about',
		array(
			'api_version'     => 3,
			'category'        => 'nimsb-layout',
			'editor_script'   => 'nimsb-research-group-single-editor',
			'uses_context'    => array('postId', 'postType'),
			'attributes'      => array(
				'titleSuffix' => array(
					'type'    => 'string',
					'default' => 'about',
				),
				'sendEmailLabel' => array(
					'type'    => 'string',
					'default' => 'Send Email',
				),
				'publicationsButtonLabel' => array(
					'type'    => 'string',
					'default' => 'Full list of publications',
				),
				'knowBetterButtonLabel' => array(
					'type'    => 'string',
					'default' => 'Know better our research',
				),
				'showPattern' => array(
					'type'    => 'boolean',
					'default' => true,
				),
			),
			'supports'        => array(
				'anchor'          => true,
				'customClassName' => true,
				'html'            => false,
			),
			'render_callback' => 'nimsb_render_rg_single_about_block',
		)
	);

	register_block_type(
		'nimsb/research-group-team',
		array(
			'api_version'     => 3,
			'category'        => 'nimsb-layout',
			'editor_script'   => 'nimsb-research-group-single-editor',
			'uses_context'    => array('postId', 'postType'),
			'attributes'      => array(
				'titleSuffix' => array(
					'type'    => 'string',
					'default' => 'team',
				),
				'subtitle' => array(
					'type'    => 'string',
					'default' => 'Meet Our Team',
				),
				'hideWhenEmpty' => array(
					'type'    => 'boolean',
					'default' => true,
				),
				'showPattern' => array(
					'type'    => 'boolean',
					'default' => true,
				),
			),
			'supports'        => array(
				'anchor'          => true,
				'customClassName' => true,
				'html'            => false,
			),
			'render_callback' => 'nimsb_render_rg_single_team_block',
		)
	);

	register_block_type(
		'nimsb/research-group-publications',
		array(
			'api_version'     => 3,
			'category'        => 'nimsb-layout',
			'editor_script'   => 'nimsb-research-group-single-editor',
			'uses_context'    => array('postId', 'postType'),
			'attributes'      => array(
				'titleSuffix' => array(
					'type'    => 'string',
					'default' => 'Selected Publications',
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
			'render_callback' => 'nimsb_render_rg_single_publications_block',
		)
	);
}
add_action('init', 'nimsb_register_rg_single_blocks');
