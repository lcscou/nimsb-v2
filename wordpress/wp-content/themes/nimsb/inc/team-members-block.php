<?php

/**
 * Returns the 6 decorative SVG pattern URLs used randomly in the Team Member modal.
 *
 * @return string[]
 */
function nimsb_team_members_pattern_urls(): array
{
	$patterns = array();
	for ($i = 1; $i <= 6; $i++) {
		$patterns[] = get_theme_file_uri('assets/images/patterns/pattern-' . $i . '.svg');
	}
	return $patterns;
}

/**
 * Returns one random decorative pattern URL from the 6 theme pattern SVGs.
 */
function nimsb_team_members_random_pattern(): string
{
	$patterns = nimsb_team_members_pattern_urls();
	return $patterns[wp_rand(0, count($patterns) - 1)];
}

/**
 * Returns color presets matching the legacy Leadership & Organization cards.
 *
 * @return array<string, array<string, string>>
 */
function nimsb_team_members_color_presets(): array
{
	return array(
		'lilac' => array(
			'label'              => __('Lilac (Board of Directors)', 'nimsb'),
			'cardBackgroundColor' => '#DDB5FA',
			'cardTextColor'       => '#5462E6',
			'cardHoverTextColor'  => '#FFFFFF',
		),
		'secondary-blue' => array(
			'label'              => __('Secondary Blue (Coordination / Supervisory)', 'nimsb'),
			'cardBackgroundColor' => '#5462E6',
			'cardTextColor'       => '#FFFFFF',
			'cardHoverTextColor'  => '#DDB5FA',
		),
		'custom' => array(
			'label' => __('Custom', 'nimsb'),
		),
	);
}

/**
 * Reads an SCF/ACF field value with a safe post meta fallback.
 *
 * @return mixed
 */
function nimsb_team_members_get_field(string $field_name, int $post_id)
{
	if (function_exists('get_field')) {
		return get_field($field_name, $post_id);
	}
	return get_post_meta($post_id, $field_name, true);
}

/**
 * Resolves the fallback avatar URL based on the member's `avatar` field.
 */
function nimsb_team_members_avatar_fallback_url(string $avatar): string
{
	$map = array(
		'female' => 'avatar-female.png',
		'group'  => 'avatar_group.png',
	);
	$file = $map[strtolower(trim($avatar))] ?? 'avatar-male.png';
	return get_theme_file_uri('assets/images/avatars/' . $file);
}

/**
 * Sanitizes an HTTP(S) URL or returns an empty string.
 */
function nimsb_team_members_sanitize_http_url(string $raw_url): string
{
	$url = trim($raw_url);
	if ($url === '') {
		return '';
	}
	$scheme = strtolower((string) wp_parse_url($url, PHP_URL_SCHEME));
	if (!in_array($scheme, array('http', 'https'), true)) {
		return '';
	}
	return esc_url($url, array('http', 'https'));
}

/**
 * Normalizes an ORCID value (either a full URL or an ORCID identifier like 0000-0001-2345-6789).
 */
function nimsb_team_members_normalize_orcid(string $raw_orcid): string
{
	$value = trim($raw_orcid);
	if ($value === '') {
		return '';
	}
	if (preg_match('#^https?://#i', $value)) {
		return nimsb_team_members_sanitize_http_url($value);
	}
	$clean_id = preg_replace('/[^0-9Xx-]/', '', $value);
	if ($clean_id === '') {
		return '';
	}
	return esc_url('https://orcid.org/' . $clean_id, array('https'));
}

/**
 * Extracts and sanitizes the member's optional profile/contact links.
 *
 * @return array<int, array<string, string>>
 */
function nimsb_team_members_collect_links(int $member_id): array
{
	$links = array();

	$orcid = nimsb_team_members_normalize_orcid((string) nimsb_team_members_get_field('orcid', $member_id));
	if ($orcid !== '') {
		$links[] = array(
			'type'     => 'orcid',
			'url'      => $orcid,
			'label'    => __('ORCID Profile', 'nimsb'),
			'icon'     => get_theme_file_uri('assets/images/icons/orcid-svgrepo-com.svg'),
			'external' => '1',
		);
	}

	$email = sanitize_email((string) nimsb_team_members_get_field('email', $member_id));
	if ($email !== '') {
		$links[] = array(
			'type'     => 'email',
			'url'      => 'mailto:' . $email,
			'label'    => __('Email', 'nimsb'),
			'icon'     => get_theme_file_uri('assets/images/icons/paper-plane-icon.svg'),
			'external' => '0',
		);
	}

	$linkedin = nimsb_team_members_sanitize_http_url((string) nimsb_team_members_get_field('linkedin', $member_id));
	if ($linkedin !== '') {
		$links[] = array(
			'type'     => 'linkedin',
			'url'      => $linkedin,
			'label'    => __('LinkedIn', 'nimsb'),
			'icon'     => get_theme_file_uri('assets/images/icons/brand-linkedin.svg'),
			'external' => '1',
		);
	}

	$cienciavitae_raw = nimsb_team_members_get_field('cienciavitae', $member_id);
	$cienciavitae_url = '';
	$cienciavitae_title = __('CiênciaVitae', 'nimsb');
	if (is_array($cienciavitae_raw)) {
		$cienciavitae_url = nimsb_team_members_sanitize_http_url((string) ($cienciavitae_raw['url'] ?? ''));
		if (!empty($cienciavitae_raw['title'])) {
			$cienciavitae_title = trim((string) $cienciavitae_raw['title']);
		}
	} elseif (is_string($cienciavitae_raw)) {
		$cienciavitae_url = nimsb_team_members_sanitize_http_url($cienciavitae_raw);
	}

	if ($cienciavitae_url !== '') {
		$links[] = array(
			'type'     => 'cienciavitae',
			'url'      => $cienciavitae_url,
			'label'    => $cienciavitae_title,
			'icon'     => '',
			'external' => '1',
		);
	}

	return $links;
}

/**
 * Registers the `nimsb/team-members` dynamic block and its scripts.
 */
function nimsb_team_members_register_block(): void
{
	$theme_version = wp_get_theme()->get('Version');

	wp_register_script(
		'nimsb-team-members-view',
		get_theme_file_uri('assets/js/team-members.js'),
		array(),
		$theme_version,
		true
	);

	wp_register_script(
		'nimsb-team-members-editor',
		get_theme_file_uri('assets/js/team-members-block.js'),
		array(
			'wp-blocks',
			'wp-block-editor',
			'wp-components',
			'wp-element',
			'wp-i18n',
			'wp-api-fetch',
			'wp-html-entities',
			'wp-server-side-render',
		),
		$theme_version,
		true
	);
	wp_set_script_translations('nimsb-team-members-editor', 'nimsb');

	$team_post_type = get_post_type_object('teams');
	$rest_base = ($team_post_type && !empty($team_post_type->rest_base))
		? $team_post_type->rest_base
		: 'teams';

	$config = array(
		'restBase' => $rest_base,
		'presets'  => nimsb_team_members_color_presets(),
	);
	wp_add_inline_script(
		'nimsb-team-members-editor',
		'window.nimsbTeamMembersConfig = ' . wp_json_encode($config) . ';',
		'before'
	);

	register_block_type('nimsb/team-members', array(
		'api_version'     => 3,
		'category'        => 'nimsb-layout',
		'editor_script'   => 'nimsb-team-members-editor',
		'attributes'      => array(
			'source' => array(
				'type'    => 'string',
				'enum'    => array('manual', 'all'),
				'default' => 'manual',
			),
			'memberIds' => array(
				'type'    => 'array',
				'items'   => array('type' => 'number'),
				'default' => array(),
			),
			'orderBy' => array(
				'type'    => 'string',
				'enum'    => array('title', 'menu_order', 'date'),
				'default' => 'title',
			),
			'order' => array(
				'type'    => 'string',
				'enum'    => array('ASC', 'DESC'),
				'default' => 'ASC',
			),
			'limit' => array(
				'type'    => 'number',
				'default' => 0,
			),
			'columns' => array(
				'type'    => 'number',
				'default' => 3,
			),
			'colorPreset' => array(
				'type'    => 'string',
				'enum'    => array('lilac', 'secondary-blue', 'custom'),
				'default' => 'lilac',
			),
			'cardBackgroundColor' => array(
				'type'    => 'string',
				'default' => '',
			),
			'cardTextColor' => array(
				'type'    => 'string',
				'default' => '',
			),
			'cardHoverTextColor' => array(
				'type'    => 'string',
				'default' => '',
			),
			'cardHoverBackgroundColor' => array(
				'type'    => 'string',
				'default' => '',
			),
			'modalBackgroundColor' => array(
				'type'    => 'string',
				'default' => '',
			),
			'modalTextColor' => array(
				'type'    => 'string',
				'default' => '',
			),
			'modalRoleColor' => array(
				'type'    => 'string',
				'default' => '',
			),
			'modalScrollbarThumbColor' => array(
				'type'    => 'string',
				'default' => '',
			),
			'cardRadius' => array(
				'type'    => 'number',
				'default' => 32,
			),
			'roleUppercase' => array(
				'type'    => 'boolean',
				'default' => false,
			),
			'grayscalePhoto' => array(
				'type'    => 'boolean',
				'default' => true,
			),
			'showContactLinks' => array(
				'type'    => 'boolean',
				'default' => true,
			),
			'showPattern' => array(
				'type'    => 'boolean',
				'default' => true,
			),
		),
		'supports'        => array(
			'align'           => array('wide', 'full'),
			'anchor'          => true,
			'customClassName' => true,
			'html'            => false,
		),
		'render_callback' => 'nimsb_render_team_members_block',
	));
}
add_action('init', 'nimsb_team_members_register_block');

/**
 * Resolves the list of published `teams` posts to render.
 *
 * @param array<string, mixed> $attributes
 * @return WP_Post[]
 */
function nimsb_team_members_query_posts(array $attributes): array
{
	$source = ($attributes['source'] ?? 'manual') === 'all' ? 'all' : 'manual';

	if ($source === 'manual') {
		$raw_ids = is_array($attributes['memberIds'] ?? null) ? $attributes['memberIds'] : array();
		$ids = array();
		foreach ($raw_ids as $id) {
			$int_id = absint($id);
			if ($int_id > 0 && !in_array($int_id, $ids, true)) {
				$ids[] = $int_id;
			}
		}

		if (empty($ids)) {
			return array();
		}

		$posts = get_posts(array(
			'post_type'              => 'teams',
			'post_status'            => 'publish',
			'post__in'               => $ids,
			'orderby'                => 'post__in',
			'posts_per_page'         => count($ids),
			'no_found_rows'          => true,
			'update_post_term_cache' => false,
		));

		return is_array($posts) ? $posts : array();
	}

	$allowed_orderby = array('title', 'menu_order', 'date');
	$orderby = in_array($attributes['orderBy'] ?? 'title', $allowed_orderby, true)
		? $attributes['orderBy']
		: 'title';
	$order = strtoupper((string) ($attributes['order'] ?? 'ASC')) === 'DESC' ? 'DESC' : 'ASC';
	$limit = absint($attributes['limit'] ?? 0);
	$posts_per_page = $limit > 0 ? min($limit, 100) : 100;

	$posts = get_posts(array(
		'post_type'              => 'teams',
		'post_status'            => 'publish',
		'orderby'                => $orderby,
		'order'                  => $order,
		'posts_per_page'         => $posts_per_page,
		'no_found_rows'          => true,
		'update_post_term_cache' => false,
	));

	return is_array($posts) ? $posts : array();
}

/**
 * Renders the photo `<img>` for a team member card or modal.
 */
function nimsb_team_members_render_photo(int $member_id, string $member_name, string $class_name, string $size): string
{
	$thumb_id = (int) get_post_thumbnail_id($member_id);
	if ($thumb_id > 0) {
		$img_html = wp_get_attachment_image(
			$thumb_id,
			$size,
			false,
			array(
				'class'    => $class_name,
				'alt'      => $member_name,
				'loading'  => 'lazy',
				'decoding' => 'async',
			)
		);
		if ($img_html !== '') {
			return $img_html;
		}
	}

	$avatar = (string) nimsb_team_members_get_field('avatar', $member_id);
	$fallback_url = nimsb_team_members_avatar_fallback_url($avatar);

	return sprintf(
		'<img class="%1$s" src="%2$s" alt="%3$s" loading="lazy" decoding="async" />',
		esc_attr($class_name),
		esc_url($fallback_url),
		esc_attr($member_name)
	);
}

/**
 * Renders the thick rounded `+` SVG matching the legacy leadership cards.
 */
function nimsb_team_members_plus_svg(): string
{
	return '<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 37 36" fill="none" aria-hidden="true" focusable="false">'
		. '<path d="M1.95605 18.0312L35.7506 17.8846" stroke="currentColor" stroke-width="10" stroke-linecap="round"></path>'
		. '<path d="M18.7783 1.20898L18.9275 35.0009" stroke="currentColor" stroke-width="10" stroke-linecap="round"></path>'
		. '</svg>';
}

/**
 * Renders the modal close (`X`) SVG matching the legacy Bootstrap modal close icon.
 */
function nimsb_team_members_close_svg(): string
{
	return '<svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 16 16" fill="currentColor" aria-hidden="true" focusable="false">'
		. '<path d="M4.646 4.646a.5.5 0 0 1 .708 0L8 7.293l2.646-2.647a.5.5 0 0 1 .708.708L8.707 8l2.647 2.646a.5.5 0 0 1-.708.708L8 8.707l-2.646 2.647a.5.5 0 0 1-.708-.708L7.293 8 4.646 5.354a.5.5 0 0 1 0-.708"/>'
		. '</svg>';
}

/**
 * Renders the `nimsb/team-members` block on the frontend and in editor SSR previews.
 *
 * @param array<string, mixed> $attributes
 */
function nimsb_render_team_members_block(array $attributes): string
{
	static $rendering_member_ids = array();

	$is_editor_preview = defined('REST_REQUEST') && REST_REQUEST;
	$members = nimsb_team_members_query_posts($attributes);

	if (empty($members)) {
		if ($is_editor_preview) {
			return '<div class="nimsb-team-members nimsb-team-members--empty"><p>'
				. esc_html__('No published team members found for the current selection.', 'nimsb')
				. '</p></div>';
		}
		return '';
	}

	$columns = max(1, min(4, (int) ($attributes['columns'] ?? 3)));
	$preset = in_array($attributes['colorPreset'] ?? 'lilac', array('lilac', 'secondary-blue', 'custom'), true)
		? $attributes['colorPreset']
		: 'lilac';
	$card_radius = max(0, min(60, (int) ($attributes['cardRadius'] ?? 32)));
	$role_uppercase = !empty($attributes['roleUppercase']);
	$grayscale_photo = array_key_exists('grayscalePhoto', $attributes) ? (bool) $attributes['grayscalePhoto'] : true;
	$show_contact_links = array_key_exists('showContactLinks', $attributes) ? (bool) $attributes['showContactLinks'] : true;
	$show_pattern = array_key_exists('showPattern', $attributes) ? (bool) $attributes['showPattern'] : true;

	$card_bg = sanitize_hex_color((string) ($attributes['cardBackgroundColor'] ?? '')) ?: '';
	$card_text = sanitize_hex_color((string) ($attributes['cardTextColor'] ?? '')) ?: '';
	$card_hover_text = sanitize_hex_color((string) ($attributes['cardHoverTextColor'] ?? '')) ?: '';
	$card_hover_bg = sanitize_hex_color((string) ($attributes['cardHoverBackgroundColor'] ?? '')) ?: '';
	$modal_bg = sanitize_hex_color((string) ($attributes['modalBackgroundColor'] ?? '')) ?: '';
	$modal_text = sanitize_hex_color((string) ($attributes['modalTextColor'] ?? '')) ?: '';
	$modal_role = sanitize_hex_color((string) ($attributes['modalRoleColor'] ?? '')) ?: '';
	$modal_scrollbar = sanitize_hex_color((string) ($attributes['modalScrollbarThumbColor'] ?? '')) ?: '';

	$wrapper_styles = array(
		'--nimsb-team-cols:' . $columns,
		'--nimsb-team-card-radius:' . $card_radius . 'px',
	);
	if ($card_bg !== '') {
		$wrapper_styles[] = '--nimsb-team-card-bg:' . $card_bg;
	}
	if ($card_text !== '') {
		$wrapper_styles[] = '--nimsb-team-card-text:' . $card_text;
	}
	if ($card_hover_text !== '') {
		$wrapper_styles[] = '--nimsb-team-card-hover-text:' . $card_hover_text;
	}
	if ($card_hover_bg !== '') {
		$wrapper_styles[] = '--nimsb-team-card-hover-bg:' . $card_hover_bg;
	}

	$modal_styles = array();
	if ($modal_bg !== '') {
		$wrapper_styles[] = '--nimsb-team-modal-bg:' . $modal_bg;
		$modal_styles[]   = '--nimsb-team-modal-bg:' . $modal_bg;
	}
	if ($modal_text !== '') {
		$wrapper_styles[] = '--nimsb-team-modal-text:' . $modal_text;
		$modal_styles[]   = '--nimsb-team-modal-text:' . $modal_text;
	}
	if ($modal_role !== '') {
		$wrapper_styles[] = '--nimsb-team-modal-role:' . $modal_role;
		$modal_styles[]   = '--nimsb-team-modal-role:' . $modal_role;
	}
	if ($modal_scrollbar !== '') {
		$wrapper_styles[] = '--nimsb-team-modal-scrollbar:' . $modal_scrollbar;
		$modal_styles[]   = '--nimsb-team-modal-scrollbar:' . $modal_scrollbar;
	}

	$wrapper_classes = array(
		'nimsb-team-members',
		'nimsb-team-members--cols-' . $columns,
		'nimsb-team-members--preset-' . $preset,
	);
	if ($role_uppercase) {
		$wrapper_classes[] = 'is-role-uppercase';
	}
	if ($grayscale_photo) {
		$wrapper_classes[] = 'is-grayscale';
	}

	$extra_attrs = array(
		'class' => implode(' ', $wrapper_classes),
		'style' => implode(';', $wrapper_styles),
	);
	if ($show_pattern && !$is_editor_preview) {
		$extra_attrs['data-nimsb-team-patterns'] = wp_json_encode(nimsb_team_members_pattern_urls());
	}

	$wrapper_attributes = get_block_wrapper_attributes($extra_attrs);
	$has_any_modal = false;
	$items_html = '';
	$modals_html = '';

	foreach ($members as $member) {
		$member_id = (int) $member->ID;
		$member_name = get_the_title($member_id);
		$member_role = trim((string) nimsb_team_members_get_field('role', $member_id));

		$bio_html = '';
		if (!isset($rendering_member_ids[$member_id])) {
			$rendering_member_ids[$member_id] = true;
			$raw_content = (string) get_post_field('post_content', $member_id);
			if (trim($raw_content) !== '') {
				$bio_html = (string) apply_filters('the_content', $raw_content);
			}
			unset($rendering_member_ids[$member_id]);
		}

		$has_bio = trim(wp_strip_all_tags($bio_html)) !== '';
		$contact_links = $show_contact_links ? nimsb_team_members_collect_links($member_id) : array();
		$has_modal = $has_bio || !empty($contact_links);

		$modal_id = $has_modal ? wp_unique_id('nimsb-team-modal-') : '';
		$modal_title_id = $has_modal ? $modal_id . '-title' : '';

		$card_photo_html = '<div class="nimsb-team-card__media">'
			. nimsb_team_members_render_photo($member_id, $member_name, 'nimsb-team-card__photo', 'large')
			. '</div>';

		$card_info_html = '<div class="nimsb-team-card__info">';
		if ($member_name !== '') {
			$card_info_html .= '<p class="nimsb-team-card__name">' . esc_html($member_name) . '</p>';
		}
		if ($member_role !== '') {
			$card_info_html .= '<p class="nimsb-team-card__role">' . esc_html($member_role) . '</p>';
		}
		$card_info_html .= '</div>';

		$plus_html = $has_modal
			? '<span class="nimsb-team-card__plus" aria-hidden="true">' . nimsb_team_members_plus_svg() . '</span>'
			: '';

		$card_inner_html = $card_photo_html
			. '<div class="nimsb-team-card__body">'
			. $card_info_html
			. $plus_html
			. '</div>';

		$card_classes = 'nimsb-team-card' . ($has_modal ? ' nimsb-team-card--interactive' : '');

		if ($has_modal && !$is_editor_preview) {
			$has_any_modal = true;
			$aria_label = sprintf(
				/* translators: %s: Team member name. */
				__('Open %s profile', 'nimsb'),
				$member_name
			);
			$card_html = sprintf(
				'<button type="button" class="%1$s" data-nimsb-team-modal-trigger="%2$s" aria-haspopup="dialog" aria-controls="%2$s" aria-label="%3$s">%4$s</button>',
				esc_attr($card_classes),
				esc_attr($modal_id),
				esc_attr($aria_label),
				$card_inner_html
			);
		} else {
			$card_html = sprintf(
				'<article class="%1$s">%2$s</article>',
				esc_attr($card_classes),
				$card_inner_html
			);
		}

		$items_html .= '<div class="nimsb-team-members__item">' . $card_html . '</div>';

		if ($has_modal && !$is_editor_preview) {
			$modal_photo_html = nimsb_team_members_render_photo($member_id, $member_name, 'nimsb-team-modal__photo', 'medium_large');

			$links_html = '';
			if (!empty($contact_links)) {
				$links_html .= '<div class="nimsb-team-modal__links">';
				foreach ($contact_links as $link) {
					$target_attrs = $link['external'] === '1'
						? ' target="_blank" rel="noopener noreferrer"'
						: '';
					if ($link['type'] === 'orcid') {
						$links_html .= sprintf(
							'<a class="nimsb-team-modal__link nimsb-team-modal__link--orcid" href="%1$s" title="%2$s" aria-label="%2$s"%3$s><img src="%4$s" alt="" aria-hidden="true" loading="lazy" decoding="async" /></a>',
							esc_url($link['url']),
							esc_attr($link['label']),
							$target_attrs,
							esc_url($link['icon'])
						);
					} elseif ($link['type'] === 'email' || $link['type'] === 'linkedin') {
						$links_html .= sprintf(
							'<a class="nimsb-team-modal__link nimsb-team-modal__link--badge" href="%1$s" title="%2$s" aria-label="%2$s"%3$s><img src="%4$s" alt="" aria-hidden="true" loading="lazy" decoding="async" /></a>',
							esc_url($link['url']),
							esc_attr($link['label']),
							$target_attrs,
							esc_url($link['icon'])
						);
					} else {
						$links_html .= sprintf(
							'<a class="nimsb-team-modal__link nimsb-team-modal__link--pill" href="%1$s" title="%2$s"%3$s>%4$s</a>',
							esc_url($link['url']),
							esc_attr($link['label']),
							$target_attrs,
							esc_html($link['label'])
						);
					}
				}
				$links_html .= '</div>';
			}

			$pattern_html = '';
			if ($show_pattern) {
				$pattern_html = sprintf(
					'<img class="nimsb-team-modal__pattern" src="%s" alt="" aria-hidden="true" loading="lazy" decoding="async" />',
					esc_url(nimsb_team_members_random_pattern())
				);
			}

			$modal_classes = 'nimsb-team-modal' . ($grayscale_photo ? ' is-grayscale' : '');
			$modal_style_attr = !empty($modal_styles)
				? ' style="' . esc_attr(implode(';', $modal_styles)) . '"'
				: '';

			$modals_html .= sprintf(
				'<dialog id="%1$s" class="%2$s" aria-modal="true" aria-labelledby="%3$s"%4$s>'
				. '<div class="nimsb-team-modal__content">'
				. '<div class="nimsb-team-modal__header">'
				. '<button type="button" class="nimsb-team-modal__close" data-nimsb-team-modal-close aria-label="%5$s">%6$s</button>'
				. '</div>'
				. '<div class="nimsb-team-modal__body">'
				. '<div class="nimsb-team-modal__top">'
				. '<div class="nimsb-team-modal__meta">'
				. '%7$s'
				. '<div class="nimsb-team-modal__identity">'
				. '<h2 id="%3$s" class="nimsb-team-modal__name">%8$s</h2>'
				. '%9$s'
				. '</div>'
				. '%10$s'
				. '</div>'
				. '%11$s'
				. '</div>'
				. '%12$s'
				. '</div>'
				. '</div>'
				. '</dialog>',
				esc_attr($modal_id),
				esc_attr($modal_classes),
				esc_attr($modal_title_id),
				$modal_style_attr,
				esc_attr__('Close profile dialog', 'nimsb'),
				nimsb_team_members_close_svg(),
				$modal_photo_html,
				esc_html($member_name),
				$member_role !== '' ? '<p class="nimsb-team-modal__role">' . esc_html($member_role) . '</p>' : '',
				$links_html,
				$pattern_html,
				$has_bio ? '<div class="nimsb-team-modal__bio">' . wp_kses_post($bio_html) . '</div>' : ''
			);
		}
	}

	if ($has_any_modal && !is_admin()) {
		wp_enqueue_script('nimsb-team-members-view');
	}

	return sprintf(
		'<div %1$s><div class="nimsb-team-members__grid">%2$s</div>%3$s</div>',
		$wrapper_attributes,
		$items_html,
		$modals_html
	);
}
