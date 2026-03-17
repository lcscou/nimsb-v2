<?php

/**
 * The header for our theme
 *
 * This is the template that displays all of the <head> section and everything up until <div id="content">
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package UNL
 */

?>
<!doctype html>
<html <?php language_attributes(); ?>>

<head>
	<meta charset="<?php bloginfo('charset'); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="profile" href="https://gmpg.org/xfn/11">
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-1BmE4kWBq78iYhFldvKuhfTAU6auU8tT94WrHftjDbrCEXSU1oBoqyl2QvZ6jIW3" crossorigin="anonymous">
	<link rel="preconnect" href="https://fonts.googleapis.com">
	<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
	<link href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,100;0,300;0,400;0,500;0,700;0,900;1,100;1,300;1,400;1,500;1,700;1,900&display=swap" rel="stylesheet">
	<link rel="stylesheet" href="https://use.typekit.net/ees7nhc.css">
	<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.10.1/styles/overlayscrollbars.min.css">
	<script src="https://unpkg.com/masonry-layout@4/dist/masonry.pkgd.min.js"></script>
	<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js" defer></script>
	<script id="Cookiebot" src="https://consent.cookiebot.com/uc.js" data-cbid="69960a41-9ef2-4947-bed7-e156228cbb2d" data-blockingmode="auto" type="text/javascript"></script>

	<!-- Matomo -->
	<script>
		var _paq = window._paq = window._paq || [];
		/* tracker methods like "setCustomDimension" should be called before "trackPageView" */
		_paq.push(['trackPageView']);
		_paq.push(['enableLinkTracking']);
		(function() {
			var u = "https://stats.webview.pt/";
			_paq.push(['setTrackerUrl', u + 'matomo.php']);
			_paq.push(['setSiteId', '113']);
			var d = document,
				g = d.createElement('script'),
				s = d.getElementsByTagName('script')[0];
			g.async = true;
			g.src = u + 'matomo.js';
			s.parentNode.insertBefore(g, s);
		})();
	</script>
	<!-- End Matomo Code -->
	<?php wp_head(); ?>
</head>

<?php $general = get_field('general', 'option'); ?>
<?php $bg_hf = $general['hf_background_color'];
if ($bg_hf) {
	$background_hf_color = "style='background-color: " . $bg_hf . ";'";
} else {
	$background_hf_color = "";
} ?>

<?php $bg_page = get_field('background_page') ?  get_field('background_page') : ''; ?>

<body <?php body_class($bg_page); ?>>
	<?php wp_body_open(); ?>
	<div id="page" class="site">
		<a class="skip-link screen-reader-text" href="#primary"><?php esc_html_e('Skip to content', 'unl'); ?></a>

		<!-- <header id="masthead" class="site-header container-fluid position-absolute top-0" <?php //echo $background_hf_color; ?>> -->
		<header id="masthead" class="site-header container-fluid top-0" <?php echo $background_hf_color; ?>>
			<!-- <div class="row top-header px-2 px-md-5 py-2">
				</div> -->
			<!-- <div class="container"> -->
			<div class="row header align-items-center justify-content-between mw-1520 mx-auto pt-3">
				<!--Logotipo-->
				<div class="site-branding col-6 col-md-2 col-xl-2">
					<?php
					the_custom_logo();
					?>
					<h1 class="site-title"><a href="<?php echo esc_url(home_url('/')); ?>" rel="home"><?php bloginfo('name'); ?></a></h1>
					<?php
					$unl_description = get_bloginfo('description', 'display');
					if ($unl_description || is_customize_preview()) :
					?>
						<p class="site-description d-none"><?php echo $unl_description; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped 
															?></p>
					<?php endif; ?>
				</div>

				<!--Menus-->
				<div class="col-6 col-md-10 col-xl-8 d-flex align-items-center justify-content-end">
					<nav id="site-navigation" class="main-navigation">
						<!-- <button class="menu-toggle" aria-controls="primary-menu" aria-expanded="false"><span class="line"></span><span class="line"></span><span class="line"></span></button> -->
						<?php
						wp_nav_menu(
							array(
								'theme_location' => 'menu-pages',
								'menu_id'        => 'primary-menu',
							)
						);
						?>
					</nav><!-- #site-navigation -->
					<!-- <div class="lupa">
							<svg width="17" height="17" viewBox="0 0 17 17" fill="none" xmlns="http://www.w3.org/2000/svg">
								<circle cx="7" cy="7" r="6" stroke="white"/>
								<path d="M16 16L13 13" stroke="white"/>
							</svg>
						</div> -->
				</div>


				<div class="nimsb-search col-12 col-md-2 mx-auto position-relative mb-4 mb-xl-0">
					<form action="/" method="get" class="d-flex">
						<input type="text" name="s" id="search-mobile" placeholder="Pesquisar" value="<?php the_search_query(); ?>" />
						<svg id="Camada_2" data-name="Camada 2" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 97.23 97.23">
							<g id="Layer_3" data-name="Layer 3">
								<path d="m86.65,10.58c-14.11-14.11-37.07-14.11-51.18,0-6.84,6.84-10.6,15.92-10.6,25.59,0,7.64,2.36,14.91,6.71,20.99L1.76,86.99c-2.34,2.34-2.34,6.14,0,8.49,1.17,1.17,2.71,1.76,4.24,1.76s3.07-.59,4.24-1.76l29.82-29.82c6.26,4.46,13.62,6.7,20.99,6.7,9.27,0,18.54-3.53,25.59-10.58,14.11-14.11,14.11-37.07,0-51.18Zm-8.49,42.7c-9.43,9.43-24.78,9.43-34.21,0-4.57-4.57-7.09-10.64-7.09-17.11s2.52-12.54,7.09-17.11c4.72-4.72,10.91-7.07,17.11-7.07s12.39,2.36,17.11,7.07c9.43,9.43,9.43,24.78,0,34.21Z" style="fill: #fff; stroke-width: 0px;" />
							</g>
						</svg>
					</form>
				</div>
			</div>
			<!-- </div> -->
			<!-- <div class="search-mobile container-fluid">
				<div class="container">
					<div class="row">
						<div class="col-12 col-md-8 mx-auto position-relative">
							<form action="/" method="get"  class="d-flex">
								<input type="text" name="s" id="search-mobile" placeholder="Pesquisar" value="<?php the_search_query(); ?>" />
								<input class="btn-search" type="submit" value="Search" />
							</form>
						</div>
					</div>
				</div>
			</div> -->

		</header><!-- #masthead -->

		<div class="popup d-none">
			<div class="inner-popup">
				<p class="close-popup"><span></span><span></span></p>
				<div class="row content p-5">
					<div class="col-12 col-md-4 image"></div>
					<div class="col-12 col-md-8 ">
						<h2 class="title"></h2>
						<div class="content-text"></div>
					</div>
				</div>
			</div>
		</div>