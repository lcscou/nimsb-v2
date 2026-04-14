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
	define('_S_VERSION', '1.0.0');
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
function unl_widgets_init(){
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
	wp_enqueue_style('unl-style', get_stylesheet_uri(), array(), _S_VERSION);
	wp_style_add_data('unl-style', 'rtl', 'replace');
	wp_enqueue_style('flickity', get_template_directory_uri() . '/css/flickity.css', array(), _S_VERSION);

	wp_enqueue_script('unl-navigation', get_template_directory_uri() . '/js/navigation.js', array(), _S_VERSION, true);
	wp_enqueue_script('flickity', get_template_directory_uri() . '/js/flickity.pkgd.min.js', array('jquery'), _S_VERSION, true); 
	wp_enqueue_script('flickity-fade', get_template_directory_uri() . '/js/flickity-fade.js', array('flickity'), _S_VERSION, true);
	wp_enqueue_script('equalheight', get_template_directory_uri() . '/js/jquery.equalheight.min.js', array('jquery'), _S_VERSION, true);
	wp_enqueue_script('inview', get_template_directory_uri() . '/js/jquery.inview.min.js', array('jquery'), _S_VERSION, true);
	wp_enqueue_script('js', get_template_directory_uri() . '/js/js.js', array('jquery', 'jquery-ui-sortable', 'flickity', 'flickity-fade'), 2.6, true);

	if (is_singular() && comments_open() && get_option('thread_comments')) {
		wp_enqueue_script('comment-reply');
	}
}
add_action('wp_enqueue_scripts', 'unl_scripts');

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
function custom_post_type_call_to_action(){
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
function custom_post_type_calls(){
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
add_action( 'after_setup_theme', 'my_adjust_image_sizes' );
function my_adjust_image_sizes() {
    add_image_size( 'banner-homepage', 1920, 630, true );
    add_image_size( 'horizontal', 1920, 1080, true );
    add_image_size( 'horizontal-artigos', 1920, 650, true );
    add_image_size( 'artigos', 450, 250, true );  
    add_image_size( 'pessoas', 200, 250, true );  
    add_image_size( 'call_to_action', 506, 430, true );  
    add_image_size( 'call_to_action_images', 650, 400, true );  
    add_image_size( 'artigos_lista', 560, 560, true );   
}

/**
 * Breadcrumbs
 */

 function the_breadcrumb() {

    $sep = ' > ';

    if (!is_front_page()) {

        echo '<div class="breadcrumbs">';
        echo '<a href="';
        echo get_option('home');
        echo '">';
        // bloginfo('name');
		echo __('home', 'unl');
        echo '</a>' . $sep;

        if (is_category() || is_single() ){
			// print_r(get_the_category());
            // the_category(' > ');
			echo '<a href="/media-centre/news/">' .  __('News', 'unl') . '</a>';
        } elseif (is_archive() || is_single()){
            if ( is_day() ) {
                printf( __( '%s', 'text_domain' ), get_the_date() );
            } elseif ( is_month() ) {
                printf( __( '%s', 'text_domain' ), get_the_date( _x( 'F Y', 'monthly archives date format', 'text_domain' ) ) );
            } elseif ( is_year() ) {
                printf( __( '%s', 'text_domain' ), get_the_date( _x( 'Y', 'yearly archives date format', 'text_domain' ) ) );
            } else {
                _e( 'Blog Archives', 'text_domain' );
            }
        }

        if (is_single()) {
            echo $sep;
            the_title();
        }

        if (is_page()) {
            echo the_title();
        }

        if (is_home()){
            global $post;
            $page_for_posts_id = get_option('page_for_posts');
            if ( $page_for_posts_id ) { 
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
function custom_wp_breadcrumbs() {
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
