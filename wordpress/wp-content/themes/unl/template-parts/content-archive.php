<?php

/**
 * Template part for displaying posts
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package UNL
 */

?>
<?php if (get_post_type() == 'eventos') : ?>
	<?php
	$startDate = get_field('start_date', get_the_id());
	$endDate = get_field('end_date', get_the_id());
	?>
	<div class="col-12 col-sm-6 col-md-4 col-list mb-4 type-eventos">
		<div class="inner-post post-list bg-black" style="height: 100%;">
			<div class="inner-radius overflow-hidden" style="height: 100%;">
				<!--Event Image-->
				<div class="thumbnail"><a href="<?php get_the_permalink(); ?>"><?php echo get_the_post_thumbnail(get_the_id(), 'artigos-verticais'); ?></a></div>

				<div class="content-box p-2 p-sm-4" style="height: 100%;">
					<!--Event Date-->
					<p class="event-date-box mb-2 w-100 position-relative fw-bolder fs-5"><span class="bg-black c-white d-inline-flex align-items-center pe-4"><img class="me-2" src="<?php echo get_home_url() . '/wp-content/uploads/2023/11/calendar_icon.svg'; ?>" alt="Event Date"><?php echo $startDate; ?></span></p>
					<!--Event Title-->
					<h2 class="unl-card-heading"><a class="c-black post-list-title fs-6 text-decoration-none unl-card-heading" href="<?php get_the_permalink(); ?>"><?php echo get_the_title(); ?></a></h2>
					<!--Event Excerpt-->
					<?php echo get_the_excerpt(); ?>
					<!--Event Category-->
					<?php //Categories
					$terms = get_the_terms(get_the_id(), 'eventosCat');
					if ($terms) { ?>
						<div class="d-flex flex-wrap taxonomies-list">
							<?php foreach ($terms as $term) { ?>
								<p class="mb-1 taxonomy-unit"><a class="taxonomy-link text-uppercase text-decoration-none fw-bolder" href="<?php echo get_term_link($term->term_id, 'eventosCat'); ?>"><?php echo $term->name; ?></a><span class="taxonomy-comma me-1">,</span></p>
							<?php  } ?>
						</div>
					<?php } ?>
				</div>
			</div>
		</div>
	</div>
<?php else : ?>

	<div id="timestamp_<?php echo get_the_id(); ?>" class="post_<?php echo get_the_id(); ?> post-request row mb-5">
		<div class="thumbnail col-12 col-sm-4">
			<?php echo get_the_post_thumbnail(); ?>
		</div>
		<div class="content-box p-3 col-12 col-sm-8">
			<h2 class="unl-card-heading">
				<a class="c-black post-list-title fw-bold fs-4 text-decoration-none unl-card-heading" href="<?php echo get_the_permalink(); ?>" target="_blank"><?php echo get_the_title(); ?></a>
			</h2>
			<p class="date c-gray unl-card-subheading"><?php echo get_the_date(); ?></p>
		</div>
	</div>
	</hr>


<?php endif; ?>