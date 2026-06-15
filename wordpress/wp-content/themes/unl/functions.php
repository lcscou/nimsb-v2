<?php

/**
 * UNL functions and definitions
 *
 * @link https://developer.wordpress.org/themes/basics/theme-functions/
 *
 * @package UNL
 */

if (!defined('_S_VERSION')) {
	// Replace the version number of the theme on each release.
	define('_S_VERSION', '1.1.5');
}

/**
 * Sets up theme defaults and registers support for various WordPress features.
 *
 * Note that this function is hooked into the after_setup_theme hook, which
 * runs before the init hook. The init hook is too late for some features, such
 * as indicating support for post thumbnails.
 */
function unl_setup()
{
	/*
		* Make theme available for translation.
		* Translations can be filed in the /languages/ directory.
		* If you're building a theme based on UNL, use a find and replace
		* to change 'unl' to the name of your theme in all the template files.
		*/
	load_theme_textdomain('unl', get_template_directory() . '/languages');

	// Add default posts and comments RSS feed links to head.
	add_theme_support('automatic-feed-links');

	/*
		* Let WordPress manage the document title.
		* By adding theme support, we declare that this theme does not use a
		* hard-coded <title> tag in the document head, and expect WordPress to
		* provide it for us.
		*/
	add_theme_support('title-tag');

	/*
		* Enable support for Post Thumbnails on posts and pages.
		*
		* @link https://developer.wordpress.org/themes/functionality/featured-images-post-thumbnails/
		*/
	add_theme_support('post-thumbnails');

	// This theme uses wp_nav_menu() in one location.
	register_nav_menus(
		array(
			'menu-1' => esc_html__('Primary', 'unl'),
			'menu-pages' => esc_html__('Menu Pages', 'unl'),
			'footerMenu' => esc_html__('Footer Menu', 'unl'),
			'copyMenu' => esc_html__('Copyright', 'unl'),
		)
	);

	/*
		* Switch default core markup for search form, comment form, and comments
		* to output valid HTML5.
		*/
	add_theme_support(
		'html5',
		array(
			'search-form',
			'comment-form',
			'comment-list',
			'gallery',
			'caption',
			'style',
			'script',
		)
	);

	// Set up the WordPress core custom background feature.
	add_theme_support(
		'custom-background',
		apply_filters(
			'unl_custom_background_args',
			array(
				'default-color' => 'ffffff',
				'default-image' => '',
			)
		)
	);

	// Add theme support for selective refresh for widgets.
	add_theme_support('customize-selective-refresh-widgets');

	/**
	 * Add support for core custom logo.
	 *
	 * @link https://codex.wordpress.org/Theme_Logo
	 */
	add_theme_support(
		'custom-logo',
		array(
			'height'      => 250,
			'width'       => 250,
			'flex-width'  => true,
			'flex-height' => true,
		)
	);
}
add_action('after_setup_theme', 'unl_setup');

/**
 * Set the content width in pixels, based on the theme's design and stylesheet.
 *
 * Priority 0 to make it available to lower priority callbacks.
 *
 * @global int $content_width
 */
function unl_content_width()
{
	$GLOBALS['content_width'] = apply_filters('unl_content_width', 640);
}
add_action('after_setup_theme', 'unl_content_width', 0);

/**
 * Register widget area.
 *
 * @link https://developer.wordpress.org/themes/functionality/sidebars/#registering-a-sidebar
 */
function unl_widgets_init()
{
	register_sidebar(
		array(
			'name'          => esc_html__('Sidebar', 'unl'),
			'id'            => 'sidebar-1',
			'description'   => esc_html__('Add widgets here.', 'unl'),
			'before_widget' => '<section id="%1$s" class="widget %2$s">',
			'after_widget'  => '</section>',
			'before_title'  => '<h2 class="widget-title">',
			'after_title'   => '</h2>',
		)
	);
	register_sidebar(
		array(
			'name'          => esc_html__('Newsletter', 'unl'),
			'id'            => 'newsletter',
			'description'   => esc_html__('Add widgets here.', 'unl'),
			'before_widget' => '<section id="%1$s" class="widget %2$s">',
			'after_widget'  => '</section>',
			'before_title'  => '<h2 class="widget-title">',
			'after_title'   => '</h2>',
		)
	);
}
add_action('widgets_init', 'unl_widgets_init');

/**
 * Enqueue scripts and styles.
 */
function unl_scripts()
{
	$theme_uri = get_template_directory_uri();

	wp_enqueue_style('unl-bootstrap', 'https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css', array(), '5.1.3');
	wp_style_add_data('unl-bootstrap', 'integrity', 'sha384-1BmE4kWBq78iYhFldvKuhfTAU6auU8tT94WrHftjDbrCEXSU1oBoqyl2QvZ6jIW3');
	wp_style_add_data('unl-bootstrap', 'crossorigin', 'anonymous');

	wp_enqueue_style('unl-bootstrap-icons', 'https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css', array(), '1.13.1');
	wp_enqueue_style('unl-roboto-font', 'https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,100;0,300;0,400;0,500;0,700;0,900;1,100;1,300;1,400;1,500;1,700;1,900&display=swap', array(), null);
	wp_enqueue_style('unl-typekit', 'https://use.typekit.net/ees7nhc.css', array(), null);
	wp_enqueue_style('unl-overlayscrollbars', 'https://cdn.jsdelivr.net/npm/overlayscrollbars@2.10.1/styles/overlayscrollbars.min.css', array(), '2.10.1');

	wp_enqueue_style('unl-style', get_stylesheet_uri(), array(), _S_VERSION);
	wp_style_add_data('unl-style', 'rtl', 'replace');
	wp_enqueue_style('flickity', $theme_uri . '/css/flickity.css', array(), _S_VERSION);
	wp_enqueue_style('header', $theme_uri . '/css/header.css', array(), _S_VERSION);
	wp_enqueue_style('single-research-groups', $theme_uri . '/css/single-research-groups.css', array(), _S_VERSION);
	wp_enqueue_style('single-know-better-our-research', $theme_uri . '/css/single-know-better-our-research.css', array(), _S_VERSION);

	if (is_front_page()) {
		wp_enqueue_style('unl-content-hero', $theme_uri . '/css/content-hero.css', array('unl-style'), _S_VERSION);
	}

	// 	wp_enqueue_script('unl-cookiebot', 'https://consent.cookiebot.com/uc.js', array(), null, false);
	// 	wp_script_add_data('unl-cookiebot', 'id', 'Cookiebot');
	// 	wp_script_add_data('unl-cookiebot', 'data-cbid', '69960a41-9ef2-4947-bed7-e156228cbb2d');
	// 	wp_script_add_data('unl-cookiebot', 'data-blockingmode', 'auto');
	// 	wp_add_inline_script(
	// 		'unl-cookiebot',
	// 		"var _paq = window._paq = window._paq || [];
	// _paq.push(['trackPageView']);
	// _paq.push(['enableLinkTracking']);
	// (function() {
	// 	var u = 'https://stats.webview.pt/';
	// 	_paq.push(['setTrackerUrl', u + 'matomo.php']);
	// 	_paq.push(['setSiteId', '113']);
	// 	var d = document,
	// 		g = d.createElement('script'),
	// 		s = d.getElementsByTagName('script')[0];
	// 	g.async = true;
	// 	g.src = u + 'matomo.js';
	// 	s.parentNode.insertBefore(g, s);
	// })();",
	// 		'after'
	// 	);

	wp_enqueue_script('unl-navigation', $theme_uri . '/js/navigation.js', array(), _S_VERSION, true);
	wp_enqueue_script('flickity', $theme_uri . '/js/flickity.pkgd.min.js', array('jquery'), _S_VERSION, true);
	wp_enqueue_script('flickity-fade', $theme_uri . '/js/flickity-fade.js', array('flickity'), _S_VERSION, true);
	wp_enqueue_script('equalheight', $theme_uri . '/js/jquery.equalheight.min.js', array('jquery'), _S_VERSION, true);
	wp_enqueue_script('inview', $theme_uri . '/js/jquery.inview.min.js', array('jquery'), _S_VERSION, true);
	wp_enqueue_script('unl-popper', 'https://cdn.jsdelivr.net/npm/@popperjs/core@2.10.2/dist/umd/popper.min.js', array(), '2.10.2', true);
	wp_script_add_data('unl-popper', 'integrity', 'sha384-7+zCNj/IqJ95wo16oMtfsKbZ9ccEh31eOz1HGyDuCQ6wgnyJNSYdrPa03rtR1zdB');
	wp_script_add_data('unl-popper', 'crossorigin', 'anonymous');
	wp_enqueue_script('unl-bootstrap', 'https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.min.js', array('unl-popper'), '5.1.3', true);
	wp_script_add_data('unl-bootstrap', 'integrity', 'sha384-QJHtvGhmr9XOIpI6YVutG+2QOK9T+ZnN4kzFN1RtK3zEFEIsxhlmWl5/YESvpZ13');
	wp_script_add_data('unl-bootstrap', 'crossorigin', 'anonymous');
	wp_enqueue_script('unl-simple-parallax', 'https://cdn.jsdelivr.net/npm/simple-parallax-js@5.6.1/dist/simpleParallax.min.js', array(), '5.6.1', true);
	wp_enqueue_script('unl-masonry', 'https://unpkg.com/masonry-layout@4/dist/masonry.pkgd.min.js', array(), '4', true);
	wp_enqueue_script('unl-gsap', 'https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js', array(), '3.12.2', true);
	wp_script_add_data('unl-gsap', 'defer', true);
	wp_enqueue_script('unl-overlayscrollbars', 'https://cdn.jsdelivr.net/npm/overlayscrollbars@2.10.1/browser/overlayscrollbars.browser.es6.min.js', array(), '2.10.1', true);
	wp_add_inline_script(
		'unl-overlayscrollbars',
		"document.addEventListener('DOMContentLoaded', function() {
	if (typeof OverlayScrollbarsGlobal === 'undefined') {
		return;
	}

	var OverlayScrollbars = OverlayScrollbarsGlobal.OverlayScrollbars;
	var verticalOnlyOptions = {
		overflow: {
			x: 'hidden',
			y: 'scroll'
		},
		scrollbars: {
			theme: 'os-theme-light',
			autoHide: 'never',
			visibility: 'auto'
		}
	};

	window.updateOverlayScrollbars = function(el) {
		if (!el) {
			return null;
		}

		var instance = OverlayScrollbars(el);
		if (instance) {
			instance.update(true);
		}

		return instance;
	};

	document.querySelectorAll('.scrollbar, .container-scroll, .popup__content .popup__text, .team-member__content, .panel-positions').forEach(function(el) {
		OverlayScrollbars(el, verticalOnlyOptions);
	});
});"
	);
	wp_enqueue_script('js', $theme_uri . '/js/js.js', array('jquery', 'jquery-ui-sortable', 'flickity', 'flickity-fade', 'unl-bootstrap', 'unl-simple-parallax', 'unl-masonry', 'unl-gsap', 'unl-overlayscrollbars'), 2.7, true);

	if (is_singular() && comments_open() && get_option('thread_comments')) {
		wp_enqueue_script('comment-reply');
	}
}
add_action('wp_enqueue_scripts', 'unl_scripts');

function unl_resource_hints($urls, $relation_type)
{
	if ('preconnect' !== $relation_type) {
		return $urls;
	}

	$urls[] = array(
		'href' => 'https://fonts.googleapis.com',
	);
	$urls[] = array(
		'href'        => 'https://fonts.gstatic.com',
		'crossorigin' => 'anonymous',
	);

	return $urls;
}
add_filter('wp_resource_hints', 'unl_resource_hints', 10, 2);

function unl_style_loader_tag($html, $handle, $href, $media)
{
	$attributes = array();
	$integrity = wp_styles()->get_data($handle, 'integrity');
	$crossorigin = wp_styles()->get_data($handle, 'crossorigin');

	if ($integrity) {
		$attributes[] = 'integrity="' . esc_attr($integrity) . '"';
	}

	if ($crossorigin) {
		$attributes[] = 'crossorigin="' . esc_attr($crossorigin) . '"';
	}

	if (empty($attributes)) {
		return $html;
	}

	return sprintf(
		'<link rel="stylesheet" id="%s-css" href="%s" media="%s" %s />' . "\n",
		esc_attr($handle),
		esc_url($href),
		esc_attr($media),
		implode(' ', $attributes)
	);
}
add_filter('style_loader_tag', 'unl_style_loader_tag', 10, 4);

function unl_script_loader_tag($tag, $handle, $src)
{
	$wp_scripts = wp_scripts();
	$attributes = array();

	foreach (array('id', 'integrity', 'crossorigin', 'data-cbid', 'data-blockingmode') as $attribute) {
		$value = $wp_scripts->get_data($handle, $attribute);

		if ($value) {
			$attributes[] = $attribute . '="' . esc_attr($value) . '"';
		}
	}

	if ($wp_scripts->get_data($handle, 'defer')) {
		$attributes[] = 'defer';
	}

	if (empty($attributes)) {
		return $tag;
	}

	return sprintf(
		'<script src="%s" %s></script>' . "\n",
		esc_url($src),
		implode(' ', $attributes)
	);
}
add_filter('script_loader_tag', 'unl_script_loader_tag', 10, 3);

/**
 * Implement the Custom Header feature.
 */
require get_template_directory() . '/inc/custom-header.php';

/**
 * Custom template tags for this theme.
 */
require get_template_directory() . '/inc/template-tags.php';

/**
 * Functions which enhance the theme by hooking into WordPress.
 */
require get_template_directory() . '/inc/template-functions.php';

/**
 * Customizer additions.
 */
require get_template_directory() . '/inc/customizer.php';

/**
 * Custom menu walker.
 */
require get_template_directory() . '/inc/nimsb-menu-walker.php';
require get_template_directory() . '/inc/research-groups-archive.php';

/**
 * Load Jetpack compatibility file.
 */
if (defined('JETPACK__VERSION')) {
	require get_template_directory() . '/inc/jetpack.php';
}


/**
 * SVG
 */

function cc_mime_types($mimes)
{
	$mimes['svg'] = 'image/svg+xml';
	$mimes['svgz'] = 'image/svg+xml';
	return $mimes;
}

/**
 * Render the shared chevron-right SVG inline so templates can recolor it.
 *
 * @param array<string, string> $attributes Optional SVG attributes.
 * @return string
 */
function unl_get_chevron_right_icon($attributes = array())
{
	static $icon_markup = null;

	if (null === $icon_markup) {
		$icon_path = get_template_directory() . '/assets/icon-chevron-right.svg';
		$icon_markup = is_readable($icon_path) ? file_get_contents($icon_path) : '';

		if ($icon_markup) {
			$icon_markup = preg_replace('/\s(?:fill|width|height)="[^"]*"/i', '', $icon_markup);
		}
	}

	if (empty($icon_markup)) {
		return '';
	}

	$attributes = wp_parse_args(
		$attributes,
		array(
			'class' => '',
			'style' => '',
			'width' => '',
			'height' => '',
			'aria-hidden' => 'true',
			'focusable' => 'false',
		)
	);

	$attributes['class'] = trim('unl-icon-chevron-right ' . $attributes['class']);

	$style = 'fill: currentColor;';
	if (!empty($attributes['style'])) {
		$style .= ' ' . trim($attributes['style']);
	}

	$svg_attributes = ' style="' . esc_attr(trim($style)) . '"';

	foreach (array('class', 'width', 'height', 'aria-hidden', 'focusable') as $attribute_name) {
		if (!empty($attributes[$attribute_name])) {
			$svg_attributes .= sprintf(' %s="%s"', esc_attr($attribute_name), esc_attr($attributes[$attribute_name]));
		}
	}

	$svg_markup = preg_replace('/<svg\b/i', '<svg' . $svg_attributes, $icon_markup, 1);

	return is_string($svg_markup) ? $svg_markup : '';
}

add_filter('upload_mimes', 'cc_mime_types');
add_filter('wp_check_filetype_and_ext', function ($data, $file, $filename, $mimes) {
	$filetype = wp_check_filetype($filename, $mimes);
	return [

		'ext'             => $filetype['ext'],

		'type'            => $filetype['type'],

		'proper_filename' => $data['proper_filename']
	];
}, 10, 4);


add_filter('get_the_archive_title_prefix', '__return_empty_string');


/**
 * Custom Post Types
 */

//Reitores
// function custom_post_type_reitores(){
// 	// Set UI labels for Custom Post Type
// 	$labels = array(
// 		'name'                => _x('Reitores', 'Post Type General Name', 'lumiar'),
// 		'singular_name'       => _x('Reitores', 'Post Type Singular Name', 'lumiar'),
// 		'menu_name'           => __('Reitores', 'lumiar'),
// 		'parent_item_colon'   => __('Parent Reitores', 'lumiar'),
// 		'all_items'           => __('All Reitores', 'lumiar'),
// 		'view_item'           => __('View Reitores', 'lumiar'),
// 		'add_new_item'        => __('Add New Reitores', 'lumiar'),
// 		'add_new'             => __('Add New', 'lumiar'),
// 		'edit_item'           => __('Edit Reitores', 'lumiar'),
// 		'update_item'         => __('Update Reitores', 'lumiar'),
// 		'search_items'        => __('Search Reitores', 'lumiar'),
// 		'not_found'           => __('Not Found', 'lumiar'),
// 		'not_found_in_trash'  => __('Not found in Trash', 'lumiar'),
// 	);
// 	// Set other options for Custom Post Type
// 	$args = array(
// 		'label'               => __('Reitores', 'lumiar'),
// 		'description'         => __('Reitores news and reviews', 'lumiar'),
// 		'labels'              => $labels,
// 		'supports'            => array('title', 'custom-fields', 'editor', 'thumbnail'),
// 		// 'taxonomies'          => array('Editais', 'category'),
// 		'hierarchical'        => true,
// 		'public'              => true,
// 		'show_ui'             => true,
// 		'show_in_menu'        => true,
// 		'show_in_nav_menus'   => true,
// 		'show_in_admin_bar'   => true,
// 		'menu_position'       => 5,
// 		'menu_icon'       	  => 'dashicons-businessman',
// 		'can_export'          => true,
// 		'has_archive'         => true,
// 		'exclude_from_search' => false,
// 		'publicly_queryable'  => true,
// 		'capability_type'     => 'post',
// 		'show_in_rest' => true,

// 	);
// 	register_post_type('reitores', $args);
// }
// add_action('init', 'custom_post_type_reitores', 0);


// add_action('init', 'reitores_hierarchical_taxonomy', 0);
// function reitores_hierarchical_taxonomy(){

// 	$labels = array(
// 		'name' => _x('Categoria', 'taxonomy general name'),
// 		'singular_name' => _x('Categoria', 'taxonomy singular name'),
// 		'search_items' =>  __('Search Categoria'),
// 		'all_items' => __('All Categoria'),
// 		'parent_item' => __('Parent Categoria'),
// 		'parent_item_colon' => __('Parent Categoria:'),
// 		'edit_item' => __('Edit Categoria'),
// 		'update_item' => __('Update Categoria'),
// 		'add_new_item' => __('Add New Categoria'),
// 		'new_item_name' => __('New Categoria Name'),
// 		'menu_name' => __('Taxonomias'),
// 	);

// 	register_taxonomy('reitores', array('reitores'), array(
// 		'hierarchical' => true,
// 		'labels' => $labels,
// 		'show_ui' => true,
// 		'show_in_rest' => true,
// 		'show_admin_column' => true,
// 		'query_var' => true,
// 		'rewrite' => array('slug' => 'reitores'),
// 	));
// }

//Coordenadores
// function custom_post_type_coordenadores(){
// 	// Set UI labels for Custom Post Type
// 	$labels = array(
// 		'name'                => _x('coordenadores', 'Post Type General Name', 'lumiar'),
// 		'singular_name'       => _x('Coordenadores', 'Post Type Singular Name', 'lumiar'),
// 		'menu_name'           => __('Coordenadores', 'lumiar'),
// 		'parent_item_colon'   => __('Parent Coordenadores', 'lumiar'),
// 		'all_items'           => __('All Coordenadores', 'lumiar'),
// 		'view_item'           => __('View Coordenadores', 'lumiar'),
// 		'add_new_item'        => __('Add New Coordenadores', 'lumiar'),
// 		'add_new'             => __('Add New', 'lumiar'),
// 		'edit_item'           => __('Edit Coordenadores', 'lumiar'),
// 		'update_item'         => __('Update Coordenadores', 'lumiar'),
// 		'search_items'        => __('Search Coordenadores', 'lumiar'),
// 		'not_found'           => __('Not Found', 'lumiar'),
// 		'not_found_in_trash'  => __('Not found in Trash', 'lumiar'),
// 	);
// 	// Set other options for Custom Post Type
// 	$args = array(
// 		'label'               => __('Coordenadores', 'lumiar'),
// 		'description'         => __('Coordenadores news and reviews', 'lumiar'),
// 		'labels'              => $labels,
// 		'supports'            => array('title', 'custom-fields', 'editor', 'thumbnail'),
// 		// 'taxonomies'          => array('Editais', 'category'),
// 		'hierarchical'        => true,
// 		'public'              => true,
// 		'show_ui'             => true,
// 		'show_in_menu'        => true,
// 		'show_in_nav_menus'   => true,
// 		'show_in_admin_bar'   => true,
// 		'menu_position'       => 5,
// 		'menu_icon'       	  => 'dashicons-groups',
// 		'can_export'          => true,
// 		'has_archive'         => true,
// 		'exclude_from_search' => false,
// 		'publicly_queryable'  => true,
// 		'capability_type'     => 'post',
// 		'show_in_rest' => true,

// 	);
// 	register_post_type('coordenadores', $args);
// }
// add_action('init', 'custom_post_type_coordenadores', 0);


// add_action('init', 'taxCoordenadores_hierarchical_taxonomy', 0);
// function taxCoordenadores_hierarchical_taxonomy(){

// 	$labels = array(
// 		'name' => _x('Categoria', 'taxonomy general name'),
// 		'singular_name' => _x('Categoria', 'taxonomy singular name'),
// 		'search_items' =>  __('Search Categoria'),
// 		'all_items' => __('All Categoria'),
// 		'parent_item' => __('Parent Categoria'),
// 		'parent_item_colon' => __('Parent Categoria:'),
// 		'edit_item' => __('Edit Categoria'),
// 		'update_item' => __('Update Categoria'),
// 		'add_new_item' => __('Add New Categoria'),
// 		'new_item_name' => __('New Categoria Name'),
// 		'menu_name' => __('Taxonomias'),
// 	);

// 	register_taxonomy('taxCoordenadores', array('coordenadores'), array(
// 		'hierarchical' => true,
// 		'labels' => $labels,
// 		'show_ui' => true,
// 		'show_in_rest' => true,
// 		'show_admin_column' => true,
// 		'query_var' => true,
// 		'rewrite' => array('slug' => 'coordenadores'),
// 	));
// }

//Eventos
// function custom_post_type_eventos(){
// 	// Set UI labels for Custom Post Type
// 	$labels = array(
// 		'name'                => _x('Eventos', 'Post Type General Name', 'lumiar'),
// 		'singular_name'       => _x('Eventos', 'Post Type Singular Name', 'lumiar'),
// 		'menu_name'           => __('Eventos', 'lumiar'),
// 		'parent_item_colon'   => __('Parent Eventos', 'lumiar'),
// 		'all_items'           => __('All Eventos', 'lumiar'),
// 		'view_item'           => __('View Eventos', 'lumiar'),
// 		'add_new_item'        => __('Add New Eventos', 'lumiar'),
// 		'add_new'             => __('Add New', 'lumiar'),
// 		'edit_item'           => __('Edit Eventos', 'lumiar'),
// 		'update_item'         => __('Update Eventos', 'lumiar'),
// 		'search_items'        => __('Search Eventos', 'lumiar'),
// 		'not_found'           => __('Not Found', 'lumiar'),
// 		'not_found_in_trash'  => __('Not found in Trash', 'lumiar'),
// 	);
// 	// Set other options for Custom Post Type
// 	$args = array(
// 		'label'               => __('Eventos', 'lumiar'),
// 		'description'         => __('Eventos news and reviews', 'lumiar'),
// 		'labels'              => $labels,
// 		'supports'            => array('title', 'custom-fields', 'editor', 'thumbnail'),
// 		// 'taxonomies'          => array('Editais', 'category'),
// 		'hierarchical'        => true,
// 		'public'              => true,
// 		'show_ui'             => true,
// 		'show_in_menu'        => true,
// 		'show_in_nav_menus'   => true,
// 		'show_in_admin_bar'   => true,
// 		'menu_position'       => 5,
// 		'menu_icon'       	  => 'dashicons-calendar-alt',
// 		'can_export'          => true,
// 		'has_archive'         => true,
// 		'exclude_from_search' => false,
// 		'publicly_queryable'  => true,
// 		'capability_type'     => 'post',
// 		'show_in_rest' => true,

// 	);
// 	register_post_type('eventos', $args);
// }
// add_action('init', 'custom_post_type_eventos', 0);


// add_action('init', 'eventosCat_hierarchical_taxonomy', 0);
// function eventosCat_hierarchical_taxonomy(){

$labels = array(
	'name' => _x('Categoria', 'taxonomy general name'),
	'singular_name' => _x('Categoria', 'taxonomy singular name'),
	'search_items' =>  __('Search Categoria'),
	'all_items' => __('All Categoria'),
	'parent_item' => __('Parent Categoria'),
	'parent_item_colon' => __('Parent Categoria:'),
	'edit_item' => __('Edit Categoria'),
	'update_item' => __('Update Categoria'),
	'add_new_item' => __('Add New Categoria'),
	'new_item_name' => __('New Categoria Name'),
	'menu_name' => __('Taxonomias'),
);

register_taxonomy('eventosCat', array('eventos'), array(
	'hierarchical' => true,
	'labels' => $labels,
	'show_ui' => true,
	'show_in_rest' => true,
	'show_admin_column' => true,
	'query_var' => true,
	'rewrite' => array('slug' => 'eventos-category'),
));
// }



//Call to action
function custom_post_type_call_to_action()
{
	// Set UI labels for Custom Post Type
	$labels = array(
		'name'                => _x('Call to action', 'Post Type General Name', 'lumiar'),
		'singular_name'       => _x('Call to action', 'Post Type Singular Name', 'lumiar'),
		'menu_name'           => __('Call to action', 'lumiar'),
		'parent_item_colon'   => __('Parent Call to action', 'lumiar'),
		'all_items'           => __('All Call to actions', 'lumiar'),
		'view_item'           => __('View Call to action', 'lumiar'),
		'add_new_item'        => __('Add New Call to action', 'lumiar'),
		'add_new'             => __('Add New', 'lumiar'),
		'edit_item'           => __('Edit Call to action', 'lumiar'),
		'update_item'         => __('Update Call to action', 'lumiar'),
		'search_items'        => __('Search Call to action', 'lumiar'),
		'not_found'           => __('Not Found', 'lumiar'),
		'not_found_in_trash'  => __('Not found in Trash', 'lumiar'),
	);
	// Set other options for Custom Post Type
	$args = array(
		'label'               => __('Call to action', 'lumiar'),
		'description'         => __('Call to action news and reviews', 'lumiar'),
		'labels'              => $labels,
		'supports'            => array('title', 'custom-fields', 'thumbnail'),
		// 'taxonomies'          => array('Editais', 'category'),
		'hierarchical'        => true,
		'public'              => true,
		'show_ui'             => true,
		'show_in_menu'        => true,
		'show_in_nav_menus'   => true,
		'show_in_admin_bar'   => true,
		'menu_position'       => 5,
		'menu_icon'       	  => 'dashicons-external',
		'can_export'          => true,
		'has_archive'         => true,
		'exclude_from_search' => false,
		'publicly_queryable'  => true,
		'capability_type'     => 'post',
		'show_in_rest' => true,

	);
	register_post_type('call_to_action', $args);
}
add_action('init', 'custom_post_type_call_to_action', 0);


//Calls
function custom_post_type_calls()
{
	// Set UI labels for Custom Post Type
	$labels = array(
		'name'                => _x('Calls', 'Post Type General Name', 'lumiar'),
		'singular_name'       => _x('Calls', 'Post Type Singular Name', 'lumiar'),
		'menu_name'           => __('Calls', 'lumiar'),
		'parent_item_colon'   => __('Parent Calls', 'lumiar'),
		'all_items'           => __('All Calls', 'lumiar'),
		'view_item'           => __('View Calls', 'lumiar'),
		'add_new_item'        => __('Add New Calls', 'lumiar'),
		'add_new'             => __('Add New', 'lumiar'),
		'edit_item'           => __('Edit Calls', 'lumiar'),
		'update_item'         => __('Update Calls', 'lumiar'),
		'search_items'        => __('Search Calls', 'lumiar'),
		'not_found'           => __('Not Found', 'lumiar'),
		'not_found_in_trash'  => __('Not found in Trash', 'lumiar'),
	);
	// Set other options for Custom Post Type
	$args = array(
		'label'               => __('Calls', 'lumiar'),
		'description'         => __('Calls news and reviews', 'lumiar'),
		'labels'              => $labels,
		'supports'            => array('title', 'custom-fields', 'thumbnail'),
		// 'taxonomies'          => array('Editais', 'category'),
		'hierarchical'        => true,
		'public'              => true,
		'show_ui'             => true,
		'show_in_menu'        => true,
		'show_in_nav_menus'   => true,
		'show_in_admin_bar'   => true,
		'menu_position'       => 5,
		'menu_icon'       	  => 'dashicons-calendar-alt',
		'can_export'          => true,
		'has_archive'         => true,
		'exclude_from_search' => false,
		'publicly_queryable'  => true,
		'capability_type'     => 'post',
		'show_in_rest' => true,

	);
	register_post_type('calls', $args);
}
add_action('init', 'custom_post_type_calls', 0);


/**
 * Crop Thumbnails
 */
add_action('after_setup_theme', 'my_adjust_image_sizes');
function my_adjust_image_sizes()
{
	add_image_size('banner-homepage', 1920, 630, true);
	add_image_size('horizontal', 1920, 1080, true);
	add_image_size('horizontal-artigos', 1920, 650, true);
	add_image_size('artigos', 450, 250, true);
	add_image_size('pessoas', 200, 250, true);
	add_image_size('call_to_action', 506, 430, true);
	add_image_size('call_to_action_images', 650, 400, true);
	add_image_size('artigos_lista', 560, 560, true);
}

/**
 * Breadcrumbs
 */

function the_breadcrumb()
{

	$sep = ' > ';

	if (!is_front_page()) {

		echo '<div class="breadcrumbs">';
		echo '<a href="';
		echo get_option('home');
		echo '">';
		// bloginfo('name');
		echo __('home', 'unl');
		echo '</a>' . $sep;

		if (is_category() || is_single()) {
			// print_r(get_the_category());
			// the_category(' > ');
			echo '<a href="/media-centre/news/">' .  __('News', 'unl') . '</a>';
		} elseif (is_archive() || is_single()) {
			if (is_day()) {
				printf(__('%s', 'text_domain'), get_the_date());
			} elseif (is_month()) {
				printf(__('%s', 'text_domain'), get_the_date(_x('F Y', 'monthly archives date format', 'text_domain')));
			} elseif (is_year()) {
				printf(__('%s', 'text_domain'), get_the_date(_x('Y', 'yearly archives date format', 'text_domain')));
			} else {
				_e('Blog Archives', 'text_domain');
			}
		}

		if (is_single()) {
			echo $sep;
			the_title();
		}

		if (is_page()) {
			echo the_title();
		}

		if (is_home()) {
			global $post;
			$page_for_posts_id = get_option('page_for_posts');
			if ($page_for_posts_id) {
				$post = get_post($page_for_posts_id);
				setup_postdata($post);
				the_title();
				rewind_posts();
			}
		}

		echo '</div>';
	}
}

// Breadcrumbs
function custom_wp_breadcrumbs()
{
	// Get the current post/page ID
	$post_id = get_queried_object_id();
	// Get the menu locations
	$menu_locations = get_nav_menu_locations();
	// Get the primary menu ID
	$menu_id = $menu_locations['menu-pages'];
	// Get the menu items
	$menu_items = wp_get_nav_menu_items($menu_id);
	// Get the current menu item
	$current_menu_item = null;
	$parent_menu_items = array();
	// Find current menu item and its parents
	foreach ($menu_items as $menu_item) {
		if ($menu_item->object_id == $post_id) {
			$current_menu_item = $menu_item;
			// Get all parent menu items
			$parent_id = $menu_item->menu_item_parent;
			while ($parent_id != 0) {
				foreach ($menu_items as $parent_item) {
					if ($parent_item->ID == $parent_id) {
						array_unshift($parent_menu_items, $parent_item);
						$parent_id = $parent_item->menu_item_parent;
						break;
					}
				}
			}
			break;
		}
	}

	// Output the breadcrumbs
	echo '<ul class="breadcrumbs list-unstyled p-0 m-0 d-inline-flex flex-wrap">';
	echo "<li><a href='" . get_option('home') . "'>" . __('Home', 'unl') . "</a></li>";

	// Output parent menu items
	foreach ($parent_menu_items as $item) {
		echo ' <span class="separator d-block ms-2 c-gray">></span> ';
		echo '<li class="ms-2"><span style="color: var(--blue); text-decoration: none; font-size: .8rem; text-transform: uppercase;">';
		echo esc_html($item->title);
		echo '</span></li>';
	}

	// Output current page
	if ($post_id) {
		echo ' <span class="separator d-block ms-2 c-gray">></span> ';
		echo '<li class="ms-2"><span style="color: var(--blue); text-decoration: none; font-size: .8rem; text-transform: uppercase;">';
		echo get_the_title($post_id);
		echo '</span></li>';
	}

	echo '</ul>';
}






/**
 * 
 * Json Requisitions from anothers sites UNL 
 * 
 */



/*Nova Cultura*/
// $source_url = 'https://novacultura.unl.pt/wp-json/wp/v2/posts?per_page=100';
// $response = wp_remote_get($source_url);

// if (is_array($response)) {
//     $posts = json_decode($response['body']);

//     foreach ($posts as $post) {
//         // Check if the post ID is greater than the last imported ID
//         if ($post->id > $last_imported_id) {
//             $new_post = array(
//                 'post_title'   => $post->title->rendered,
//                 'post_content' => $post->content->rendered,
//                 'post_status'  => 'publish',
//                 'post_author'  => $post->author,
//                 'post_date'    => $post->date,
//                 'post_type'    => $post->type,
//                 // Add other post parameters as needed
//             );

//             $new_post_id = wp_insert_post($new_post);

//             // Update $last_imported_id with the new post's ID
//             $last_imported_id = $new_post_id;

//             // Example: Set categories for the new post
//             if (!empty($post->categories)) {
//                 $category_ids = array();
//                 foreach ($post->categories as $category) {
//                     // Map category names to IDs on the destination site
//                     $category_id = get_cat_ID($category->name);
//                     if ($category_id != 0) {
//                         $category_ids[] = $category_id;
//                     }
//                 }
//                 wp_set_post_terms($new_post_id, $category_ids, 'category');
//             }

//             // Example: Set tags for the new post
//             if (!empty($post->tags)) {
//                 $tag_ids = array();
//                 foreach ($post->tags as $tag) {
//                     // Map tag names to IDs on the destination site
//                     $tag_id = get_term_by('name', $tag->name, 'post_tag');
//                     if ($tag_id !== false) {
//                         $tag_ids[] = $tag_id->term_id;
//                     }
//                 }
//                 wp_set_post_terms($new_post_id, $tag_ids, 'post_tag');
//             }

//             // Handle post thumbnail (featured image)
//             // if (!empty($post->featured_media)) {
//             //     $image_url = $post->featured_media;
//             //     $image_id = media_sideload_image($image_url, $new_post_id, '', 'id');
//             //     set_post_thumbnail($new_post_id, $image_id);
//             // }

//             // Handle other post parameters as needed
//         }
//     }
// }

/**
 * Show development-only page links helper.
 */
function unl_is_development_environment()
{
	$environment_type = function_exists('wp_get_environment_type') ? wp_get_environment_type() : '';

	if (in_array($environment_type, array('development', 'local'), true)) {
		return true;
	}

	if (defined('WP_ENV') && in_array(WP_ENV, array('dev', 'development', 'local'), true)) {
		return true;
	}

	$wp_env = getenv('WP_ENV');
	if (in_array($wp_env, array('dev', 'development', 'local'), true)) {
		return true;
	}

	return false;
}

function unl_render_dev_pages_popup()
{
	if (!unl_is_development_environment()) {
		return;
	}

	$pages = get_pages(
		array(
			'post_status' => 'publish',
			'sort_column' => 'menu_order,post_title',
			'sort_order'  => 'ASC',
		)
	);

	if (empty($pages)) {
		return;
	}
?>
<div class="unl-dev-pages" aria-live="polite">
    <button class="unl-dev-pages__button" type="button" aria-expanded="false" aria-controls="unl-dev-pages-popup">
        <span class="unl-dev-pages__button-icon" aria-hidden="true">☰</span>
        <span class="unl-dev-pages__button-text"><?php esc_html_e('Páginas', 'unl'); ?></span>
    </button>

    <div class="unl-dev-pages__popup" id="unl-dev-pages-popup" role="dialog"
        aria-label="<?php esc_attr_e('Páginas publicadas', 'unl'); ?>" hidden>
        <div class="unl-dev-pages__header">
            <strong><?php esc_html_e('Páginas publicadas', 'unl'); ?></strong>
            <button class="unl-dev-pages__close" type="button"
                aria-label="<?php esc_attr_e('Fechar', 'unl'); ?>">×</button>
        </div>
        <div class="unl-dev-pages__search">
            <label class="screen-reader-text"
                for="unl-dev-pages-search"><?php esc_html_e('Pesquisar páginas', 'unl'); ?></label>
            <input id="unl-dev-pages-search" class="unl-dev-pages__search-input" type="search"
                placeholder="<?php esc_attr_e('Pesquisar página...', 'unl'); ?>" autocomplete="off">
        </div>
        <ul class="unl-dev-pages__list">
            <?php foreach ($pages as $page) : ?>
            <li data-page-title="<?php echo esc_attr(get_the_title($page)); ?>">
                <a href="<?php echo esc_url(get_permalink($page)); ?>">
                    <?php echo esc_html(get_the_title($page)); ?>
                </a>
            </li>
            <?php endforeach; ?>
        </ul>
        <p class="unl-dev-pages__empty" hidden><?php esc_html_e('Nenhuma página encontrada.', 'unl'); ?></p>
    </div>
</div>

<style>
.unl-dev-pages {
    bottom: 18px;
    font-family: Arial, sans-serif;
    left: 18px;
    position: fixed;
    z-index: 99999;
}

.unl-dev-pages__button {
    align-items: center;
    background: #101820;
    border: 1px solid rgba(255, 255, 255, .18);
    border-radius: 999px;
    box-shadow: 0 12px 30px rgba(0, 0, 0, .25);
    color: #fff;
    cursor: pointer;
    display: inline-flex;
    font-size: 13px;
    font-weight: 700;
    gap: 8px;
    line-height: 1;
    min-height: 44px;
    padding: 0 16px;
}

.unl-dev-pages__button:hover,
.unl-dev-pages__button:focus-visible {
    background: #0039b4;
    outline: none;
}

.unl-dev-pages__button-icon {
    font-size: 16px;
    line-height: 1;
}

.unl-dev-pages__popup {
    background: #fff;
    border: 1px solid rgba(0, 0, 0, .12);
    border-radius: 8px;
    bottom: 56px;
    box-shadow: 0 18px 50px rgba(0, 0, 0, .28);
    color: #101820;
    left: 0;
    max-height: min(420px, calc(100vh - 96px));
    overflow: hidden;
    position: absolute;
    width: min(360px, calc(100vw - 36px));
}

.unl-dev-pages__header {
    align-items: center;
    border-bottom: 1px solid rgba(0, 0, 0, .1);
    display: flex;
    font-size: 14px;
    justify-content: space-between;
    line-height: 1.2;
    padding: 12px 14px;
}

.unl-dev-pages__close {
    align-items: center;
    background: transparent;
    border: 0;
    color: #101820;
    cursor: pointer;
    display: inline-flex;
    font-size: 24px;
    height: 32px;
    justify-content: center;
    line-height: 1;
    padding: 0;
    width: 32px;
}

.unl-dev-pages__close:hover,
.unl-dev-pages__close:focus-visible {
    color: #0039b4;
    outline: none;
}

.unl-dev-pages__search {
    border-bottom: 1px solid rgba(0, 0, 0, .08);
    padding: 10px 12px;
}

.unl-dev-pages__search-input {
    background: #f7f9fc;
    border: 1px solid rgba(0, 0, 0, .18);
    border-radius: 6px;
    color: #101820;
    display: block;
    font-size: 13px;
    line-height: 1.2;
    min-height: 38px;
    padding: 8px 10px;
    width: 100%;
}

.unl-dev-pages__search-input:focus {
    background: #fff;
    border-color: #0039b4;
    box-shadow: 0 0 0 3px rgba(0, 57, 180, .14);
    outline: none;
}

.unl-dev-pages__list {
    list-style: none;
    margin: 0;
    max-height: calc(min(420px, calc(100vh - 96px)) - 106px);
    overflow: auto;
    padding: 6px;
}

.unl-dev-pages__list li {
    margin: 0;
}

.unl-dev-pages__list a {
    border-radius: 6px;
    color: #101820;
    display: block;
    font-size: 13px;
    line-height: 1.3;
    padding: 9px 10px;
    text-decoration: none;
}

.unl-dev-pages__list a:hover,
.unl-dev-pages__list a:focus-visible {
    background: #edf3ff;
    color: #0039b4;
    outline: none;
}

.unl-dev-pages__empty {
    color: #6a7280;
    font-size: 13px;
    line-height: 1.3;
    margin: 0;
    padding: 14px;
}

@media (max-width: 575px) {
    .unl-dev-pages {
        bottom: 14px;
        left: 14px;
    }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    var root = document.querySelector('.unl-dev-pages');

    if (!root) {
        return;
    }

    var button = root.querySelector('.unl-dev-pages__button');
    var popup = root.querySelector('.unl-dev-pages__popup');
    var closeButton = root.querySelector('.unl-dev-pages__close');
    var searchInput = root.querySelector('.unl-dev-pages__search-input');
    var pageItems = Array.prototype.slice.call(root.querySelectorAll('.unl-dev-pages__list li'));
    var emptyMessage = root.querySelector('.unl-dev-pages__empty');

    function setPopupOpen(isOpen) {
        popup.hidden = !isOpen;
        button.setAttribute('aria-expanded', isOpen ? 'true' : 'false');

        if (isOpen) {
            searchInput.focus();
        }
    }

    function normalizeText(text) {
        return text.toLowerCase().normalize('NFD').replace(/[\u0300-\u036f]/g, '');
    }

    function filterPages() {
        var searchTerm = normalizeText(searchInput.value.trim());
        var visibleCount = 0;

        pageItems.forEach(function(item) {
            var pageTitle = normalizeText(item.getAttribute('data-page-title') || '');
            var isVisible = !searchTerm || pageTitle.indexOf(searchTerm) !== -1;

            item.hidden = !isVisible;
            visibleCount += isVisible ? 1 : 0;
        });

        emptyMessage.hidden = visibleCount > 0;
    }

    button.addEventListener('click', function() {
        setPopupOpen(popup.hidden);
    });

    closeButton.addEventListener('click', function() {
        setPopupOpen(false);
        button.focus();
    });

    searchInput.addEventListener('input', filterPages);

    document.addEventListener('click', function(event) {
        if (!popup.hidden && !root.contains(event.target)) {
            setPopupOpen(false);
        }
    });

    document.addEventListener('keydown', function(event) {
        if (event.key === 'Escape' && !popup.hidden) {
            setPopupOpen(false);
            button.focus();
        }
    });
});
</script>
<?php
}
add_action('wp_footer', 'unl_render_dev_pages_popup');


function get_asset($file)
{
	return get_template_directory_uri() . '/assets/' . $file;
}




add_action('wp', function () {
	$GLOBALS['wp_loaded_template_parts'] = [];
});

add_action('get_template_part', function ($slug, $name, $templates) {
	$GLOBALS['wp_loaded_template_parts'][] = [
		'slug'      => $slug,
		'name'      => $name,
		'templates' => $templates,
	];
}, 10, 3);

add_action('wp_footer', function () {
	if (!current_user_can('manage_options')) {
		return;
	}

	global $template;

	$template_parts = [];

	foreach ($GLOBALS['wp_loaded_template_parts'] ?? [] as $part) {
		foreach ($part['templates'] as $file) {
			$template_parts[] = $file;
		}
	}

	$template_parts = array_values(array_unique($template_parts));

?>
<script>
console.group('%cWordPress Templates', 'color:#2271b1;font-weight:bold');

console.log('Main Template:', <?php echo wp_json_encode(basename($template)); ?>);

console.table(
    <?php echo wp_json_encode([
				[
					'type' => 'main',
					'file' => basename($template),
				]
			]); ?>
);

console.group('Template Parts');

<?php if (!empty($template_parts)) : ?>
console.table(
    <?php echo wp_json_encode(
					array_map(
						fn($file) => ['file' => $file],
						$template_parts
					)
				); ?>
);
<?php else : ?>
console.log('Nenhum template-part encontrado');
<?php endif; ?>

console.groupEnd();
console.groupEnd();
</script>
<?php
});



/**
 * Adiciona rota /research-group/{slug}/know-better-our-research
 */
function rg_add_know_better_our_research_endpoint()
{
	add_rewrite_rule(
		'^research-groups/([^/]+)/know-better-our-research/?$',
		'index.php?post_type=research-groups&name=$matches[1]&rg_know_better_our_research=1',
		'top'
	);
}
add_action('init', 'rg_add_know_better_our_research_endpoint');

/**
 * Registra a query var personalizada
 */
function rg_register_know_better_our_research_qv($vars)
{
	$vars[] = 'rg_know_better_our_research';
	return $vars;
}
add_filter('query_vars', 'rg_register_know_better_our_research_qv');

/**
 * Carrega o template alternativo quando a rota especial é acessada
 */
function rg_load_know_better_our_research_template()
{
	if (get_query_var('rg_know_better_our_research')) {

		// Tenta localizar o template filho
		$template = locate_template('single-research-groups-know-better.php');

		if ($template) {
			include $template;
			exit;
		}
	}
}
add_action('template_redirect', 'rg_load_know_better_our_research_template');