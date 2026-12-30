<?php

/**
 * Registers NIMSB theme block styles on WordPress core blocks and
 * reusable block patterns for Support Units layouts.
 */
function nimsb_register_block_styles(): void
{
	// Core Tabs: NIMSB rounded bordered cards as default, plus a minimal Plain style.
	register_block_style(
		'core/tabs',
		array(
			'name'       => 'nimsb-cards',
			'label'      => __('NIMSB Cards', 'nimsb'),
			'is_default' => true,
		)
	);
	register_block_style(
		'core/tabs',
		array(
			'name'  => 'plain',
			'label' => __('Plain', 'nimsb'),
		)
	);

	// Core Accordion: NIMSB lilac/blue rounded style as default, plus a minimal Plain style.
	register_block_style(
		'core/accordion',
		array(
			'name'       => 'nimsb-support',
			'label'      => __('NIMSB', 'nimsb'),
			'is_default' => true,
		)
	);
	register_block_style(
		'core/accordion',
		array(
			'name'  => 'plain',
			'label' => __('Plain', 'nimsb'),
		)
	);

	// Core Group: Bordered Box (white rounded box with primary blue border).
	register_block_style(
		'core/group',
		array(
			'name'  => 'nimsb-bordered-box',
			'label' => __('Bordered Box', 'nimsb'),
		)
	);

	// Core Button: Hollow pill button matching the legacy .btn__hollow style.
	register_block_style(
		'core/button',
		array(
			'name'  => 'nimsb-hollow',
			'label' => __('Hollow', 'nimsb'),
		)
	);
}
add_action('init', 'nimsb_register_block_styles');

/**
 * Builds valid WordPress 7.2 core/accordion markup with sample department items.
 *
 * @param array<int, array{title: string, intro: string}> $items
 */
function nimsb_support_units_pattern_accordion_markup(array $items): string
{
	$items_html = '';

	foreach ($items as $item) {
		$title = esc_html($item['title']);
		$intro = esc_html($item['intro']);

		$items_html .= <<<HTML
<!-- wp:accordion-item -->
<div class="wp-block-accordion-item"><!-- wp:accordion-heading -->
<h3 class="wp-block-accordion-heading"><button type="button" class="wp-block-accordion-heading__toggle"><span class="wp-block-accordion-heading__toggle-title">{$title}</span><span class="wp-block-accordion-heading__toggle-icon" aria-hidden="true">+</span></button></h3>
<!-- /wp:accordion-heading -->

<!-- wp:accordion-panel -->
<div role="region" class="wp-block-accordion-panel"><!-- wp:heading {"textAlign":"center","level":3} -->
<h3 class="wp-block-heading has-text-align-center">{$title}</h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"align":"center"} -->
<p class="has-text-align-center">{$intro}</p>
<!-- /wp:paragraph -->

<!-- wp:nimsb/team-members {"columns":3,"colorPreset":"lilac"} /--></div>
<!-- /wp:accordion-panel --></div>
<!-- /wp:accordion-item -->
HTML;
	}

	return <<<HTML
<!-- wp:accordion -->
<div role="group" class="wp-block-accordion">{$items_html}</div>
<!-- /wp:accordion -->
HTML;
}

/**
 * Builds the standard tab inner content: bordered intro box + accordion controls + accordion.
 */
function nimsb_support_units_pattern_standard_tab_content(string $unit_title, string $unit_intro, string $dept_title, string $dept_intro): string
{
	$title = esc_html($unit_title);
	$intro = esc_html($unit_intro);
	$accordion = nimsb_support_units_pattern_accordion_markup(
		array(
			array(
				'title' => $dept_title,
				'intro' => $dept_intro,
			),
		)
	);

	return <<<HTML
<!-- wp:group {"className":"is-style-nimsb-bordered-box","layout":{"type":"default"}} -->
<div class="wp-block-group is-style-nimsb-bordered-box"><!-- wp:heading {"level":2} -->
<h2 class="wp-block-heading">{$title}</h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>{$intro}</p>
<!-- /wp:paragraph -->

<!-- wp:nimsb/accordion-controls /--></div>
<!-- /wp:group -->

{$accordion}
HTML;
}

/**
 * Builds the lead-card tab inner content (Internal & Financial Services variation):
 * 2 columns (1-column Team Member card + bordered intro box) + accordion.
 */
function nimsb_support_units_pattern_lead_tab_content(string $unit_title, string $unit_intro, string $dept_title, string $dept_intro): string
{
	$title = esc_html($unit_title);
	$intro = esc_html($unit_intro);
	$accordion = nimsb_support_units_pattern_accordion_markup(
		array(
			array(
				'title' => $dept_title,
				'intro' => $dept_intro,
			),
		)
	);

	return <<<HTML
<!-- wp:columns {"className":"nimsb-support-unit-lead-row"} -->
<div class="wp-block-columns nimsb-support-unit-lead-row"><!-- wp:column {"width":"28%"} -->
<div class="wp-block-column" style="flex-basis:28%"><!-- wp:nimsb/team-members {"columns":1,"colorPreset":"lilac"} /--></div>
<!-- /wp:column -->

<!-- wp:column {"width":"72%"} -->
<div class="wp-block-column" style="flex-basis:72%"><!-- wp:group {"className":"is-style-nimsb-bordered-box","layout":{"type":"default"}} -->
<div class="wp-block-group is-style-nimsb-bordered-box"><!-- wp:heading {"level":2} -->
<h2 class="wp-block-heading">{$title}</h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>{$intro}</p>
<!-- /wp:paragraph -->

<!-- wp:nimsb/accordion-controls /--></div>
<!-- /wp:group --></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->

{$accordion}
HTML;
}

/**
 * Registers custom NIMSB patterns for Support Units pages and tab layouts.
 */
function nimsb_register_support_units_patterns(): void
{
	register_block_pattern_category(
		'nimsb',
		array(
			'label' => __('NIMSB', 'nimsb'),
		)
	);

	$standard_content = nimsb_support_units_pattern_standard_tab_content(
		__('BOD Assistance', 'nimsb'),
		__('Describe the mission and responsibilities of this support unit.', 'nimsb'),
		__('Department Name', 'nimsb'),
		__('Short description of the department and its activities.', 'nimsb')
	);

	$lead_content = nimsb_support_units_pattern_lead_tab_content(
		__('Internal & Financial Services', 'nimsb'),
		__('Describe the mission and responsibilities of this support unit.', 'nimsb'),
		__('Department Name', 'nimsb'),
		__('Short description of the department and its activities.', 'nimsb')
	);

	$societal_content = nimsb_support_units_pattern_standard_tab_content(
		__('Societal Impact', 'nimsb'),
		__('Describe the mission and responsibilities of this support unit.', 'nimsb'),
		__('Department Name', 'nimsb'),
		__('Short description of the department and its activities.', 'nimsb')
	);

	register_block_pattern(
		'nimsb/support-unit-tab-standard',
		array(
			'title'       => __('Support Unit Tab — Standard', 'nimsb'),
			'description' => __('Bordered introduction box with Open/Close all accordion buttons and a NIMSB department accordion.', 'nimsb'),
			'categories'  => array('nimsb'),
			'keywords'    => array('support', 'units', 'tab', 'accordion', 'team'),
			'content'     => $standard_content,
		)
	);

	register_block_pattern(
		'nimsb/support-unit-tab-with-lead',
		array(
			'title'       => __('Support Unit Tab — With Lead Card', 'nimsb'),
			'description' => __('Lead team member card alongside the bordered introduction box and a NIMSB department accordion (Internal & Financial Services layout).', 'nimsb'),
			'categories'  => array('nimsb'),
			'keywords'    => array('support', 'units', 'tab', 'lead', 'team', 'accordion'),
			'content'     => $lead_content,
		)
	);

	$tab_1_label = esc_html__('BOD Assistance', 'nimsb');
	$tab_2_label = esc_html__('Societal Impact', 'nimsb');
	$tab_3_label = esc_html__('Internal & Financial Services', 'nimsb');
	$tab_1_attr  = wp_json_encode(__('BOD Assistance', 'nimsb'));
	$tab_2_attr  = wp_json_encode(__('Societal Impact', 'nimsb'));
	$tab_3_attr  = wp_json_encode(__('Internal & Financial Services', 'nimsb'));

	$tabs_section_content = <<<HTML
<!-- wp:tabs -->
<div class="wp-block-tabs"><!-- wp:tab-list -->
<div role="tablist" class="wp-block-tab-list"><button type="button" role="tab">{$tab_1_label}</button><button type="button" role="tab">{$tab_2_label}</button><button type="button" role="tab">{$tab_3_label}</button></div>
<!-- /wp:tab-list -->

<!-- wp:tab-panels -->
<div class="wp-block-tab-panels"><!-- wp:tab-panel {"label":{$tab_1_attr}} -->
<section role="tabpanel" tabindex="0" class="wp-block-tab-panel">{$standard_content}</section>
<!-- /wp:tab-panel -->

<!-- wp:tab-panel {"label":{$tab_2_attr}} -->
<section role="tabpanel" tabindex="0" class="wp-block-tab-panel">{$societal_content}</section>
<!-- /wp:tab-panel -->

<!-- wp:tab-panel {"label":{$tab_3_attr}} -->
<section role="tabpanel" tabindex="0" class="wp-block-tab-panel">{$lead_content}</section>
<!-- /wp:tab-panel --></div>
<!-- /wp:tab-panels --></div>
<!-- /wp:tabs -->
HTML;

	register_block_pattern(
		'nimsb/support-units-tabs',
		array(
			'title'       => __('Support Units — Tabs Section', 'nimsb'),
			'description' => __('Complete Support Units tabbed layout with NIMSB tab cards, bordered boxes, Open/Close all buttons, lead card column variation, and team accordions.', 'nimsb'),
			'categories'  => array('nimsb'),
			'keywords'    => array('support', 'units', 'tabs', 'accordion', 'team'),
			'content'     => $tabs_section_content,
		)
	);
}
add_action('init', 'nimsb_register_support_units_patterns');
