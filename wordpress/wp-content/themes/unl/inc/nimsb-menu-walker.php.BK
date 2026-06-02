<?php

/**
 * Simple navigation walker for NIMSB menus.
 *
 * @package UNL
 */

class Nimsb_Menu_Walker extends Walker_Nav_Menu
{
	/**
	 * Render the full menu tree.
	 *
	 * @param array $elements Menu elements.
	 * @param int   $max_depth Maximum depth.
	 * @param mixed ...$args Additional args.
	 * @return string
	 */
	public function walk($elements, $max_depth, ...$args)
	{
		if (empty($elements)) {
			return '';
		}

		$top_level_items = array();
		$children_map = array();

		foreach ($elements as $element) {
			$parent_id = isset($element->menu_item_parent) ? (int) $element->menu_item_parent : 0;

			if ($parent_id > 0) {
				$children_map[$parent_id][] = $element;
				continue;
			}

			$top_level_items[] = $element;
		}

		$grouped_children_map = array();

		foreach ($children_map as $parent_id => $items) {
			$grouped_children_map[$parent_id] = $this->group_submenu_items($items);
		}

		$menu_args = isset($args[0]) ? $args[0] : null;

		return $this->render_menu_items($top_level_items, $children_map, $grouped_children_map, 0, $menu_args);
	}

	/**
	 * Group submenu items using the ACF quick-link title marker.
	 *
	 * @param array $items Submenu items.
	 * @return array
	 */
	protected function group_submenu_items($items)
	{
		$entries = array();
		$current_group_index = null;

		foreach ($items as $item) {
			$group_title = $this->get_link_group_title($item);

			if ('' !== $group_title) {
				$entries[] = array(
					'type'  => 'group',
					'title' => $group_title,
					'items' => array(),
				);

				$current_group_index = array_key_last($entries);
				continue;
			}

			if (null !== $current_group_index) {
				$entries[$current_group_index]['items'][] = $item;
				continue;
			}

			$entries[] = array(
				'type' => 'item',
				'item' => $item,
			);
		}

		return $entries;
	}

	/**
	 * Render menu items.
	 *
	 * @param array    $items Menu items.
	 * @param array    $children_map Child items keyed by parent id.
	 * @param array    $grouped_children_map Grouped submenu items.
	 * @param int      $depth Depth level.
	 * @param stdClass $args Menu args.
	 * @return string
	 */
	protected function render_menu_items($items, $children_map, $grouped_children_map, $depth, $args)
	{
		$output = '';

		foreach ($items as $item) {
			$output .= $this->render_standard_item($item, $children_map, $grouped_children_map, $depth, $args);
		}

		return $output;
	}

	/**
	 * Render grouped submenu entries.
	 *
	 * @param array    $entries Grouped submenu entries.
	 * @param array    $children_map Child items keyed by parent id.
	 * @param array    $grouped_children_map Grouped submenu items.
	 * @param int      $depth Depth level.
	 * @param stdClass $args Menu args.
	 * @return string
	 */
	protected function render_grouped_entries($entries, $children_map, $grouped_children_map, $depth, $args)
	{
		$output = '';

		foreach ($entries as $entry) {
			if ('group' === $entry['type']) {
				$output .= '<li class="n__menu-group-title">';
				$output .= esc_html($entry['title']);

				if (! empty($entry['items'])) {
					$output .= '<ul class="n__menu-quick-links">';
					$output .= $this->render_quick_link_items($entry['items'], $args, $depth + 1);
					$output .= '</ul>';
				}

				$output .= '</li>';
				continue;
			}

			$output .= $this->render_standard_item($entry['item'], $children_map, $grouped_children_map, $depth, $args);
		}

		return $output;
	}

	/**
	 * Render a standard menu item.
	 *
	 * @param WP_Post  $menu_item Menu item.
	 * @param array    $children_map Child items keyed by parent id.
	 * @param array    $grouped_children_map Grouped submenu items.
	 * @param int      $depth Depth level.
	 * @param stdClass $args Menu args.
	 * @return string
	 */
	protected function render_standard_item($menu_item, $children_map, $grouped_children_map, $depth, $args)
	{
		$has_children = ! empty($children_map[$menu_item->ID]);
		$output = '<li class="' . esc_attr($this->build_item_class_names($menu_item, 'n__menu-item', $args, $depth)) . '">';
		$output .= $this->build_menu_link($menu_item, $args, $depth, 'n__menu-link', $has_children);

		if ($has_children) {
			$output .= $this->build_submenu_toggle($menu_item, $args, $depth);
			$output .= '<ul class="n__sub-menu">';
			$output .= $this->render_grouped_entries($grouped_children_map[$menu_item->ID], $children_map, $grouped_children_map, $depth + 1, $args);
			$output .= '</ul>';
		}

		$output .= '</li>';

		return $output;
	}

	/**
	 * Render quick link items.
	 *
	 * @param array    $items Quick link items.
	 * @param stdClass $args Menu args.
	 * @param int      $depth Depth level.
	 * @return string
	 */
	protected function render_quick_link_items($items, $args, $depth)
	{
		$output = '';

		foreach ($items as $item) {
			$output .= '<li class="' . esc_attr($this->build_item_class_names($item, 'n__quick-links-item', $args, $depth)) . '">';
			$output .= $this->build_menu_link($item, $args, $depth, '', false);
			$output .= '</li>';
		}

		return $output;
	}

	/**
	 * Build a menu link.
	 *
	 * @param WP_Post  $menu_item Menu item.
	 * @param stdClass $args Menu args.
	 * @param int      $depth Depth level.
	 * @param string   $link_class Link class.
	 * @param bool     $has_children Whether the item has children.
	 * @return string
	 */
	protected function build_menu_link($menu_item, $args, $depth, $link_class, $has_children)
	{
		$title = apply_filters('the_title', $menu_item->title, $menu_item->ID);
		$title = apply_filters('nav_menu_item_title', $title, $menu_item, $args, $depth);

		$attributes = array(
			'title'        => ! empty($menu_item->attr_title) ? $menu_item->attr_title : '',
			'target'       => ! empty($menu_item->target) ? $menu_item->target : '',
			'rel'          => ! empty($menu_item->xfn) ? $menu_item->xfn : '',
			'href'         => ! empty($menu_item->url) ? $menu_item->url : '',
			'class'        => $link_class,
			'aria-current' => ! empty($menu_item->current) ? 'page' : '',
		);

		$attributes = apply_filters('nav_menu_link_attributes', $attributes, $menu_item, $args, $depth);

		$link_output = isset($args->before) ? $args->before : '';
		$link_output .= '<a' . $this->build_html_attributes($attributes) . '>';
		$link_output .= isset($args->link_before) ? $args->link_before : '';
		$link_output .= esc_html($title);

		if ($has_children) {
			$link_output .= ' <i class="bi bi-chevron-right"></i>';
		}

		$link_output .= isset($args->link_after) ? $args->link_after : '';
		$link_output .= '</a>';
		$link_output .= isset($args->after) ? $args->after : '';

		return apply_filters('walker_nav_menu_start_el', $link_output, $menu_item, $depth, $args);
	}

	/**
	 * Build the submenu toggle button.
	 *
	 * @param WP_Post  $menu_item Menu item.
	 * @param stdClass $args Menu args.
	 * @param int      $depth Depth level.
	 * @return string
	 */
	protected function build_submenu_toggle($menu_item, $args, $depth)
	{
		$title = apply_filters('the_title', $menu_item->title, $menu_item->ID);
		$title = apply_filters('nav_menu_item_title', $title, $menu_item, $args, $depth);

		return sprintf(
			'<button class="n__submenu-toggle" type="button" aria-expanded="false" aria-label="%s"><i class="bi bi-plus-lg"></i></button>',
			esc_attr(sprintf(__('Toggle %s submenu', 'unl'), wp_strip_all_tags($title)))
		);
	}

	/**
	 * Build the class list for a menu item.
	 *
	 * @param WP_Post $menu_item Menu item.
	 * @param string   $base_class Base class.
	 * @param stdClass $args Menu args.
	 * @param int      $depth Depth level.
	 * @return string
	 */
	protected function build_item_class_names($menu_item, $base_class, $args, $depth)
	{
		$classes = empty($menu_item->classes) ? array() : (array) $menu_item->classes;
		$classes[] = $base_class;
		$classes[] = 'n__menu-item-' . $menu_item->ID;

		$classes = apply_filters('nav_menu_css_class', array_filter($classes), $menu_item, $args, $depth);

		return implode(' ', array_map('sanitize_html_class', $classes));
	}

	/**
	 * Build serialized HTML attributes.
	 *
	 * @param array $attributes Attribute map.
	 * @return string
	 */
	protected function build_html_attributes($attributes)
	{
		$serialized = '';

		foreach ($attributes as $attribute => $value) {
			if ('' === $value || null === $value) {
				continue;
			}

			if ('href' === $attribute) {
				$serialized .= ' ' . $attribute . '="' . esc_url($value) . '"';
				continue;
			}

			$serialized .= ' ' . $attribute . '="' . esc_attr($value) . '"';
		}

		return $serialized;
	}

	/**
	 * Get the quick-link group title for a menu item.
	 *
	 * @param WP_Post $menu_item Menu item.
	 * @return string
	 */
	protected function get_link_group_title($menu_item)
	{
		if (! function_exists('get_field')) {
			return '';
		}

		$group_title = get_field('link_group_title', $menu_item);

		if (! is_string($group_title)) {
			$group_title = get_field('link_group_title', 'nav_menu_item_' . $menu_item->ID);
		}

		return is_string($group_title) ? trim($group_title) : '';
	}
}
