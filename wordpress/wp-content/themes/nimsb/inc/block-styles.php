<?php

require_once __DIR__ . '/patterns/lets-talk-about.php';
require_once __DIR__ . '/patterns/lets-play-and-learn-together.php';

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

	// Core Group: Card (rounded equal-height card adaptable to any palette background).
	register_block_style(
		'core/group',
		array(
			'name'  => 'nimsb-card',
			'label' => __('Card', 'nimsb'),
		)
	);

	// Core Group: Feature Card (elevated rounded card with flush top cover/media and text body).
	register_block_style(
		'core/group',
		array(
			'name'  => 'nimsb-feature-card',
			'label' => __('Feature Card', 'nimsb'),
		)
	);

	// Core Group: Mesh Box (Light) (bordered rounded callout with blue mesh background).
	register_block_style(
		'core/group',
		array(
			'name'  => 'nimsb-mesh-light',
			'label' => __('Mesh Box (Light)', 'nimsb'),
		)
	);

	// Core Group: Mesh Box (Blue) (primary blue rounded callout with white mesh background).
	register_block_style(
		'core/group',
		array(
			'name'  => 'nimsb-mesh-blue',
			'label' => __('Mesh Box (Blue)', 'nimsb'),
		)
	);

	// Core Group: Mesh Section (Light) (full-width band with subtle light mesh background).
	register_block_style(
		'core/group',
		array(
			'name'  => 'nimsb-mesh-section-light',
			'label' => __('Mesh Section (Light)', 'nimsb'),
		)
	);

	// Core Group: Mesh Section (Blue) (full-width primary blue band with subtle bottom white mesh).
	register_block_style(
		'core/group',
		array(
			'name'  => 'nimsb-mesh-section-blue',
			'label' => __('Mesh Section (Blue)', 'nimsb'),
		)
	);

	// Core Group: Mesh Section (Pink) (full-width white band with subtle bottom pink/lilac mesh).
	register_block_style(
		'core/group',
		array(
			'name'  => 'nimsb-mesh-section-pink',
			'label' => __('Mesh Section (Pink)', 'nimsb'),
		)
	);

	// Core Group: Staggered Vision Grid (two-column staggered editorial layout with decorative blobs).
	register_block_style(
		'core/group',
		array(
			'name'  => 'nimsb-vision-grid',
			'label' => __('Staggered Vision Grid', 'nimsb'),
		)
	);

	// Core Heading: Pill badge heading (solid primary blue pill with white uppercase text).
	register_block_style(
		'core/heading',
		array(
			'name'  => 'nimsb-pill',
			'label' => __('Pill', 'nimsb'),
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

	$vision_page_title = esc_html__('Vision, mission and values', 'nimsb');
	$vision_heading    = esc_html__('Our vision', 'nimsb');
	$mission_heading   = esc_html__('Our mission', 'nimsb');
	$values_heading    = esc_html__('Our values', 'nimsb');
	$vision_text       = esc_html__('NOVA IMSB will become a leading international Centre of Excellence (CoE) in the development, integration, and application of state-of-the-art systems biology approaches to medical research and innovation, contributing to the development of early diagnostics and advanced therapeutic solutions to deliver real Precision Medicine to patients.', 'nimsb');
	$mission_text      = esc_html__('These innovative approaches will diminish mortality rates, enhance quality of life, elevate research and innovation intensity, and foster national socioeconomic advancement, thus fortifying Portugal’s competitive stance both within Europe and on a global scale. NIMSB will collaborate with a comprehensive ecosystem including NOVA Institutes and Schools, affiliated Hospitals and multiple quadruple-helix stakeholders, to achieve critical mass, to establish a Precision Medicine infrastructure and develop education and training programs that will prepare researchers and healthcare practitioners for the future.', 'nimsb');
	$values_text       = esc_html__('NIMSB is committed to foster excellence in research, innovation, and interdisciplinary collaboration, aimed at advancing medical knowledge and improving patient outcomes with a steadfast dedication to integrity and ethical conduct.', 'nimsb');

	$vision_mission_values_content = <<<HTML
<!-- wp:heading {"level":1} -->
<h1 class="wp-block-heading">{$vision_page_title}</h1>
<!-- /wp:heading -->

<!-- wp:group {"className":"is-style-nimsb-vision-grid","layout":{"type":"default"}} -->
<div class="wp-block-group is-style-nimsb-vision-grid"><!-- wp:paragraph -->
<p>The NOVA institute for Medical Systems Biology (NOVA IMSB) is a partnership between <strong><a href="https://www.unl.pt/" target="_blank" rel="noopener noreferrer">NOVA University Lisbon</a></strong> (NOVA) and <strong><a href="https://www.mdc-berlin.de/" target="_blank" rel="noopener noreferrer">Max Delbrück Center for Molecular Medicine</a></strong> (MDC) supported by the European Union (Teaming for Excellence – Horizon Europe), the Portuguese Government and the Municipality of Oeiras.</p>
<!-- /wp:paragraph -->

<!-- wp:group {"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:heading {"level":3,"className":"is-style-nimsb-pill"} -->
<h3 class="wp-block-heading is-style-nimsb-pill">{$vision_heading}</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>{$vision_text}</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:heading {"level":3,"className":"is-style-nimsb-pill"} -->
<h3 class="wp-block-heading is-style-nimsb-pill">{$mission_heading}</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>{$mission_text}</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:heading {"level":3,"className":"is-style-nimsb-pill"} -->
<h3 class="wp-block-heading is-style-nimsb-pill">{$values_heading}</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>{$values_text}</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
HTML;

	register_block_pattern(
		'nimsb/vision-mission-values',
		array(
			'title'       => __('Vision, Mission & Values', 'nimsb'),
			'description' => __('Staggered two-column Vision, Mission, and Values layout with pill headings and decorative blobs.', 'nimsb'),
			'categories'  => array('nimsb'),
			'keywords'    => array('vision', 'mission', 'values', 'about', 'pillars'),
			'content'     => $vision_mission_values_content,
		)
	);

	register_block_pattern(
		'nimsb/data-management-plan',
		array(
			'title'       => __('Data Management Plan', 'nimsb'),
			'description' => __('Complete Open Science & Research Data Management layout with mesh callouts, action areas, lifecycle steps, foundations cards, FAIR principles, and public deliverables.', 'nimsb'),
			'categories'  => array('nimsb'),
			'keywords'    => array('data', 'management', 'plan', 'open science', 'fair', 'deliverables'),
			'content'     => nimsb_data_management_plan_pattern_content(),
		)
	);

	register_block_pattern(
		'nimsb/diversity-equity-inclusion',
		array(
			'title'       => __('Diversity, Equity & Inclusion', 'nimsb'),
			'description' => __('Inclusive institute overview with policy buttons and full-width Guidance Documents & Channels section.', 'nimsb'),
			'categories'  => array('nimsb'),
			'keywords'    => array('diversity', 'equity', 'inclusion', 'gender', 'guidance', 'documents'),
			'content'     => nimsb_diversity_equity_inclusion_pattern_content(),
		)
	);

	register_block_pattern(
		'nimsb/sustainable-development',
		array(
			'title'       => __('Sustainable Development', 'nimsb'),
			'description' => __('Societal impact and United Nations Sustainable Development Goals narrative followed by a light mesh visual band.', 'nimsb'),
			'categories'  => array('nimsb'),
			'keywords'    => array('sustainable', 'development', 'sdg', 'goals', 'impact'),
			'content'     => nimsb_sustainable_development_pattern_content(),
		)
	);

	register_block_pattern(
		'nimsb/contacts',
		array(
			'title'       => __('Contacts', 'nimsb'),
			'description' => __('Full-bleed primary blue contacts layout with contact icons, address details, and a lilac WPForms card (Contact Forms).', 'nimsb'),
			'categories'  => array('nimsb'),
			'keywords'    => array('contacts', 'contact', 'form', 'wpforms', 'address', 'email', 'phone'),
			'content'     => nimsb_contacts_pattern_content(),
		)
	);

	register_block_pattern(
		'nimsb/faq',
		array(
			'title'       => __('FAQ', 'nimsb'),
			'description' => __('Frequently asked questions section with Open/Close all controls, NIMSB core accordion, and pink mesh background.', 'nimsb'),
			'categories'  => array('nimsb'),
			'keywords'    => array('faq', 'questions', 'accordion', 'help', 'about'),
			'content'     => nimsb_faq_pattern_content(),
		)
	);

	register_block_pattern(
		'nimsb/strategic-research-areas',
		array(
			'title'       => __('Strategic Research Areas', 'nimsb'),
			'description' => __('Medical Systems Biology overview, three research line feature cards with photographic covers, and the full-width NOVA IMSB @ iNOVA4Health section with embedded video.', 'nimsb'),
			'categories'  => array('nimsb'),
			'keywords'    => array('research', 'areas', 'strategic', 'inova4health', 'disease', 'models'),
			'content'     => nimsb_strategic_research_areas_pattern_content(),
		)
	);

	register_block_pattern(
		'nimsb/clinical-science-initiative',
		array(
			'title'       => __('Clinical Science Initiative', 'nimsb'),
			'description' => __('Clinical Science Initiative overview with email CTA, three bordered visual boxes, flyer download button, and team member section.', 'nimsb'),
			'categories'  => array('nimsb'),
			'keywords'    => array('clinical', 'science', 'initiative', 'csi', 'flyer', 'team'),
			'content'     => nimsb_clinical_science_initiative_pattern_content(),
		)
	);

	register_block_pattern(
		'nimsb/innovation-goals',
		array(
			'title'       => __('Innovation Goals', 'nimsb'),
			'description' => __('Editorial overview of NOVA IMSB Systems Biology and Precision Medicine innovation goals.', 'nimsb'),
			'categories'  => array('nimsb'),
			'keywords'    => array('innovation', 'goals', 'systems biology', 'precision medicine'),
			'content'     => nimsb_innovation_goals_pattern_content(),
		)
	);

	register_block_pattern(
		'nimsb/towards-innovation',
		array(
			'title'       => __('Towards Innovation', 'nimsb'),
			'description' => __('Venture A5 ecosystem overview, three bordered Target Phase cards, Flagships & Pillars diagram in a light mesh box, and four detailed program sections.', 'nimsb'),
			'categories'  => array('nimsb'),
			'keywords'    => array('towards', 'innovation', 'venture a5', 'phases', 'flagship', 'startup research'),
			'content'     => nimsb_towards_innovation_pattern_content(),
		)
	);

	register_block_pattern(
		'nimsb/job-opportunities',
		array(
			'title'       => __('Job Opportunities', 'nimsb'),
			'description' => __('Recruitment intro, full-width Careers surface band with Latest Positions highlight card, and Open/Closed Positions tabs with categorized NIMSB accordions.', 'nimsb'),
			'categories'  => array('nimsb'),
			'keywords'    => array('jobs', 'careers', 'opportunities', 'positions', 'recruitment', 'open', 'closed'),
			'content'     => nimsb_job_opportunities_pattern_content(),
		)
	);

	register_block_pattern(
		'nimsb/education-and-training',
		array(
			'title'       => __('Education and Training', 'nimsb'),
			'description' => __('Strategic training areas, NOVA PhD programmes, PhD candidate benefits, light mesh email CTA callout, courses, and training approach.', 'nimsb'),
			'categories'  => array('nimsb'),
			'keywords'    => array('education', 'training', 'phd', 'courses', 'academic', 'fellowship'),
			'content'     => nimsb_education_and_training_pattern_content(),
		)
	);

	register_block_pattern(
		'nimsb/life-in-lisbon-oeiras',
		array(
			'title'       => __('Life in Lisbon & Oeiras', 'nimsb'),
			'description' => __('NOVA & Portugal overview, Reasons to Work and Live in Lisbon & Oeiras highlight grid, institutional YouTube embed, and 8-item practical guide accordion.', 'nimsb'),
			'categories'  => array('nimsb'),
			'keywords'    => array('life', 'lisbon', 'oeiras', 'portugal', 'relocation', 'accordion', 'guide'),
			'content'     => nimsb_life_in_lisbon_oeiras_pattern_content(),
		)
	);

	register_block_pattern(
		'nimsb/oeiras-life-science-campus',
		array(
			'title'       => __('Oeiras Life Science Campus', 'nimsb'),
			'description' => __('Campus vision, supporting infrastructures card, YouTube embed alongside future headquarters box, and 2030 Forecast in Numbers impact dashboard.', 'nimsb'),
			'categories'  => array('nimsb'),
			'keywords'    => array('oeiras', 'campus', 'life science', 'impact', 'forecast', 'numbers'),
			'content'     => nimsb_oeiras_life_science_campus_pattern_content(),
		)
	);

	register_block_pattern(
		'nimsb/lets-talk-about',
		array(
			'title'       => __('Let’s Talk About', 'nimsb'),
			'description' => __('The New Era of Healthcare section with Open/Close all controls, light mesh background, and 11 illustrated biomedical topics in a NIMSB accordion.', 'nimsb'),
			'categories'  => array('nimsb'),
			'keywords'    => array('lets talk about', 'healthcare', 'precision medicine', 'ai', 'omics', 'accordion'),
			'content'     => nimsb_lets_talk_about_pattern_content(),
		)
	);

	register_block_pattern(
		'nimsb/lets-play-and-learn-together',
		array(
			'title'       => __('Let’s Play and Learn Together', 'nimsb'),
			'description' => __('Bilingual (PT/EN) science outreach sections with Open/Close all controls and illustrated NIMSB accordions on Precision Medicine, AI, and Machine Learning.', 'nimsb'),
			'categories'  => array('nimsb'),
			'keywords'    => array('lets play', 'learn', 'outreach', 'kids', 'science', 'accordion', 'bilingual'),
			'content'     => nimsb_lets_play_and_learn_together_pattern_content(),
		)
	);

	register_block_pattern(
		'nimsb/nimsbinars',
		array(
			'title'       => __('NIMSBinars', 'nimsb'),
			'description' => __('Full-width blue NIMSBinars intro with Upcoming NIMSBinar light mesh CTA card and Past Seminars accordions powered by native Query Loops.', 'nimsb'),
			'categories'  => array('nimsb'),
			'keywords'    => array('nimsbinars', 'webinars', 'seminars', 'upcoming', 'past', 'zoom'),
			'content'     => nimsb_nimsbinars_pattern_content(),
		)
	);
}
add_action('init', 'nimsb_register_support_units_patterns');

/**
 * Builds the Data Management Plan page pattern using core blocks and reusable NIMSB block styles.
 */
function nimsb_data_management_plan_pattern_content(): string
{
	$dmp_pdf_url  = esc_url(get_theme_file_uri('assets/documents/nimsb_DMP_v1.pdf'));
	$ospg_pdf_url = esc_url(get_theme_file_uri('assets/documents/nimsb_OSPG_v1.pdf'));
	$contacts_url = esc_url(home_url('/contacts/'));

	$icon_open_access   = esc_url(get_theme_file_uri('assets/images/icons/open-access.svg'));
	$icon_fair_data     = esc_url(get_theme_file_uri('assets/images/icons/fair-research-data.svg'));
	$icon_sharing       = esc_url(get_theme_file_uri('assets/images/icons/responsible-sharing.svg'));
	$icon_reproducible  = esc_url(get_theme_file_uri('assets/images/icons/reproducible-research.svg'));
	$icon_skills        = esc_url(get_theme_file_uri('assets/images/icons/skills-engagement.svg'));
	$icon_check_circle  = esc_url(get_theme_file_uri('assets/images/icons/icon-check-circle.svg'));

	$areas = array(
		array(
			'icon'  => $icon_open_access,
			'width' => '35px',
			'title' => 'Open<br>Access',
			'text'  => 'Supporting open access to scientific publications and the responsible dissemination of research results.',
		),
		array(
			'icon'  => $icon_fair_data,
			'width' => '25px',
			'title' => 'FAIR Research Data',
			'text'  => 'Promoting data that are Findable, Accessible, Interoperable and Reusable throughout the research lifecycle.',
		),
		array(
			'icon'  => $icon_sharing,
			'width' => '35px',
			'title' => 'Responsible Sharing',
			'text'  => 'Enabling research outputs to be shared and reused while respecting ethical, legal and legitimate access restrictions.',
		),
		array(
			'icon'  => $icon_reproducible,
			'width' => '35px',
			'title' => 'Reproducible Research',
			'text'  => 'Encouraging clear documentation, metadata, protocols, software and workflows that support transparency.',
		),
		array(
			'icon'  => $icon_skills,
			'width' => '35px',
			'title' => 'Skills &amp; Engagement',
			'text'  => 'Building Open Science and data management awareness through guidance, training, collaboration and public engagement.',
		),
	);

	$areas_markup = '';
	foreach ($areas as $area) {
		$areas_markup .= <<<HTML
<!-- wp:group {"className":"is-style-nimsb-card","backgroundColor":"primary","textColor":"white","layout":{"type":"default"}} -->
<div class="wp-block-group is-style-nimsb-card has-white-color has-primary-background-color has-text-color has-background"><!-- wp:image {"width":"{$area['width']}","sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full is-resized"><img src="{$area['icon']}" alt="" style="width:{$area['width']}"/></figure>
<!-- /wp:image -->

<!-- wp:heading {"level":5,"style":{"spacing":{"margin":{"top":"var:preset|spacing|40","bottom":"var:preset|spacing|30"}}},"textColor":"accent-bright"} -->
<h5 class="wp-block-heading has-accent-bright-color has-text-color" style="margin-top:var(--wp--preset--spacing--40);margin-bottom:var(--wp--preset--spacing--30)">{$area['title']}</h5>
<!-- /wp:heading -->

<!-- wp:paragraph {"fontSize":"small"} -->
<p class="has-small-font-size">{$area['text']}</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
HTML;
	}

	$lifecycle_steps = array(
		array('title' => '01. PLAN', 'text' => 'Define responsibilities and data needs.'),
		array('title' => '02. COLLECT', 'text' => 'Record methods and provenance.'),
		array('title' => '03. ORGANISE', 'text' => 'Apply structured naming &amp; documentation.'),
		array('title' => '04. STORE &amp; PROTECT', 'text' => 'Use appropriate storage &amp; access controls.'),
		array('title' => '05. SHARE &amp; PRESERVE', 'text' => 'Select suitable repositories &amp; licences.'),
		array('title' => '06. REUSE', 'text' => 'Support discovery &amp; new research.'),
	);

	$lifecycle_markup = '';
	foreach ($lifecycle_steps as $step) {
		$lifecycle_markup .= <<<HTML
<!-- wp:group {"className":"is-style-nimsb-card","backgroundColor":"primary","textColor":"white","layout":{"type":"default"}} -->
<div class="wp-block-group is-style-nimsb-card has-white-color has-primary-background-color has-text-color has-background"><!-- wp:heading {"level":6,"style":{"spacing":{"margin":{"bottom":"var:preset|spacing|20"}}},"textColor":"accent-bright"} -->
<h6 class="wp-block-heading has-accent-bright-color has-text-color" style="margin-bottom:var(--wp--preset--spacing--20)">{$step['title']}</h6>
<!-- /wp:heading -->

<!-- wp:paragraph {"fontSize":"small"} -->
<p class="has-small-font-size">{$step['text']}</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
HTML;
	}

	$foundations = array(
		array(
			'title'  => 'Electronic Laboratory Notebooks',
			'text'   => 'NIMSB is implementing eLabFTW as its institutional Electronic Laboratory Notebook solution. Electronic laboratory notebooks can strengthen experimental documentation, traceability, collaboration and reproducibility by connecting protocols, samples, observations and related research outputs.',
			'footer' => 'Structured documentation &amp; sample traceability',
		),
		array(
			'title'  => 'FAIR Data and Metadata',
			'text'   => 'NIMSB promotes high-quality metadata, persistent identifiers (PIDs) and appropriate domain standards to improve the discovery, interpretation, citation and reuse of research outputs across global biomedical networks.',
			'footer' => 'Standardized schema &amp; persistent identifiers',
		),
		array(
			'title'  => 'Trusted Repositories &amp; Preservation',
			'text'   => 'Research outputs should be deposited in appropriate trusted repositories whenever possible. Priority is given to discipline-specific repositories (bioimaging, genomics, proteomics), followed by national, institutional and trusted multidisciplinary platforms.',
			'footer' => 'Domain-specific &amp; national repository alignment',
		),
	);

	$foundations_markup = '';
	foreach ($foundations as $item) {
		$foundations_markup .= <<<HTML
<!-- wp:column -->
<div class="wp-block-column"><!-- wp:group {"className":"is-style-nimsb-card","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60","left":"var:preset|spacing|60","right":"var:preset|spacing|60"}}},"backgroundColor":"white","textColor":"primary","layout":{"type":"default"}} -->
<div class="wp-block-group is-style-nimsb-card has-primary-color has-white-background-color has-text-color has-background" style="padding-top:var(--wp--preset--spacing--60);padding-right:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60);padding-left:var(--wp--preset--spacing--60)"><!-- wp:paragraph {"style":{"typography":{"fontWeight":"700","textTransform":"uppercase","letterSpacing":"1px"},"spacing":{"margin":{"bottom":"var:preset|spacing|20"}}},"textColor":"accent","fontSize":"small"} -->
<p class="has-accent-color has-text-color has-small-font-size" style="margin-bottom:var(--wp--preset--spacing--20);font-weight:700;letter-spacing:1px;text-transform:uppercase">Implementation Active</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":4,"style":{"spacing":{"margin":{"top":"0","bottom":"var:preset|spacing|40"}}}} -->
<h4 class="wp-block-heading" style="margin-top:0;margin-bottom:var(--wp--preset--spacing--40)">{$item['title']}</h4>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>{$item['text']}</p>
<!-- /wp:paragraph -->

<!-- wp:group {"className":"nimsb-card-footer","style":{"spacing":{"blockGap":"var:preset|spacing|40"}},"layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"center"}} -->
<div class="wp-block-group nimsb-card-footer"><!-- wp:image {"width":"30px","sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full is-resized"><img src="{$icon_check_circle}" alt="" style="width:30px"/></figure>
<!-- /wp:image -->

<!-- wp:paragraph {"style":{"spacing":{"margin":{"top":"0","bottom":"0"}}},"fontSize":"small"} -->
<p class="has-small-font-size" style="margin-top:0;margin-bottom:0">{$item['footer']}</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:column -->
HTML;
	}

	$fair_items = array(
		array('letter' => 'F', 'title' => 'Findable', 'text' => 'Described with rich metadata and persistent identifiers (DOIs, ORCIDs).'),
		array('letter' => 'A', 'title' => 'Accessible', 'text' => 'Retrievable by standard protocols under clear authorization conditions.'),
		array('letter' => 'I', 'title' => 'Interoperable', 'text' => 'Structured using controlled vocabularies and open formats.'),
		array('letter' => 'R', 'title' => 'Reusable', 'text' => 'Documented with precise provenance and clear usage licences.'),
	);

	$fair_markup = '';
	foreach ($fair_items as $fair) {
		$fair_markup .= <<<HTML
<!-- wp:group {"className":"is-style-nimsb-card","backgroundColor":"primary","textColor":"white","layout":{"type":"default"}} -->
<div class="wp-block-group is-style-nimsb-card has-white-color has-primary-background-color has-text-color has-background"><!-- wp:paragraph {"style":{"typography":{"fontWeight":"700","lineHeight":"1.1"},"spacing":{"margin":{"top":"0","bottom":"var:preset|spacing|20"}}},"textColor":"accent","fontSize":"x-large"} -->
<p class="has-accent-color has-text-color has-x-large-font-size" style="margin-top:0;margin-bottom:var(--wp--preset--spacing--20);font-weight:700;line-height:1.1">{$fair['letter']}</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":6,"style":{"typography":{"fontWeight":"700"},"spacing":{"margin":{"top":"0","bottom":"var:preset|spacing|20"}}},"textColor":"white"} -->
<h6 class="wp-block-heading has-white-color has-text-color" style="margin-top:0;margin-bottom:var(--wp--preset--spacing--20);font-weight:700">{$fair['title']}</h6>
<!-- /wp:heading -->

<!-- wp:paragraph {"fontSize":"small"} -->
<p class="has-small-font-size">{$fair['text']}</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
HTML;
	}

	return <<<HTML
<!-- wp:group {"style":{"spacing":{"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70","left":"var:preset|spacing|30","right":"var:preset|spacing|30"},"blockGap":"var:preset|spacing|70"}},"layout":{"type":"constrained","contentSize":"1320px","wideSize":"1320px"}} -->
<div class="wp-block-group" style="padding-top:var(--wp--preset--spacing--70);padding-right:var(--wp--preset--spacing--30);padding-bottom:var(--wp--preset--spacing--70);padding-left:var(--wp--preset--spacing--30)"><!-- wp:group {"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:heading {"level":2,"style":{"spacing":{"margin":{"bottom":"var:preset|spacing|40"}}}} -->
<h2 class="wp-block-heading" style="margin-bottom:var(--wp--preset--spacing--40)">Open Science &amp; Research Data Management</h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>NIMSB is committed to making research more transparent, accessible, reproducible and reusable. We integrate Open Science and responsible Research Data Management throughout the research lifecycle, while protecting personal data, confidential information, intellectual property and other legitimate restrictions.</p>
<!-- /wp:paragraph -->

<!-- wp:buttons {"style":{"spacing":{"blockGap":"var:preset|spacing|40","margin":{"top":"var:preset|spacing|50"}}}} -->
<div class="wp-block-buttons" style="margin-top:var(--wp--preset--spacing--50)"><!-- wp:button {"className":"has-chevron-right"} -->
<div class="wp-block-button has-chevron-right"><a class="wp-block-button__link wp-element-button" href="{$dmp_pdf_url}" target="_blank" rel="noopener noreferrer">View Data Management Plan</a></div>
<!-- /wp:button -->

<!-- wp:button {"className":"has-chevron-right"} -->
<div class="wp-block-button has-chevron-right"><a class="wp-block-button__link wp-element-button" href="{$ospg_pdf_url}" target="_blank" rel="noopener noreferrer">View Open Science Policy</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"is-style-nimsb-mesh-light","layout":{"type":"default"}} -->
<div class="wp-block-group is-style-nimsb-mesh-light"><!-- wp:heading {"level":3,"style":{"spacing":{"margin":{"bottom":"var:preset|spacing|40"}}}} -->
<h3 class="wp-block-heading" style="margin-bottom:var(--wp--preset--spacing--40)">Open and responsible research at NIMSB</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Open Science strengthens research quality, collaboration and societal impact by making knowledge and research outputs accessible and reusable whenever appropriate. At NIMSB, Open Science is supported by responsible data management, research integrity, Open Access, FAIR principles and the long-term preservation of research outputs.</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p>Our approach is aligned with European and national Open Science expectations and with initiatives including Horizon Europe, the European Open Science Cloud, OpenAIRE, FCT and national research infrastructures. Openness is implemented responsibly, taking account of ethical, legal, contractual, security and intellectual property requirements.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:heading {"level":3,"style":{"spacing":{"margin":{"bottom":"var:preset|spacing|40"}}}} -->
<h3 class="wp-block-heading" style="margin-bottom:var(--wp--preset--spacing--40)">Areas of action</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Open Science strengthens research quality, collaboration and societal impact by making knowledge and research outputs accessible and reusable whenever appropriate. At NIMSB, Open Science is supported by responsible data management, research integrity, Open Access, FAIR principles and the long-term preservation of research outputs.</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p>Our approach is aligned with European and national Open Science expectations and with initiatives including Horizon Europe, the European Open Science Cloud, OpenAIRE, FCT and national research infrastructures. Openness is implemented responsibly, taking account of ethical, legal, contractual, security and intellectual property requirements.</p>
<!-- /wp:paragraph -->

<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|50","margin":{"top":"var:preset|spacing|50"}}},"layout":{"type":"grid","minimumColumnWidth":"14rem"}} -->
<div class="wp-block-group" style="margin-top:var(--wp--preset--spacing--50)">{$areas_markup}</div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:heading {"level":3,"style":{"spacing":{"margin":{"bottom":"var:preset|spacing|40"}}}} -->
<h3 class="wp-block-heading" style="margin-bottom:var(--wp--preset--spacing--40)">Supporting the research data lifecycle</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Responsible data management begins when research is planned and continues through data collection, documentation, storage, analysis, sharing, preservation and reuse. NIMSB is developing a coordinated framework to support researchers across these stages.</p>
<!-- /wp:paragraph -->

<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|50","margin":{"top":"var:preset|spacing|50"}}},"layout":{"type":"grid","minimumColumnWidth":"20rem"}} -->
<div class="wp-block-group" style="margin-top:var(--wp--preset--spacing--50)">{$lifecycle_markup}</div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70","left":"var:preset|spacing|30","right":"var:preset|spacing|30"},"blockGap":"var:preset|spacing|60"}},"backgroundColor":"primary","textColor":"white","layout":{"type":"constrained","contentSize":"1320px","wideSize":"1320px"}} -->
<div class="wp-block-group alignfull has-white-color has-primary-background-color has-text-color has-background" style="padding-top:var(--wp--preset--spacing--70);padding-right:var(--wp--preset--spacing--30);padding-bottom:var(--wp--preset--spacing--70);padding-left:var(--wp--preset--spacing--30)"><!-- wp:heading {"level":3,"textColor":"accent-bright"} -->
<h3 class="wp-block-heading has-accent-bright-color has-text-color">Building the foundations for better research data</h3>
<!-- /wp:heading -->

<!-- wp:columns {"style":{"spacing":{"blockGap":{"top":"var:preset|spacing|50","left":"var:preset|spacing|50"}}}} -->
<div class="wp-block-columns">{$foundations_markup}</div>
<!-- /wp:columns -->

<!-- wp:group {"className":"is-style-nimsb-card","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60","left":"var:preset|spacing|60","right":"var:preset|spacing|60"}}},"backgroundColor":"white","textColor":"primary","layout":{"type":"default"}} -->
<div class="wp-block-group is-style-nimsb-card has-primary-color has-white-background-color has-text-color has-background" style="padding-top:var(--wp--preset--spacing--60);padding-right:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60);padding-left:var(--wp--preset--spacing--60)"><!-- wp:heading {"level":4,"style":{"spacing":{"margin":{"bottom":"var:preset|spacing|20"}}}} -->
<h4 class="wp-block-heading" style="margin-bottom:var(--wp--preset--spacing--20)">FAIR Principles at a Glance</h4>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Operationalizing data stewardship across four core dimensions.</p>
<!-- /wp:paragraph -->

<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|50","margin":{"top":"var:preset|spacing|50"}}},"layout":{"type":"grid","minimumColumnWidth":"15rem"}} -->
<div class="wp-block-group" style="margin-top:var(--wp--preset--spacing--50)">{$fair_markup}</div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"style":{"spacing":{"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70","left":"var:preset|spacing|30","right":"var:preset|spacing|30"},"blockGap":"var:preset|spacing|50"}},"layout":{"type":"constrained","contentSize":"1320px","wideSize":"1320px"}} -->
<div class="wp-block-group" style="padding-top:var(--wp--preset--spacing--70);padding-right:var(--wp--preset--spacing--30);padding-bottom:var(--wp--preset--spacing--70);padding-left:var(--wp--preset--spacing--30)"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">Our policies and commitments</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>NIMSB’s public deliverables describe the institutional framework for Open Science and Research Data Management. Together, they set out our principles, responsibilities, implementation direction and commitment to responsible, FAIR and reusable research.</p>
<!-- /wp:paragraph -->

<!-- wp:group {"className":"is-style-nimsb-bordered-box","layout":{"type":"default"}} -->
<div class="wp-block-group is-style-nimsb-bordered-box"><!-- wp:heading {"level":4} -->
<h4 class="wp-block-heading">Public Deliverables Status Note</h4>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>These public deliverables reflect NIMSB’s current implementation framework (2024–2029) and will be updated as institutional services, technical platforms, and policy guidelines develop.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:columns {"style":{"spacing":{"blockGap":{"top":"var:preset|spacing|50","left":"var:preset|spacing|50"}}}} -->
<div class="wp-block-columns"><!-- wp:column -->
<div class="wp-block-column"><!-- wp:group {"className":"is-style-nimsb-bordered-box","layout":{"type":"default"}} -->
<div class="wp-block-group is-style-nimsb-bordered-box"><!-- wp:paragraph {"style":{"typography":{"fontWeight":"700"},"spacing":{"margin":{"bottom":"var:preset|spacing|20"}}},"textColor":"accent"} -->
<p class="has-accent-color has-text-color" style="margin-bottom:var(--wp--preset--spacing--20);font-weight:700">Public Deliverable 2024–2029</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":4} -->
<h4 class="wp-block-heading">Data Management Plan</h4>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>The institutional framework for planning, organising, documenting, storing, protecting, sharing and preserving research data at NIMSB.</p>
<!-- /wp:paragraph -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"className":"has-chevron-right"} -->
<div class="wp-block-button has-chevron-right"><a class="wp-block-button__link wp-element-button" href="{$dmp_pdf_url}" target="_blank" rel="noopener noreferrer">Read Document</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:group {"className":"is-style-nimsb-bordered-box","layout":{"type":"default"}} -->
<div class="wp-block-group is-style-nimsb-bordered-box"><!-- wp:paragraph {"style":{"typography":{"fontWeight":"700"},"spacing":{"margin":{"bottom":"var:preset|spacing|20"}}},"textColor":"accent"} -->
<p class="has-accent-color has-text-color" style="margin-bottom:var(--wp--preset--spacing--20);font-weight:700">Public Deliverable 2024–2029</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":4} -->
<h4 class="wp-block-heading">Open Science Policy and Guidelines</h4>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>NIMSB’s principles and commitments concerning open research practices, Open Access, research integrity, training, public engagement and research assessment.</p>
<!-- /wp:paragraph -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"className":"has-chevron-right"} -->
<div class="wp-block-button has-chevron-right"><a class="wp-block-button__link wp-element-button" href="{$ospg_pdf_url}" target="_blank" rel="noopener noreferrer">Read Document</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->

<!-- wp:group {"className":"is-style-nimsb-mesh-blue","layout":{"type":"default"}} -->
<div class="wp-block-group is-style-nimsb-mesh-blue"><!-- wp:heading {"level":3,"style":{"spacing":{"margin":{"bottom":"var:preset|spacing|40"}}},"textColor":"accent"} -->
<h3 class="wp-block-heading has-accent-color has-text-color" style="margin-bottom:var(--wp--preset--spacing--40)">Open Science and Data Management at NIMSB</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Open Science and Research Data Management activities are coordinated through NIMSB’s Data Management and Research Computing support function. For institutional information, collaboration opportunities or questions concerning NIMSB’s public Open Science and data management framework, please contact us.</p>
<!-- /wp:paragraph -->

<!-- wp:buttons {"style":{"spacing":{"margin":{"top":"var:preset|spacing|50"}}}} -->
<div class="wp-block-buttons" style="margin-top:var(--wp--preset--spacing--50)"><!-- wp:button {"className":"has-chevron-right"} -->
<div class="wp-block-button has-chevron-right"><a class="wp-block-button__link wp-element-button" href="{$contacts_url}">Contact Us</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
HTML;
}

/**
 * Builds the Diversity, Equity & Inclusion page pattern using core blocks and reusable NIMSB styles.
 */
function nimsb_diversity_equity_inclusion_pattern_content(): string
{
	return <<<HTML
<!-- wp:group {"style":{"spacing":{"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70","left":"var:preset|spacing|30","right":"var:preset|spacing|30"},"blockGap":"var:preset|spacing|70"}},"layout":{"type":"constrained","contentSize":"1320px","wideSize":"1320px"}} -->
<div class="wp-block-group" style="padding-top:var(--wp--preset--spacing--70);padding-right:var(--wp--preset--spacing--30);padding-bottom:var(--wp--preset--spacing--70);padding-left:var(--wp--preset--spacing--30)"><!-- wp:group {"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:heading {"level":3,"style":{"spacing":{"margin":{"bottom":"var:preset|spacing|40"}}}} -->
<h3 class="wp-block-heading" style="margin-bottom:var(--wp--preset--spacing--40)">NOVA IMSB as an inclusive institute</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>NOVA IMSB recognizes the critical importance of fostering a diverse and an inclusive environment where all individuals are valued and empowered to thrive. The NOVA IMSB Gender Equality and Inclusivity Plan underscores our commitment to create a culture that celebrates diversity and ensures equal opportunities for all, by recognizing diversity and inclusion as key element for driving innovation and excellence into research, education, and outreach.</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p>The NIMSB Gender Equality and Inclusivity Plan outlines actionable strategies and initiatives aimed at eliminating barriers, promoting equity, and fostering a culture of belonging for everyone within our institute. Most of all, we aim to create an environment where individuals of all genders, backgrounds, and identities feel valued, respected, and empowered to reach their full potential. We firmly believe that diversity and inclusion are essential for advancing knowledge, driving positive societal change, and achieving our mission of excellence. Through our ongoing commitment to the Gender Equality and Inclusivity, we aspire to lead by example and inspire positive change.</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p>The NOVA IMSB Gender Equality and Inclusivity Plan includes a systematic monitoring process to oversee its implementation and ensure the sustainability of its activities, thereby ensuring its continuation beyond the duration of the project within which it was initially conceived.</p>
<!-- /wp:paragraph -->

<!-- wp:buttons {"style":{"spacing":{"margin":{"top":"var:preset|spacing|50"}}}} -->
<div class="wp-block-buttons" style="margin-top:var(--wp--preset--spacing--50)"><!-- wp:button {"className":"has-chevron-right"} -->
<div class="wp-block-button has-chevron-right"><a class="wp-block-button__link wp-element-button" href="https://nimsb.unl.pt/wp-content/uploads/2026/10/GEIP_novo-website.pdf" target="_blank" rel="noopener noreferrer">Read more</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group -->

<!-- wp:group {"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:heading {"level":3,"style":{"spacing":{"margin":{"bottom":"var:preset|spacing|40"}}}} -->
<h3 class="wp-block-heading" style="margin-bottom:var(--wp--preset--spacing--40)">Gender equality across all NOVA University Lisbon schools</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>NOVA University Lisbon has also implemented a Gender Equality Plan across all its schools, reaffirming its commitment to the 2030 Agenda and the Sustainable Development Goals.</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p>This comprehensive plan comprises 10 measures designed to accomplish 44 objectives spread across five key dimensions, namely: promoting work-life balance and fostering an inclusive organizational culture, ensuring gender parity in leadership and decision-making roles, fostering gender equality in recruitment and career advancement opportunities, integrating the gender equality perspective into research and teaching content, and implementing measures to combat gender-based violence, including sexual harassment.</p>
<!-- /wp:paragraph -->

<!-- wp:buttons {"style":{"spacing":{"margin":{"top":"var:preset|spacing|50"}}}} -->
<div class="wp-block-buttons" style="margin-top:var(--wp--preset--spacing--50)"><!-- wp:button {"className":"has-chevron-right"} -->
<div class="wp-block-button has-chevron-right"><a class="wp-block-button__link wp-element-button" href="https://nimsb.unl.pt/wp-content/uploads/2026/07/NOVA_GEP_web_v5.pdf" target="_blank" rel="noopener noreferrer">Read more</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70","left":"var:preset|spacing|30","right":"var:preset|spacing|30"},"blockGap":"var:preset|spacing|60"}},"backgroundColor":"primary","textColor":"white","layout":{"type":"constrained","contentSize":"1320px","wideSize":"1320px"}} -->
<div class="wp-block-group alignfull has-white-color has-primary-background-color has-text-color has-background" id="guidance-documents-channels" style="padding-top:var(--wp--preset--spacing--70);padding-right:var(--wp--preset--spacing--30);padding-bottom:var(--wp--preset--spacing--70);padding-left:var(--wp--preset--spacing--30)"><!-- wp:heading {"level":2,"textColor":"white","fontSize":"x-large"} -->
<h2 class="wp-block-heading has-white-color has-text-color has-x-large-font-size">Guidance Documents &amp; Channels</h2>
<!-- /wp:heading -->

<!-- wp:group {"className":"is-style-nimsb-card","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60","left":"var:preset|spacing|60","right":"var:preset|spacing|60"},"blockGap":"var:preset|spacing|50"}},"backgroundColor":"secondary","textColor":"white","layout":{"type":"default"}} -->
<div class="wp-block-group is-style-nimsb-card has-white-color has-secondary-background-color has-text-color has-background" style="padding-top:var(--wp--preset--spacing--60);padding-right:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60);padding-left:var(--wp--preset--spacing--60)"><!-- wp:heading {"level":3,"textColor":"lilac"} -->
<h3 class="wp-block-heading has-lilac-color has-text-color">Guidance Documents &amp; Channels</h3>
<!-- /wp:heading -->

<!-- wp:list -->
<ul class="wp-block-list"><!-- wp:list-item -->
<li>NOVA whistleblower channel and guidelines – <a href="https://whistleblowersoftware.com/secure/canal_de_denuncia_UNL" target="_blank" rel="noopener noreferrer"><em>Access Link</em></a></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li>NOVA’s Guide to the use of inclusive language, for the Portuguese language – <a href="https://nimsb.unl.pt/wp-content/uploads/2026/07/Inclusive_Language_Guide_Web_A4_.pdf" target="_blank" rel="noopener noreferrer"><em>Download document</em></a></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li>MDC Gender Equality Plan 2021 – 2027 – <a href="https://nimsb.unl.pt/wp-content/uploads/2026/10/nimsb_GEIP_v1.pdf" target="_blank" rel="noopener noreferrer"><em>Download document</em></a></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li>MDC Guidelines against discrimination, bullying and harassment – <a href="https://nimsb.unl.pt/wp-content/uploads/2026/07/MDC_Guidelines_English_Web_V1_0-2.pdf" target="_blank" rel="noopener noreferrer"><em>Download document</em></a></li>
<!-- /wp:list-item --></ul>
<!-- /wp:list -->

<!-- wp:heading {"level":3,"textColor":"lilac"} -->
<h3 class="wp-block-heading has-lilac-color has-text-color">NOVA Social Services</h3>
<!-- /wp:heading -->

<!-- wp:list -->
<ul class="wp-block-list"><!-- wp:list-item -->
<li>NOVA Wellness facilities (sports, psychology and nutrition services, cultural activities and volunteering), available for NIMSB employees and students – <a href="https://sas.unl.pt/en/" target="_blank" rel="noopener noreferrer"><em>Access Link</em></a></li>
<!-- /wp:list-item --></ul>
<!-- /wp:list --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
HTML;
}

/**
 * Builds the Sustainable Development page pattern using core blocks and reusable NIMSB styles.
 */
function nimsb_sustainable_development_pattern_content(): string
{
	return <<<HTML
<!-- wp:group {"style":{"spacing":{"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70","left":"var:preset|spacing|30","right":"var:preset|spacing|30"},"blockGap":"var:preset|spacing|60"}},"layout":{"type":"constrained","contentSize":"1320px","wideSize":"1320px"}} -->
<div class="wp-block-group" style="padding-top:var(--wp--preset--spacing--70);padding-right:var(--wp--preset--spacing--30);padding-bottom:var(--wp--preset--spacing--70);padding-left:var(--wp--preset--spacing--30)"><!-- wp:group {"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:heading {"level":3,"style":{"spacing":{"margin":{"bottom":"var:preset|spacing|40"}}}} -->
<h3 class="wp-block-heading" style="margin-bottom:var(--wp--preset--spacing--40)">Committed to having an impact on society<br>and aligned with Sustainable Development Goals</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>NOVA IMSB activities were designed to significantly and measurably align with all Expected Impacts (EIs) and outcomes (EOs) outlined for the Teaming for Excellence call, as well as the desired impacts for Portugal over the medium and longer term.</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p>NOVA IMSB aims to address European-level societal challenges, such as enhancing cross-border and cross-regional collaboration, addressing the lack of critical mass in complementary disciplines, and streamlining coordination among academic and industrial funding initiatives.</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p>NOVA IMSB activities will aim to mitigate disparities in Research and Innovation (R&amp;I) performance between Portugal and other EU countries. <strong><a href="https://www.unl.pt/en" target="_blank" rel="noopener noreferrer">NOVA University Lisbon</a></strong> (NOVA) is partnering with <strong><a href="https://www.mdc-berlin.de/" target="_blank" rel="noopener noreferrer">Max Delbrück Center for Molecular Medicine</a></strong> (MDC), an internationally leading EU institution uniquely well-qualified, to support NIMSB’s creation, ensure its long-term sustainability, and accelerate NOVA’s modernization efforts.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:heading {"level":4,"style":{"spacing":{"margin":{"bottom":"var:preset|spacing|40"}}}} -->
<h4 class="wp-block-heading" style="margin-bottom:var(--wp--preset--spacing--40)">United Nations Sustainable Development Goals</h4>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>NOVA IMSB is fully aligned with all the <strong><a href="https://sdgs.un.org/goals" target="_blank" rel="noopener noreferrer">United Nations Sustainable Development Goals</a></strong>. The drive for early disease detection, as well as the discovery and validation of novel therapeutic strategies, is directly related to good health and well-being (<strong><a href="https://sdgs.un.org/goals/goal3" target="_blank" rel="noopener noreferrer">SDG3</a></strong>).</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p>There is also a very strong link to Quality Education (<strong><a href="https://sdgs.un.org/goals/goal4" target="_blank" rel="noopener noreferrer">SDG4</a></strong>), as the project will implement a range of inclusive educational programs in emergent technologies, and a link to Industry Innovation and Infrastructure (<strong><a href="https://sdgs.un.org/goals/goal9" target="_blank" rel="noopener noreferrer">SDG9</a></strong>). By doing that, we expect to contribute to the development of innovative products and services for health.</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p>Decent Work and Economic Growth (<strong><a href="https://sdgs.un.org/goals/goal8" target="_blank" rel="noopener noreferrer">SDG8</a></strong>) and Gender Equality (<strong><a href="https://sdgs.un.org/goals/goal5" target="_blank" rel="noopener noreferrer">SDG5</a></strong>) are also core principles that will permeate all our activities.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"align":"full","className":"is-style-nimsb-mesh-section-light","style":{"spacing":{"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70","left":"var:preset|spacing|30","right":"var:preset|spacing|30"}}},"layout":{"type":"constrained","contentSize":"1320px","wideSize":"1320px"}} -->
<div class="wp-block-group alignfull is-style-nimsb-mesh-section-light" style="padding-top:var(--wp--preset--spacing--70);padding-right:var(--wp--preset--spacing--30);padding-bottom:var(--wp--preset--spacing--70);padding-left:var(--wp--preset--spacing--30)"><!-- wp:image {"align":"center","sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image aligncenter size-full"><img src="https://nimsb.unl.pt/wp-content/uploads/2025/07/ods.png" alt="United Nations Sustainable Development Goals aligned with NIMSB: SDG3, SDG4, SDG5, SDG8, and SDG9"/></figure>
<!-- /wp:image --></div>
<!-- /wp:group -->
HTML;
}

/**
 * Resolves the WPForms form ID by exact form title (e.g. "Contact Forms") if present.
 */
function nimsb_find_wpforms_id_by_title(string $title): int
{
	if (!post_type_exists('wpforms')) {
		return 0;
	}

	$forms = get_posts(
		array(
			'post_type'              => 'wpforms',
			'post_status'            => 'publish',
			'title'                  => $title,
			'numberposts'            => 1,
			'fields'                 => 'ids',
			'no_found_rows'          => true,
			'update_post_meta_cache' => false,
			'update_post_term_cache' => false,
		)
	);

	return !empty($forms) ? absint($forms[0]) : 0;
}

/**
 * Builds the Contacts page pattern using core blocks, reusable NIMSB styles, and WPForms ("Contact Forms").
 */
function nimsb_contacts_pattern_content(): string
{
	$icon_email  = esc_url(get_theme_file_uri('assets/images/icons/email-icon.svg'));
	$icon_phone  = esc_url(get_theme_file_uri('assets/images/icons/phone-icon.svg'));
	$icon_marker = esc_url(get_theme_file_uri('assets/images/icons/marker-icon.svg'));

	$contact_form_id = nimsb_find_wpforms_id_by_title('Contact Forms');
	$wpforms_block   = $contact_form_id > 0
		? sprintf('<!-- wp:wpforms/form-selector {"formId":"%d"} /-->', $contact_form_id)
		: '<!-- wp:wpforms/form-selector /-->';

	return <<<HTML
<!-- wp:group {"align":"full","className":"is-style-nimsb-mesh-section-blue","style":{"spacing":{"padding":{"top":"10rem","bottom":"var:preset|spacing|80","left":"var:preset|spacing|30","right":"var:preset|spacing|30"}}},"backgroundColor":"primary","textColor":"white","layout":{"type":"constrained","contentSize":"1320px","wideSize":"1320px"}} -->
<div class="wp-block-group alignfull is-style-nimsb-mesh-section-blue has-white-color has-primary-background-color has-text-color has-background" style="padding-top:10rem;padding-right:var(--wp--preset--spacing--30);padding-bottom:var(--wp--preset--spacing--80);padding-left:var(--wp--preset--spacing--30)"><!-- wp:columns {"verticalAlignment":"top","style":{"spacing":{"blockGap":{"top":"var:preset|spacing|70","left":"var:preset|spacing|70"}}}} -->
<div class="wp-block-columns are-vertically-aligned-top"><!-- wp:column {"verticalAlignment":"top"} -->
<div class="wp-block-column is-vertically-aligned-top"><!-- wp:heading {"level":1,"textColor":"white","fontSize":"x-large"} -->
<h1 class="wp-block-heading has-white-color has-text-color has-x-large-font-size">Contacts</h1>
<!-- /wp:heading -->

<!-- wp:group {"className":"nimsb-contact-icons","style":{"spacing":{"blockGap":"var:preset|spacing|40","margin":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"}}},"layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"center"}} -->
<div class="wp-block-group nimsb-contact-icons" style="margin-top:var(--wp--preset--spacing--60);margin-bottom:var(--wp--preset--spacing--60)"><!-- wp:image {"width":"55px","sizeSlug":"full","linkDestination":"custom"} -->
<figure class="wp-block-image size-full is-resized"><a href="mailto:nimsb@unl.pt"><img src="{$icon_email}" alt="Send email to NIMSB" style="width:55px"/></a></figure>
<!-- /wp:image -->

<!-- wp:image {"width":"55px","sizeSlug":"full","linkDestination":"custom"} -->
<figure class="wp-block-image size-full is-resized"><a href="tel:+351213715618"><img src="{$icon_phone}" alt="Call NIMSB" style="width:55px"/></a></figure>
<!-- /wp:image -->

<!-- wp:image {"width":"55px","sizeSlug":"full","linkDestination":"custom"} -->
<figure class="wp-block-image size-full is-resized"><a href="https://maps.app.goo.gl/mLi7ZzA2SUVyTm6H7" target="_blank" rel="noopener noreferrer"><img src="{$icon_marker}" alt="Open NIMSB location on Google Maps" style="width:55px"/></a></figure>
<!-- /wp:image --></div>
<!-- /wp:group -->

<!-- wp:paragraph {"style":{"typography":{"letterSpacing":"0.15rem"}},"fontFamily":"display"} -->
<p class="has-display-font-family" style="letter-spacing:0.15rem"><a href="mailto:nimsb@unl.pt">nimsb@unl.pt</a></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"style":{"typography":{"letterSpacing":"0.15rem"}},"fontFamily":"display"} -->
<p class="has-display-font-family" style="letter-spacing:0.15rem"><a href="tel:+351213715618">+351 213 715 618</a></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"style":{"typography":{"letterSpacing":"0.15rem","lineHeight":"1.7"}},"fontFamily":"display"} -->
<p class="has-display-font-family" style="letter-spacing:0.15rem;line-height:1.7">Reitoria Universidade NOVA de Lisboa<br>Campus de Campolide<br>1099-085 Lisboa<br>Portugal</p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column {"verticalAlignment":"top"} -->
<div class="wp-block-column is-vertically-aligned-top"><!-- wp:group {"className":"is-style-nimsb-card nimsb-contact-form-card","style":{"spacing":{"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70","left":"var:preset|spacing|60","right":"var:preset|spacing|60"}}},"backgroundColor":"lilac","textColor":"primary","layout":{"type":"default"}} -->
<div class="wp-block-group is-style-nimsb-card nimsb-contact-form-card has-primary-color has-lilac-background-color has-text-color has-background" style="padding-top:var(--wp--preset--spacing--70);padding-right:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--70);padding-left:var(--wp--preset--spacing--60)">{$wpforms_block}</div>
<!-- /wp:group --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->
HTML;
}

/**
 * Builds the FAQ page pattern using core/accordion, nimsb/accordion-controls, and Mesh Section (Pink).
 */
function nimsb_faq_pattern_content(): string
{
	$faq_items = array(
		array(
			'question' => 'What is the NOVA institute for Medical Systems Biology?',
			'answer'   => 'The NOVA institute for Medical Systems Biology (NIMSB) is a partnership between NOVA University Lisbon and Max Delbrück Center for Molecular Medicine (Berlin, Germany) supported by the European Union (Teaming for Excellence – Horizon Europe), the Portuguese Government and the Municipality of Oeiras.',
		),
		array(
			'question' => 'What does NIMSB do?',
			'answer'   => 'NIMSB aspires to become a leading international Center of Excellence in the development, integration and application of state-of-the-art systems biology approaches to medical research and innovation, contributing to the development of early diagnostics and advanced therapeutic solutions to deliver real Precision Medicine to patients. This will reduce mortality and improve the quality of life, increase R&amp;I intensity, promote regional and national socioeconomic development to improve Portugal’s competitive position in Europe and globally.',
		),
		array(
			'question' => 'What is the relationship between NIMSB and BIMSB?',
			'answer'   => 'NOVA University Lisbon and Max Delbrück Center (MDC) jointly established the NOVA institute for Medical Systems Biology (NIMSB). Both institutions have developed a shared vision to push the boundaries of precision medicine. The Berlin Institute for Medical Systems Biology (BIMSB) is a research institution from MDC, that is focused on investigating complex biological systems to advance understanding of disease mechanisms and develop innovative medical solutions.',
		),
		array(
			'question' => 'What is the mission of NIMSB?',
			'answer'   => 'The NIMSB Mission is to pioneer excellent interdisciplinary research aimed at detecting the earliest cellular changes that lead to the onset of disease. Such unprecedented, sensitive and precise detection is made possible by the emergence and integration of new breakthrough technologies, including single-cell and spatial multi-omics, artificial intelligence (especially machine learning), and patient-derived disease models (organoids and organ-on-a-chip).',
		),
		array(
			'question' => 'How is NIMSB working?',
			'answer'   => 'NIMSB is collaborating with NOVA schools, affiliated hospitals and other partners, to achieve critical mass and to establish infrastructure in single-cell multi-omics analytical approaches, patient-derived micro-physiological disease models (organoids and organ-on-a-chip), and Artificial Intelligence for health. The local innovation ecosystem in Precision Medicine is nascent and primed for development, while education and training programs need medical systems biology concepts to prepare researchers and healthcare workforce for the future.',
		),
		array(
			'question' => 'Why is NIMSB so important?',
			'answer'   => 'NIMSB is playing a special role in the development of breakthrough technologies to tackle high morbidity and mortality diseases. Timely detection and successful treatment of disease depend crucially on understanding and defining when, why, and how cells deviate from healthy states in specific patient groups, based on their genetic background and environmental history. Health research in diverse human populations is key for more inclusive and precise treatments within Europe and worldwide. Discovering the earliest causative pathological cellular changes will be translated through proactive innovation programs into novel diagnostics with increased accuracy for disease detection even before symptoms arise, creating unforeseen therapeutic opportunities to intercept disease and cure patients, before irreparable damage to tissues and organs.',
		),
		array(
			'question' => 'Where is NIMSB headquartered?',
			'answer'   => 'NIMSB is currently headquartered at NOVA University Lisbon, at the Palácio Flor da Murta in Paço de Arcos, Oeiras.',
		),
	);

	$items_html = '';
	foreach ($faq_items as $item) {
		$items_html .= <<<HTML
<!-- wp:accordion-item -->
<div class="wp-block-accordion-item"><!-- wp:accordion-heading -->
<h3 class="wp-block-accordion-heading"><button type="button" class="wp-block-accordion-heading__toggle"><span class="wp-block-accordion-heading__toggle-title">{$item['question']}</span><span class="wp-block-accordion-heading__toggle-icon" aria-hidden="true">+</span></button></h3>
<!-- /wp:accordion-heading -->

<!-- wp:accordion-panel -->
<div role="region" class="wp-block-accordion-panel"><!-- wp:paragraph -->
<p>{$item['answer']}</p>
<!-- /wp:paragraph --></div>
<!-- /wp:accordion-panel --></div>
<!-- /wp:accordion-item -->
HTML;
	}

	return <<<HTML
<!-- wp:group {"align":"full","className":"is-style-nimsb-mesh-section-pink","style":{"spacing":{"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|80","left":"var:preset|spacing|30","right":"var:preset|spacing|30"},"blockGap":"var:preset|spacing|50"}},"layout":{"type":"constrained","contentSize":"1320px","wideSize":"1320px"}} -->
<div class="wp-block-group alignfull is-style-nimsb-mesh-section-pink" style="padding-top:var(--wp--preset--spacing--70);padding-right:var(--wp--preset--spacing--30);padding-bottom:var(--wp--preset--spacing--80);padding-left:var(--wp--preset--spacing--30)"><!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|40"}},"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between","verticalAlignment":"center"}} -->
<div class="wp-block-group"><!-- wp:heading {"level":2,"style":{"spacing":{"margin":{"top":"0","bottom":"0"}}}} -->
<h2 class="wp-block-heading" style="margin-top:0;margin-bottom:0">Frequently asked questions about us</h2>
<!-- /wp:heading -->

<!-- wp:nimsb/accordion-controls /--></div>
<!-- /wp:group -->

<!-- wp:accordion -->
<div role="group" class="wp-block-accordion">{$items_html}</div>
<!-- /wp:accordion --></div>
<!-- /wp:group -->
HTML;
}

/**
 * Builds the Strategic Research Areas page pattern using core blocks and reusable NIMSB Feature Cards.
 */
function nimsb_strategic_research_areas_pattern_content(): string
{
	$research_lines = array(
		array(
			'image'      => 'https://nimsb.unl.pt/wp-content/uploads/2026/06/nimsb_research_line1.jpg',
			'title'      => 'Early Disease Detection:<br>Unveiling the First<br>Signs of Illness',
			'paragraphs' => array(
				'At the forefront of biomedical innovation, our research line on <strong>Early Disease Detection</strong> is dedicated to understanding the earliest molecular and cellular changes that mark the transition from health to disease. By deciphering these initial alterations, we aim to pave the way for groundbreaking advancements in medical diagnostics and preventive care.',
				'Our primary objective is to delve deep into the biological processes that cause a cell to deviate from its healthy state, ultimately leading to disease onset. By identifying novel biomarkers through the study of molecular heterogeneity within patient cells, we strive to develop early detection tools that can intervene before symptoms appear, offering a critical window of opportunity for treatment.',
				'To achieve these goals, we leverage cutting-edge technology platforms, including single-cell and spatial technologies, laser micro-dissection, high-throughput DNA sequencing, and mass spectrometry. These tools enable us to gather comprehensive data sets from patient samples, capturing the intricate molecular landscape that precedes disease.',
				'Our research does not stop at data collection. We employ advanced statistical methods and machine learning algorithms to interpret this vast array of information. By correlating molecular changes with tissue and organ abnormalities, we can trace the path of disease progression, ultimately leading to the discovery of precise biomarkers for early detection.',
				'Our mission is to revolutionize healthcare by detecting diseases at their inception, where intervention can be most effective, and lives can be transformed.',
			),
		),
		array(
			'image'      => 'https://nimsb.unl.pt/wp-content/uploads/2026/06/nimsb_research_line2.jpg',
			'title'      => 'Creation of Novel Disease Models:<br>Pioneering the Future of<br>Therapeutic Discovery',
			'paragraphs' => array(
				'In the quest to revolutionize how we understand and treat diseases, our research line on <strong>Creation of Novel Disease Models</strong> is pushing the boundaries of biomedical science. By developing innovative in vitro models that closely replicate human physiology, we aim to create powerful tools for uncovering the mechanisms of disease and accelerating the discovery of new therapies.',
				'Our goal is to establish physiologically relevant disease models using human cells and tissues derived from patients. These models serve as invaluable platforms for studying the intricate processes of disease progression in a controlled environment, providing insights that are directly translatable to patient care.',
				'To achieve these objectives, we are at the forefront of developing cutting-edge protocols for generating organoid cultures or organ-on-chip systems. These microphysiological systems, derived from both healthy and diseased cells, are designed to mimic the complex processes of cell differentiation, tissue composition, and organ physiology found in vivo. By replicating the progression of disease within these models, we can closely study the biological changes that occur, enabling the identification of novel therapeutic targets.',
				'Our approach is deeply integrated with the advanced technologies used in our early disease detection projects, ensuring a comprehensive characterization of the models we create. We employ a range of techniques, including single-cell and spatial technologies, high-throughput DNA sequencing, and mass spectrometry, to analyze these models in detail.',
				'Finally, we intend to assess the predictive power of our models by comparing their therapeutic responses to those observed in actual patients. This evaluation is crucial for validating the models as reliable tools for drug testing and personalized medicine.',
				'We want to lead the charge in creating next-generation disease models that are set to transform therapeutic discovery and pave the way for more effective treatments tailored to individual patients.',
			),
		),
		array(
			'image'      => 'https://nimsb.unl.pt/wp-content/uploads/2026/06/nimsb_research_line3.jpg',
			'title'      => 'Novel Therapeutic Strategies:<br>Shaping the Future of<br>Precision Medicine',
			'paragraphs' => array(
				'In our relentless pursuit of breakthroughs in healthcare, the <strong>Novel Therapeutic Strategies</strong> research line is dedicated to discovering and validating cutting-edge treatments that hold the promise of transforming patient outcomes. By identifying new drug targets and developing innovative therapies, we aim to lead the way in precision medicine, offering hope to those facing the most challenging diseases.',
				'Our primary objective is to identify novel drug targets and develop therapeutic approaches that can effectively intervene in disease processes. By pinpointing the genes, proteins, and pathways that are altered in diseased states, we open new avenues for targeted treatments that could revolutionize how we combat illness.',
				'To achieve these ambitious goals, we harness the power of multi-omics technologies and advanced data science tools. By analyzing patient samples and organoid disease models, we can uncover the molecular and cellular changes that drive disease, revealing potential drug targets with unprecedented precision.',
				'Our approach is deeply rooted in the use of advanced patient-derived in vitro disease models. These models serve as testbeds for evaluating the efficacy of drugs and molecular interventions aimed at the identified targets. By observing how these interventions influence the course of disease within these models, we can rapidly advance the development of promising therapies.',
				'We go further by meticulously characterizing the responses of these disease models before and after treatment. This comprehensive profiling provides critical insights into the molecular and cellular shifts that occur, guiding the refinement of therapeutic strategies and the creation of predictive tools that can inform clinical decision-making.',
				'We want to shape the future of medicine by developing novel therapeutic strategies that are as precise as they are powerful, bringing us closer to a world where every patient receives the treatment they need, exactly when they need it.',
			),
		),
	);

	$cards_markup = '';
	foreach ($research_lines as $line) {
		$image_url   = esc_url($line['image']);
		$body_markup = '';
		foreach ($line['paragraphs'] as $paragraph) {
			$body_markup .= "<!-- wp:paragraph -->\n<p>{$paragraph}</p>\n<!-- /wp:paragraph -->\n\n";
		}
		$body_markup = trim($body_markup);

		$cards_markup .= <<<HTML
<!-- wp:group {"className":"is-style-nimsb-feature-card","backgroundColor":"white","textColor":"primary","layout":{"type":"default"}} -->
<div class="wp-block-group is-style-nimsb-feature-card has-primary-color has-white-background-color has-text-color has-background"><!-- wp:cover {"url":"{$image_url}","dimRatio":30,"overlayColor":"primary-dark","isUserOverlayColor":true,"minHeight":260,"minHeightUnit":"px","contentPosition":"center left","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60","left":"var:preset|spacing|60","right":"var:preset|spacing|60"}}}} -->
<div class="wp-block-cover has-custom-content-position is-position-center-left" style="padding-top:var(--wp--preset--spacing--60);padding-right:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60);padding-left:var(--wp--preset--spacing--60);min-height:260px"><img class="wp-block-cover__image-background" alt="" src="{$image_url}" data-object-fit="cover"/><span aria-hidden="true" class="wp-block-cover__background has-primary-dark-background-color has-background-dim-30 has-background-dim"></span><div class="wp-block-cover__inner-container"><!-- wp:heading {"level":2,"textColor":"white","fontSize":"x-large"} -->
<h2 class="wp-block-heading has-white-color has-text-color has-x-large-font-size">{$line['title']}</h2>
<!-- /wp:heading --></div></div>
<!-- /wp:cover -->

<!-- wp:group {"style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60","left":"var:preset|spacing|60","right":"var:preset|spacing|60"}}},"layout":{"type":"default"}} -->
<div class="wp-block-group" style="padding-top:var(--wp--preset--spacing--60);padding-right:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60);padding-left:var(--wp--preset--spacing--60)">{$body_markup}</div>
<!-- /wp:group --></div>
<!-- /wp:group -->
HTML;
	}

	return <<<HTML
<!-- wp:group {"style":{"spacing":{"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70","left":"var:preset|spacing|30","right":"var:preset|spacing|30"},"blockGap":"var:preset|spacing|60"}},"layout":{"type":"constrained","contentSize":"1320px","wideSize":"1320px"}} -->
<div class="wp-block-group" style="padding-top:var(--wp--preset--spacing--70);padding-right:var(--wp--preset--spacing--30);padding-bottom:var(--wp--preset--spacing--70);padding-left:var(--wp--preset--spacing--30)"><!-- wp:group {"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:heading {"level":1,"style":{"spacing":{"margin":{"bottom":"var:preset|spacing|50"}}}} -->
<h1 class="wp-block-heading" style="margin-bottom:var(--wp--preset--spacing--50)">Strategic Research Areas</h1>
<!-- /wp:heading -->

<!-- wp:heading {"level":3,"style":{"spacing":{"margin":{"bottom":"var:preset|spacing|40"}}}} -->
<h3 class="wp-block-heading" style="margin-bottom:var(--wp--preset--spacing--40)">Medical Systems Biology approaches</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>NOVA IMSB aims to pioneer excellent interdisciplinary research to detect the earliest cellular changes that cause the onset of disease. Such unprecedented, sensitive and precise detection is made possible by the emergence and integration of new breakthrough technologies.</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p>Timely detection and successful treatment of disease depend crucially on understanding and defining when, why, and how cells deviate from healthy states in specific patient groups, based on their genetic background and environmental history. Health research in diverse human populations is key for more inclusive and precise treatments within Europe and worldwide. Discovering the earliest causative pathological cellular changes will be translated through proactive innovation programs into novel diagnostics with increased accuracy for disease detection even before symptoms arise, creating unforeseen therapeutic opportunities to intercept disease and cure patients, before irreparable damage to tissues and organs.</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p>NOVA IMSB have identified three major challenges where breakthrough medical systems biology approaches have the greatest potential to benefit patients:</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

{$cards_markup}</div>
<!-- /wp:group -->

<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|80","left":"var:preset|spacing|30","right":"var:preset|spacing|30"},"blockGap":"var:preset|spacing|40"}},"backgroundColor":"primary","textColor":"white","layout":{"type":"constrained","contentSize":"1320px","wideSize":"1320px"}} -->
<div class="wp-block-group alignfull has-white-color has-primary-background-color has-text-color has-background" style="padding-top:var(--wp--preset--spacing--70);padding-right:var(--wp--preset--spacing--30);padding-bottom:var(--wp--preset--spacing--80);padding-left:var(--wp--preset--spacing--30)"><!-- wp:heading {"level":2,"textColor":"white","fontSize":"x-large"} -->
<h2 class="wp-block-heading has-white-color has-text-color has-x-large-font-size">NOVA IMSB @ iNOVA4Health</h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>In January 2025, NOVA IMSB Research is set to join to iNOVA4Health Research Unit rated as Excellent by the Portuguese Foundation for Science and Technology (FCT).</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><mark style="background-color:rgba(0, 0, 0, 0)" class="has-inline-color has-lilac-color"><strong>iNOVA4Health</strong></mark> is a translational medicine programme organizing the efforts of biomedical researchers involved in:</p>
<!-- /wp:paragraph -->

<!-- wp:list -->
<ul class="wp-block-list"><!-- wp:list-item -->
<li>biological understanding of disease, lead compounds and biopharmaceuticals pre-discovery;</li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li>technological scientists involved in preclinical development;</li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li>clinicians involved in early clinical and first-in-man clinical trials from institutions within NOVA University Lisbon.</li>
<!-- /wp:list-item --></ul>
<!-- /wp:list -->

<!-- wp:paragraph -->
<p>The programme has a strong emphasis on developing therapies to promote healthy ageing and targeting chronic diseases that are responsible for two thirds of deaths worldwide and a major burden on healthcare systems.</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p>iNOVA4Health comprises four partners which, from 2025, will be extended to five with the integration of NIMSB within the consortium:</p>
<!-- /wp:paragraph -->

<!-- wp:list -->
<ul class="wp-block-list"><!-- wp:list-item -->
<li>The <a href="https://www.ibet.pt/" target="_blank" rel="noopener noreferrer">Instituto de Biologia Experimental e Tecnológica (iBET)</a> is a private, non-profit entity created in 1989 and is specialized in biology research and drug discovery/ bioprocess development. As a Biotechnology Research Organization, iBET acts as an interface between academic and private institutions while also creating and organizing autonomous knowledge and expertise;</li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li>The <a href="https://www.itqb.unl.pt" target="_blank" rel="noopener noreferrer">Instituto de Tecnologia Química e Biológica António Xavier (ITQB NOVA)</a> is an academic research centre of NOVA University Lisbon. Its mission is to carry out scientific research and postgraduate teaching in chemistry, life sciences, and associated technologies, while also serving the community and promoting science and technology;</li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li>The <a href="https://www.nms.unl.pt/en-us/faculty" target="_blank" rel="noopener noreferrer">NOVA Medical School (NMS)</a> was created in 1977 and is the medical school of NOVA University Lisbon. NMS has a significant number of groups of excellence in biomedicine, translational research, clinical research, and epidemiology and services working under a collaborative spirit devoted to understanding a variety of chronic pathologies, from diabetes to rare auto-immune diseases;</li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li>The <a href="https://www.ipolisboa.min-saude.pt/en/" target="_blank" rel="noopener noreferrer">Instituto Português de Oncologia Francisco Gentil (IPOLFG)</a> created in 1923, is a multidisciplinary cancer center for research, education, prevention, diagnosis, treatment and rehabilitation.</li>
<!-- /wp:list-item --></ul>
<!-- /wp:list -->

<!-- wp:paragraph {"style":{"typography":{"fontWeight":"700"},"spacing":{"margin":{"top":"var:preset|spacing|50"}}},"textColor":"lilac"} -->
<p class="has-lilac-color has-text-color" style="margin-top:var(--wp--preset--spacing--50);font-weight:700">Find out more about what iNOVA4Health has to offer, watching the institutional video.</p>
<!-- /wp:paragraph -->

<!-- wp:embed {"url":"https://www.youtube.com/watch?v=uQ4UPRNZabc","type":"video","providerNameSlug":"youtube","responsive":true,"className":"wp-embed-aspect-16-9 wp-has-aspect-ratio"} -->
<figure class="wp-block-embed is-type-video is-provider-youtube wp-block-embed-youtube wp-embed-aspect-16-9 wp-has-aspect-ratio"><div class="wp-block-embed__wrapper">
https://www.youtube.com/watch?v=uQ4UPRNZabc
</div></figure>
<!-- /wp:embed --></div>
<!-- /wp:group -->
HTML;
}

/**
 * Resolves a team member post ID by exact title (CPT `teams`) if present.
 */
function nimsb_find_team_member_id_by_title(string $title): int
{
	if (!post_type_exists('teams')) {
		return 0;
	}

	$posts = get_posts(
		array(
			'post_type'              => 'teams',
			'post_status'            => 'publish',
			'title'                  => $title,
			'numberposts'            => 1,
			'fields'                 => 'ids',
			'no_found_rows'          => true,
			'update_post_meta_cache' => false,
			'update_post_term_cache' => false,
		)
	);

	return !empty($posts) ? absint($posts[0]) : 0;
}

/**
 * Builds the Clinical Science Initiative page pattern using core blocks, Bordered Boxes, and nimsb/team-members.
 */
function nimsb_clinical_science_initiative_pattern_content(): string
{
	$member_id = nimsb_find_team_member_id_by_title('Cláudia Queiroga');
	$team_attrs = array(
		'source'              => 'manual',
		'columns'             => 4,
		'colorPreset'         => 'custom',
		'cardBackgroundColor' => '#FFFFFF',
		'cardTextColor'       => '#0047D4',
		'cardHoverTextColor'  => '#0039B4',
		'grayscalePhoto'      => false,
	);
	if ($member_id > 0) {
		$team_attrs['memberIds'] = array($member_id);
	}
	$team_attrs_json = wp_json_encode($team_attrs);

	return <<<HTML
<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|60"}},"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:group {"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:paragraph -->
<p>Clinicians would like to intervene earlier and to understand better the development of a disease to make targeted therapeutic decisions for each person. Researchers are eager to see their discoveries reach the clinic – where they can make a real difference. The Clinical Science Initiative at NOVA IMSB was created to bridge this gap.</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p>Our goal is to support you in accessing, understanding, and co-developing innovative technologies that respond to your clinical priorities. Whether you are looking to explore novel biomarkers, or integrate multi-omics approaches into patient stratification, the Clinical Science Initiative is here to collaborate and to innovate with you.</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p>This department is being led by Dr. Cláudia Queiroga, who has 10 years of experience in biomedical research and has worked in the clinical environment for 7 years in Portugal and internationally.</p>
<!-- /wp:paragraph -->

<!-- wp:buttons {"style":{"spacing":{"margin":{"top":"var:preset|spacing|50"}}}} -->
<div class="wp-block-buttons" style="margin-top:var(--wp--preset--spacing--50)"><!-- wp:button {"className":"has-chevron-right"} -->
<div class="wp-block-button has-chevron-right"><a class="wp-block-button__link wp-element-button" href="mailto:csi.nimsb@unl.pt">Contact us: csi.nimsb@unl.pt</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"is-style-nimsb-bordered-box","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60","left":"var:preset|spacing|60","right":"var:preset|spacing|60"}}},"layout":{"type":"default"}} -->
<div class="wp-block-group is-style-nimsb-bordered-box" style="padding-top:var(--wp--preset--spacing--60);padding-right:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60);padding-left:var(--wp--preset--spacing--60)"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">The success of a treatment often depends on the early disease detection</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Nowadays, the therapy for a disease is given to a patient once a diagnosis is made, when the disease is already manifesting symptoms. Frequently, earlier intervention leads to higher success rates.</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p>The organism exhibits changes in homeostasis even before the disease symptoms arise.</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p>In addition, a deeper understanding of disease dynamics opens the door to identifying the most effective therapeutic strategies for each patient. This represents a critical window for intervention, where we propose to take action.</p>
<!-- /wp:paragraph -->

<!-- wp:image {"align":"center","sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image aligncenter size-full"><img src="https://nimsb.unl.pt/wp-content/uploads/2025/11/img-box.png" alt="Diagram illustrating how early disease detection enables intervention before symptoms arise"/></figure>
<!-- /wp:image --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"is-style-nimsb-bordered-box","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60","left":"var:preset|spacing|60","right":"var:preset|spacing|60"}}},"layout":{"type":"default"}} -->
<div class="wp-block-group is-style-nimsb-bordered-box" style="padding-top:var(--wp--preset--spacing--60);padding-right:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60);padding-left:var(--wp--preset--spacing--60)"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">Technological platforms to foster medical innovation with real potential to improve patient care</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>At NOVA IMSB, we are developing cutting-edge technological platforms designed to enhance our understanding of diseases, identify early biomarkers, track disease progression, and explore ways to intervene, guiding the body back to a state of homeostasis.</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p>These platforms will be equipped with state-of-the-art equipment and supported by a multidisciplinary team of experts who bring deep analytical and biological insight through collaborative scientific partnerships.</p>
<!-- /wp:paragraph -->

<!-- wp:image {"align":"center","sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image aligncenter size-full"><img src="https://nimsb.unl.pt/wp-content/uploads/2025/11/img-box2.png" alt="Overview of NIMSB technological platforms supporting medical innovation"/></figure>
<!-- /wp:image --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"is-style-nimsb-bordered-box","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60","left":"var:preset|spacing|60","right":"var:preset|spacing|60"}}},"layout":{"type":"default"}} -->
<div class="wp-block-group is-style-nimsb-bordered-box" style="padding-top:var(--wp--preset--spacing--60);padding-right:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60);padding-left:var(--wp--preset--spacing--60)"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">We can help you develop your own study, offering support throughout the process</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>We are here to construct bridges between our own scientific research and your clinical priorities:</p>
<!-- /wp:paragraph -->

<!-- wp:image {"align":"center","sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image aligncenter size-full"><img src="https://nimsb.unl.pt/wp-content/uploads/2025/11/img-box3.png" alt="Workflow showing how the Clinical Science Initiative supports clinical studies end to end"/></figure>
<!-- /wp:image --></div>
<!-- /wp:group -->

<!-- wp:buttons {"layout":{"type":"flex","justifyContent":"center"}} -->
<div class="wp-block-buttons"><!-- wp:button {"className":"has-chevron-right"} -->
<div class="wp-block-button has-chevron-right"><a class="wp-block-button__link wp-element-button" href="https://nimsb.unl.pt/wp-content/uploads/2026/10/CSI_FlyerDigital_2026-1-1.pdf" target="_blank" rel="noopener noreferrer">Read more — Download Flyer</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons -->

<!-- wp:group {"style":{"spacing":{"margin":{"top":"var:preset|spacing|50"}}},"layout":{"type":"default"}} -->
<div class="wp-block-group" style="margin-top:var(--wp--preset--spacing--50)"><!-- wp:heading {"level":3,"style":{"spacing":{"margin":{"bottom":"var:preset|spacing|50"}}}} -->
<h3 class="wp-block-heading" style="margin-bottom:var(--wp--preset--spacing--50)">Team</h3>
<!-- /wp:heading -->

<!-- wp:nimsb/team-members {$team_attrs_json} /--></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
HTML;
}

/**
 * Builds the Innovation Goals page pattern using core blocks.
 */
function nimsb_innovation_goals_pattern_content(): string
{
	return <<<HTML
<!-- wp:group {"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:heading {"level":3,"style":{"spacing":{"margin":{"bottom":"var:preset|spacing|40"}}}} -->
<h3 class="wp-block-heading" style="margin-bottom:var(--wp--preset--spacing--40)">Using Systems Biology and Precision Medicine to achieve Medical Innovation</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>A major barrier to the early detection and diagnosis of chronic diseases, as well as selecting the most effective therapy for an individual patient, is the insufficient understanding of the disease at the cellular level. Defining when, why, and how cells deviate from healthy states in stratified patient groups, is key for developing more inclusive and precise treatments.</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p>The NOVA IMSB mission is to pioneer excellent interdisciplinary research aimed at detecting – with unprecedented precision – the earliest cellular changes that trigger the onset of disease. Such sensitive detection is made possible by the integration of new breakthrough technologies, including single-cell and spatial multi-omics, artificial intelligence, and patient-derived disease models, such as organoids and organs-on-a-chip.</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p>Ultimately, NOVA IMSB aims at translating new discoveries on early pathological causative cellular changes into novel diagnostics with increased accuracy for disease detection, thus generating unforeseen therapeutic opportunities to intercept disease before the occurrence of irreparable damage to tissues and organs.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
HTML;
}

/**
 * Builds the Towards Innovation page pattern using core blocks, Bordered Boxes, and Mesh Box (Light).
 */
function nimsb_towards_innovation_pattern_content(): string
{
	$phases = array(
		array(
			'title'    => 'Phase 1',
			'subtitle' => 'Scientific Discovery',
			'intro'    => 'Together with scientific research groups:',
			'bullets'  => array(
				'identify paths for experimentation that provide more robust and coherent proofs of concept (PoC);',
				'promote the protection of intellectual property (IP) – build a portfolio.',
			),
			'icon'     => 'https://nimsb.unl.pt/wp-content/uploads/2025/03/phase1.svg',
		),
		array(
			'title'    => 'Phase 2',
			'subtitle' => 'Definition of the Value Offer and Creative Business Model',
			'intro'    => 'Together with teams from research groups, formed around a consistent PoC:',
			'bullets'  => array(
				'provide <strong>Innovation Management skills</strong> to team members;',
				'generate a <strong>value offer</strong>, and a corresponding <strong>business model/s</strong>.',
			),
			'icon'     => 'https://nimsb.unl.pt/wp-content/uploads/2025/03/phase2.svg',
		),
		array(
			'title'    => 'Phase 3',
			'subtitle' => 'Technology Transfer / Creation and Implementation of Spin-Off / Start-Up Projects',
			'intro'    => '',
			'bullets'  => array(
				'<strong>Support technology transfer processes and/or creation of new Spin-Offs / Start-Ups</strong>, with high potential, e.g. by providing know-how, logistics, and financial resources;',
				'<strong>Establishment of agreements with third parties</strong> that guarantee the sustainability of the ecosystem.',
			),
			'icon'     => 'https://nimsb.unl.pt/wp-content/uploads/2025/03/phase3.svg',
		),
	);

	$phases_markup = '';
	foreach ($phases as $phase) {
		$icon_url = esc_url($phase['icon']);
		$alt_text = esc_attr($phase['title']);
		$intro_html = $phase['intro'] !== ''
			? "<!-- wp:paragraph -->\n<p>{$phase['intro']}</p>\n<!-- /wp:paragraph -->\n\n"
			: '';
		$list_items = '';
		foreach ($phase['bullets'] as $bullet) {
			$list_items .= "<!-- wp:list-item -->\n<li>{$bullet}</li>\n<!-- /wp:list-item -->\n\n";
		}
		$list_items = trim($list_items);

		$phases_markup .= <<<HTML
<!-- wp:group {"className":"is-style-nimsb-bordered-box","style":{"spacing":{"padding":{"top":"var:preset|spacing|50","bottom":"var:preset|spacing|50","left":"var:preset|spacing|60","right":"var:preset|spacing|60"}}},"layout":{"type":"default"}} -->
<div class="wp-block-group is-style-nimsb-bordered-box" style="padding-top:var(--wp--preset--spacing--50);padding-right:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--50);padding-left:var(--wp--preset--spacing--60)"><!-- wp:columns {"verticalAlignment":"center","style":{"spacing":{"blockGap":{"top":"var:preset|spacing|50","left":"var:preset|spacing|60"}}}} -->
<div class="wp-block-columns are-vertically-aligned-center"><!-- wp:column {"verticalAlignment":"center","width":"80%"} -->
<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:80%"><!-- wp:heading {"level":3,"style":{"spacing":{"margin":{"bottom":"var:preset|spacing|20"}}}} -->
<h3 class="wp-block-heading" style="margin-bottom:var(--wp--preset--spacing--20)">{$phase['title']}</h3>
<!-- /wp:heading -->

<!-- wp:heading {"level":4,"style":{"spacing":{"margin":{"top":"0","bottom":"var:preset|spacing|40"}}}} -->
<h4 class="wp-block-heading" style="margin-top:0;margin-bottom:var(--wp--preset--spacing--40)">{$phase['subtitle']}</h4>
<!-- /wp:heading -->

{$intro_html}<!-- wp:list -->
<ul class="wp-block-list">{$list_items}</ul>
<!-- /wp:list --></div>
<!-- /wp:column -->

<!-- wp:column {"verticalAlignment":"center","width":"20%"} -->
<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:20%"><!-- wp:image {"align":"center","sizeSlug":"full","linkDestination":"none","className":"nimsb-phase-icon"} -->
<figure class="wp-block-image aligncenter size-full nimsb-phase-icon"><img src="{$icon_url}" alt="{$alt_text}"/></figure>
<!-- /wp:image --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->
HTML;
	}

	$programs = array(
		array(
			'icon'       => 'https://nimsb.unl.pt/wp-content/uploads/2025/09/icon1.svg',
			'title'      => 'Science Navigation',
			'subtitle'   => 'Flagship Program 1',
			'paragraphs' => array(
				'The Science Navigation Program is carried out in the research/laboratory environment. Research groups (leaders and researchers) are subject to face-to-face interactions, in two half-day sessions, with a multidisciplinary innovation team which challenges research leaders, and team members, to identify the most relevant translational results that could lead to positive social impacts.',
				'As a starting point, the overall structure and goals of the Venture A5 are presented and a lecture is given on Innovation Management, with emphasis on Open Innovation.',
				'The ultimate objective of Science Navigation is to apply the Lean Start-Up method, in a front-end setting. Research groups are challenged to create a Community of Practice, involving synergistic partners and beneficiaries of the applied research. Together with these interested parties, the problem(s) to be addressed by the research are (re)defined and experimental pivots proposed that could lead to more relevant proofs of concept (PoC).',
				'Finally, when applicable, funding sources to support PoC and the best strategies for protecting intellectual/industrial property are jointly defined.',
			),
		),
		array(
			'icon'       => 'https://nimsb.unl.pt/wp-content/uploads/2025/09/icon2.svg',
			'title'      => 'InnoValley PoC Fund',
			'subtitle'   => 'Flagship Program 2',
			'paragraphs' => array(
				'The goal of InnOValley PoC is to identify and fund projects in a translational stage that have shown promising and exciting results with innovation potential and need further validation/proof of concept in any scientific field being researched at the NOVA IMSB ecosystem.',
				'All proposals should have a clear translational focus. InnOValley PoC aims to help projects move forward in the translational pathway to stages where the data package is robust enough to file for Intellectual Property Protection and/or be engaged in activities with industry and/or investors. The PoC is not intended to fund the creation of spin-off companies <em>per se</em>.',
				'The scheme typically supports projects inline within the Technology Readiness Levels (TRL) 2-4.',
				'The total budget for the yearly call is €200k. Awards are typically in the range of €40-50k for directly incurred costs only.',
				'The InnOValley PoC is fully aligned with United Nations 2030 Agenda for Sustainable Development, namely SDG 2, 3, 9, 15, and 17, among others. Know more about the InnoValley PoC fund and how to apply at this <a href="https://www.itqb.unl.pt/facilities/knowledge-and-tech-transfer-office/innovalleypoc-22" target="_blank" rel="noopener noreferrer"><strong>Link</strong></a>.',
			),
		),
		array(
			'icon'       => 'https://nimsb.unl.pt/wp-content/uploads/2025/09/icon3.svg',
			'title'      => 'Flight Plan / Pilots &amp; Demonstrators',
			'subtitle'   => 'Flagship Program 3',
			'paragraphs' => array(
				'The goal of the Flight Plan Program is to finance projects in the Value Offer Definition and Business Model Creation Stage (PHASE 2 of Venture A5). Proposals can be submitted by teams committed to developing a Value Offer around ideas based on relevant scientific results that have been subject to successful Proofs of Concept (PoC). Value offers can be included in two types of packages: i) technology transfer (TTP), with the aim of establishing a commercial/collaborative relationship with industry partners; or ii) Spin-Off, with the aim of guaranteeing Pre-Seed/Seed investment to incorporate a new company – Start-Up. The Flight Plan consists of a grant/credit, managed by Venture A5, worth €15k, for 12 months – 80% supported by the Municipality of Oeiras and 20% by the Proposing Associated Institution. The funding is available to implement a set of tailor-made activities, designed by a team of experts appointed by Venture A5.',
				'Activities may include: i) training and education (e.g. StartUp Research, Soft Landing, participation in international fairs, VC events), ii) other relevant training for teams, iii) specific mentoring in technical aspects (e.g. prototyping and/or scale-up), business management (e.g. preparing a business plan), intellectual property protection, regulatory affairs, benchmarking, concept generation and image; and other relevant areas identified on a case-by-case basis. An additional amount of €15k to €20k may be granted exceptionally to projects where a pilot/demonstrator is considered essential to validate/strengthen a PoC.',
				'More information about the Flight Plan Grants and how to apply coming soon.',
			),
		),
		array(
			'icon'       => 'https://nimsb.unl.pt/wp-content/uploads/2025/09/icon4.svg',
			'title'      => 'StartUp Research',
			'subtitle'   => 'Pillar Program 1',
			'paragraphs' => array(
				'The StartUp Research program is a truly interdisciplinary postgraduation course designed by scientists and entrepreneurs from ITQB NOVA and NOVA IMSB, together with one of the most renowned European business management schools – NOVA SBE. Led by ITQB NOVA, and strongly supported by the municipality of Oeiras, the program aims at helping bridge the communication gap between scientists and business actors, providing researchers with social awareness for the phenomenon of open innovation, and the skills necessary to promote the translation of technologies and/or scientific results to create new and more sustainable business models. The Postgraduation course is open to all graduate researchers and science managers (&gt; Bachelor’s degree), preferably with more than 1 year of laboratory experience. The postgraduate course lasts for 11 weeks and grants 8 ECTS, taking place once a year, between May and July (Wednesdays, 5-9pm, and Fridays 2-7pm). The aims of the StartUp Research are to provide qualifications for innovation management, to develop skills for creating new business models in the areas of Life Sciences; and to train participants in communication techniques applied to a pitch. Know more about the StartUp Research and how to apply at this <a href="https://startupresearch.itqb.unl.pt/" target="_blank" rel="noopener noreferrer"><strong>Link</strong></a>.',
			),
		),
	);

	$programs_markup = '';
	foreach ($programs as $program) {
		$icon_url = esc_url($program['icon']);
		$body_html = '';
		foreach ($program['paragraphs'] as $paragraph) {
			$body_html .= "<!-- wp:paragraph -->\n<p>{$paragraph}</p>\n<!-- /wp:paragraph -->\n\n";
		}
		$body_html = trim($body_html);

		$programs_markup .= <<<HTML
<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|40"}},"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|40"}},"layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"center"}} -->
<div class="wp-block-group"><!-- wp:image {"width":"84px","sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full is-resized"><img src="{$icon_url}" alt="" style="width:84px"/></figure>
<!-- /wp:image -->

<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|20"}},"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:heading {"level":3,"style":{"spacing":{"margin":{"top":"0","bottom":"0"}}}} -->
<h3 class="wp-block-heading" style="margin-top:0;margin-bottom:0">{$program['title']}</h3>
<!-- /wp:heading -->

<!-- wp:heading {"level":4,"style":{"spacing":{"margin":{"top":"0","bottom":"0"}}},"textColor":"accent"} -->
<h4 class="wp-block-heading has-accent-color has-text-color" style="margin-top:0;margin-bottom:0">{$program['subtitle']}</h4>
<!-- /wp:heading --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

{$body_html}</div>
<!-- /wp:group -->
HTML;
	}

	return <<<HTML
<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|70"}},"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:group {"layout":{"type":"default"}} -->
<div class="wp-block-group" id="towards-innovation"><!-- wp:heading {"level":1,"style":{"spacing":{"margin":{"bottom":"var:preset|spacing|50"}}}} -->
<h1 class="wp-block-heading" style="margin-bottom:var(--wp--preset--spacing--50)">Towards Innovation</h1>
<!-- /wp:heading -->

<!-- wp:heading {"level":2,"style":{"spacing":{"margin":{"bottom":"var:preset|spacing|30"}}}} -->
<h2 class="wp-block-heading" style="margin-bottom:var(--wp--preset--spacing--30)">Innovation Ecosystem</h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>NOVA IMSB is immersed in an R&amp;I ecosystem – <strong>Oeiras Life Sciences Campus</strong> – with a strong focus on innovation in the <strong>One Health</strong> space. The Campus hosts several well-reputed research centres and Certified Labs dedicated to basic and translational research in the areas of Chemistry, Animal and Plant Biology, Agro-Environmental Sciences. Additionally, a Start-Up incubating facility and a science outreach centre are envisioned for the Campus. The Ecosystem centralizes innovation support actions and programs through a common initiative termed <strong>Venture A5</strong>.</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":2,"style":{"spacing":{"margin":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|30"}}}} -->
<h2 class="wp-block-heading" style="margin-top:var(--wp--preset--spacing--60);margin-bottom:var(--wp--preset--spacing--30)">Innovation Support Actions / Programs – Venture A5</h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Venture A5 is a Strategic Plan consisting of promoting Innovation by developing actions in close proximity to scientific research groups and researchers, in close collaboration with third parties interested in the value creation process. The actions of the strategic plan cover three sequential phases of the value creation chain / project development:</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|50"}},"layout":{"type":"default"}} -->
<div class="wp-block-group" id="venture-a5-target-phases"><!-- wp:heading {"level":2} -->
<h2 class="wp-block-heading">Venture A5 Target Phases</h2>
<!-- /wp:heading -->

{$phases_markup}</div>
<!-- /wp:group -->

<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|50"}},"layout":{"type":"default"}} -->
<div class="wp-block-group" id="venture-a5-innovation-training-programs"><!-- wp:heading {"level":2} -->
<h2 class="wp-block-heading">Venture A5 <mark style="background-color:rgba(0, 0, 0, 0)" class="has-inline-color has-accent-color">Innovation &amp; Training Programs – Sequential Impact</mark></h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Venture A5 comprises a set of programs aimed at promoting innovation/knowledge translation and/or training in innovation management and (bio)entrepreneurship.</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p>The series of programs is divided into Flagship Programs, which sequentially cover the three phases of the value creation chain; and Pillar Programs, that support the ecosystem from the training and educational point of view.</p>
<!-- /wp:paragraph -->

<!-- wp:group {"className":"is-style-nimsb-mesh-light","layout":{"type":"default"}} -->
<div class="wp-block-group is-style-nimsb-mesh-light"><!-- wp:image {"align":"center","sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image aligncenter size-full"><img src="https://nimsb.unl.pt/wp-content/uploads/2025/03/NIMSB_Flagships_Pillars.svg" alt="Diagram of Venture A5 Flagship and Pillar Programs"/></figure>
<!-- /wp:image --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|70"}},"layout":{"type":"default"}} -->
<div class="wp-block-group">{$programs_markup}</div>
<!-- /wp:group --></div>
<!-- /wp:group -->
HTML;
}

/**
 * Builds the Job Opportunities page pattern using core/tabs, core/accordion, nimsb/accordion-controls, and Bordered Boxes.
 */
function nimsb_job_opportunities_pattern_content(): string
{
	$open_categories = array(
		array(
			'title' => 'For PhD Students',
			'body'  => '<!-- wp:paragraph --><p>No positions are available at the moment.</p><!-- /wp:paragraph -->',
		),
		array(
			'title' => 'For Researchers',
			'body'  => <<<HTML
<!-- wp:heading {"level":4} -->
<h4 class="wp-block-heading">CALL FOR APPLICATIONS FOR THE AWARD OF A RESEARCH FELLOWSHIP FOR A MASTER’S DEGREE HOLDER ENROLLED IN A NON-DEGREE COURSE WITHIN DR ANTÓNIO JACINTO’S STARTUP PROJECT, FOR NIMSB – NOVA INSTITUTE FOR MEDICAL SYSTEMS BIOLOGY<br>Ref.: BI05/2026_NIMSB</h4>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><strong>Application period: 22/12/2026</strong> to <strong>06/01/2027</strong>.</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p>For more information about the call, check <a href="https://nimsb.unl.pt/wp-content/uploads/2026/12/Edital_Bl_05_26UNL_AJ_nimsbSite-1.pdf" target="_blank" rel="noopener noreferrer"><strong>HERE</strong></a>.</p>
<!-- /wp:paragraph -->
HTML,
		),
		array(
			'title' => 'For Technology Platforms',
			'body'  => '<!-- wp:paragraph --><p>No positions are available at the moment.</p><!-- /wp:paragraph -->',
		),
		array(
			'title' => 'For Staff',
			'body'  => '<!-- wp:paragraph --><p>No positions are available at the moment.</p><!-- /wp:paragraph -->',
		),
	);

	$open_accordion_items = '';
	foreach ($open_categories as $cat) {
		$open_accordion_items .= <<<HTML
<!-- wp:accordion-item -->
<div class="wp-block-accordion-item"><!-- wp:accordion-heading -->
<h3 class="wp-block-accordion-heading"><button type="button" class="wp-block-accordion-heading__toggle"><span class="wp-block-accordion-heading__toggle-title">{$cat['title']}</span><span class="wp-block-accordion-heading__toggle-icon" aria-hidden="true">+</span></button></h3>
<!-- /wp:accordion-heading -->

<!-- wp:accordion-panel -->
<div role="region" class="wp-block-accordion-panel">{$cat['body']}</div>
<!-- /wp:accordion-panel --></div>
<!-- /wp:accordion-item -->
HTML;
	}

	return <<<HTML
<!-- wp:group {"style":{"spacing":{"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70","left":"var:preset|spacing|30","right":"var:preset|spacing|30"}}},"layout":{"type":"constrained","contentSize":"1320px","wideSize":"1320px"}} -->
<div class="wp-block-group" style="padding-top:var(--wp--preset--spacing--70);padding-right:var(--wp--preset--spacing--30);padding-bottom:var(--wp--preset--spacing--70);padding-left:var(--wp--preset--spacing--30)"><!-- wp:heading {"level":1,"style":{"spacing":{"margin":{"bottom":"var:preset|spacing|50"}}}} -->
<h1 class="wp-block-heading" style="margin-bottom:var(--wp--preset--spacing--50)">Job Opportunities</h1>
<!-- /wp:heading -->

<!-- wp:heading {"level":3,"style":{"spacing":{"margin":{"bottom":"var:preset|spacing|40"}}}} -->
<h3 class="wp-block-heading" style="margin-bottom:var(--wp--preset--spacing--40)">Build the future of Medical Systems Biomedicine with NOVA IMSB</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>The NOVA IMSB structure and governance ensures full autonomy in all key decisions to guarantee faithful strategy implementation and sufficient modern management capacities.</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p>The strategy focuses on long term sustainability and developing key regional, national, and international strategic partnerships to maximise impact on science, society, and economy.</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p>NOVA IMSB is committed to establishing an excellent Research and Innovation (R&amp;I) program to tackle the societal challenges posed by the rising morbidity and mortality caused by chronic diseases.</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p>This program will enhance scientific capabilities at <strong><a href="https://www.unl.pt/en" target="_blank" rel="noopener noreferrer">NOVA University Lisbon</a></strong> (NOVA), spanning throughout Portugal and internationally, by embracing and deploying cutting-edge technologies.</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p>Additionally, through the strategic recruitment of internationally competitive technology innovators, we aim to foster the essential critical mass and infrastructure required to cultivate innovative research at the intersection of biomedicine, engineering, data science, mathematics, and computer science.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|80","left":"var:preset|spacing|30","right":"var:preset|spacing|30"},"blockGap":"var:preset|spacing|60"}},"backgroundColor":"surface","layout":{"type":"constrained","contentSize":"1320px","wideSize":"1320px"}} -->
<div class="wp-block-group alignfull has-surface-background-color has-background" style="padding-top:var(--wp--preset--spacing--70);padding-right:var(--wp--preset--spacing--30);padding-bottom:var(--wp--preset--spacing--80);padding-left:var(--wp--preset--spacing--30)"><!-- wp:heading {"textAlign":"center","level":2,"fontSize":"x-large"} -->
<h2 class="wp-block-heading has-text-align-center has-x-large-font-size">Careers</h2>
<!-- /wp:heading -->

<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|40"}},"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">Latest Positions</h3>
<!-- /wp:heading -->

<!-- wp:group {"className":"is-style-nimsb-bordered-box","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60","left":"var:preset|spacing|60","right":"var:preset|spacing|60"}}},"layout":{"type":"default"}} -->
<div class="wp-block-group is-style-nimsb-bordered-box" style="padding-top:var(--wp--preset--spacing--60);padding-right:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60);padding-left:var(--wp--preset--spacing--60)"><!-- wp:columns {"verticalAlignment":"center","style":{"spacing":{"blockGap":{"top":"var:preset|spacing|50","left":"var:preset|spacing|60"}}}} -->
<div class="wp-block-columns are-vertically-aligned-center"><!-- wp:column {"verticalAlignment":"center","width":"85%"} -->
<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:85%"><!-- wp:heading {"level":4} -->
<h4 class="wp-block-heading">CALL FOR APPLICATIONS FOR THE AWARD OF A RESEARCH FELLOWSHIP FOR A MASTER’S DEGREE HOLDER ENROLLED IN A NON-DEGREE COURSE WITHIN DR ANTÓNIO JACINTO’S STARTUP PROJECT, FOR NIMSB – NOVA INSTITUTE FOR MEDICAL SYSTEMS BIOLOGY<br>Ref.: BI05/2026_NIMSB</h4>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><strong>Application period: 22/12/2026</strong> to <strong>06/01/2027</strong>.</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p>For more information about the call, check <a href="https://nimsb.unl.pt/wp-content/uploads/2026/12/Edital_Bl_05_26UNL_AJ_nimsbSite-1.pdf" target="_blank" rel="noopener noreferrer"><strong>HERE</strong></a>.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column {"verticalAlignment":"center","width":"15%"} -->
<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:15%"><!-- wp:image {"align":"center","width":"72px","sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image aligncenter size-full is-resized"><img src="https://nimsb.unl.pt/wp-content/uploads/2025/07/icon-people.svg" alt="" style="width:72px"/></figure>
<!-- /wp:image --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|40"}},"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">Other Positions</h3>
<!-- /wp:heading -->

<!-- wp:tabs -->
<div class="wp-block-tabs"><!-- wp:tab-list -->
<div role="tablist" class="wp-block-tab-list"><button type="button" role="tab">Open positions</button><button type="button" role="tab">Closed positions</button></div>
<!-- /wp:tab-list -->

<!-- wp:tab-panels -->
<div class="wp-block-tab-panels"><!-- wp:tab-panel {"label":"Open positions"} -->
<section role="tabpanel" tabindex="0" class="wp-block-tab-panel"><!-- wp:group {"style":{"spacing":{"margin":{"bottom":"var:preset|spacing|40"}}},"layout":{"type":"flex","justifyContent":"right"}} -->
<div class="wp-block-group" style="margin-bottom:var(--wp--preset--spacing--40)"><!-- wp:nimsb/accordion-controls /--></div>
<!-- /wp:group -->

<!-- wp:accordion -->
<div role="group" class="wp-block-accordion">{$open_accordion_items}</div>
<!-- /wp:accordion --></section>
<!-- /wp:tab-panel -->

<!-- wp:tab-panel {"label":"Closed positions"} -->
<section role="tabpanel" tabindex="0" class="wp-block-tab-panel"><!-- wp:group {"className":"is-style-nimsb-bordered-box","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60","left":"var:preset|spacing|60","right":"var:preset|spacing|60"}}},"layout":{"type":"default"}} -->
<div class="wp-block-group is-style-nimsb-bordered-box" style="padding-top:var(--wp--preset--spacing--60);padding-right:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60);padding-left:var(--wp--preset--spacing--60)"><!-- wp:heading {"level":4} -->
<h4 class="wp-block-heading">CALL FOR APPLICATIONS FOR THE AWARD OF A RESEARCH FELLOWSHIP FOR A MASTER’S DEGREE HOLDER ENROLLED IN A NON-DEGREE COURSE WITHIN THE DECYPHER PROJECT, FOR NIMSB – NOVA INSTITUTE FOR MEDICAL SYSTEMS BIOLOGY<br>Ref.: BI04/2026_NIMSB</h4>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Add archived / closed calls here separated by dividers as positions close.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></section>
<!-- /wp:tab-panel --></div>
<!-- /wp:tab-panels --></div>
<!-- /wp:tabs --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
HTML;
}

/**
 * Builds the Education and Training page pattern using core blocks and Mesh Box (Light).
 */
function nimsb_education_and_training_pattern_content(): string
{
	return <<<HTML
<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|60"}},"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:group {"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:paragraph -->
<p>NIMSB is building a dynamic education and training environment to support its mission of advancing precision medicine through systems biology. Training activities are closely aligned with the institute’s strategic areas:</p>
<!-- /wp:paragraph -->

<!-- wp:list -->
<ul class="wp-block-list"><!-- wp:list-item -->
<li><strong>Early disease detection</strong> – exploring the cellular and molecular mechanisms underlying disease processes.</li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><strong>Novel disease models</strong> – integrating computational, quantitative, and data-driven approaches to understand biological complexity.</li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><strong>Innovative therapeutic strategies</strong> – developing translational innovative strategies to improve diagnostics, therapeutics, and personalized medicine.</li>
<!-- /wp:list-item --></ul>
<!-- /wp:list -->

<!-- wp:paragraph -->
<p>Our programs aim to equip researchers, clinicians, and technical professionals with the skills needed to drive future biomedical innovation.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:heading {"level":3,"style":{"spacing":{"margin":{"bottom":"var:preset|spacing|40"}}}} -->
<h3 class="wp-block-heading" style="margin-bottom:var(--wp--preset--spacing--40)">PhD programme</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>NIMSB brings together researchers from diverse scientific backgrounds to address fundamental and translational challenges in human health and disease, providing a vibrant environment for advanced doctoral training.</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p>PhD students are enrolled in NOVA University doctoral programs, with their research activities primarily carried out at NIMSB as the host institution, while degrees are awarded by NOVA. Through NIMSB’s strategic partnerships, such as with the Max Delbrück Center for Molecular Medicine (MDC), PhD students may have the opportunity to engage with international research environments and develop part of their work within MDC laboratories.</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p>Such activities should be included in NIMSB’s plan of activities and strategy and be developed under a doctoral program available from NOVA, namely:</p>
<!-- /wp:paragraph -->

<!-- wp:list {"style":{"typography":{"fontWeight":"700"}}} -->
<ul style="font-weight:700" class="wp-block-list"><!-- wp:list-item -->
<li><a href="https://www.nms.unl.pt/en-us/education/programs/doctoral-degrees/health-sciences" target="_blank" rel="noopener noreferrer">Doctoral Programme in Health Sciences, NOVA Medical School (NMS)</a></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><a href="https://www.itqb.unl.pt/education/phd-molecular-bioscience" target="_blank" rel="noopener noreferrer">PhD in Molecular Biosciences, ITQB NOVA</a></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><a href="https://novaims.unl.pt/en/education/programs/doctoral-program-in-information-management/doctoral-program-in-information-management/" target="_blank" rel="noopener noreferrer">PhD in Information Management, NOVA IMS</a></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><a href="https://www.fct.unl.pt/en/education/course/phd-biology" target="_blank" rel="noopener noreferrer">PhD in Biology, NOVA-FCT</a></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><a href="https://www.fct.unl.pt/en/education/course/phd-biotechnology" target="_blank" rel="noopener noreferrer">PhD in Biotechnology, NOVA-FCT</a></li>
<!-- /wp:list-item --></ul>
<!-- /wp:list --></div>
<!-- /wp:group -->

<!-- wp:group {"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:heading {"level":3,"style":{"spacing":{"margin":{"bottom":"var:preset|spacing|40"}}}} -->
<h3 class="wp-block-heading" style="margin-bottom:var(--wp--preset--spacing--40)">PhD candidates at NIMSB</h3>
<!-- /wp:heading -->

<!-- wp:list -->
<ul class="wp-block-list"><!-- wp:list-item -->
<li><strong>Are integrated into internationally competitive research groups.</strong></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li>Benefit from interdisciplinary supervision and close mentorship.</li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li>Have <strong>access to state-of-the-art research facilities.</strong></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li>Receive a <strong>competitive four-year-funded fellowship</strong> (renewable annually) complemented by additional financial support provided by NIMSB (€1,359.64 Standard FCT/NIMSB stipend + NIMSB monthly top-up €200 = €1,559.64).</li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><strong>Receive structured support</strong> to develop both scientific and transferable skills.</li>
<!-- /wp:list-item --></ul>
<!-- /wp:list --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"is-style-nimsb-mesh-light","style":{"spacing":{"blockGap":"var:preset|spacing|40"}},"layout":{"type":"flex","orientation":"vertical","justifyContent":"center"}} -->
<div class="wp-block-group is-style-nimsb-mesh-light"><!-- wp:buttons {"layout":{"type":"flex","justifyContent":"center"}} -->
<div class="wp-block-buttons"><!-- wp:button {"className":"has-chevron-right"} -->
<div class="wp-block-button has-chevron-right"><a class="wp-block-button__link wp-element-button" href="mailto:nimsb.educational@unl.pt">Let’s talk</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons -->

<!-- wp:paragraph {"align":"center"} -->
<p class="has-text-align-center"><strong>Reach out to us at <mark style="background-color:rgba(0, 0, 0, 0)" class="has-inline-color has-accent-color"><a href="mailto:nimsb.educational@unl.pt">nimsb.educational@unl.pt</a></mark></strong></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:heading {"level":3,"style":{"spacing":{"margin":{"bottom":"var:preset|spacing|40"}}}} -->
<h3 class="wp-block-heading" style="margin-bottom:var(--wp--preset--spacing--40)">Courses &amp; Training Opportunities</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>NIMSB is developing a portfolio of training activities, including:</p>
<!-- /wp:paragraph -->

<!-- wp:list -->
<ul class="wp-block-list"><!-- wp:list-item -->
<li>Doctoral and Master’s level courses</li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li>Summer schools and specialized workshops</li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li>Advanced training for clinicians, researchers, and technical staff</li>
<!-- /wp:list-item --></ul>
<!-- /wp:list -->

<!-- wp:paragraph -->
<p>These initiatives aim to strengthen the link between research and clinical practice while addressing emerging skill needs.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:heading {"level":3,"style":{"spacing":{"margin":{"bottom":"var:preset|spacing|40"}}}} -->
<h3 class="wp-block-heading" style="margin-bottom:var(--wp--preset--spacing--40)">Training Approach</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Education and training at NIMSB are:</p>
<!-- /wp:paragraph -->

<!-- wp:list -->
<ul class="wp-block-list"><!-- wp:list-item -->
<li>Developed with research groups, platforms, and partners</li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li>Aligned with evolving scientific and technological priorities</li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li>Focused on interdisciplinarity and career development</li>
<!-- /wp:list-item --></ul>
<!-- /wp:list --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
HTML;
}

/**
 * Builds the Life in Lisbon & Oeiras page pattern using core blocks, Cards, core/embed, and core/accordion.
 */
function nimsb_life_in_lisbon_oeiras_pattern_content(): string
{
	$reasons = array(
		'Cosmopolitan Cities',
		'Quality of Life',
		'Affordable Cost of Life',
		'Stunning Places',
		'Culture',
		'Safety',
		'Modern Infrastructures',
		'Higher Education, Innovation &amp; Technology',
		'Climate &amp; Gastronomy',
	);

	$reasons_markup = '';
	foreach ($reasons as $index => $reason) {
		$num = sprintf('%02d', $index + 1);
		$reasons_markup .= <<<HTML
<!-- wp:group {"className":"is-style-nimsb-card","backgroundColor":"secondary","textColor":"white","layout":{"type":"default"}} -->
<div class="wp-block-group is-style-nimsb-card has-white-color has-secondary-background-color has-text-color has-background"><!-- wp:paragraph {"style":{"typography":{"fontWeight":"700"},"spacing":{"margin":{"top":"0","bottom":"var:preset|spacing|20"}}},"textColor":"accent-bright","fontSize":"large"} -->
<p class="has-accent-bright-color has-text-color has-large-font-size" style="margin-top:0;margin-bottom:var(--wp--preset--spacing--20);font-weight:700">{$num}</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":4,"style":{"spacing":{"margin":{"top":"0","bottom":"0"}}},"textColor":"white"} -->
<h4 class="wp-block-heading has-white-color has-text-color" style="margin-top:0;margin-bottom:0">{$reason}</h4>
<!-- /wp:heading --></div>
<!-- /wp:group -->
HTML;
	}

	$accordion_items = array(
		array(
			'title' => 'Entry Conditions',
			'body'  => <<<HTML
<!-- wp:paragraph -->
<p>The entry conditions in Portugal depend on the citizen nationality and the agreements between Portugal and the country of origin (EU and EEA citizens or Non-EU citizens). Additional information can be found in the <a href="https://www.euraxess.pt/portugal/information-assistance/entry-conditions" target="_blank" rel="noopener noreferrer"><strong>Euraxess Portal</strong></a> and <a href="https://vistos.mne.gov.pt/en/short-stay-visas-schengen/required-documentation/short-stay-visa" target="_blank" rel="noopener noreferrer"><strong>Diplomatic Portal</strong></a>.</p>
<!-- /wp:paragraph -->
HTML,
		),
		array(
			'title' => 'Portuguese Culture',
			'body'  => <<<HTML
<!-- wp:paragraph -->
<p>There is a strong bond between Portuguese culture and the country’s geographical location and history. Portugal is Europe’s oldest nation and its Atlantic coastline provided the springboard for the Discoveries. Portugal’s cultural heritage as well as the friendly, welcoming nature of the Portuguese themselves have been marked by African, American and Asian influences and also by the peoples who lived here before the country was founded.</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p>Additional information about our culture and better life index is available at <a href="https://www.visitportugal.com/en/" target="_blank" rel="noopener noreferrer"><strong>Visit Portugal</strong></a> and <a href="https://www.oecdbetterlifeindex.org/countries/portugal/" target="_blank" rel="noopener noreferrer"><strong>OECD Better Life Index</strong></a>.</p>
<!-- /wp:paragraph -->
HTML,
		),
		array(
			'title' => 'Medical System',
			'body'  => <<<HTML
<!-- wp:paragraph -->
<p>Portugal has a public network of bodies and services which provide complete healthcare to the whole population, through which the State guarantees people’s right to health – <a href="https://www.sns.gov.pt/" target="_blank" rel="noopener noreferrer"><strong>National Health Service (SNS)</strong></a>. Internationals living and working in Portugal have the same healthcare rights as nationals, as long as they are legal residents and contribute to social security.</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p>In addition to the public system, citizens may also have access to private Health Insurance, at their own cost, which gives them discounts in selected private hospitals and clinics, doctors and exams.</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p>Citizens from the EU, EEA or Switzerland can use the <a href="https://eportugal.gov.pt/en/servicos/requerer-o-cartao-europeu-de-seguro-de-doenca-da-seguranca-social" target="_blank" rel="noopener noreferrer"><strong>European Health Insurance Card (EHIC)</strong></a> in Portugal.</p>
<!-- /wp:paragraph -->
HTML,
		),
		array(
			'title' => 'Banking',
			'body'  => <<<HTML
<!-- wp:paragraph -->
<p>To live and work in Portugal, it is necessary to have a bank account to receive the salary, pay the bills, etc. Some Universities might have special agreements with specific banks, so before opening an account, confirm with your organization if there is any agreement in place. Different banks request different documentation, but normally it is important to have proof of identity (passport, fiscal number), address (evidence of address, household bills to check address, residence permit) and income (evidence of work contract, salary receipt).</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><a href="https://www.bportugal.pt/en/page/list-authorised-institutions" target="_blank" rel="noopener noreferrer"><strong>List of operating Banks in Portugal</strong></a></p>
<!-- /wp:paragraph -->
HTML,
		),
		array(
			'title' => 'Accommodation',
			'body'  => <<<HTML
<!-- wp:paragraph -->
<p>To rent a property in Portugal, internationals must fulfil a set of mandatory requirements, namely having a Tax Identification Number (NIF) in order to sign the contract and be able to pay the rent as a deposit, in case the future landlord requests it. The property search can be done by themselves, as there are several portals dedicated to real estate in Portugal, or with recourse to a real estate mediation company, which handles all the bureaucratic processes related to the rental of property. Depending on individual income, internationals can apply for public support for housing.</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><a href="https://casa.sapo.pt/en_gb/property-agents/lisboa/" target="_blank" rel="noopener noreferrer"><strong>List of real estate mediation companies in Lisbon</strong></a></p>
<!-- /wp:paragraph -->
HTML,
		),
		array(
			'title' => 'Education Systems Level in Portugal',
			'body'  => <<<HTML
<!-- wp:paragraph -->
<p>The legal Framework of the Portuguese Education System was designed to prioritise the implementation of a people-centred education policy that guarantees equal access to public schools, promoting educational success and, in this way, equal opportunities. Additional information about the Portuguese Education System may be found at <a href="https://www.dge.mec.pt/curriculo-nacional" target="_blank" rel="noopener noreferrer"><strong>Directorate-General for Education (DGE)</strong></a> (only in PT) and in the <a href="https://www.dge.mec.pt/sites/default/files/Curriculo/portuguese_education_system_-_infographic_en.pdf" target="_blank" rel="noopener noreferrer"><strong>Infographic</strong></a> (available in EN).</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p>The equivalence of qualifications from foreign education systems to qualifications of the Portuguese education system for primary and secondary education is ruled by Decree-Law no. 227/2005, of the 28th December, and the procedure is available at the <a href="https://www.dge.mec.pt/faq-equivalence-foreign-qualifications" target="_blank" rel="noopener noreferrer"><strong>DGE FAQs webpage</strong></a>.</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p>The network of public primary and secondary schools is overseen by the Ministry of Education and integrates establishments of different types, namely: primary schools (around 4,000), primary and secondary schools (around 220), secondary schools (around 300) and art schools (9). This network can be consulted on the <a href="https://www.gesedu.pt/PesquisaRede" target="_blank" rel="noopener noreferrer"><strong>Rede Escolar platform</strong></a> (only in PT).</p>
<!-- /wp:paragraph -->
HTML,
		),
		array(
			'title' => 'International Schools',
			'body'  => <<<HTML
<!-- wp:paragraph -->
<p>The <strong>AEEP</strong> is the Portuguese entity that ensures the development of private and cooperative non-higher education, promoting the defence of fundamental rights and freedoms in the field of education and teaching and, in particular, the freedom to teach and learn, the right to choose one’s education and equal opportunities and conditions of access and attendance within the education system. The network of private schools including the ones with an international profile can be consulted on the <a href="https://www.aeep.pt/associados/#/a/pesquisa/" target="_blank" rel="noopener noreferrer"><strong>AEEP platform</strong></a> (only in PT).</p>
<!-- /wp:paragraph -->
HTML,
		),
		array(
			'title' => 'Recognition of Diplomas',
			'body'  => <<<HTML
<!-- wp:paragraph -->
<p>Portuguese higher education is organized in a binary system that integrates universities and polytechnic institutes and is taught in public and private institutions. The <a href="https://www.dges.gov.pt/en" target="_blank" rel="noopener noreferrer"><strong>Directorate-General for Higher Education (DGES)</strong></a> is the public organism under administration of the Ministry of Education, Science and Innovation and coordinates all actions related to access and admission to higher education.</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p>Since 2019 the Recognition of Foreign Degrees/Diplomas in Portugal is a fully <a href="https://www.dges.gov.pt/recon/formul%C3%A1rio" target="_blank" rel="noopener noreferrer"><strong>digital process</strong></a> and is regulated by Decree-Law no. 66/2018. Additionally on the DGES webpage it is possible to consult the <strong>“<a href="https://www.dges.gov.pt/RecOn/Formulario/Files/Practical%20Guide%20to%20Support%20the%20Recognition%20Request.pdf" target="_blank" rel="noopener noreferrer">Practical Guide to Support the Recognition Request</a>”</strong> which is a manual to help understand the whole process and support filling out the Form step by step.</p>
<!-- /wp:paragraph -->
HTML,
		),
	);

	$accordions_html = '';
	foreach ($accordion_items as $item) {
		$accordions_html .= <<<HTML
<!-- wp:accordion-item -->
<div class="wp-block-accordion-item"><!-- wp:accordion-heading -->
<h3 class="wp-block-accordion-heading"><button type="button" class="wp-block-accordion-heading__toggle"><span class="wp-block-accordion-heading__toggle-title">{$item['title']}</span><span class="wp-block-accordion-heading__toggle-icon" aria-hidden="true">+</span></button></h3>
<!-- /wp:accordion-heading -->

<!-- wp:accordion-panel -->
<div role="region" class="wp-block-accordion-panel">{$item['body']}</div>
<!-- /wp:accordion-panel --></div>
<!-- /wp:accordion-item -->
HTML;
	}

	return <<<HTML
<!-- wp:group {"style":{"spacing":{"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70","left":"var:preset|spacing|30","right":"var:preset|spacing|30"},"blockGap":"var:preset|spacing|60"}},"layout":{"type":"constrained","contentSize":"1320px","wideSize":"1320px"}} -->
<div class="wp-block-group" style="padding-top:var(--wp--preset--spacing--70);padding-right:var(--wp--preset--spacing--30);padding-bottom:var(--wp--preset--spacing--70);padding-left:var(--wp--preset--spacing--30)"><!-- wp:group {"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:paragraph -->
<p><strong>NOVA University Lisbon (NOVA)</strong> is a public higher education institution. Its mission is to serve society at local, regional and global level, by advancing and disseminating knowledge, and by fostering the understanding among cultures, societies and people.</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p>Located in Lisbon, NOVA is a young, comprehensive, and European university. It develops activities across a broad range of areas from engineering and technology to humanities, from medicine, health and life sciences to economics and management, and from social sciences and law to information and data science.</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p>NOVA is a global and civic University. <strong>Global</strong> since its teaching and research follow an international agenda with a quality well recognized by its partners overseas; and <strong>Civic</strong>, because it is committed to the development of society, culture and economy of the Lisbon metropolitan area, of the country, of Europe and also of the Portuguese-speaking countries, reinforcing centuries of common history.</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p>Delivering high quality training at all levels of education that ensures the preference of employers and the success of graduates in the job market is a key priority for NOVA, together with the development of top-notch research contributing to tackle major societal challenges, in line with the United Nations Sustainable Development Goals and the European Green Deal. The recognition of its quality, both in teaching and research, ensured by international accreditations and high positions in prestigious rankings in all areas of knowledge among young European Universities, guarantees the participation in important International academic networks.</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p>With 9 Schools spread across Lisbon metropolitan area, more than 25,000 students and 2,700 teaching staff and researchers, and about 5,000 international students from 110 nationalities enrolled in its programmes, NOVA stands out for its comprehensive nature, internationalization culture in teaching, research and in its commitment to the major challenges of society. After 50 years, NOVA intends to remain young and creative in the way to teach, research and create value for society, leaving an indelible mark for future generations.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:heading {"level":3,"style":{"spacing":{"margin":{"bottom":"var:preset|spacing|40"}}}} -->
<h3 class="wp-block-heading" style="margin-bottom:var(--wp--preset--spacing--40)">Live and Work in Portugal, Lisbon &amp; Oeiras</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Portugal is fast becoming a global leader in science and innovation, attracting researchers and entrepreneurs with its dynamic R&amp;D landscape. The country fosters groundbreaking work in biotechnology, renewable energy, and digital technologies, supported by a strong startup ecosystem and government initiatives. Portugal also ranks second in Europe for the percentage of women inventors, highlighting its commitment to gender diversity in science and innovation.</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p>Living and working in <strong>Lisbon</strong> offers a perfect balance of professional growth and an exceptional quality of life, particularly for scientists. As the capital of Portugal, Lisbon is home to top-tier institutions like the University of Lisbon (ULisboa) and NOVA University Lisbon, renowned for cutting-edge research in biomedicine, engineering, and computer sciences. In 2023, Lisbon was named the European Capital of Innovation, a testament to its leadership in scientific research, sustainable development, and its thriving startup ecosystem.</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p>Beyond its academic excellence, Lisbon offers rich culture, a vibrant arts scene, and stunning landscapes, all with a warm Mediterranean climate. With an affordable cost of living compared to other European capitals, the city provides an unbeatable work-life balance, making it an ideal place for young scientists seeking both personal and professional fulfillment.</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><strong>Oeiras</strong> is emerging as a leading hub for science and innovation, making it an exciting destination for young scientists. Home to renowned scientific institutions (IGC, ITQB), Oeiras fosters pioneering research in fields such as biotechnology, bioinformatics, and personalized medicine. The municipality has invested in creating a vibrant scientific ecosystem, attracting global talent and advancing cutting-edge projects.</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p>With its close proximity to Lisbon and excellent infrastructure, Oeiras provides a seamless balance between professional opportunities and a high quality of life. A focus on sustainability, education, and innovation makes it the perfect environment for scientists seeking both impact and a rewarding living experience.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"align":"full","className":"is-style-nimsb-mesh-section-blue","style":{"spacing":{"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70","left":"var:preset|spacing|30","right":"var:preset|spacing|30"},"blockGap":"var:preset|spacing|50"}},"backgroundColor":"primary","textColor":"white","layout":{"type":"constrained","contentSize":"1320px","wideSize":"1320px"}} -->
<div class="wp-block-group alignfull is-style-nimsb-mesh-section-blue has-white-color has-primary-background-color has-text-color has-background" style="padding-top:var(--wp--preset--spacing--70);padding-right:var(--wp--preset--spacing--30);padding-bottom:var(--wp--preset--spacing--70);padding-left:var(--wp--preset--spacing--30)"><!-- wp:heading {"textAlign":"center","level":3,"textColor":"white"} -->
<h3 class="wp-block-heading has-text-align-center has-white-color has-text-color">Reasons</h3>
<!-- /wp:heading -->

<!-- wp:heading {"textAlign":"center","level":2,"textColor":"accent-bright","fontSize":"x-large"} -->
<h2 class="wp-block-heading has-text-align-center has-accent-bright-color has-text-color has-x-large-font-size">to Work and Live in Lisbon &amp; Oeiras</h2>
<!-- /wp:heading -->

<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|50","margin":{"top":"var:preset|spacing|50"}}},"layout":{"type":"grid","minimumColumnWidth":"20rem"}} -->
<div class="wp-block-group" style="margin-top:var(--wp--preset--spacing--50)">{$reasons_markup}</div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"style":{"spacing":{"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|80","left":"var:preset|spacing|30","right":"var:preset|spacing|30"},"blockGap":"var:preset|spacing|60"}},"layout":{"type":"constrained","contentSize":"1320px","wideSize":"1320px"}} -->
<div class="wp-block-group" style="padding-top:var(--wp--preset--spacing--70);padding-right:var(--wp--preset--spacing--30);padding-bottom:var(--wp--preset--spacing--80);padding-left:var(--wp--preset--spacing--30)"><!-- wp:embed {"url":"https://www.youtube.com/watch?v=_sZXARwrP6I","type":"video","providerNameSlug":"youtube","responsive":true,"className":"wp-embed-aspect-16-9 wp-has-aspect-ratio"} -->
<figure class="wp-block-embed is-type-video is-provider-youtube wp-block-embed-youtube wp-embed-aspect-16-9 wp-has-aspect-ratio"><div class="wp-block-embed__wrapper">
https://www.youtube.com/watch?v=_sZXARwrP6I
</div></figure>
<!-- /wp:embed -->

<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|40"}},"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|40"}},"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between","verticalAlignment":"center"}} -->
<div class="wp-block-group"><!-- wp:heading {"level":3,"style":{"spacing":{"margin":{"top":"0","bottom":"0"}}}} -->
<h3 class="wp-block-heading" style="margin-top:0;margin-bottom:0">Practical Information</h3>
<!-- /wp:heading -->

<!-- wp:nimsb/accordion-controls /--></div>
<!-- /wp:group -->

<!-- wp:accordion -->
<div role="group" class="wp-block-accordion">{$accordions_html}</div>
<!-- /wp:accordion --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
HTML;
}

/**
 * Builds the Oeiras Life Science Campus page pattern using core blocks, Cards, Bordered Box, and core/embed.
 */
function nimsb_oeiras_life_science_campus_pattern_content(): string
{
	$critical_mass = array(
		array('icon' => 'https://nimsb.unl.pt/wp-content/uploads/2025/03/oeiras_1.png', 'value' => '+ 2000', 'label' => 'Researchers'),
		array('icon' => 'https://nimsb.unl.pt/wp-content/uploads/2025/03/oeiras_2.png', 'value' => '+ 500', 'label' => 'MSc/PhD Students'),
		array('icon' => 'https://nimsb.unl.pt/wp-content/uploads/2025/03/oeiras_3.png', 'value' => '+ 60', 'label' => 'R&amp;D Projects awarded'),
		array('icon' => 'https://nimsb.unl.pt/wp-content/uploads/2025/03/oeiras_4.png', 'value' => '+ 1400', 'label' => 'Publications (WoS)'),
		array('icon' => 'https://nimsb.unl.pt/wp-content/uploads/2025/03/oeiras_5.png', 'value' => '+ 100 M€', 'label' => 'Research Funding'),
	);

	$critical_mass_markup = '';
	foreach ($critical_mass as $row) {
		$icon_url = esc_url($row['icon']);
		$critical_mass_markup .= <<<HTML
<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|40"}},"layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"center"}} -->
<div class="wp-block-group"><!-- wp:image {"width":"48px","sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full is-resized"><img src="{$icon_url}" alt="" style="width:48px"/></figure>
<!-- /wp:image -->

<!-- wp:paragraph {"style":{"spacing":{"margin":{"top":"0","bottom":"0"}}}} -->
<p style="margin-top:0;margin-bottom:0"><strong>{$row['value']}</strong> {$row['label']}</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
HTML;
	}

	$appeal_stats = array(
		array('value' => '+ 1000', 'label' => 'Students in (bio) entrepreneurship activities'),
		array('value' => '+ 10', 'label' => 'University Spin-offs'),
		array('value' => '+ 600', 'label' => 'Jobs in Biotech'),
		array('value' => '100', 'label' => 'Biotech companies'),
		array('value' => '31', 'label' => 'Products in development phase'),
		array('value' => '14', 'label' => 'Products being tested'),
		array('value' => '8 M€', 'label' => 'Research collaboration with industry'),
	);

	$appeal_markup = '';
	foreach ($appeal_stats as $stat) {
		$appeal_markup .= <<<HTML
<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|20"}},"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"align":"center","style":{"typography":{"fontWeight":"700"},"spacing":{"margin":{"top":"0","bottom":"0"}}},"textColor":"accent-bright","fontFamily":"display","fontSize":"x-large"} -->
<p class="has-text-align-center has-accent-bright-color has-text-color has-display-font-family has-x-large-font-size" style="margin-top:0;margin-bottom:0;font-weight:700">{$stat['value']}</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"align":"center","style":{"spacing":{"margin":{"top":"0","bottom":"0"}}},"fontSize":"small"} -->
<p class="has-text-align-center has-small-font-size" style="margin-top:0;margin-bottom:0">{$stat['label']}</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
HTML;
	}

	return <<<HTML
<!-- wp:group {"style":{"spacing":{"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70","left":"var:preset|spacing|30","right":"var:preset|spacing|30"},"blockGap":"var:preset|spacing|60"}},"layout":{"type":"constrained","contentSize":"1320px","wideSize":"1320px"}} -->
<div class="wp-block-group" style="padding-top:var(--wp--preset--spacing--70);padding-right:var(--wp--preset--spacing--30);padding-bottom:var(--wp--preset--spacing--70);padding-left:var(--wp--preset--spacing--30)"><!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|40"}},"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|40"}},"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between","verticalAlignment":"center"}} -->
<div class="wp-block-group"><!-- wp:heading {"level":3,"style":{"spacing":{"margin":{"top":"0","bottom":"0"}}}} -->
<h3 class="wp-block-heading" style="margin-top:0;margin-bottom:0">A look into the NEAR future</h3>
<!-- /wp:heading -->

<!-- wp:image {"width":"240px","sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full is-resized"><img src="https://nimsb.unl.pt/wp-content/uploads/2026/06/nimsb_oeiraslifeciencecampus.png" alt="Oeiras Life Science Campus" style="width:240px"/></figure>
<!-- /wp:image --></div>
<!-- /wp:group -->

<!-- wp:paragraph -->
<p>Over the next four years, the <strong>Oeiras Life Science Campus</strong> will emerge at Quinta do Marquês, Oeiras, aiming to advance Science and Innovation in a <strong>One-Health Perspective</strong>.</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p>This venture will involve the construction of 30,000 square meters of new laboratories, located in new research centers and start-up incubator/s to bring together more than 2,000 Researchers and (Bio)entrepreneurs in one place. Besides, the Campus will harbor cutting-edge technology and facilities, allowing for disruptive, interdisciplinary, and sustainable approaches to research and innovation, whereby effective solutions to complex health challenges shall be nourished.</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p>The National Institute of Agriculture and Veterinary (INIAV), the Institute of Chemical and Biological Technology António Xavier (ITQB NOVA), and the Institute of Experimental and Technological Biology (iBET) are already settled on the future Campus site. NOVA University Lisbon will double its presence through the implementation of NIMSB, followed by the Centre for Biomedical Research (CBR), which belongs to the Medical School of the Lisbon Catholic University.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"is-style-nimsb-card","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60","left":"var:preset|spacing|60","right":"var:preset|spacing|60"}}},"backgroundColor":"secondary","textColor":"white","layout":{"type":"default"}} -->
<div class="wp-block-group is-style-nimsb-card has-white-color has-secondary-background-color has-text-color has-background" style="padding-top:var(--wp--preset--spacing--60);padding-right:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60);padding-left:var(--wp--preset--spacing--60)"><!-- wp:paragraph -->
<p>To create the necessary conditions for living on Campus, several supporting infrastructures will also be created, taking advantage of the historical sites, countryside setting, and nearby beaches of Oeiras and Carcavelos:</p>
<!-- /wp:paragraph -->

<!-- wp:list -->
<ul class="wp-block-list"><!-- wp:list-item -->
<li>Student and Researcher residences and lodging;</li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li>Outdoor leisure and sports activities like cycling, jogging, and horse riding;</li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li>Indoor fitness center: gym and pool;</li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li>Conferences center;</li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li>Food and social courts;</li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li>Security, parking, and outdoor networking corners.</li>
<!-- /wp:list-item --></ul>
<!-- /wp:list --></div>
<!-- /wp:group -->

<!-- wp:columns {"verticalAlignment":"center","style":{"spacing":{"blockGap":{"top":"var:preset|spacing|60","left":"var:preset|spacing|60"}}}} -->
<div class="wp-block-columns are-vertically-aligned-center"><!-- wp:column {"verticalAlignment":"center"} -->
<div class="wp-block-column is-vertically-aligned-center"><!-- wp:embed {"url":"https://www.youtube.com/watch?v=CTwnRZz3yRY","type":"video","providerNameSlug":"youtube","responsive":true,"className":"wp-embed-aspect-16-9 wp-has-aspect-ratio"} -->
<figure class="wp-block-embed is-type-video is-provider-youtube wp-block-embed-youtube wp-embed-aspect-16-9 wp-has-aspect-ratio"><div class="wp-block-embed__wrapper">
https://www.youtube.com/watch?v=CTwnRZz3yRY
</div></figure>
<!-- /wp:embed --></div>
<!-- /wp:column -->

<!-- wp:column {"verticalAlignment":"center"} -->
<div class="wp-block-column is-vertically-aligned-center"><!-- wp:group {"className":"is-style-nimsb-bordered-box","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60","left":"var:preset|spacing|60","right":"var:preset|spacing|60"}}},"layout":{"type":"default"}} -->
<div class="wp-block-group is-style-nimsb-bordered-box" style="padding-top:var(--wp--preset--spacing--60);padding-right:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60);padding-left:var(--wp--preset--spacing--60)"><!-- wp:heading {"level":4} -->
<h4 class="wp-block-heading">A look into the NEAR future</h4>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>The future NOVA IMSB headquarters will be designed to host front-end research and be open to the community. The NOVA IMSB building will play both a leading role as a platform integrating research endeavors from various R&amp;D units within and outside the Campus, while also fostering Innovation through the establishment of the Venture A5 concept with the other entities embedded in the Oeiras Life Science Campus.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->

<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|80","left":"var:preset|spacing|30","right":"var:preset|spacing|30"},"blockGap":"var:preset|spacing|50"}},"backgroundColor":"surface","layout":{"type":"constrained","contentSize":"1320px","wideSize":"1320px"}} -->
<div class="wp-block-group alignfull has-surface-background-color has-background" style="padding-top:var(--wp--preset--spacing--70);padding-right:var(--wp--preset--spacing--30);padding-bottom:var(--wp--preset--spacing--80);padding-left:var(--wp--preset--spacing--30)"><!-- wp:group {"className":"is-style-nimsb-card","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60","left":"var:preset|spacing|50","right":"var:preset|spacing|50"},"blockGap":"var:preset|spacing|30"}},"backgroundColor":"secondary","textColor":"white","layout":{"type":"default"}} -->
<div class="wp-block-group is-style-nimsb-card has-white-color has-secondary-background-color has-text-color has-background" style="padding-top:var(--wp--preset--spacing--60);padding-right:var(--wp--preset--spacing--50);padding-bottom:var(--wp--preset--spacing--60);padding-left:var(--wp--preset--spacing--50)"><!-- wp:heading {"textAlign":"center","level":2,"textColor":"white","fontSize":"x-large"} -->
<h2 class="wp-block-heading has-text-align-center has-white-color has-text-color has-x-large-font-size">Life Sciences Campus IMPACT</h2>
<!-- /wp:heading -->

<!-- wp:heading {"textAlign":"center","level":3,"textColor":"lilac"} -->
<h3 class="wp-block-heading has-text-align-center has-lilac-color has-text-color">2030 Forecast in Numbers</h3>
<!-- /wp:heading --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"is-style-nimsb-card","style":{"spacing":{"padding":{"top":"var:preset|spacing|50","bottom":"var:preset|spacing|50","left":"var:preset|spacing|50","right":"var:preset|spacing|50"}}},"backgroundColor":"lilac","textColor":"primary","layout":{"type":"default"}} -->
<div class="wp-block-group is-style-nimsb-card has-primary-color has-lilac-background-color has-text-color has-background" style="padding-top:var(--wp--preset--spacing--50);padding-right:var(--wp--preset--spacing--50);padding-bottom:var(--wp--preset--spacing--50);padding-left:var(--wp--preset--spacing--50)"><!-- wp:heading {"textAlign":"center","level":3,"textColor":"primary"} -->
<h3 class="wp-block-heading has-text-align-center has-primary-color has-text-color">A 100M€ investment to build and requalify 30 000m²<br>Healthy Lifestyle &amp; Sustainable Campus</h3>
<!-- /wp:heading --></div>
<!-- /wp:group -->

<!-- wp:columns {"style":{"spacing":{"blockGap":{"top":"var:preset|spacing|50","left":"var:preset|spacing|50"}}}} -->
<div class="wp-block-columns"><!-- wp:column {"width":"25%"} -->
<div class="wp-block-column" style="flex-basis:25%"><!-- wp:group {"className":"is-style-nimsb-card","style":{"spacing":{"padding":{"top":"var:preset|spacing|50","bottom":"var:preset|spacing|50","left":"var:preset|spacing|50","right":"var:preset|spacing|50"},"blockGap":"var:preset|spacing|40"}},"backgroundColor":"secondary","textColor":"white","layout":{"type":"default"}} -->
<div class="wp-block-group is-style-nimsb-card has-white-color has-secondary-background-color has-text-color has-background" style="padding-top:var(--wp--preset--spacing--50);padding-right:var(--wp--preset--spacing--50);padding-bottom:var(--wp--preset--spacing--50);padding-left:var(--wp--preset--spacing--50)"><!-- wp:heading {"level":4,"textColor":"lilac"} -->
<h4 class="wp-block-heading has-lilac-color has-text-color">Infrastructures</h4>
<!-- /wp:heading -->

<!-- wp:list -->
<ul class="wp-block-list"><!-- wp:list-item -->
<li>Research Centers</li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li>Laboratories</li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li>Green Houses</li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li>Start-up Incubator</li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li>Innovation hub</li>
<!-- /wp:list-item --></ul>
<!-- /wp:list --></div>
<!-- /wp:group --></div>
<!-- /wp:column -->

<!-- wp:column {"width":"42%"} -->
<div class="wp-block-column" style="flex-basis:42%"><!-- wp:group {"className":"is-style-nimsb-card","style":{"spacing":{"padding":{"top":"var:preset|spacing|50","bottom":"var:preset|spacing|50","left":"var:preset|spacing|50","right":"var:preset|spacing|50"},"blockGap":"var:preset|spacing|40"}},"backgroundColor":"secondary","textColor":"white","layout":{"type":"default"}} -->
<div class="wp-block-group is-style-nimsb-card has-white-color has-secondary-background-color has-text-color has-background" style="padding-top:var(--wp--preset--spacing--50);padding-right:var(--wp--preset--spacing--50);padding-bottom:var(--wp--preset--spacing--50);padding-left:var(--wp--preset--spacing--50)"><!-- wp:heading {"level":4,"textColor":"lilac"} -->
<h4 class="wp-block-heading has-lilac-color has-text-color">Expand Critical Mass</h4>
<!-- /wp:heading -->

{$critical_mass_markup}</div>
<!-- /wp:group --></div>
<!-- /wp:column -->

<!-- wp:column {"width":"33%"} -->
<div class="wp-block-column" style="flex-basis:33%"><!-- wp:group {"className":"is-style-nimsb-card","style":{"spacing":{"padding":{"top":"var:preset|spacing|50","bottom":"var:preset|spacing|50","left":"var:preset|spacing|50","right":"var:preset|spacing|50"},"blockGap":"var:preset|spacing|40"}},"backgroundColor":"secondary","textColor":"white","layout":{"type":"default"}} -->
<div class="wp-block-group is-style-nimsb-card has-white-color has-secondary-background-color has-text-color has-background" style="padding-top:var(--wp--preset--spacing--50);padding-right:var(--wp--preset--spacing--50);padding-bottom:var(--wp--preset--spacing--50);padding-left:var(--wp--preset--spacing--50)"><!-- wp:heading {"level":4,"textColor":"lilac"} -->
<h4 class="wp-block-heading has-lilac-color has-text-color">Main Areas of Interest</h4>
<!-- /wp:heading -->

<!-- wp:list -->
<ul class="wp-block-list"><!-- wp:list-item -->
<li>Biomolecular Medicine (including veterinary)</li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li>Systems Biology &amp; Precision Medicine</li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li>Advanced Therapeutics</li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li>Biotechnology for Sustainability</li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li>Plant Sciences</li>
<!-- /wp:list-item --></ul>
<!-- /wp:list --></div>
<!-- /wp:group --></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->

<!-- wp:group {"className":"is-style-nimsb-card","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60","left":"var:preset|spacing|50","right":"var:preset|spacing|50"},"blockGap":"var:preset|spacing|50"}},"backgroundColor":"secondary","textColor":"white","layout":{"type":"default"}} -->
<div class="wp-block-group is-style-nimsb-card has-white-color has-secondary-background-color has-text-color has-background" style="padding-top:var(--wp--preset--spacing--60);padding-right:var(--wp--preset--spacing--50);padding-bottom:var(--wp--preset--spacing--60);padding-left:var(--wp--preset--spacing--50)"><!-- wp:heading {"textAlign":"center","level":4,"textColor":"lilac"} -->
<h4 class="wp-block-heading has-text-align-center has-lilac-color has-text-color">Larger Appeal to Innovators &amp; Companies</h4>
<!-- /wp:heading -->

<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|50"}},"layout":{"type":"grid","minimumColumnWidth":"9.5rem"}} -->
<div class="wp-block-group">{$appeal_markup}</div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
HTML;
}

/**
 * Resolves a WordPress category term ID by candidate slugs or names.
 *
 * @param array<int, string> $candidates
 */
function nimsb_find_category_id_by_candidates(array $candidates): int
{
	foreach ($candidates as $candidate) {
		$by_slug = get_term_by('slug', $candidate, 'category');
		if ($by_slug instanceof WP_Term) {
			return (int) $by_slug->term_id;
		}
		$by_name = get_term_by('name', $candidate, 'category');
		if ($by_name instanceof WP_Term) {
			return (int) $by_name->term_id;
		}
	}

	return 0;
}

/**
 * Builds the NIMSBinars page pattern using core blocks, Mesh Box (Light), core/accordion, and core/query.
 */
function nimsb_nimsbinars_pattern_content(): string
{
	$seasons = array(
		array(
			'title'      => 'Past Seminars — NIMSBinars 4.0',
			'candidates' => array('nimsbinars-4-0', 'nimsbinars-4', 'NIMSBinars 4.0'),
		),
		array(
			'title'      => 'Past Seminars — NIMSBinars 2.0',
			'candidates' => array('nimsbinars-2-0', 'nimsbinars-2', 'NIMSBinars 2.0'),
		),
		array(
			'title'      => 'Past Seminars — NIMSBinars 1.0',
			'candidates' => array('nimsbinars-1-0', 'nimsbinars-1', 'NIMSBinars 1.0'),
		),
	);

	$accordions_html = '';
	foreach ($seasons as $season) {
		$cat_id = nimsb_find_category_id_by_candidates($season['candidates']);
		$query_args = array(
			'perPage'  => 12,
			'pages'    => 0,
			'offset'   => 0,
			'postType' => 'post',
			'order'    => 'desc',
			'orderBy'  => 'date',
			'inherit'  => false,
		);
		if ($cat_id > 0) {
			$query_args['taxQuery'] = array('category' => array($cat_id));
		}
		$query_json = wp_json_encode(array('query' => $query_args));

		$accordions_html .= <<<HTML
<!-- wp:accordion-item -->
<div class="wp-block-accordion-item"><!-- wp:accordion-heading -->
<h3 class="wp-block-accordion-heading"><button type="button" class="wp-block-accordion-heading__toggle"><span class="wp-block-accordion-heading__toggle-title">{$season['title']}</span><span class="wp-block-accordion-heading__toggle-icon" aria-hidden="true">+</span></button></h3>
<!-- /wp:accordion-heading -->

<!-- wp:accordion-panel -->
<div role="region" class="wp-block-accordion-panel"><!-- wp:query {$query_json} -->
<div class="wp-block-query"><!-- wp:post-template {"style":{"spacing":{"blockGap":"var:preset|spacing|50"}},"layout":{"type":"grid","columnCount":3}} -->
<!-- wp:group {"className":"is-style-nimsb-card","style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"backgroundColor":"primary","textColor":"white","layout":{"type":"default"}} -->
<div class="wp-block-group is-style-nimsb-card has-white-color has-primary-background-color has-text-color has-background"><!-- wp:post-featured-image {"isLink":true,"aspectRatio":"16/9","style":{"border":{"radius":"1rem"}}} /-->

<!-- wp:post-date {"textColor":"lilac","fontSize":"small"} /-->

<!-- wp:post-title {"level":4,"isLink":true,"textColor":"white"} /-->

<!-- wp:post-excerpt {"excerptLength":28,"fontSize":"small"} /--></div>
<!-- /wp:group -->
<!-- /wp:post-template -->

<!-- wp:query-pagination {"layout":{"type":"flex","justifyContent":"center"}} -->
<!-- wp:query-pagination-previous /-->
<!-- wp:query-pagination-numbers /-->
<!-- wp:query-pagination-next /-->
<!-- /wp:query-pagination -->

<!-- wp:query-no-results -->
<!-- wp:paragraph -->
<p>Select the corresponding NIMSBinars category in the Query Loop block filters to display past seminars.</p>
<!-- /wp:paragraph -->
<!-- /wp:query-no-results --></div>
<!-- /wp:query --></div>
<!-- /wp:accordion-panel --></div>
<!-- /wp:accordion-item -->
HTML;
	}

	return <<<HTML
<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70","left":"var:preset|spacing|30","right":"var:preset|spacing|30"},"blockGap":"var:preset|spacing|60"}},"backgroundColor":"primary","textColor":"white","layout":{"type":"constrained","contentSize":"1320px","wideSize":"1320px"}} -->
<div class="wp-block-group alignfull has-white-color has-primary-background-color has-text-color has-background" style="padding-top:var(--wp--preset--spacing--70);padding-right:var(--wp--preset--spacing--30);padding-bottom:var(--wp--preset--spacing--70);padding-left:var(--wp--preset--spacing--30)"><!-- wp:group {"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:heading {"level":2,"style":{"spacing":{"margin":{"bottom":"var:preset|spacing|30"}}},"textColor":"accent-bright"} -->
<h2 class="wp-block-heading has-accent-bright-color has-text-color" style="margin-bottom:var(--wp--preset--spacing--30)">NIMSBinars</h2>
<!-- /wp:heading -->

<!-- wp:heading {"level":3,"style":{"spacing":{"margin":{"top":"0","bottom":"var:preset|spacing|40"}}},"textColor":"white"} -->
<h3 class="wp-block-heading has-white-color has-text-color" style="margin-top:0;margin-bottom:var(--wp--preset--spacing--40)">Webinar series about latest advances in the field of Precision Medicine</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>NIMSBinars are a virtual series of seminars hosted by <mark style="background-color:rgba(0, 0, 0, 0)" class="has-inline-color has-accent-bright-color"><strong>NOVA Institute for Medical Systems Biology</strong></mark> and the <mark style="background-color:rgba(0, 0, 0, 0)" class="has-inline-color has-accent-bright-color"><strong>Max Delbrück Center for Molecular Medicine – Berlin</strong></mark>.</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p>These seminars represent an enlightening exploration into cutting-edge research and advancements in the field of medical systems biology. In this initiative, we have curated a line-up of distinguished speakers from the Lisbon area, who will delve into various aspects of biomedical research, covering topics such as new breakthrough technologies, including single-cell and spatial multi-omics, artificial intelligence, and patient-derived disease models (organoids and organ-on-a-chip).</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p>NIMSBinars were launched on October 1st, 2024.</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"textColor":"accent-bright"} -->
<p class="has-accent-bright-color has-text-color">Join us through the series of talks that will showcase cutting-edge science in the field of Medical Systems Biology!</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"is-style-nimsb-mesh-light","layout":{"type":"default"}} -->
<div class="wp-block-group is-style-nimsb-mesh-light"><!-- wp:columns {"verticalAlignment":"center","style":{"spacing":{"blockGap":{"top":"var:preset|spacing|50","left":"var:preset|spacing|60"}}}} -->
<div class="wp-block-columns are-vertically-aligned-center"><!-- wp:column {"verticalAlignment":"center","width":"60%"} -->
<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:60%"><!-- wp:heading {"level":2,"style":{"spacing":{"margin":{"bottom":"var:preset|spacing|30"}}},"textColor":"primary"} -->
<h2 class="wp-block-heading has-primary-color has-text-color" style="margin-bottom:var(--wp--preset--spacing--30)">Upcoming NIMSBinar</h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"style":{"spacing":{"margin":{"bottom":"var:preset|spacing|20"}}},"textColor":"primary"} -->
<p class="has-primary-color has-text-color" style="margin-bottom:var(--wp--preset--spacing--20)">Join us on</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3,"style":{"spacing":{"margin":{"top":"0","bottom":"var:preset|spacing|20"}}},"textColor":"secondary"} -->
<h3 class="wp-block-heading has-secondary-color has-text-color" style="margin-top:0;margin-bottom:var(--wp--preset--spacing--20)">12 January</h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"style":{"typography":{"fontWeight":"700"},"spacing":{"margin":{"top":"0","bottom":"var:preset|spacing|20"}}},"textColor":"secondary"} -->
<p class="has-secondary-color has-text-color" style="margin-top:0;margin-bottom:var(--wp--preset--spacing--20);font-weight:700">12h Lisbon time | 13h CET</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"textColor":"primary"} -->
<p class="has-primary-color has-text-color">to hear new, exciting talks.</p>
<!-- /wp:paragraph -->

<!-- wp:buttons {"style":{"spacing":{"margin":{"top":"var:preset|spacing|50"}}}} -->
<div class="wp-block-buttons" style="margin-top:var(--wp--preset--spacing--50)"><!-- wp:button {"backgroundColor":"secondary","textColor":"white","className":"has-chevron-right"} -->
<div class="wp-block-button has-chevron-right"><a class="wp-block-button__link has-white-color has-secondary-background-color has-text-color has-background wp-element-button" href="https://mdc-berlin.zoom-x.de/j/64699609492" target="_blank" rel="noopener noreferrer">Click to join NIMSBinar</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:column -->

<!-- wp:column {"verticalAlignment":"center","width":"40%"} -->
<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:40%"></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"style":{"spacing":{"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|80","left":"var:preset|spacing|30","right":"var:preset|spacing|30"},"blockGap":"var:preset|spacing|50"}},"layout":{"type":"constrained","contentSize":"1320px","wideSize":"1320px"}} -->
<div class="wp-block-group" style="padding-top:var(--wp--preset--spacing--70);padding-right:var(--wp--preset--spacing--30);padding-bottom:var(--wp--preset--spacing--80);padding-left:var(--wp--preset--spacing--30)"><!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|40"}},"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between","verticalAlignment":"center"}} -->
<div class="wp-block-group"><!-- wp:heading {"level":2,"style":{"spacing":{"margin":{"top":"0","bottom":"0"}}}} -->
<h2 class="wp-block-heading" style="margin-top:0;margin-bottom:0">Past Seminars</h2>
<!-- /wp:heading -->

<!-- wp:nimsb/accordion-controls /--></div>
<!-- /wp:group -->

<!-- wp:accordion -->
<div role="group" class="wp-block-accordion">{$accordions_html}</div>
<!-- /wp:accordion --></div>
<!-- /wp:group -->
HTML;
}
