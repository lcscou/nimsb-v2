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

		$menu_args = isset($args[0]) ? $args[0] : null;

		return $this->render_menu_items($top_level_items, $children_map, 0, $menu_args);
	}

	/**
	 * Render menu items.
	 *
	 * @param array    $items Menu items.
	 * @param array    $children_map Child items keyed by parent id.
	 * @param int      $depth Depth level.
	 * @param stdClass $args Menu args.
	 * @return string
	 */
	protected function render_menu_items($items, $children_map, $depth, $args)
	{
		$output = '';

		foreach ($items as $item) {
			$output .= $this->render_standard_item($item, $children_map, $depth, $args);
		}

		return $output;
	}

	/**
	 * Render second-level items as columns.
	 *
	 * @param array    $items Second-level menu items.
	 * @param array    $children_map Child items keyed by parent id.
	 * @param int      $depth Depth level.
	 * @param stdClass $args Menu args.
	 * @return string
	 */
	protected function render_second_level_columns($items, $children_map, $depth, $args)
	{
		$output = '';

		foreach ($items as $item) {
			$column_classes = $this->build_item_class_names($item, 'n__menu-group-title', $args, $depth);
			$output .= '<li class="' . esc_attr($column_classes) . '">';
			$output .= '<span class="n__menu-group-heading">' . esc_html($this->get_menu_item_title($item, $args, $depth)) . '</span>';

			if (! empty($children_map[$item->ID])) {
				$output .= '<ul class="n__menu-quick-links">';
				$output .= $this->render_quick_link_items($children_map[$item->ID], $children_map, $args, $depth + 1);
				$output .= '</ul>';
			}

			$output .= '</li>';
		}

		return $output;
	}

	/**
	 * Render a standard menu item.
	 *
	 * @param WP_Post  $menu_item Menu item.
	 * @param array    $children_map Child items keyed by parent id.
	 * @param int      $depth Depth level.
	 * @param stdClass $args Menu args.
	 * @return string
	 */
	protected function render_standard_item($menu_item, $children_map, $depth, $args)
	{
		$has_children = ! empty($children_map[$menu_item->ID]);
		$output = '<li class="' . esc_attr($this->build_item_class_names($menu_item, 'n__menu-item', $args, $depth)) . '">';
		$output .= $this->build_menu_link($menu_item, $args, $depth, 'n__menu-link', $has_children);

		if ($has_children) {
			$output .= $this->build_submenu_toggle($menu_item, $args, $depth);
			$submenu_class = 0 === $depth ? 'n__sub-menu n__sub-menu--container' : 'n__sub-menu';
			$output .= '<ul class="' . esc_attr($submenu_class) . '">';

			if (0 === $depth) {
				$output .= $this->render_second_level_columns($children_map[$menu_item->ID], $children_map, $depth + 1, $args);
			} else {
				$output .= $this->render_menu_items($children_map[$menu_item->ID], $children_map, $depth + 1, $args);
			}

			$output .= '</ul>';
		}

		$output .= '</li>';

		return $output;
	}

	/**
	 * Render quick link items.
	 *
	 * @param array    $items Quick link items.
	 * @param array    $children_map Child items keyed by parent id.
	 * @param stdClass $args Menu args.
	 * @param int      $depth Depth level.
	 * @return string
	 */
	protected function render_quick_link_items($items, $children_map, $args, $depth)
	{
		$output = '';

		foreach ($items as $item) {
			$has_children = ! empty($children_map[$item->ID]);
			$output .= '<li class="' . esc_attr($this->build_item_class_names($item, 'n__quick-links-item', $args, $depth)) . '">';
			$output .= $this->build_menu_link($item, $args, $depth, '', $has_children);

			if ($has_children) {
				$output .= '<ul class="n__sub-menu">';
				$output .= $this->render_menu_items($children_map[$item->ID], $children_map, $depth + 1, $args);
				$output .= '</ul>';
			}

			$output .= '</li>';
		}

		return $output;
	}

	/**
	 * Get a menu item title with the same filters as links.
	 *
	 * @param WP_Post  $menu_item Menu item.
	 * @param stdClass $args Menu args.
	 * @param int      $depth Depth level.
	 * @return string
	 */
	protected function get_menu_item_title($menu_item, $args, $depth)
	{
		$title = apply_filters('the_title', $menu_item->title, $menu_item->ID);

		return apply_filters('nav_menu_item_title', $title, $menu_item, $args, $depth);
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
		$title = $this->get_menu_item_title($menu_item, $args, $depth);
		$href = ! empty($menu_item->url) ? $menu_item->url : '';
		$attributes = array(
			'title'        => ! empty($menu_item->attr_title) ? $menu_item->attr_title : '',
			'target'       => ! empty($menu_item->target) ? $menu_item->target : '',
			'rel'          => ! empty($menu_item->xfn) ? $menu_item->xfn : '',
			'href'         => $depth === 0 ? '' : $href,
			'class'        => $link_class,
			'aria-current' => ! empty($menu_item->current) ? 'page' : '',
			'style'         => $depth === 0 ? 'cursor: pointer;' : '',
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
		$title = $this->get_menu_item_title($menu_item, $args, $depth);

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
}
