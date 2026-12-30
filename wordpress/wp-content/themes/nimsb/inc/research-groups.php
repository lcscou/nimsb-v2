<?php

/**
 * Research Groups blocks and archive support:
 * - `nimsb/research-group-card`: reusable card block (standalone or inside Query Loop)
 * - `nimsb/research-groups`: filterable directory with Joining Soon conditional sections
 * - Public REST endpoint `nimsb/v1/research-groups` for live AJAX filtering
 *
 * @package NIMSB
 */

if (!defined('ABSPATH')) {
	exit;
}

/**
 * Reads an SCF/ACF field value with a safe post meta fallback.
 *
 * @return mixed
 */
function nimsb_research_groups_get_field(string $field_name, int $post_id)
{
	if (function_exists('get_field')) {
		return get_field($field_name, $post_id);
	}
	return get_post_meta($post_id, $field_name, true);
}

/**
 * Allowed location filter choices matching the SCF `location` select field.
 *
 * @return array<string, string>
 */
function nimsb_research_groups_location_choices(): array
{
	return array(
		'lisbon' => __('Lisbon', 'nimsb'),
		'oeiras' => __('Oeiras', 'nimsb'),
		'other'  => __('Other', 'nimsb'),
	);
}

/**
 * Returns the inline chevron-right SVG matching the reference card icon.
 */
function nimsb_research_groups_chevron_svg(): string
{
	return '<svg class="nimsb-rg-card__chevron" width="24" height="20" viewBox="0 0 294 485" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true" focusable="false">'
		. '<path d="M52.8316 484.673C40.1316 484.673 27.4399 479.873 17.6899 470.24C-1.95173 450.832 -2.1434 419.173 17.2649 399.532L172.682 242.223L14.7733 85.4816C-4.8184 66.0316 -4.9434 34.3732 14.5149 14.7732C33.9733 -4.82676 65.6316 -4.93509 85.2233 14.5149L278.532 206.398C298.098 225.823 298.257 257.415 278.873 277.023L88.3983 469.815C78.6233 479.715 65.7233 484.673 52.8316 484.673Z" fill="currentColor"/>'
		. '</svg>';
}

/**
 * Returns the search magnifying-glass inline SVG for the lab name filter input.
 */
function nimsb_research_groups_search_icon_svg(): string
{
	return '<svg class="nimsb-research-groups__search-icon" width="16" height="16" viewBox="0 0 16 16" fill="currentColor" xmlns="http://www.w3.org/2000/svg" aria-hidden="true" focusable="false">'
		. '<path d="M11.742 10.344a6.5 6.5 0 1 0-1.397 1.398h-.001q.044.06.098.115l3.85 3.85a1 1 0 0 0 1.415-1.414l-3.85-3.85a1 1 0 0 0-.115-.1zM12 6.5a5.5 5.5 0 1 1-11 0 5.5 5.5 0 0 1 11 0"/>'
		. '</svg>';
}

/**
 * Returns the counterclockwise reset inline SVG for the clear filters button.
 */
function nimsb_research_groups_reset_icon_svg(): string
{
	return '<svg width="19" height="19" viewBox="0 0 16 16" fill="currentColor" xmlns="http://www.w3.org/2000/svg" aria-hidden="true" focusable="false">'
		. '<path fill-rule="evenodd" d="M8 3a5 5 0 1 1-4.546 2.914.5.5 0 0 0-.908-.417A6 6 0 1 0 8 2z"/>'
		. '<path d="M8 4.466V.534a.25.25 0 0 0-.41-.192L5.23 2.308a.25.25 0 0 0 0 .384l2.36 1.966A.25.25 0 0 0 8 4.466"/>'
		. '</svg>';
}

/**
 * Resolves the card media data for a Research Group post.
 * Reads SCF `lab_about.profile_image` first, falling back to the post featured image.
 *
 * @return array{url: string, alt: string, id: int}|null
 */
function nimsb_research_groups_get_card_image(int $post_id): ?array
{
	$title     = trim(wp_strip_all_tags((string) get_the_title($post_id)));
	$lab_about = nimsb_research_groups_get_field('lab_about', $post_id);
	$raw_image = is_array($lab_about) ? ($lab_about['profile_image'] ?? null) : null;

	if (!$raw_image) {
		$raw_image = get_post_meta($post_id, 'lab_about_profile_image', true);
	}

	if (is_array($raw_image) && !empty($raw_image['url'])) {
		$alt = trim((string) ($raw_image['alt'] ?? ''));
		return array(
			'url' => (string) $raw_image['url'],
			'alt' => $alt !== '' ? $alt : $title,
			'id'  => absint($raw_image['ID'] ?? $raw_image['id'] ?? 0),
		);
	}

	if (is_numeric($raw_image) && (int) $raw_image > 0) {
		$attachment_id = (int) $raw_image;
		$url           = wp_get_attachment_image_url($attachment_id, 'large');
		if ($url) {
			$alt = trim((string) get_post_meta($attachment_id, '_wp_attachment_image_alt', true));
			return array(
				'url' => $url,
				'alt' => $alt !== '' ? $alt : $title,
				'id'  => $attachment_id,
			);
		}
	}

	if (is_string($raw_image) && trim($raw_image) !== '') {
		return array(
			'url' => trim($raw_image),
			'alt' => $title,
			'id'  => 0,
		);
	}

	$thumb_id = (int) get_post_thumbnail_id($post_id);
	if ($thumb_id > 0) {
		$url = wp_get_attachment_image_url($thumb_id, 'large');
		if ($url) {
			$alt = trim((string) get_post_meta($thumb_id, '_wp_attachment_image_alt', true));
			return array(
				'url' => $url,
				'alt' => $alt !== '' ? $alt : $title,
				'id'  => $thumb_id,
			);
		}
	}

	return null;
}

/**
 * Returns a comma-separated list of `research-area` term names for a Research Group.
 */
function nimsb_research_groups_get_areas_label(int $post_id): string
{
	$terms = get_the_terms($post_id, 'research-area');
	if (!$terms || is_wp_error($terms)) {
		return '';
	}

	$names = array_filter(
		array_map(
			static function ($term): string {
				return is_object($term) && isset($term->name) ? trim((string) $term->name) : '';
			},
			$terms
		)
	);

	return implode(', ', $names);
}

/**
 * Renders a single Research Group card matching the reference markup and hover interaction.
 *
 * @param WP_Post|int          $post    Post object or ID.
 * @param array<string, mixed> $options Rendering options.
 */
function nimsb_render_research_group_card_html($post, array $options = array()): string
{
	$post_obj = $post instanceof WP_Post ? $post : get_post((int) $post);
	if (!$post_obj instanceof WP_Post) {
		return '';
	}

	$post_id = (int) $post_obj->ID;
	$title   = get_the_title($post_id);

	$allowed_tags = array('h2', 'h3', 'h4', 'p');
	$heading_tag  = in_array($options['headingTag'] ?? 'h2', $allowed_tags, true)
		? (string) $options['headingTag']
		: 'h2';

	$show_area    = array_key_exists('showResearchArea', $options) ? (bool) $options['showResearchArea'] : true;
	$link_to_post = array_key_exists('linkToPost', $options) ? (bool) $options['linkToPost'] : true;
	$is_preview   = !empty($options['isEditorPreview']);

	$image      = nimsb_research_groups_get_card_image($post_id);
	$area_label = $show_area ? nimsb_research_groups_get_areas_label($post_id) : '';
	$permalink  = $link_to_post ? (string) get_permalink($post_id) : '';

	$style_vars = array();
	if (isset($options['cardHeight']) && (int) $options['cardHeight'] > 0) {
		$height = max(240, min(680, (int) $options['cardHeight']));
		if ($height !== 420) {
			$style_vars[] = '--nimsb-rg-card-height:' . $height . 'px';
		}
	}
	if (isset($options['cardRadius']) && (int) $options['cardRadius'] >= 0) {
		$radius = max(0, min(60, (int) $options['cardRadius']));
		if ($radius !== 30) {
			$style_vars[] = '--nimsb-rg-card-radius:' . $radius . 'px';
		}
	}

	$classes = array('nimsb-rg-card');
	if ($area_label !== '') {
		$classes[] = 'has-research-area';
	}
	if (!empty($options['extraClass']) && is_string($options['extraClass'])) {
		$classes[] = trim($options['extraClass']);
	}

	if ($image && !empty($image['url'])) {
		if (!empty($image['id'])) {
			$media_inner = wp_get_attachment_image(
				(int) $image['id'],
				'large',
				false,
				array(
					'class'    => 'nimsb-rg-card__image',
					'alt'      => $image['alt'],
					'loading'  => 'lazy',
					'decoding' => 'async',
				)
			);
			if ($media_inner === '') {
				$media_inner = sprintf(
					'<img class="nimsb-rg-card__image" src="%1$s" alt="%2$s" loading="lazy" decoding="async" />',
					esc_url($image['url']),
					esc_attr($image['alt'])
				);
			}
		} else {
			$media_inner = sprintf(
				'<img class="nimsb-rg-card__image" src="%1$s" alt="%2$s" loading="lazy" decoding="async" />',
				esc_url($image['url']),
				esc_attr($image['alt'])
			);
		}
	} else {
		$media_inner = '<div class="nimsb-rg-card__image nimsb-rg-card__image--placeholder" aria-hidden="true"></div>';
	}

	$area_html = $area_label !== ''
		? sprintf('<p class="nimsb-rg-card__area">%s</p>', esc_html($area_label))
		: '';

	$inner_html = '<div class="nimsb-rg-card__media">' . $media_inner . '</div>'
		. '<div class="nimsb-rg-card__body">'
		. sprintf('<%1$s class="nimsb-rg-card__title">%2$s</%1$s>', $heading_tag, esc_html($title))
		. $area_html
		. '<span class="nimsb-rg-card__icon" aria-hidden="true">' . nimsb_research_groups_chevron_svg() . '</span>'
		. '</div>';

	$use_block_wrapper = !empty($options['useBlockWrapper']);
	$extra_attrs       = array(
		'class' => implode(' ', $classes),
	);
	if (!empty($style_vars)) {
		$extra_attrs['style'] = implode(';', $style_vars);
	}

	if ($link_to_post && $permalink !== '' && !$is_preview) {
		$extra_attrs['href'] = $permalink;
		$tag                 = 'a';
	} else {
		$tag = 'article';
		if ($is_preview) {
			$extra_attrs['tabindex'] = '0';
		}
	}

	if ($use_block_wrapper) {
		$attr_string = get_block_wrapper_attributes($extra_attrs);
		return sprintf('<%1$s %2$s>%3$s</%1$s>', $tag, $attr_string, $inner_html);
	}

	$attr_parts = array();
	foreach ($extra_attrs as $attr_name => $attr_value) {
		if ($attr_name === 'href') {
			$attr_parts[] = sprintf('href="%s"', esc_url((string) $attr_value));
		} else {
			$attr_parts[] = sprintf('%s="%s"', esc_attr($attr_name), esc_attr((string) $attr_value));
		}
	}

	return sprintf('<%1$s %2$s>%3$s</%1$s>', $tag, implode(' ', $attr_parts), $inner_html);
}

/**
 * Parses filter values from the current GET request.
 *
 * @return array{name: string, research_area: string, location: string}
 */
function nimsb_research_groups_filters_from_request(): array
{
	// phpcs:ignore WordPress.Security.NonceVerification.Recommended
	$request = wp_unslash($_GET);

	return array(
		'name'          => isset($request['name']) ? sanitize_text_field((string) $request['name']) : '',
		'research_area' => isset($request['research_area']) ? sanitize_title((string) $request['research_area']) : '',
		'location'      => isset($request['location']) ? sanitize_key((string) $request['location']) : '',
	);
}

/**
 * Returns whether any user filter is currently active.
 *
 * @param array{name?: string, research_area?: string, location?: string} $filters
 */
function nimsb_research_groups_has_active_filters(array $filters): bool
{
	return !empty($filters['name']) || !empty($filters['research_area']) || !empty($filters['location']);
}

/**
 * Restricts lab name search to `post_title` only, matching the reference behavior.
 */
function nimsb_research_groups_title_search_where(string $where, WP_Query $wp_query): string
{
	global $wpdb;

	$term = $wp_query->get('nimsb_rg_name_search');
	if (!is_string($term) || $term === '') {
		return $where;
	}

	$like = '%' . $wpdb->esc_like($term) . '%';

	return $where . $wpdb->prepare(" AND {$wpdb->posts}.post_title LIKE %s", $like);
}

/**
 * Builds WP_Query arguments for listing Research Groups with filters and conditionals.
 *
 * @param array{name?: string, research_area?: string, location?: string} $filters
 * @param array<string, mixed>                                            $settings
 * @return array<string, mixed>
 */
function nimsb_research_groups_build_query_args(array $filters, array $settings = array()): array
{
	$filters = wp_parse_args(
		$filters,
		array(
			'name'          => '',
			'research_area' => '',
			'location'      => '',
		)
	);

	$allowed_orderby = array('title', 'order', 'date');
	$order_by        = in_array($settings['orderBy'] ?? 'title', $allowed_orderby, true)
		? (string) $settings['orderBy']
		: 'title';
	$order           = strtoupper((string) ($settings['order'] ?? 'ASC')) === 'DESC' ? 'DESC' : 'ASC';

	$query_args = array(
		'post_type'              => 'research-groups',
		'post_status'            => 'publish',
		'posts_per_page'         => -1,
		'no_found_rows'          => true,
		'update_post_meta_cache' => true,
		'update_post_term_cache' => true,
	);

	$meta_clauses = array();

	if ($order_by === 'order') {
		$meta_clauses['nimsb_order_clause'] = array(
			'relation' => 'OR',
			'nimsb_order_value' => array(
				'key'     => 'order',
				'compare' => 'EXISTS',
				'type'    => 'NUMERIC',
			),
			array(
				'key'     => 'order',
				'compare' => 'NOT EXISTS',
			),
		);
		$query_args['orderby'] = array(
			'nimsb_order_value' => $order,
			'title'             => 'ASC',
		);
	} else {
		$query_args['orderby'] = array(
			$order_by => $order,
		);
	}

	if ($filters['name'] !== '') {
		$query_args['nimsb_rg_name_search'] = $filters['name'];
	}

	if ($filters['research_area'] !== '') {
		$query_args['tax_query'] = array(
			array(
				'taxonomy' => 'research-area',
				'field'    => 'slug',
				'terms'    => $filters['research_area'],
			),
		);
	}

	$allowed_locations = array_keys(nimsb_research_groups_location_choices());
	if ($filters['location'] !== '' && in_array($filters['location'], $allowed_locations, true)) {
		$meta_clauses[] = array(
			'key'     => 'location',
			'value'   => $filters['location'],
			'compare' => '=',
		);
	}

	$joining_soon_filter = in_array($settings['joiningSoonFilter'] ?? 'all', array('all', 'current', 'joining_soon'), true)
		? (string) $settings['joiningSoonFilter']
		: 'all';

	if ($joining_soon_filter === 'joining_soon') {
		$meta_clauses[] = array(
			'key'     => 'joining_soon',
			'value'   => '1',
			'compare' => '=',
		);
	} elseif ($joining_soon_filter === 'current') {
		$meta_clauses[] = array(
			'relation' => 'OR',
			array(
				'key'     => 'joining_soon',
				'compare' => 'NOT EXISTS',
			),
			array(
				'key'     => 'joining_soon',
				'value'   => '1',
				'compare' => '!=',
			),
		);
	}

	if (!empty($meta_clauses)) {
		if (count($meta_clauses) > 1) {
			$meta_clauses['relation'] = 'AND';
		}
		$query_args['meta_query'] = $meta_clauses;
	}

	return $query_args;
}

/**
 * Executes the Research Groups WP_Query with title-only search filter support.
 *
 * @param array{name?: string, research_area?: string, location?: string} $filters
 * @param array<string, mixed>                                            $settings
 */
function nimsb_query_research_groups(array $filters = array(), array $settings = array()): WP_Query
{
	add_filter('posts_where', 'nimsb_research_groups_title_search_where', 10, 2);

	$query = new WP_Query(nimsb_research_groups_build_query_args($filters, $settings));

	remove_filter('posts_where', 'nimsb_research_groups_title_search_where', 10);

	return $query;
}

/**
 * Renders the Research Groups cards grid, including conditional Current / Joining Soon sections.
 *
 * @param array<string, mixed> $settings
 */
function nimsb_render_research_groups_results_html(WP_Query $query, array $settings = array()): string
{
	$group_joining_soon = array_key_exists('groupJoiningSoon', $settings) ? (bool) $settings['groupJoiningSoon'] : true;
	$current_heading    = trim((string) ($settings['currentSectionTitle'] ?? ''));
	$joining_heading    = trim((string) ($settings['joiningSoonSectionTitle'] ?? __('Joining Soon', 'nimsb')));
	$empty_message      = trim((string) ($settings['emptyMessage'] ?? __('No research groups found.', 'nimsb')));
	$show_research_area = array_key_exists('showResearchArea', $settings) ? (bool) $settings['showResearchArea'] : true;
	$card_height        = (int) ($settings['cardHeight'] ?? 420);
	$card_radius        = (int) ($settings['cardRadius'] ?? 30);
	$is_preview         = !empty($settings['isEditorPreview']);

	if (!$query->have_posts()) {
		$empty_text = $empty_message !== '' ? $empty_message : __('No research groups found.', 'nimsb');
		return '<p class="nimsb-research-groups__empty">' . esc_html($empty_text) . '</p>';
	}

	$current_posts      = array();
	$joining_soon_posts = array();

	foreach ($query->posts as $post_item) {
		$post_obj = $post_item instanceof WP_Post ? $post_item : get_post((int) $post_item);
		if (!$post_obj instanceof WP_Post) {
			continue;
		}

		$is_joining_soon = (bool) nimsb_research_groups_get_field('joining_soon', (int) $post_obj->ID);
		if ($group_joining_soon && $is_joining_soon) {
			$joining_soon_posts[] = $post_obj;
		} else {
			$current_posts[] = $post_obj;
		}
	}

	$card_options = array(
		'headingTag'       => 'h2',
		'showResearchArea' => $show_research_area,
		'linkToPost'       => true,
		'cardHeight'       => $card_height,
		'cardRadius'       => $card_radius,
		'isEditorPreview'  => $is_preview,
		'useBlockWrapper'  => false,
	);

	$has_joining_section = $group_joining_soon && !empty($joining_soon_posts);
	$html                = '';

	if ($has_joining_section) {
		$html .= '<div class="nimsb-research-groups__sections">';
	}

	if (!empty($current_posts)) {
		$html .= '<div class="nimsb-research-groups__section nimsb-research-groups__section--current">';
		if ($current_heading !== '') {
			$html .= '<h2 class="nimsb-research-groups__section-title">' . esc_html($current_heading) . '</h2>';
		}
		$html .= '<div class="nimsb-research-groups__grid">';
		foreach ($current_posts as $post_obj) {
			$html .= nimsb_render_research_group_card_html($post_obj, $card_options);
		}
		$html .= '</div></div>';
	}

	if ($has_joining_section) {
		$html .= '<div class="nimsb-research-groups__section nimsb-research-groups__section--joining-soon">';
		if ($joining_heading !== '') {
			$html .= '<h2 class="nimsb-research-groups__section-title">' . esc_html($joining_heading) . '</h2>';
		}
		$html .= '<div class="nimsb-research-groups__grid">';
		foreach ($joining_soon_posts as $post_obj) {
			$html .= nimsb_render_research_group_card_html($post_obj, $card_options);
		}
		$html .= '</div></div>';
	}

	if ($has_joining_section) {
		$html .= '</div>';
	}

	return $html;
}

/**
 * Render callback for `nimsb/research-group-card`.
 *
 * @param array<string, mixed> $attributes
 */
function nimsb_render_research_group_card_block(array $attributes, string $content = '', ?WP_Block $block = null): string
{
	$is_editor_preview = defined('REST_REQUEST') && REST_REQUEST;
	$post_id           = absint($attributes['postId'] ?? 0);

	if ($post_id === 0 && $block instanceof WP_Block) {
		$context_post_id   = absint($block->context['postId'] ?? 0);
		$context_post_type = (string) ($block->context['postType'] ?? '');
		if ($context_post_id > 0 && ($context_post_type === '' || $context_post_type === 'research-groups')) {
			$post_id = $context_post_id;
		}
	}

	$post = $post_id > 0 ? get_post($post_id) : null;
	if (!$post instanceof WP_Post || $post->post_type !== 'research-groups' || (!$is_editor_preview && $post->post_status !== 'publish')) {
		if ($is_editor_preview) {
			$wrapper_attributes = get_block_wrapper_attributes(array(
				'class' => 'nimsb-rg-card nimsb-rg-card--placeholder',
			));
			return sprintf(
				'<div %1$s><div class="nimsb-rg-card__empty-preview">%2$s</div></div>',
				$wrapper_attributes,
				esc_html__('Select a Research Group in the block settings (or place inside a Research Groups Query Loop).', 'nimsb')
			);
		}
		return '';
	}

	return nimsb_render_research_group_card_html(
		$post,
		array(
			'headingTag'       => (string) ($attributes['headingLevel'] ?? 'h2'),
			'showResearchArea' => array_key_exists('showResearchArea', $attributes) ? (bool) $attributes['showResearchArea'] : true,
			'linkToPost'       => array_key_exists('linkToPost', $attributes) ? (bool) $attributes['linkToPost'] : true,
			'cardHeight'       => (int) ($attributes['cardHeight'] ?? 420),
			'cardRadius'       => (int) ($attributes['cardRadius'] ?? 30),
			'isEditorPreview'  => $is_editor_preview,
			'useBlockWrapper'  => true,
		)
	);
}

/**
 * Render callback for `nimsb/research-groups`.
 *
 * @param array<string, mixed> $attributes
 */
function nimsb_render_research_groups_block(array $attributes): string
{
	$is_editor_preview = defined('REST_REQUEST') && REST_REQUEST;

	$show_filters        = array_key_exists('showFilters', $attributes) ? (bool) $attributes['showFilters'] : true;
	$show_search_filter  = array_key_exists('showSearchFilter', $attributes) ? (bool) $attributes['showSearchFilter'] : true;
	$show_area_filter    = array_key_exists('showResearchAreaFilter', $attributes) ? (bool) $attributes['showResearchAreaFilter'] : true;
	$show_loc_filter     = array_key_exists('showLocationFilter', $attributes) ? (bool) $attributes['showLocationFilter'] : true;
	$sync_with_url       = array_key_exists('syncWithUrl', $attributes) ? (bool) $attributes['syncWithUrl'] : true;
	$group_joining_soon  = array_key_exists('groupJoiningSoon', $attributes) ? (bool) $attributes['groupJoiningSoon'] : true;
	$show_research_area  = array_key_exists('showResearchArea', $attributes) ? (bool) $attributes['showResearchArea'] : true;
	$joining_soon_filter = in_array($attributes['joiningSoonFilter'] ?? 'all', array('all', 'current', 'joining_soon'), true)
		? (string) $attributes['joiningSoonFilter']
		: 'all';

	$order_by = in_array($attributes['orderBy'] ?? 'title', array('title', 'order', 'date'), true)
		? (string) $attributes['orderBy']
		: 'title';
	$order    = strtoupper((string) ($attributes['order'] ?? 'ASC')) === 'DESC' ? 'DESC' : 'ASC';

	$columns     = max(1, min(4, (int) ($attributes['columns'] ?? 3)));
	$card_height = max(240, min(680, (int) ($attributes['cardHeight'] ?? 420)));
	$card_radius = max(0, min(60, (int) ($attributes['cardRadius'] ?? 30)));

	$default_area = sanitize_title((string) ($attributes['defaultResearchArea'] ?? ''));
	$default_loc  = sanitize_key((string) ($attributes['defaultLocation'] ?? ''));

	$search_placeholder = (string) ($attributes['searchPlaceholder'] ?? __('Search by lab name', 'nimsb'));
	$search_label       = (string) ($attributes['searchLabel'] ?? __('Search by lab name', 'nimsb'));
	$area_all_label     = (string) ($attributes['researchAreaAllLabel'] ?? __('All research areas', 'nimsb'));
	$area_label         = (string) ($attributes['researchAreaLabel'] ?? __('Research area', 'nimsb'));
	$loc_all_label      = (string) ($attributes['locationAllLabel'] ?? __('All locations', 'nimsb'));
	$loc_label          = (string) ($attributes['locationLabel'] ?? __('Location', 'nimsb'));
	$submit_label       = (string) ($attributes['submitLabel'] ?? __('Search', 'nimsb'));
	$clear_label        = (string) ($attributes['clearLabel'] ?? __('Clear filters', 'nimsb'));
	$current_heading    = (string) ($attributes['currentSectionTitle'] ?? '');
	$joining_heading    = (string) ($attributes['joiningSoonSectionTitle'] ?? __('Joining Soon', 'nimsb'));
	$empty_message      = (string) ($attributes['emptyMessage'] ?? __('No research groups found.', 'nimsb'));

	$request_filters = (!$is_editor_preview && $sync_with_url)
		? nimsb_research_groups_filters_from_request()
		: array(
			'name'          => '',
			'research_area' => '',
			'location'      => '',
		);

	$filters = array(
		'name'          => $show_search_filter ? $request_filters['name'] : '',
		'research_area' => $request_filters['research_area'] !== '' ? $request_filters['research_area'] : $default_area,
		'location'      => $request_filters['location'] !== '' ? $request_filters['location'] : $default_loc,
	);

	$query_settings = array(
		'orderBy'                 => $order_by,
		'order'                   => $order,
		'groupJoiningSoon'        => $group_joining_soon,
		'joiningSoonFilter'       => $joining_soon_filter,
		'currentSectionTitle'     => $current_heading,
		'joiningSoonSectionTitle' => $joining_heading,
		'emptyMessage'            => $empty_message,
		'showResearchArea'        => $show_research_area,
		'cardHeight'              => $card_height,
		'cardRadius'              => $card_radius,
		'isEditorPreview'         => $is_editor_preview,
	);

	$query        = nimsb_query_research_groups($filters, $query_settings);
	$results_html = nimsb_render_research_groups_results_html($query, $query_settings);

	$research_areas = get_terms(
		array(
			'taxonomy'   => 'research-area',
			'hide_empty' => true,
		)
	);
	if (is_wp_error($research_areas) || !is_array($research_areas)) {
		$research_areas = array();
	}

	$location_choices = nimsb_research_groups_location_choices();
	$has_any_filter_control = $show_filters && ($show_search_filter || $show_area_filter || $show_loc_filter);
	$has_active_filters     = nimsb_research_groups_has_active_filters($filters);

	$action_url = is_post_type_archive('research-groups')
		? (string) get_post_type_archive_link('research-groups')
		: (string) get_permalink();
	if ($action_url === '') {
		$action_url = home_url('/research-groups/');
	}

	$wrapper_styles = array(
		'--nimsb-rg-cols:' . $columns,
	);
	if ($card_height !== 420) {
		$wrapper_styles[] = '--nimsb-rg-card-height:' . $card_height . 'px';
	}
	if ($card_radius !== 30) {
		$wrapper_styles[] = '--nimsb-rg-card-radius:' . $card_radius . 'px';
	}

	$wrapper_classes = array(
		'nimsb-research-groups',
		'nimsb-research-groups--cols-' . $columns,
	);

	$extra_attrs = array(
		'class' => implode(' ', $wrapper_classes),
		'style' => implode(';', $wrapper_styles),
	);

	if ($has_any_filter_control && !$is_editor_preview) {
		$client_config = array(
			'endpoint'                => rest_url('nimsb/v1/research-groups'),
			'baseUrl'                 => $action_url,
			'syncWithUrl'             => $sync_with_url,
			'orderBy'                 => $order_by,
			'order'                   => $order,
			'groupJoiningSoon'        => $group_joining_soon,
			'joiningSoonFilter'       => $joining_soon_filter,
			'currentSectionTitle'     => $current_heading,
			'joiningSoonSectionTitle' => $joining_heading,
			'emptyMessage'            => $empty_message,
			'showResearchArea'        => $show_research_area,
			'cardHeight'              => $card_height,
			'cardRadius'              => $card_radius,
			'defaultResearchArea'     => $default_area,
			'defaultLocation'         => $default_loc,
		);
		$extra_attrs['data-nimsb-rg-config'] = wp_json_encode($client_config);
		if (!is_admin()) {
			wp_enqueue_script('nimsb-research-groups-view');
		}
	}

	$wrapper_attributes = get_block_wrapper_attributes($extra_attrs);

	$filters_html = '';
	if ($has_any_filter_control) {
		$visible_field_count = ($show_search_filter ? 1 : 0) + ($show_area_filter ? 1 : 0) + ($show_loc_filter ? 1 : 0);
		$form_classes        = 'nimsb-research-groups__filters nimsb-research-groups__filters--fields-' . $visible_field_count
			. ($has_active_filters ? ' is-filter-active' : '');

		$filters_html .= sprintf(
			'<form class="%1$s" method="get" action="%2$s" data-nimsb-rg-form>',
			esc_attr($form_classes),
			esc_url($action_url)
		);

		if ($show_search_filter) {
			$filters_html .= '<label class="nimsb-research-groups__field nimsb-research-groups__field--search">'
				. '<span class="screen-reader-text">' . esc_html($search_label) . '</span>'
				. nimsb_research_groups_search_icon_svg()
				. sprintf(
					'<input type="search" name="name" class="nimsb-research-groups__input" value="%1$s" placeholder="%2$s" autocomplete="off"%3$s />',
					esc_attr($filters['name']),
					esc_attr($search_placeholder),
					$is_editor_preview ? ' disabled' : ''
				)
				. '</label>';
		}

		if ($show_area_filter) {
			$options_html = '<option value="">' . esc_html($area_all_label) . '</option>';
			foreach ($research_areas as $term) {
				$options_html .= sprintf(
					'<option value="%1$s"%2$s>%3$s</option>',
					esc_attr($term->slug),
					selected($filters['research_area'], $term->slug, false),
					esc_html($term->name)
				);
			}

			$filters_html .= '<label class="nimsb-research-groups__field">'
				. '<span class="screen-reader-text">' . esc_html($area_label) . '</span>'
				. sprintf(
					'<select name="research_area" class="nimsb-research-groups__select"%1$s>%2$s</select>',
					$is_editor_preview ? ' disabled' : '',
					$options_html
				)
				. '</label>';
		}

		if ($show_loc_filter) {
			$options_html = '<option value="">' . esc_html($loc_all_label) . '</option>';
			foreach ($location_choices as $loc_value => $loc_text) {
				$options_html .= sprintf(
					'<option value="%1$s"%2$s>%3$s</option>',
					esc_attr($loc_value),
					selected($filters['location'], $loc_value, false),
					esc_html($loc_text)
				);
			}

			$filters_html .= '<label class="nimsb-research-groups__field">'
				. '<span class="screen-reader-text">' . esc_html($loc_label) . '</span>'
				. sprintf(
					'<select name="location" class="nimsb-research-groups__select"%1$s>%2$s</select>',
					$is_editor_preview ? ' disabled' : '',
					$options_html
				)
				. '</label>';
		}

		$filters_html .= '<div class="nimsb-research-groups__actions">'
			. sprintf(
				'<button type="button" class="nimsb-research-groups__clear" data-nimsb-rg-clear aria-label="%1$s" title="%1$s"%2$s>%3$s</button>',
				esc_attr($clear_label),
				$has_active_filters ? '' : ' hidden',
				nimsb_research_groups_reset_icon_svg()
			)
			. sprintf(
				'<button type="submit" class="nimsb-research-groups__submit"%1$s>%2$s</button>',
				$is_editor_preview ? ' disabled' : '',
				esc_html($submit_label)
			)
			. '</div>';

		$filters_html .= '</form>';
	}

	return sprintf(
		'<div %1$s>%2$s<div class="nimsb-research-groups__results" data-nimsb-rg-results aria-live="polite">%3$s</div></div>',
		$wrapper_attributes,
		$filters_html,
		$results_html
	);
}

/**
 * Registers the public REST route for live Research Groups filtering.
 */
function nimsb_register_research_groups_rest_route(): void
{
	register_rest_route(
		'nimsb/v1',
		'/research-groups',
		array(
			'methods'             => WP_REST_Server::READABLE,
			'permission_callback' => '__return_true',
			'callback'            => 'nimsb_rest_filter_research_groups',
			'args'                => array(
				'name' => array(
					'type'              => 'string',
					'default'           => '',
					'sanitize_callback' => 'sanitize_text_field',
				),
				'research_area' => array(
					'type'              => 'string',
					'default'           => '',
					'sanitize_callback' => 'sanitize_title',
				),
				'location' => array(
					'type'              => 'string',
					'default'           => '',
					'sanitize_callback' => 'sanitize_key',
				),
				'order_by' => array(
					'type'              => 'string',
					'default'           => 'title',
					'sanitize_callback' => 'sanitize_key',
				),
				'order' => array(
					'type'              => 'string',
					'default'           => 'ASC',
					'sanitize_callback' => 'sanitize_text_field',
				),
				'group_joining_soon' => array(
					'type'    => 'string',
					'default' => '1',
				),
				'joining_soon_filter' => array(
					'type'              => 'string',
					'default'           => 'all',
					'sanitize_callback' => 'sanitize_key',
				),
				'current_heading' => array(
					'type'              => 'string',
					'default'           => '',
					'sanitize_callback' => 'sanitize_text_field',
				),
				'joining_soon_heading' => array(
					'type'              => 'string',
					'default'           => __('Joining Soon', 'nimsb'),
					'sanitize_callback' => 'sanitize_text_field',
				),
				'empty_message' => array(
					'type'              => 'string',
					'default'           => __('No research groups found.', 'nimsb'),
					'sanitize_callback' => 'sanitize_text_field',
				),
				'show_research_area' => array(
					'type'    => 'string',
					'default' => '1',
				),
				'card_height' => array(
					'type'              => 'integer',
					'default'           => 420,
					'sanitize_callback' => 'absint',
				),
				'card_radius' => array(
					'type'              => 'integer',
					'default'           => 30,
					'sanitize_callback' => 'absint',
				),
			),
		)
	);
}
add_action('rest_api_init', 'nimsb_register_research_groups_rest_route');

/**
 * REST callback returning filtered Research Groups cards HTML and count.
 */
function nimsb_rest_filter_research_groups(WP_REST_Request $request): WP_REST_Response
{
	$filters = array(
		'name'          => (string) $request->get_param('name'),
		'research_area' => (string) $request->get_param('research_area'),
		'location'      => (string) $request->get_param('location'),
	);

	$settings = array(
		'orderBy'                 => (string) $request->get_param('order_by'),
		'order'                   => (string) $request->get_param('order'),
		'groupJoiningSoon'        => $request->get_param('group_joining_soon') !== '0',
		'joiningSoonFilter'       => (string) $request->get_param('joining_soon_filter'),
		'currentSectionTitle'     => (string) $request->get_param('current_heading'),
		'joiningSoonSectionTitle' => (string) $request->get_param('joining_soon_heading'),
		'emptyMessage'            => (string) $request->get_param('empty_message'),
		'showResearchArea'        => $request->get_param('show_research_area') !== '0',
		'cardHeight'              => (int) $request->get_param('card_height'),
		'cardRadius'              => (int) $request->get_param('card_radius'),
		'isEditorPreview'         => false,
	);

	$query = nimsb_query_research_groups($filters, $settings);

	return rest_ensure_response(
		array(
			'html'  => nimsb_render_research_groups_results_html($query, $settings),
			'count' => (int) $query->post_count,
		)
	);
}

/**
 * Registers the `nimsb/research-group-card` and `nimsb/research-groups` dynamic blocks.
 */
function nimsb_register_research_groups_blocks(): void
{
	$theme_version = wp_get_theme()->get('Version');

	wp_register_script(
		'nimsb-research-groups-view',
		get_theme_file_uri('assets/js/research-groups.js'),
		array(),
		$theme_version,
		true
	);

	wp_register_script(
		'nimsb-research-group-card-editor',
		get_theme_file_uri('assets/js/research-group-card-block.js'),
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
	wp_set_script_translations('nimsb-research-group-card-editor', 'nimsb');

	wp_register_script(
		'nimsb-research-groups-editor',
		get_theme_file_uri('assets/js/research-groups-block.js'),
		array(
			'wp-blocks',
			'wp-block-editor',
			'wp-components',
			'wp-element',
			'wp-i18n',
			'wp-api-fetch',
			'wp-server-side-render',
		),
		$theme_version,
		true
	);
	wp_set_script_translations('nimsb-research-groups-editor', 'nimsb');

	$rg_post_type = get_post_type_object('research-groups');
	$rg_rest_base = ($rg_post_type && !empty($rg_post_type->rest_base))
		? $rg_post_type->rest_base
		: 'research-groups';

	$area_tax       = get_taxonomy('research-area');
	$area_rest_base = ($area_tax && !empty($area_tax->rest_base))
		? $area_tax->rest_base
		: 'research-area';

	$config = array(
		'restBase'     => $rg_rest_base,
		'areaRestBase' => $area_rest_base,
		'locations'    => nimsb_research_groups_location_choices(),
	);

	wp_add_inline_script(
		'nimsb-research-group-card-editor',
		'window.nimsbResearchGroupsConfig = ' . wp_json_encode($config) . ';',
		'before'
	);
	wp_add_inline_script(
		'nimsb-research-groups-editor',
		'window.nimsbResearchGroupsConfig = ' . wp_json_encode($config) . ';',
		'before'
	);

	register_block_type(
		'nimsb/research-group-card',
		array(
			'api_version'     => 3,
			'category'        => 'nimsb-layout',
			'editor_script'   => 'nimsb-research-group-card-editor',
			'uses_context'    => array('postId', 'postType'),
			'attributes'      => array(
				'postId' => array(
					'type'    => 'number',
					'default' => 0,
				),
				'showResearchArea' => array(
					'type'    => 'boolean',
					'default' => true,
				),
				'linkToPost' => array(
					'type'    => 'boolean',
					'default' => true,
				),
				'headingLevel' => array(
					'type'    => 'string',
					'enum'    => array('h2', 'h3', 'h4', 'p'),
					'default' => 'h2',
				),
				'cardHeight' => array(
					'type'    => 'number',
					'default' => 420,
				),
				'cardRadius' => array(
					'type'    => 'number',
					'default' => 30,
				),
			),
			'supports'        => array(
				'anchor'          => true,
				'customClassName' => true,
				'html'            => false,
			),
			'render_callback' => 'nimsb_render_research_group_card_block',
		)
	);

	register_block_type(
		'nimsb/research-groups',
		array(
			'api_version'     => 3,
			'category'        => 'nimsb-layout',
			'editor_script'   => 'nimsb-research-groups-editor',
			'attributes'      => array(
				'orderBy' => array(
					'type'    => 'string',
					'enum'    => array('title', 'order', 'date'),
					'default' => 'title',
				),
				'order' => array(
					'type'    => 'string',
					'enum'    => array('ASC', 'DESC'),
					'default' => 'ASC',
				),
				'groupJoiningSoon' => array(
					'type'    => 'boolean',
					'default' => true,
				),
				'joiningSoonFilter' => array(
					'type'    => 'string',
					'enum'    => array('all', 'current', 'joining_soon'),
					'default' => 'all',
				),
				'defaultResearchArea' => array(
					'type'    => 'string',
					'default' => '',
				),
				'defaultLocation' => array(
					'type'    => 'string',
					'default' => '',
				),
				'showFilters' => array(
					'type'    => 'boolean',
					'default' => true,
				),
				'showSearchFilter' => array(
					'type'    => 'boolean',
					'default' => true,
				),
				'showResearchAreaFilter' => array(
					'type'    => 'boolean',
					'default' => true,
				),
				'showLocationFilter' => array(
					'type'    => 'boolean',
					'default' => true,
				),
				'syncWithUrl' => array(
					'type'    => 'boolean',
					'default' => true,
				),
				'columns' => array(
					'type'    => 'number',
					'default' => 3,
				),
				'cardHeight' => array(
					'type'    => 'number',
					'default' => 420,
				),
				'cardRadius' => array(
					'type'    => 'number',
					'default' => 30,
				),
				'showResearchArea' => array(
					'type'    => 'boolean',
					'default' => true,
				),
				'searchPlaceholder' => array(
					'type'    => 'string',
					'default' => 'Search by lab name',
				),
				'searchLabel' => array(
					'type'    => 'string',
					'default' => 'Search by lab name',
				),
				'researchAreaAllLabel' => array(
					'type'    => 'string',
					'default' => 'All research areas',
				),
				'researchAreaLabel' => array(
					'type'    => 'string',
					'default' => 'Research area',
				),
				'locationAllLabel' => array(
					'type'    => 'string',
					'default' => 'All locations',
				),
				'locationLabel' => array(
					'type'    => 'string',
					'default' => 'Location',
				),
				'submitLabel' => array(
					'type'    => 'string',
					'default' => 'Search',
				),
				'clearLabel' => array(
					'type'    => 'string',
					'default' => 'Clear filters',
				),
				'currentSectionTitle' => array(
					'type'    => 'string',
					'default' => '',
				),
				'joiningSoonSectionTitle' => array(
					'type'    => 'string',
					'default' => 'Joining Soon',
				),
				'emptyMessage' => array(
					'type'    => 'string',
					'default' => 'No research groups found.',
				),
			),
			'supports'        => array(
				'align'           => array('wide', 'full'),
				'anchor'          => true,
				'customClassName' => true,
				'html'            => false,
			),
			'render_callback' => 'nimsb_render_research_groups_block',
		)
	);
}
add_action('init', 'nimsb_register_research_groups_blocks');
