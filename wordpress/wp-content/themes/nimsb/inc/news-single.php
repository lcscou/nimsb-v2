<?php

/**
 * Single News template integration:
 * - Hero image size (`1920x650`, cropped).
 * - Dynamic block `nimsb/news-back-link` (archive link with left chevron).
 * - Dynamic block `nimsb/news-related` (4 recent news items excluding current post + responsive slider).
 *
 * @package NIMSB
 */

function nimsb_news_single_setup(): void
{
	add_image_size('nimsb_news_hero', 1920, 650, true);
}
add_action('after_setup_theme', 'nimsb_news_single_setup');

/**
 * Shared NIMSB chevron icon SVG matching the legacy button/slider chevrons.
 */
function nimsb_news_chevron_svg(string $class = '', bool $flip_horizontal = false): string
{
	$transform = $flip_horizontal ? ' style="transform: rotate(180deg);"' : '';
	$class_attr = $class !== '' ? ' class="' . esc_attr($class) . '"' : '';

	return sprintf(
		'<svg%1$s width="16" height="16" viewBox="0 0 294 485" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true" focusable="false"%2$s><path d="M52.8316 484.673C40.1316 484.673 27.4399 479.873 17.6899 470.24C-1.95173 450.832 -2.1434 419.173 17.2649 399.532L172.682 242.223L14.7733 85.4816C-4.8184 66.0316 -4.9434 34.3732 14.5149 14.7732C33.9733 -4.82676 65.6316 -4.93509 85.2233 14.5149L278.532 206.398C298.098 225.823 298.257 257.415 278.873 277.023L88.3983 469.815C78.6233 479.715 65.7233 484.673 52.8316 484.673Z" fill="currentColor"/></svg>',
		$class_attr,
		$transform
	);
}

/**
 * Render the `nimsb/news-back-link` block.
 */
function nimsb_render_news_back_link_block(array $attributes): string
{
	$archive_link = get_post_type_archive_link('news');
	if (!$archive_link) {
		return '';
	}

	$raw_label = isset($attributes['label']) && is_string($attributes['label']) ? trim($attributes['label']) : '';
	$label     = $raw_label !== '' ? $raw_label : __('Back to news and events', 'nimsb');

	$wrapper_attributes = get_block_wrapper_attributes(array(
		'class' => 'nimsb-single-news__back',
	));

	return sprintf(
		'<div %1$s><a href="%2$s" class="nimsb-single-news__back-btn">%3$s<span>%4$s</span></a></div>',
		$wrapper_attributes,
		esc_url($archive_link),
		nimsb_news_chevron_svg('nimsb-single-news__back-icon', true),
		esc_html($label)
	);
}

/**
 * Resolve card image HTML for related news items (SCF `list_image` -> featured image).
 */
function nimsb_news_single_get_related_image_html(int $post_id, string $fallback_alt): string
{
	$image_id = function_exists('nimsb_news_archive_get_list_image_id')
		? nimsb_news_archive_get_list_image_id($post_id)
		: 0;

	if (!$image_id) {
		$image_id = absint(get_post_thumbnail_id($post_id));
	}

	if (!$image_id) {
		return '';
	}

	$alt = trim((string) get_post_meta($image_id, '_wp_attachment_image_alt', true));
	if ($alt === '') {
		$alt = $fallback_alt;
	}

	return (string) wp_get_attachment_image(
		$image_id,
		'nimsb_news_card',
		false,
		array(
			'class'    => 'nimsb-single-news-related__image',
			'alt'      => $alt,
			'loading'  => 'lazy',
			'decoding' => 'async',
		)
	);
}

/**
 * Render the `nimsb/news-related` block (4 latest news items excluding the current post).
 */
function nimsb_render_news_related_block(array $attributes, string $content = '', ?WP_Block $block = null): string
{
	$current_post_id = $block instanceof WP_Block ? absint($block->context['postId'] ?? 0) : 0;
	if (!$current_post_id) {
		$current_post_id = absint(get_the_ID());
	}

	$query_args = array(
		'post_type'           => 'news',
		'post_status'         => 'publish',
		'posts_per_page'      => 4,
		'orderby'             => 'date',
		'order'               => 'DESC',
		'ignore_sticky_posts' => true,
		'no_found_rows'       => true,
	);

	if ($current_post_id > 0) {
		$query_args['post__not_in'] = array($current_post_id);
	}

	$raw_label = isset($attributes['label']) && is_string($attributes['label']) ? trim($attributes['label']) : '';
	$label     = $raw_label !== '' ? $raw_label : __('News and events you might also be interested in', 'nimsb');

	$related_query = new WP_Query($query_args);
	if (!$related_query->have_posts()) {
		wp_reset_postdata();

		if (defined('REST_REQUEST') && REST_REQUEST) {
			$wrapper_attributes = get_block_wrapper_attributes(array(
				'class'      => 'nimsb-single-news-related',
				'aria-label' => $label,
			));

			return sprintf(
				'<section %1$s><div class="container"><p class="nimsb-single-news-related__label">%2$s</p><p class="nimsb-single-news-related__empty">%3$s</p></div></section>',
				$wrapper_attributes,
				esc_html($label),
				esc_html__('Related news items will appear here once news posts are published.', 'nimsb')
			);
		}

		return '';
	}

	$cells = '';
	while ($related_query->have_posts()) {
		$related_query->the_post();
		$item_id    = get_the_ID();
		$item_title = get_the_title($item_id);
		$item_link  = get_permalink($item_id);
		$plain_title = trim(wp_strip_all_tags((string) $item_title));

		$image_html = nimsb_news_single_get_related_image_html($item_id, $plain_title);
		$media_html = $image_html !== ''
			? $image_html
			: '<span class="nimsb-single-news-related__placeholder" aria-hidden="true"></span>';

		$cells .= sprintf(
			'<div class="nimsb-single-news-related__cell"><a href="%1$s" class="nimsb-single-news-related__card"><div class="nimsb-single-news-related__media">%2$s</div><h2 class="nimsb-single-news-related__title">%3$s</h2></a></div>',
			esc_url($item_link ?: '#'),
			$media_html,
			esc_html($plain_title)
		);
	}
	wp_reset_postdata();

	$wrapper_attributes = get_block_wrapper_attributes(array(
		'class'      => 'nimsb-single-news-related',
		'aria-label' => $label,
	));

	return sprintf(
		'<section %1$s><div class="container"><p class="nimsb-single-news-related__label">%2$s</p><div class="nimsb-single-news-related__slider" data-nimsb-news-related-slider><button type="button" class="nimsb-single-news-related__nav nimsb-single-news-related__nav--prev" data-nimsb-news-related-prev aria-label="%3$s" hidden>%4$s</button><div class="nimsb-single-news-related__track" data-nimsb-news-related-track>%5$s</div><button type="button" class="nimsb-single-news-related__nav nimsb-single-news-related__nav--next" data-nimsb-news-related-next aria-label="%6$s" hidden>%7$s</button></div></div></section>',
		$wrapper_attributes,
		esc_html($label),
		esc_attr__('Previous related news', 'nimsb'),
		nimsb_news_chevron_svg('nimsb-single-news-related__nav-icon', true),
		$cells,
		esc_attr__('Next related news', 'nimsb'),
		nimsb_news_chevron_svg('nimsb-single-news-related__nav-icon', false)
	);
}

/**
 * Register dynamic blocks and frontend slider script for the Single News template.
 */
function nimsb_register_news_single_blocks(): void
{
	$editor_path = get_theme_file_path('assets/js/news-single-blocks.js');
	$editor_ver  = file_exists($editor_path) ? (string) filemtime($editor_path) : wp_get_theme()->get('Version');

	wp_register_script(
		'nimsb-news-single-blocks',
		get_theme_file_uri('assets/js/news-single-blocks.js'),
		array('wp-blocks', 'wp-block-editor', 'wp-components', 'wp-element', 'wp-i18n', 'wp-server-side-render'),
		$editor_ver,
		true
	);
	wp_set_script_translations('nimsb-news-single-blocks', 'nimsb');

	$slider_path = get_theme_file_path('assets/js/news-related-slider.js');
	$slider_ver  = file_exists($slider_path) ? (string) filemtime($slider_path) : wp_get_theme()->get('Version');

	wp_register_script(
		'nimsb-news-related-slider',
		get_theme_file_uri('assets/js/news-related-slider.js'),
		array(),
		$slider_ver,
		array(
			'in_footer' => true,
			'strategy'  => 'defer',
		)
	);

	register_block_type('nimsb/news-back-link', array(
		'api_version'     => 3,
		'category'        => 'nimsb-layout',
		'editor_script'   => 'nimsb-news-single-blocks',
		'attributes'      => array(
			'label' => array(
				'type'    => 'string',
				'default' => 'Back to news and events',
			),
		),
		'render_callback' => 'nimsb_render_news_back_link_block',
		'supports'        => array(
			'html'     => false,
			'inserter' => false,
		),
	));

	register_block_type('nimsb/news-related', array(
		'api_version'     => 3,
		'category'        => 'nimsb-layout',
		'editor_script'   => 'nimsb-news-single-blocks',
		'view_script'     => 'nimsb-news-related-slider',
		'uses_context'    => array('postId', 'postType'),
		'attributes'      => array(
			'label' => array(
				'type'    => 'string',
				'default' => 'News and events you might also be interested in',
			),
		),
		'render_callback' => 'nimsb_render_news_related_block',
		'supports'        => array(
			'align'    => array('full'),
			'html'     => false,
			'inserter' => false,
		),
	));
}
add_action('init', 'nimsb_register_news_single_blocks');
