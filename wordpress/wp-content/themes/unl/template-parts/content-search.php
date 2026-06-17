<?php

/**
 * Template part for displaying results in search pages
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package UNL
 */

$post_type_obj = get_post_type_object(get_post_type());
$type_label    = $post_type_obj ? $post_type_obj->labels->singular_name : '';
$custom_logo_id = (int) get_theme_mod('custom_logo');
$logo_src       = $custom_logo_id ? wp_get_attachment_image_url($custom_logo_id, 'full') : '';

$card_url    = get_permalink();
$target_attr = '';
if (get_post_type() === 'technology-platform') {
	$is_external = get_field('is_external');
	$link        = get_field('link');
	if ($is_external && !empty($link) && is_array($link) && !empty($link['url'])) {
		$card_url = $link['url'];
		if (!empty($link['target'])) {
			$target_attr = ' target="' . esc_attr($link['target']) . '"';
			if ($link['target'] === '_blank') {
				$target_attr .= ' rel="noopener"';
			}
		}
	}
}
?>

<article id="post-<?php the_ID(); ?>" class="search-results-card col-12 col-md-6 col-xl-4 col-list mb-4 px-3">
	<div class="search-results-card__inner">

		<a class="search-results-card__media" href="<?php echo esc_url($card_url); ?>"<?php echo $target_attr; ?> tabindex="-1" aria-hidden="true">
			<?php if (has_post_thumbnail()) : ?>
				<?php the_post_thumbnail('artigos_lista', array('class' => 'search-results-card__image')); ?>
			<?php elseif ($logo_src) : ?>
				<img class="search-results-card__image search-results-card__image--fallback" src="<?php echo esc_url($logo_src); ?>" alt="<?php echo esc_attr(get_bloginfo('name')); ?>" loading="lazy" decoding="async" />
			<?php else : ?>
				<span class="search-results-card__placeholder" aria-hidden="true"></span>
			<?php endif; ?>
		</a>

		<div class="search-results-card__content">

			<?php if ($type_label) : ?>
				<span class="search-results-card__type"><?php echo esc_html($type_label); ?></span>
			<?php endif; ?>

			<h3 class="search-results-card__title unl-card-heading">
				<a href="<?php echo esc_url($card_url); ?>"<?php echo $target_attr; ?>><?php the_title(); ?></a>
			</h3>

			<p class="search-results-card__excerpt"><?php echo esc_html(wp_trim_words(get_the_excerpt(), 20, '&hellip;')); ?></p>

		</div>

	</div>
</article>