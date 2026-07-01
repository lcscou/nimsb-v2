<?php

/**
 * Research Groups archive helpers: query, render, AJAX filter.
 *
 * @package UNL
 */

if (!defined('ABSPATH')) {
	exit;
}

/**
 * Allowed location filter values.
 *
 * @return array<string, string>
 */
function unl_get_research_groups_location_choices()
{
	return array(
		'lisbon' => __('Lisbon', 'unl'),
		'oeiras' => __('Oeiras', 'unl'),
		'other'  => __('Other', 'unl'),
	);
}

/**
 * Parse filter values from the current request.
 *
 * @return array{name: string, research_area: string, location: string}
 */
function unl_get_research_groups_filters_from_request()
{
	// phpcs:ignore WordPress.Security.NonceVerification.Recommended
	$request = wp_unslash($_GET);

	return array(
		'name'           => isset($request['name']) ? sanitize_text_field($request['name']) : '',
		'research_area'  => isset($request['research_area']) ? sanitize_title($request['research_area']) : '',
		'location'       => isset($request['location']) ? sanitize_key($request['location']) : '',
	);
}

/**
 * Check whether any archive filter is active.
 *
 * @param array{name?: string, research_area?: string, location?: string}|null $filters Optional filter values.
 * @return bool
 */
function unl_research_groups_has_active_filters($filters = null)
{
	if (null === $filters) {
		$filters = unl_get_research_groups_filters_from_request();
	}

	return !empty($filters['name']) || !empty($filters['research_area']) || !empty($filters['location']);
}

/**
 * Build WP_Query args for the research groups archive.
 *
 * @param array{name?: string, research_area?: string, location?: string} $filters Filter values.
 * @return array<string, mixed>
 */
function unl_get_research_groups_query_args($filters = array())
{
	$defaults = array(
		'name'          => '',
		'research_area' => '',
		'location'      => '',
	);

	$filters = wp_parse_args($filters, $defaults);
	$order_by = get_field('research_groups_order_by', 'option') ?: 'title';
	$order    = get_field('research_groups_order', 'option') ?: 'ASC';

	if (!in_array($order_by, array('title', 'order', 'date'), true)) {
		$order_by = 'title';
	}

	if (!in_array($order, array('ASC', 'DESC'), true)) {
		$order = 'ASC';
	}

	$query_args = array(
		'post_type'              => 'research-groups',
		'post_status'            => 'publish',
		'posts_per_page'         => -1,
		'no_found_rows'          => true,
		'update_post_meta_cache' => true,
		'update_post_term_cache' => true,
	);

	if ('order' === $order_by) {
		$query_args['meta_key'] = 'order';
		$query_args['orderby']  = array(
			'meta_value_num' => $order,
			'title'          => 'ASC',
		);
	} else {
		$query_args['orderby'] = array(
			$order_by => $order,
		);
	}

	if (!empty($filters['name'])) {
		$query_args['unl_name_search'] = $filters['name'];
	}

	if (!empty($filters['research_area'])) {
		$query_args['tax_query'] = array(
			array(
				'taxonomy' => 'research-area',
				'field'    => 'slug',
				'terms'    => $filters['research_area'],
			),
		);
	}

	$allowed_locations = array_keys(unl_get_research_groups_location_choices());
	if (!empty($filters['location']) && in_array($filters['location'], $allowed_locations, true)) {
		$query_args['meta_query'] = array(
			array(
				'key'     => 'location',
				'value'   => $filters['location'],
				'compare' => '=',
			),
		);
	}

	return $query_args;
}

/**
 * Restrict name search to post titles.
 *
 * @param string   $where    WHERE clause.
 * @param WP_Query $wp_query Query instance.
 * @return string
 */
function unl_research_groups_title_search_where($where, $wp_query)
{
	global $wpdb;

	$term = $wp_query->get('unl_name_search');
	if (empty($term)) {
		return $where;
	}

	$like = '%' . $wpdb->esc_like($term) . '%';

	return $where . $wpdb->prepare(" AND {$wpdb->posts}.post_title LIKE %s", $like);
}

/**
 * Query research groups with optional filters.
 *
 * @param array{name?: string, research_area?: string, location?: string} $filters Filter values.
 * @return WP_Query
 */
function unl_query_research_groups($filters = array())
{
	add_filter('posts_where', 'unl_research_groups_title_search_where', 10, 2);

	$query = new WP_Query(unl_get_research_groups_query_args($filters));

	remove_filter('posts_where', 'unl_research_groups_title_search_where', 10);

	return $query;
}

/**
 * Render the research groups card grid.
 *
 * @param WP_Query $query Query with research group posts.
 * @return string
 */
function unl_render_research_groups_cards_html($query)
{
	ob_start();

	if ($query->have_posts()) {
		$current_posts = array();
		$joining_soon_posts = array();

		while ($query->have_posts()) {
			$query->the_post();
			$post_id = get_the_ID();
			$joining_soon = get_field('joining_soon', $post_id);

			if ($joining_soon) {
				$joining_soon_posts[] = get_post($post_id);
			} else {
				$current_posts[] = get_post($post_id);
			}
		}

		$render_card = function($post) {
			$post_id       = $post->ID;
			$lab_about     = get_field('lab_about', $post_id);
			$profile_image = (is_array($lab_about) && !empty($lab_about['profile_image']) && is_array($lab_about['profile_image']))
				? $lab_about['profile_image']
				: null;
			$research_areas = get_the_terms($post_id, 'research-area');
			$research_area_label = '';

			if ($research_areas && !is_wp_error($research_areas)) {
				$research_area_label = implode(', ', wp_list_pluck($research_areas, 'name'));
			}
			?>
			<a class="research-groups-archive__card" href="<?php echo esc_url(get_permalink($post_id)); ?>">
				<div class="research-groups-archive__card-media">
					<?php if (!empty($profile_image['url'])) : ?>
						<img
							class="research-groups-archive__card-image"
							src="<?php echo esc_url($profile_image['url']); ?>"
							alt="<?php echo esc_attr($profile_image['alt'] ?: get_the_title($post_id)); ?>"
							loading="lazy">
					<?php else : ?>
						<div class="research-groups-archive__card-image research-groups-archive__card-image--placeholder" aria-hidden="true"></div>
					<?php endif; ?>
				</div>
				<div class="research-groups-archive__card-body">
					<h2 class="research-groups-archive__card-title"><?php echo get_the_title($post_id); ?></h2>
					<?php if ($research_area_label) : ?>
						<p class="research-groups-archive__card-area"><?php echo esc_html($research_area_label); ?></p>
					<?php endif; ?>
					<span class="research-groups-archive__card-icon" aria-hidden="true">
						<?php echo unl_get_chevron_right_icon(array('width' => '24', 'height' => '20')); ?>
					</span>
				</div>
			</a>
			<?php
		};

		$show_headings = !empty($joining_soon_posts);

		if ($show_headings) {
			echo '<div class="research-groups-archive__sections">';
		}

		if (!empty($current_posts)) {
			echo '<div class="research-groups-archive__section research-groups-archive__section--current">';
			// if ($show_headings) {
			// 	echo '<h2 class="research-groups-archive__section-title my-5 text-uppercase">' . esc_html__('Research Groups', 'unl') . '</h2>';
			// }
			echo '<div class="research-groups-archive__grid">';
			foreach ($current_posts as $post) {
				$render_card($post);
			}
			echo '</div>';
			echo '</div>';
		}

		if (!empty($joining_soon_posts)) {
			echo '<div class="research-groups-archive__section research-groups-archive__section--joining-soon">';
			if ($show_headings) {
				echo '<h2 class="research-groups-archive__section-title my-5 text-uppercase">' . esc_html__('Joining Soon', 'unl') . '</h2>';
			}
			echo '<div class="research-groups-archive__grid">';
			foreach ($joining_soon_posts as $post) {
				$render_card($post);
			}
			echo '</div>';
			echo '</div>';
		}

		if ($show_headings) {
			echo '</div>'; // .research-groups-archive__sections
		}
	} else {
		echo '<p class="research-groups-archive__empty">' . esc_html__('No research groups found.', 'unl') . '</p>';
	}

	wp_reset_postdata();

	return (string) ob_get_clean();
}

/**
 * AJAX handler for filtering research groups.
 */
function unl_ajax_filter_research_groups()
{
	check_ajax_referer('unl_research_groups_filter', 'nonce');

	$filters = array(
		'name'          => isset($_POST['name']) ? sanitize_text_field(wp_unslash($_POST['name'])) : '',
		'research_area' => isset($_POST['research_area']) ? sanitize_title(wp_unslash($_POST['research_area'])) : '',
		'location'      => isset($_POST['location']) ? sanitize_key(wp_unslash($_POST['location'])) : '',
	);

	$query = unl_query_research_groups($filters);

	wp_send_json_success(
		array(
			'html'  => unl_render_research_groups_cards_html($query),
			'count' => (int) $query->post_count,
		)
	);
}
add_action('wp_ajax_unl_filter_research_groups', 'unl_ajax_filter_research_groups');
add_action('wp_ajax_nopriv_unl_filter_research_groups', 'unl_ajax_filter_research_groups');

/**
 * Enqueue archive assets.
 */
function unl_enqueue_research_groups_archive_assets()
{
	if (!is_post_type_archive('research-groups')) {
		return;
	}

	$theme_uri = get_template_directory_uri();

	wp_enqueue_style(
		'unl-research-groups-archive',
		$theme_uri . '/css/research-groups-archive.css',
		array('unl-style'),
		_S_VERSION
	);

	wp_enqueue_script(
		'unl-research-groups-archive',
		$theme_uri . '/js/research-groups-archive.js',
		array('jquery'),
		_S_VERSION,
		true
	);

	wp_localize_script(
		'unl-research-groups-archive',
		'unlResearchGroupsArchive',
		array(
			'ajaxUrl'    => admin_url('admin-ajax.php'),
			'nonce'      => wp_create_nonce('unl_research_groups_filter'),
			'archiveUrl' => get_post_type_archive_link('research-groups'),
			'action'     => 'unl_filter_research_groups',
			'i18n'       => array(
				'loading'      => __('Loading research groups…', 'unl'),
				'clearFilters' => __('Clear filters', 'unl'),
			),
		)
	);
}
add_action('wp_enqueue_scripts', 'unl_enqueue_research_groups_archive_assets', 20);
