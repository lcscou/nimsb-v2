<?php
/**
 * The template for displaying search results pages
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/#search-result
 *
 * @package UNL
 */

get_header();
?>

<main id="primary" class="site-main">

	
	<div class="container">
		
		<?php if ( have_posts() ) : ?>
			
			<!--Title-->
			<div class="row title-page py-3">
				<div class="col-12">
					<h1 class="title title-g text-dark my-3 text-start" style="font-weight: 900;">
						<?php printf( esc_html__( 'Search results for: %s', 'unl' ), '<span>' . get_search_query() . '</span>' ); ?>
					</h1>
				</div>
			</div>

			<?php
			/* Start the Loop */
			while ( have_posts() ) :
				the_post();

				/**
				 * Run the loop for the search to output the results.
				 * If you want to overload this in a child theme then include a file
				 * called content-search.php and that will be used instead.
				 */
				get_template_part( 'template-parts/content', 'archive' );

			endwhile;

			// the_posts_navigation();

		else :

			get_template_part( 'template-parts/content', 'none' );

		endif;
		?>
	</div>
</main><!-- #main -->

<?php
get_footer();
