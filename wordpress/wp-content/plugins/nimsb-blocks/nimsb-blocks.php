<?php
/**
 * Plugin Name: NIMSB Blocks
 * Description: Reusable Gutenberg blocks and content functionality for NOVA IMSB.
 * Version: 0.1.0
 * Requires at least: 6.6
 * Requires PHP: 7.4
 * Text Domain: nimsb-blocks
 */

function nimsb_blocks_register_category(array $categories): array
{
	array_unshift(
		$categories,
		array(
			'slug'  => 'nimsb',
			'title' => __('NIMSB', 'nimsb-blocks'),
		)
	);

	return $categories;
}
add_filter('block_categories_all', 'nimsb_blocks_register_category');

function nimsb_blocks_register(): void
{
	register_block_type(__DIR__ . '/build/section');
}
add_action('init', 'nimsb_blocks_register');

/**
 * Shared Swiper bundle. Blocks that render a carousel/slider add
 * "nimsb-swiper" to the viewScript/style handles (or call wp_enqueue_*) and
 * output markup like:
 * <div class="swiper" data-nimsb-swiper='{"slidesPerView":3}'>
 *   <div class="swiper-wrapper"><div class="swiper-slide"></div></div>
 *   <div class="swiper-pagination"></div>
 *   <div class="swiper-button-prev"></div><div class="swiper-button-next"></div>
 * </div>
 */
function nimsb_blocks_register_swiper(): void
{
	$asset_file = __DIR__ . '/build/swiper/index.asset.php';
	$asset      = file_exists($asset_file) ? require $asset_file : array('dependencies' => array(), 'version' => '0.1.0');

	wp_register_script(
		'nimsb-swiper',
		plugins_url('build/swiper/index.js', __FILE__),
		$asset['dependencies'],
		$asset['version'],
		array('in_footer' => true, 'strategy' => 'defer')
	);

	wp_register_style(
		'nimsb-swiper-core',
		plugins_url('build/swiper/index.css', __FILE__),
		array(),
		$asset['version']
	);

	wp_register_style(
		'nimsb-swiper',
		plugins_url('build/swiper/style-index.css', __FILE__),
		array('nimsb-swiper-core'),
		$asset['version']
	);
}
add_action('init', 'nimsb_blocks_register_swiper');
