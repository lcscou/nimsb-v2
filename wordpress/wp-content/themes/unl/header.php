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
	<?php wp_head(); ?>
</head>
<?php $general = get_field('general', 'option'); ?>
<?php $bg_hf = $general['hf_background_color'];
if ($bg_hf) {
	$background_hf_color = 'style="background-color: ' . esc_attr($bg_hf) . ';"';
} else {
	$background_hf_color = "";
} ?>
<?php $bg_page = get_field('background_page') ? get_field('background_page') : ''; ?>

<body <?php body_class($bg_page); ?>>
	<?php
	wp_body_open();
	$isLocal = $_SERVER['HTTP_HOST'] === 'nimsb.local' || $_SERVER['HTTP_HOST'] === 'localhost';
	
	if (!$isLocal) :
	?>
		<div class="unl-preloader" role="status" aria-live="polite" aria-label="<?php esc_attr_e('Loading page', 'unl'); ?>">
			<div class="unl-preloader__animation">
				<lottie-player speed="1.5" src="<?php echo esc_url(get_template_directory_uri() . '/assets/icon-motions/motion-our-work-v2.json'); ?>" background="transparent" loop autoplay></lottie-player>
			</div>
		</div>
	<?php endif; ?>
	<div id="page" class="site">
		<a class="skip-link screen-reader-text" href="#primary"><?php esc_html_e('Skip to content', 'unl'); ?></a>
		<header class=" n__header container-fluid top-0" <?php echo $background_hf_color; ?>>
			<div class="n__header__logo">
				<?php the_custom_logo(); ?>
			</div>
			<nav class=" n__nav-panel" aria-label="<?php esc_attr_e('Primary', 'unl'); ?>">
				<?php
				wp_nav_menu(
					array(
						'theme_location' => 'menu-pages',
						'container' => false,
						'menu_class' => 'n__menu',
						'menu_id' => 'primary-menu',
						'fallback_cb' => false,
						'walker' => new Nimsb_Menu_Walker(),
					)
				);
				?>
			</nav>
			<div class="nimsb-search ">
				<?php get_search_form(); ?>
			</div>
			<button class="n__menu-toggle" type="button" aria-expanded="false" aria-controls="primary-navigation"
				aria-label="<?php esc_attr_e('Open menu', 'unl'); ?>">
				<span></span>
				<span></span>
				<span></span>
			</button>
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