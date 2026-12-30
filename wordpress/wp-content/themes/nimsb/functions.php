<?php

require_once get_template_directory() . '/inc/footer-blocks.php';
require_once get_template_directory() . '/inc/hero-block.php';
require_once get_template_directory() . '/inc/page-title-block.php';
require_once get_template_directory() . '/inc/card-block.php';
require_once get_template_directory() . '/inc/lottie-icon-block.php';
require_once get_template_directory() . '/inc/team-members-block.php';
require_once get_template_directory() . '/inc/associate-partners-block.php';
require_once get_template_directory() . '/inc/news-archive.php';
require_once get_template_directory() . '/inc/news-single.php';
require_once get_template_directory() . '/inc/navigation-enhancements.php';

function nimsb_theme_setup(): void
{
	load_theme_textdomain('nimsb', get_template_directory() . '/languages');
	remove_theme_support('core-block-patterns');
	add_theme_support('editor-styles');
	// The editor scopes each stylesheet; imported rules would bypass that processing.
	add_editor_style(array(
		'assets/css/global.css',
		'assets/css/blocks/button.css',
		'assets/css/components/header.css',
		'assets/css/components/header-navigation.css',
		'assets/css/components/header-search.css',
		'assets/css/components/footer.css',
		'assets/css/blocks/footer-logos.css',
		'assets/css/blocks/footer-social.css',
		'assets/css/blocks/footer-copyright.css',
		'assets/css/blocks/navigation.css',
		'assets/css/global/reduced-motion.css',
		'assets/css/blocks/hero.css',
		'assets/css/blocks/lottie-icon.css',
		'assets/css/blocks/team-members.css',
		'assets/css/blocks/associate-partners.css',
		'assets/css/templates/shared.css',
		'assets/css/templates/default.css',
		'assets/css/templates/wide.css',
		'assets/css/templates/narrow.css',
		'assets/css/templates/full-width.css',
		'assets/css/templates/hero.css',
		'assets/css/templates/sidebar.css',
		'assets/css/templates/archive-news.css',
		'assets/css/templates/single-news.css',
	));
	add_theme_support(
		'custom-logo',
		array(
			'height'      => 80,
			'width'       => 350,
			'flex-height' => true,
			'flex-width'  => true,
		)
	);
}
add_action('after_setup_theme', 'nimsb_theme_setup');
add_filter('should_load_remote_block_patterns', '__return_false');

function nimsb_register_block_category(array $categories): array
{
	$filtered = array_values(
		array_filter(
			$categories,
			static function (array $category): bool {
				return ($category['slug'] ?? '') !== 'nimsb-layout';
			}
		)
	);

	array_unshift(
		$filtered,
		array(
			'slug'  => 'nimsb-layout',
			'title' => __('NIMSB Layout', 'nimsb'),
			'icon'  => null,
		)
	);

	return $filtered;
}
add_filter('block_categories_all', 'nimsb_register_block_category', 20);

function nimsb_scf_json_path(): string
{
	return get_template_directory() . '/acf-json';
}

function nimsb_scf_save_json_path(): string
{
	return nimsb_scf_json_path();
}
add_filter('acf/settings/save_json', 'nimsb_scf_save_json_path');

function nimsb_scf_load_json_paths(array $paths): array
{
	$paths[] = nimsb_scf_json_path();
	return array_unique($paths);
}
add_filter('acf/settings/load_json', 'nimsb_scf_load_json_paths');

function nimsb_scf_admin_notice(): void
{
	if (!current_user_can('manage_options')) {
		return;
	}

	if (!defined('ACF_BASENAME') || basename(ACF_BASENAME) !== 'secure-custom-fields.php') {
		printf(
			'<div class="notice notice-warning"><p>%s</p></div>',
			esc_html__('The NIMSB theme requires Secure Custom Fields (SCF) to be installed and active for custom fields to work correctly. If Advanced Custom Fields is active, review the plugin compatibility before activating SCF.', 'nimsb')
		);
		return;
	}

	if (!acf_get_setting('json')) {
		printf(
			'<div class="notice notice-warning"><p>%s</p></div>',
			esc_html__('SCF Local JSON is disabled. Field changes will not be saved to the theme until it is enabled.', 'nimsb')
		);
		return;
	}

	$path = nimsb_scf_json_path();
	if (!is_dir($path) || !is_writable($path)) {
		printf(
			'<div class="notice notice-warning"><p>%s</p></div>',
			esc_html__('The theme acf-json directory is missing or not writable. SCF field changes cannot be synchronized to the theme.', 'nimsb')
		);
		return;
	}

	if (is_multisite() && !is_super_admin()) {
		printf(
			'<div class="notice notice-warning"><p>%s</p></div>',
			esc_html__('On multisite, SCF only writes Local JSON to the shared theme for network super admins. Have a super admin make field changes to synchronize them.', 'nimsb')
		);
	}
}
add_action('admin_notices', 'nimsb_scf_admin_notice');

function nimsb_add_video_border_radius_support(array $args, string $block_name): array
{
	if ('core/video' !== $block_name) {
		return $args;
	}

	$args['supports']['__experimentalBorder'] = array(
		'radius'                         => true,
		'__experimentalSkipSerialization' => true,
		'__experimentalDefaultControls'  => array(
			'radius' => true,
		),
	);
	$args['selectors']['border'] = '.wp-block-video video';

	return $args;
}
add_filter('register_block_type_args', 'nimsb_add_video_border_radius_support', 10, 2);

function nimsb_expose_heading_typography_controls(array $args, string $block_name): array
{
	if (!in_array($block_name, array('core/heading', 'core/post-title', 'core/query-title'), true)) {
		return $args;
	}

	if (!isset($args['supports']['typography']) || !is_array($args['supports']['typography'])) {
		return $args;
	}

	$default_controls = $args['supports']['typography']['__experimentalDefaultControls'] ?? array();
	if (!is_array($default_controls)) {
		$default_controls = array();
	}

	$args['supports']['typography']['__experimentalDefaultControls'] = array_merge(
		$default_controls,
		array(
			'letterSpacing' => true,
			'textTransform' => true,
		)
	);

	return $args;
}
add_filter('register_block_type_args', 'nimsb_expose_heading_typography_controls', 10, 2);

function nimsb_enqueue_button_editor(): void
{
	wp_enqueue_script(
		'nimsb-button-editor',
		get_theme_file_uri('assets/js/button-editor.js'),
		array('wp-block-editor', 'wp-components', 'wp-compose', 'wp-element', 'wp-hooks', 'wp-i18n'),
		wp_get_theme()->get('Version'),
		true
	);
	wp_set_script_translations('nimsb-button-editor', 'nimsb');
}
add_action('enqueue_block_editor_assets', 'nimsb_enqueue_button_editor');

function nimsb_enqueue_theme_styles(): void
{
	$theme = wp_get_theme();
	wp_enqueue_style(
		'nimsb-fonts',
		'https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700&display=swap',
		array(),
		null
	);
	wp_enqueue_style(
		'nimsb-theme',
		get_theme_file_uri('assets/css/theme.css'),
		array('nimsb-fonts'),
		$theme->get('Version')
	);
}
add_action('wp_enqueue_scripts', 'nimsb_enqueue_theme_styles');

function nimsb_register_page_templates(): void
{
	if (!function_exists('wp_register_block_template')) {
		return;
	}

	$templates = array(
		'nimsb//page-full-width' => array(
			'title'       => __('Full Width', 'nimsb'),
			'description' => __('Full viewport page layout without a content width limit.', 'nimsb'),
			'file'        => 'page-full-width.html',
		),
		'nimsb//page-wide' => array(
			'title'       => __('Wide', 'nimsb'),
			'description' => __('Wide container layout for grids and galleries.', 'nimsb'),
			'file'        => 'page-wide.html',
		),
		'nimsb//page-narrow' => array(
			'title'       => __('Narrow', 'nimsb'),
			'description' => __('Narrow text-focused container layout.', 'nimsb'),
			'file'        => 'page-narrow.html',
		),
		'nimsb//page-hero' => array(
			'title'       => __('Hero', 'nimsb'),
			'description' => __('Page with a featured image hero and configurable content width.', 'nimsb'),
			'file'        => 'page-hero.html',
		),
		'nimsb//page-sidebar' => array(
			'title'       => __('Sidebar Left', 'nimsb'),
			'description' => __('Page layout with a left sidebar.', 'nimsb'),
			'file'        => 'page-sidebar.html',
		),
		'nimsb//page-sidebar-right' => array(
			'title'       => __('Sidebar Right', 'nimsb'),
			'description' => __('Page layout with a right sidebar.', 'nimsb'),
			'file'        => 'page-sidebar-right.html',
		),
		'nimsb//page-blank' => array(
			'title'       => __('Blank', 'nimsb'),
			'description' => __('Standalone page without global header or footer.', 'nimsb'),
			'file'        => 'page-blank.html',
		),
	);

	foreach ($templates as $slug => $template) {
		$path = get_theme_file_path('templates/' . $template['file']);
		$content = is_readable($path) ? file_get_contents($path) : '';

		wp_register_block_template(
			$slug,
			array(
				'title'       => $template['title'],
				'description' => $template['description'],
				'content'     => $content,
				'post_types'  => array('page'),
			)
		);
	}
}
add_action('init', 'nimsb_register_page_templates', 20);

add_action( 'init', function () {
    foreach ( array( 'post', 'page' ) as $post_type ) {
        remove_post_type_support( $post_type, 'autosave' );
    }
}, 99 );
