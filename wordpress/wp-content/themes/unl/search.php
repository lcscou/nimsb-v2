<?php

/**
 * The template for displaying search results pages
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/#search-result
 *
 * @package UNL
 */

get_header();

$total_posts = (int) $GLOBALS['wp_query']->found_posts;
$total_pages = (int) $GLOBALS['wp_query']->max_num_pages;
$paged       = max(1, (int) get_query_var('paged'));
?>

<main id="primary" class="site-main">

	<div class="container">

		<!-- Search header -->
		<div class="row search-results-header py-5">
			<div class="col-12 col-lg-7 mx-auto text-center">

				<h1 class="title title-g search-results-header__title my-3">
					<?php esc_html_e('Search', 'unl'); ?>
				</h1>

				<?php get_search_form(); ?>

				<?php if (have_posts()) : ?>
					<p class="search-results-header__count mt-3">
						<?php
						printf(
							esc_html(
								_n(
									/* translators: 1: number of results, 2: search query */
									'%1$d result for "%2$s"',
									'%1$d results for "%2$s"',
									$total_posts,
									'unl'
								)
							),
							$total_posts,
							esc_html(get_search_query())
						);
						?>
					</p>
				<?php else : ?>
					<p class="search-results-header__count mt-3">
						<?php
						printf(
							/* translators: %s: search query */
							esc_html__('No results found for "%s"', 'unl'),
							esc_html(get_search_query())
						);
						?>
					</p>
				<?php endif; ?>

			</div>
		</div>

		<?php if (have_posts()) : ?>

			<!-- Results grid -->
			<div class="row search-results-grid mb-5">
				<?php while (have_posts()) : the_post(); ?>
					<?php get_template_part('template-parts/content', 'search'); ?>
				<?php endwhile; ?>
			</div>

			<!-- Pagination -->
			<?php if ($total_pages > 1) : ?>
				<nav class="search-results-pagination mb-5" aria-label="<?php esc_attr_e('Search results pagination', 'unl'); ?>">
					<ul class="page-numbers">
						<?php
						$show_all = $total_pages <= 7;
						$start    = $show_all ? 1 : max(1, $paged - 1);
						$end      = $show_all ? $total_pages : min($total_pages, $paged + 1);

						if ($paged > 1) :
						?>
							<li>
								<a class="prev page-numbers" href="<?php echo esc_url(get_pagenum_link($paged - 1)); ?>">
									<?php esc_html_e('Prev', 'unl'); ?>
								</a>
							</li>
						<?php endif; ?>

						<?php if (! $show_all && $start > 1) : ?>
							<li><a class="page-numbers" href="<?php echo esc_url(get_pagenum_link(1)); ?>">1</a></li>
							<?php if ($start > 2) : ?>
								<li><span class="page-numbers dots">&#8230;</span></li>
							<?php endif; ?>
						<?php endif; ?>

						<?php for ($i = $start; $i <= $end; $i++) : ?>
							<?php if ($i === $paged) : ?>
								<li><span class="page-numbers current"><?php echo esc_html($i); ?></span></li>
							<?php else : ?>
								<li><a class="page-numbers" href="<?php echo esc_url(get_pagenum_link($i)); ?>"><?php echo esc_html($i); ?></a></li>
							<?php endif; ?>
						<?php endfor; ?>

						<?php if (! $show_all && $end < $total_pages) : ?>
							<?php if ($end < $total_pages - 1) : ?>
								<li><span class="page-numbers dots">&#8230;</span></li>
							<?php endif; ?>
							<li><a class="page-numbers" href="<?php echo esc_url(get_pagenum_link($total_pages)); ?>"><?php echo esc_html($total_pages); ?></a></li>
						<?php endif; ?>

						<?php if ($paged < $total_pages) : ?>
							<li>
								<a class="next page-numbers" href="<?php echo esc_url(get_pagenum_link($paged + 1)); ?>">
									<?php esc_html_e('Next', 'unl'); ?>
								</a>
							</li>
						<?php endif; ?>
					</ul>
				</nav>
			<?php endif; ?>

		<?php else : ?>

			<div class="row mb-5">
				<div class="col-12 col-lg-7 mx-auto text-center">
					<p class="search-results-header__no-results">
						<?php esc_html_e('Sorry, but nothing matched your search terms. Please try again with some different keywords.', 'unl'); ?>
					</p>
				</div>
			</div>

		<?php endif; ?>

	</div>

</main><!-- #main -->

<?php
get_footer();
