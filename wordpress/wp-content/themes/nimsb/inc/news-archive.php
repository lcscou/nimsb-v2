<?php

/**
 * News archive integration: image size, main query pagination,
 * card image fallback (including SCF list_image), and news date badge block.
 *
 * @package NIMSB
 */

function nimsb_news_archive_setup(): void
{
	add_image_size('nimsb_news_card', 560, 560, true);
}
add_action('after_setup_theme', 'nimsb_news_archive_setup');

/**
 * Enforce 9 news items per page on the News post type archive
 * to match the 3x3 grid layout.
 */
function nimsb_news_archive_query(WP_Query $query): void
{
	if (is_admin() || !$query->is_main_query()) {
		return;
	}

	if ($query->is_post_type_archive('news')) {
		$query->set('posts_per_page', 9);
		$query->set('orderby', 'date');
		$query->set('order', 'DESC');
	}
}
add_action('pre_get_posts', 'nimsb_news_archive_query');

/**
 * Resolve the optional legacy/SCF `list_image` attachment ID for a news post.
 */
function nimsb_news_archive_get_list_image_id(int $post_id): int
{
	$list_image = function_exists('get_field') ? get_field('list_image', $post_id) : false;

	return is_array($list_image) ? absint($list_image['ID'] ?? 0) : absint($list_image);
}

/**
 * Enhance `core/post-featured-image` inside News archive cards:
 * - Honors SCF `list_image` field when present.
 * - Renders a proportional placeholder when neither `list_image` nor featured image exists.
 */
function nimsb_news_archive_filter_card_image(string $block_content, array $block, ?WP_Block $instance = null): string
{
	$class_name = isset($block['attrs']['className']) && is_string($block['attrs']['className'])
		? $block['attrs']['className']
		: '';

	if (!preg_match('/(?:^|\s)nimsb-news-card__media(?:\s|$)/', $class_name)) {
		return $block_content;
	}

	$post_id = $instance instanceof WP_Block ? absint($instance->context['postId'] ?? 0) : 0;
	if (!$post_id) {
		$post_id = absint(get_the_ID());
	}

	if (!$post_id) {
		return $block_content;
	}

	$permalink  = get_permalink($post_id);
	$title      = trim(wp_strip_all_tags((string) get_the_title($post_id)));
	$aria_label = $title !== ''
		? $title
		: sprintf(
			/* translators: %d: post ID. */
			__('Untitled news item %d', 'nimsb'),
			$post_id
		);

	$list_image_id = nimsb_news_archive_get_list_image_id($post_id);

	if ($list_image_id > 0) {
		$alt = trim((string) get_post_meta($list_image_id, '_wp_attachment_image_alt', true));
		if ($alt === '') {
			$alt = $aria_label;
		}

		$image_html = wp_get_attachment_image(
			$list_image_id,
			'nimsb_news_card',
			false,
			array(
				'class'    => 'nimsb-news-card__image',
				'alt'      => $alt,
				'loading'  => 'lazy',
				'decoding' => 'async',
			)
		);

		if ($image_html !== '') {
			return sprintf(
				'<figure class="wp-block-post-featured-image %1$s"><a href="%2$s" aria-label="%3$s">%4$s</a></figure>',
				esc_attr($class_name),
				esc_url($permalink ?: '#'),
				esc_attr($aria_label),
				$image_html
			);
		}
	}

	if ($block_content !== '') {
		return $block_content;
	}

	return sprintf(
		'<figure class="wp-block-post-featured-image %1$s"><a href="%2$s" aria-label="%3$s"><span class="nimsb-news-card__placeholder" aria-hidden="true"></span></a></figure>',
		esc_attr($class_name),
		esc_url($permalink ?: '#'),
		esc_attr($aria_label)
	);
}
add_filter('render_block_core/post-featured-image', 'nimsb_news_archive_filter_card_image', 10, 3);

/**
 * Render the `nimsb/news-date` block (vertical Day / Month / Year ribbon).
 */
function nimsb_render_news_date_block(array $attributes, string $content = '', ?WP_Block $block = null): string
{
	$post_id = $block instanceof WP_Block ? absint($block->context['postId'] ?? 0) : 0;
	if (!$post_id) {
		$post_id = absint(get_the_ID());
	}

	if (!$post_id) {
		return '';
	}

	$day       = get_the_date('d', $post_id);
	$month     = get_the_date('M', $post_id);
	$year      = get_the_date('Y', $post_id);
	$full_date = get_the_date('', $post_id);
	$iso_date  = get_the_date('c', $post_id);

	if ($day === false || $month === false || $year === false) {
		return '';
	}

	$wrapper_attributes = get_block_wrapper_attributes(array(
		'class'      => 'nimsb-news-card__date',
		'datetime'   => is_string($iso_date) ? $iso_date : '',
		'aria-label' => is_string($full_date) ? $full_date : '',
	));

	return sprintf(
		'<time %1$s><span class="nimsb-news-card__date-day">%2$s</span><span class="nimsb-news-card__date-month">%3$s</span><span class="nimsb-news-card__date-year">%4$s</span></time>',
		$wrapper_attributes,
		esc_html($day),
		esc_html($month),
		esc_html($year)
	);
}

/**
 * Register the `nimsb/news-date` dynamic block for news card date ribbons.
 */
function nimsb_register_news_date_block(): void
{
	$script_path = get_theme_file_path('assets/js/news-date-block.js');
	$version     = file_exists($script_path) ? (string) filemtime($script_path) : wp_get_theme()->get('Version');

	wp_register_script(
		'nimsb-news-date-block',
		get_theme_file_uri('assets/js/news-date-block.js'),
		array('wp-blocks', 'wp-block-editor', 'wp-core-data', 'wp-date', 'wp-element', 'wp-i18n'),
		$version,
		true
	);
	wp_set_script_translations('nimsb-news-date-block', 'nimsb');

	register_block_type('nimsb/news-date', array(
		'api_version'     => 3,
		'category'        => 'nimsb-layout',
		'editor_script'   => 'nimsb-news-date-block',
		'uses_context'    => array('postId', 'postType'),
		'render_callback' => 'nimsb_render_news_date_block',
		'supports'        => array(
			'html'     => false,
			'inserter' => false,
		),
	));
}
add_action('init', 'nimsb_register_news_date_block');
