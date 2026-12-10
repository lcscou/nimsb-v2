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
