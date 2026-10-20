<?php

/**
 * The template for displaying 404 pages (not found)
 *
 * @link https://codex.wordpress.org/Creating_an_Error_404_Page
 *
 * @package UNL
 */

get_header();
?>

<main id="primary" class="site-main container-fluid">

	<section class="error-404 not-found container py-5">
		<div class="row align-items-center py-5">
			<div class="col-12 col-md-6">
				<header class="page-header row title-page py-3 section-title">
					<div class="col-12 col-md-6 text-left bg-white">
						<h1 class="title title-g text-dark my-3 " style="font-weight: 900; line-height: 1.4;"><?php esc_html_e('Page Not Found', 'unl'); ?></h1>
					</div>
				</header><!-- .page-header -->
				<p><?php echo __('We’re sorry, but we couldn’t find the page you’re looking for.', 'unl'); ?></p>
				<p><?php echo __('Please check again that the address you’ve entered is correct, or we suggest you return to the homepage:', 'unl'); ?></p>
				<a class="btn" href="<?php echo home_url(); ?>" >
					<span class="me-3"><strong><?php echo __('Return to Homepage', 'unl'); ?></strong></span>
					<svg style="fill: currentColor;" class="unl-icon-chevron-right" width="26" height="26" aria-hidden="true" focusable="false" viewBox="0 0 294 485" xmlns="http://www.w3.org/2000/svg">
						<path d="M52.8316 484.673C40.1316 484.673 27.4399 479.873 17.6899 470.24C-1.95173 450.832 -2.1434 419.173 17.2649 399.532L172.682 242.223L14.7733 85.4816C-4.8184 66.0316 -4.9434 34.3732 14.5149 14.7732C33.9733 -4.82676 65.6316 -4.93509 85.2233 14.5149L278.532 206.398C298.098 225.823 298.257 257.415 278.873 277.023L88.3983 469.815C78.6233 479.715 65.7233 484.673 52.8316 484.673Z"></path>
					</svg>
				</a>
			
			</div>
			<div class="col-12 col-md-6">
				<div class="page-content px-5">
					<img width="500" src="<?php echo get_asset("logo-nimsb.svg"); ?>" alt="404">
				</div><!-- .page-content -->
			</div>
		</div>

	</section><!-- .error-404 -->

</main><!-- #main -->

<?php
get_footer();
