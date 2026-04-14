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
	<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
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

		<header class=" n__header container-fluid top-0" <?php echo $background_hf_color; ?>>
			<div class="n__header__logo">
				<?php the_custom_logo(); ?>
			</div>

			<button
				class="n__menu-toggle"
				type="button"
				aria-expanded="false"
				aria-controls="primary-navigation"
				aria-label="<?php esc_attr_e('Open menu', 'unl'); ?>">
				<span></span>
				<span></span>
				<span></span>
			</button>

			<nav class=" n__nav-panel" aria-label="<?php esc_attr_e('Primary', 'unl'); ?>">
				<?php
				wp_nav_menu(
					array(
						'theme_location' => 'menu-pages',
						'container'      => false,
						'menu_class'     => 'n__menu',
						'menu_id'        => 'primary-menu',
						'fallback_cb'    => false,
						'walker'         => new Nimsb_Menu_Walker(),
					)
				);
				?>

				<div class="n__search" aria-hidden="true">
					<i class="bi bi-search text-white"></i>
				</div>
			</nav>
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