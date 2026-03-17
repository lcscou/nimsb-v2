<?php
/**
 * The template for displaying all single posts
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/#single-post
 *
 * @package UNL
 */

get_header();
?>

<!--Breadcrumb-->
<?php if (!is_front_page()){ ?>
	<div class="container-fluid breadcrumbs pt-4">
		<div class="container">
			<div class="row">
				<div class="col-12">
					<?php 
					if (function_exists('the_breadcrumb')) {
						the_breadcrumb();
					} ?>
				</div>
			</div>
		</div>
	</div>
<?php } ?>
	<main id="primary" class="site-main">
		
		<?php
		while ( have_posts() ) :
			the_post();

			get_template_part( 'template-parts/content', get_post_type() );

		endwhile; // End of the loop.
		?>

	</main><!-- #main -->

<?php
get_footer();
