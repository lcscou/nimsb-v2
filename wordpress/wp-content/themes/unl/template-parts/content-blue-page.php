<?php

/**
 * Template part for displaying page content in page.php
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package UNL
 */

// $sections = get_field('sections', get_the_id());
// print_r($sections);
$subtitle = get_field('subtitle');
$video_banner = get_field('video_banner');
$video = $video_banner['video'];
$has_video = !empty($video_banner) && !empty($video_banner['video']);
$white_page_effects = get_field('white_page_effects') == 1 ? 'vision-page-effects' : '';

?>
<!-- <div class="inner-effects <?php //echo $white_page_effects;  
								?>" > -->
<article id="post-<?php the_ID(); ?>" <?php post_class('container-fluid'); ?>>

	<!--Page Thumbnail-->
	<?php if (has_post_thumbnail() && !is_front_page() && !$has_video) : ?>
		<div class="row">
			<div class="col-12 content-thumbnail mb-3 text-center mx-auto">
				<?php the_post_thumbnail('horizontal-artigos'); ?>
			</div>

		</div>
		<div class="container">
			<div class="row">
				<div class="col-12 col-md-8 mx-auto">
					<figcaption class="wp-caption-text"><?php if (get_the_title(get_post_thumbnail_id())) {
															echo get_the_title(get_post_thumbnail_id());
														}
														if (get_the_post_thumbnail_caption()) {
															echo ' - ' .  get_the_post_thumbnail_caption();
														} ?></figcaption>
				</div>
			</div>
		</div>
	<?php endif; ?>
	<!--Breadcrumb-->
	<?php if (!is_front_page()) { ?>
		<div class="container-fluid breadcrumbs pt-4">
			<div class="container">
				<div class="row">
					<div class="col-12 text-white hite">
						<?php
						if (function_exists('custom_wp_breadcrumbs')) {
							custom_wp_breadcrumbs();
						} ?>
					</div>
				</div>
			</div>
		</div>
	<?php } ?>
	<!--Page Title-->

	<?php if (!has_post_thumbnail()) : ?>
		<?php if (!is_front_page() && !get_field('title')) : ?>
			<div class="container">
				<div class="row title-page py-3">
					<div class="title__wrapper col-12 mx-auto">
						<!-- <div class="title__wrapper col-12 col-md-10 mx-auto"> -->
						<h1 class="title title-g text-white my-3 text-capitalize fw-bold unl-heading"><?php echo get_the_title(); ?></h1>
						<?php if ($subtitle) : ?>
							<h2 class="subtitle text-white unl-subheading"><?php echo esc_html($subtitle); ?></h2>
						<?php endif; ?>
					</div>
				</div>
			</div>
		<?php elseif (get_field('title')) : ?>
			<div class="container">
				<div class="row title-page py-3">
					<div class="col-12 mx-auto">
						<h1 class="title title-g text-white my-3 text-capitalize fw-bold unl-heading"><?php echo get_field('title'); ?></h1>
					</div>
				</div>
			</div>
		<?php endif; ?>
	<?php endif; ?>

	<div class="container-fluid graphs-icons">
		<div class="container my-5">
			<div class="row">
				<div class="col-12 col-lg-10 mx-auto bg-white malha-effect p-5">
					<!--Page Content-->
					<?php if (!empty(get_the_content())) : ?>
						<div class="container">
							<div class="row pb-5">
								<div class="col-12 mx-auto">
									<div class="entry-content">
										<?php
										the_content();

										wp_link_pages(
											array(
												'before' => '<div class="page-links">' . esc_html__('Pages:', 'unl'),
												'after'  => '</div>',
											)
										);
										?>
									</div>
								</div>
								<?php if (get_field('enable_anchors', get_the_id()) == 1) : ?>
									<div id="anchor-container" class="col-12 anchors d-flex flex-wrap justify-content-center pt-4"></div>
								<?php endif; ?>
							</div>
						</div>
					<?php endif; ?>

					<?php
					if (have_rows('sections')) :

						// Loop through rows.
						while (have_rows('sections')) : the_row();
							if (get_row_layout() == 'slider') :

								get_template_part('section-parts/content', 'slider');

							elseif (get_row_layout() == 'artigos') :

								get_template_part('section-parts/content', 'artigos');

							// elseif (get_row_layout() == 'relacional') :

							// 	get_template_part('section-parts/content', 'relacional');

							elseif (get_row_layout() == 'call_to_actions') :

								get_template_part('section-parts/content', 'call-to-actions');

							elseif (get_row_layout() == 'colunas') :

								get_template_part('section-parts/content', 'colunas');

							// elseif (get_row_layout() == 'banner') :

							// 	get_template_part('section-parts/content', 'banner');

							// elseif (get_row_layout() == 'quote') :

							// 	get_template_part('section-parts/content', 'quote');

							elseif (get_row_layout() == 'accordion') :

								get_template_part('section-parts/content', 'accordion');

							// elseif (get_row_layout() == 'researchers') :

							// 	get_template_part('section-parts/content', 'researchers');

							// elseif (get_row_layout() == 'newsletter') :

							// 	get_template_part('section-parts/content', 'newsletter');

							elseif (get_row_layout() == 'calls') :

								get_template_part('section-parts/content', 'calls');

							elseif (get_row_layout() == 'research') :

								get_template_part('section-parts/content', 'research');

							elseif (get_row_layout() == 'careers') :

								get_template_part('section-parts/content', 'careers');

							elseif (get_row_layout() == 'team') :

								get_template_part('section-parts/content', 'team');

							elseif (get_row_layout() == 'research_groups') :

								get_template_part('section-parts/content', 'research-groups');

							elseif (get_row_layout() == 'innovation') :

								get_template_part('section-parts/content', 'innovation');

							elseif (get_row_layout() == 'header') :

								get_template_part('section-parts/content', 'header');

							elseif (get_row_layout() == 'text_plus_btns') :

								get_template_part('section-parts/content', 'text-plus-ctas');

							elseif (get_row_layout() == 'implementation_plans') :

								get_template_part('section-parts/content', 'implementation-plans');

							endif;
							wp_reset_postdata();
						endwhile;
					endif;
					?>

				</div>
			</div>
		</div>
	</div>

</article>


<!-- </div> -->