<?php

function nimsb_hero_register_block(): void
{
	wp_register_script(
		'nimsb-hero-block-editor',
		get_theme_file_uri('assets/js/hero-block.js'),
		array(
			'wp-blocks',
			'wp-block-editor',
			'wp-components',
			'wp-element',
			'wp-i18n',
			'wp-data',
			'wp-server-side-render',
		),
		wp_get_theme()->get('Version'),
		true
	);
	wp_set_script_translations('nimsb-hero-block-editor', 'nimsb');

	register_block_type('nimsb/hero', array(
		'api_version'     => 3,
		'editor_script'   => 'nimsb-hero-block-editor',
		'attributes'      => array(
			'backgroundType' => array(
				'type'    => 'string',
				'default' => 'video',
			),
			'backgroundImageId' => array(
				'type'    => 'number',
				'default' => 0,
			),
			'backgroundImageUrl' => array(
				'type'    => 'string',
				'default' => '',
			),
			'backgroundVideoId' => array(
				'type'    => 'number',
				'default' => 0,
			),
			'backgroundVideoUrl' => array(
				'type'    => 'string',
				'default' => '',
			),
			'postIds' => array(
				'type'    => 'array',
				'items'   => array('type' => 'number'),
				'default' => array(),
			),
		),
		'render_callback' => 'nimsb_render_hero_block',
		'supports'        => array(
			'align' => array('full', 'wide'),
			'html'  => false,
		),
	));
}
add_action('init', 'nimsb_hero_register_block');

function nimsb_hero_posts(array $attributes): array
{
	$post_ids = array_values(array_filter(array_map('absint', $attributes['postIds'] ?? array())));

	if ($post_ids) {
		$posts = get_posts(array(
			'post_type'           => 'news',
			'post__in'            => $post_ids,
			'orderby'             => 'post__in',
			'posts_per_page'      => count($post_ids),
			'post_status'         => 'publish',
			'suppress_filters'    => false,
		));
	} else {
		$posts = get_posts(array(
			'post_type'           => 'news',
			'posts_per_page'      => 3,
			'post_status'         => 'publish',
			'orderby'             => 'date',
			'order'               => 'DESC',
			'suppress_filters'    => false,
		));
	}

	return $posts;
}

function nimsb_enqueue_hero_assets(): void
{
	wp_enqueue_script(
		'nimsb-hero',
		get_theme_file_uri('assets/js/hero.js'),
		array(),
		wp_get_theme()->get('Version'),
		true
	);
}
add_action('wp_enqueue_scripts', 'nimsb_enqueue_hero_assets');

function nimsb_render_hero_block(array $attributes, string $content = '', WP_Block $block = null): string
{
	$posts = nimsb_hero_posts($attributes);
	$background_type = ($attributes['backgroundType'] ?? 'video') === 'image' ? 'image' : 'video';
	$background_image = esc_url($attributes['backgroundImageUrl'] ?? '');
	$background_video = esc_url($attributes['backgroundVideoUrl'] ?? '');

	static $hero_index = 0;
	$hero_index++;
	$carousel_id = 'nimsb-hero-carousel-' . $hero_index;
	$classes = array('nimsb-hero', 'nimsb-hero--has-background');
	$classes[] = $background_type === 'video'
		? 'nimsb-hero--video-background'
		: 'nimsb-hero--image-background';

	$style = '';
	if ($background_type === 'image' && $background_image !== '') {
		$style = ' style="background-image:url(' . esc_attr($background_image) . ')"';
	}

	$background = '';
	if ($background_type === 'video' && $background_video !== '') {
		$background = sprintf(
			'<video class="nimsb-hero__background-video" src="%1$s" autoplay muted loop playsinline preload="metadata" aria-hidden="true"></video>',
			$background_video
		);
	} elseif ($background_type === 'video') {
		$background = '<div class="nimsb-hero__background-placeholder" aria-hidden="true"></div>';
	}

	$slides = '';
	$indicators = '';
	$has_slides = count($posts) > 0;
	foreach ($posts as $index => $post) {
		$is_active = $index === 0;
		$class = $is_active ? 'carousel-item active' : 'carousel-item';
		$title = get_the_title($post);
		$url = get_permalink($post);
		$featured = get_the_post_thumbnail(
			$post,
			'large',
			array(
				'class'    => 'nimsb-hero__featured-image',
				'loading'  => $index === 0 ? 'eager' : 'lazy',
				'decoding' => 'async',
			)
		);

		$slides .= '<div class="' . esc_attr($class) . '">';
		$slides .= '<div class="nimsb-hero__slide-inner">';
		$slides .= '<article class="nimsb-hero__content-card">';
		$slides .= '<h2 class="nimsb-hero__title">' . esc_html($title) . '</h2>';
		$slides .= '</article>';
		$slides .= '<div class="nimsb-hero__featured">';
		if ($featured) {
			$slides .= $featured;
		}
		$slides .= '<div class="nimsb-hero__button-wrapper">';
		$slides .= sprintf(
			'<a class="nimsb-hero__button" href="%1$s">%2$s <span aria-hidden="true">›</span></a>',
			esc_url($url),
			esc_html__('Read more', 'nimsb')
		);
		$slides .= '</div>';
		$slides .= '</div>';
		$slides .= '</div>';
		$slides .= '</div>';

		$indicators .= sprintf(
			'<button type="button" data-nimsb-slide-to="%1$d" class="%2$s" aria-label="%3$s %1$d"%4$s></button>',
			$index,
			$is_active ? 'active' : '',
			esc_attr__('Slide', 'nimsb'),
			$is_active ? ' aria-current="true"' : ''
		);
	}

	if (!$has_slides) {
		$slides = '<div class="nimsb-hero__empty"><p>' . esc_html__('No published news items found.', 'nimsb') . '</p></div>';
	}

	$controls = '';
	if ($has_slides && count($posts) > 1) {
		$controls = sprintf(
			'<button class="nimsb-hero__control nimsb-hero__control--prev" type="button" data-nimsb-slide="prev" aria-label="%1$s"><span aria-hidden="true">‹</span></button>',
			esc_attr__('Previous slide', 'nimsb')
		);
		$controls .= sprintf(
			'<button class="nimsb-hero__control nimsb-hero__control--next" type="button" data-nimsb-slide="next" aria-label="%1$s"><span aria-hidden="true">›</span></button>',
			esc_attr__('Next slide', 'nimsb')
		);
	}

	$html = sprintf(
		'<section %1$s><div class="nimsb-hero__carousel" id="%2$s" data-nimsb-carousel>%3$s<div class="nimsb-hero__container container"><div class="nimsb-hero__indicators">%4$s</div><div class="nimsb-hero__inner">%5$s</div>%6$s</div></div></section>',
		get_block_wrapper_attributes(array(
			'class' => implode(' ', $classes),
		)) . $style,
		esc_attr($carousel_id),
		$background,
		$indicators,
		$slides,
		$controls
	);

	return $html;
}
