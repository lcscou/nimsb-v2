<?php

/**
 * Single Research Group — "Know Better Our Research" sub-route and dynamic blocks:
 * - Rewrite rule: `/research-groups/{slug}/know-better-our-research/`
 * - FSE template routing via `single_template_hierarchy` -> `templates/single-research-groups-know-better.html`
 * - Blocks (`nimsb-layout`):
 *   - `nimsb/research-group-know-better-header`
 *   - `nimsb/research-group-know-better-details`
 *   - `nimsb/research-group-know-better-projects`
 *
 * @package NIMSB
 */

if (!defined('ABSPATH')) {
	exit;
}

const NIMSB_RG_KNOW_BETTER_REWRITE_VERSION = '1';

/**
 * Registers the `/research-groups/{slug}/know-better-our-research/` rewrite rule.
 */
function nimsb_rg_know_better_add_rewrite_rule(): void
{
	add_rewrite_rule(
		'^research-groups/([^/]+)/know-better-our-research/?$',
		'index.php?post_type=research-groups&name=$matches[1]&rg_know_better_our_research=1',
		'top'
	);
}
add_action('init', 'nimsb_rg_know_better_add_rewrite_rule');

/**
 * Registers the `rg_know_better_our_research` query variable.
 *
 * @param string[] $vars
 * @return string[]
 */
function nimsb_rg_know_better_query_vars(array $vars): array
{
	$vars[] = 'rg_know_better_our_research';
	return $vars;
}
add_filter('query_vars', 'nimsb_rg_know_better_query_vars');

/**
 * Returns whether the current request is the Know Better Our Research sub-route.
 */
function nimsb_is_rg_know_better_route(): bool
{
	return (bool) get_query_var('rg_know_better_our_research') && is_singular('research-groups');
}

/**
 * Routes `/research-groups/{slug}/know-better-our-research/` to the FSE block template
 * `templates/single-research-groups-know-better.html` (including Site Editor DB overrides).
 *
 * @param string[] $templates
 * @return string[]
 */
function nimsb_rg_know_better_template_hierarchy(array $templates): array
{
	if (nimsb_is_rg_know_better_route()) {
		array_unshift($templates, 'single-research-groups-know-better.php');
	}
	return $templates;
}
add_filter('single_template_hierarchy', 'nimsb_rg_know_better_template_hierarchy');

/**
 * Sets a descriptive `<title>` on the Know Better Our Research sub-route.
 *
 * @param array<string, string> $title_parts
 * @return array<string, string>
 */
function nimsb_rg_know_better_document_title(array $title_parts): array
{
	if (nimsb_is_rg_know_better_route()) {
		$lab_title = trim((string) ($title_parts['title'] ?? get_the_title()));
		$title_parts['title'] = $lab_title !== ''
			? sprintf(
				/* translators: %s: Research Group title. */
				__('Know Better Our Research — %s', 'nimsb'),
				$lab_title
			)
			: __('Know Better Our Research', 'nimsb');
	}
	return $title_parts;
}
add_filter('document_title_parts', 'nimsb_rg_know_better_document_title');

/**
 * Flushes rewrite rules once when the route is added or the theme is activated.
 */
function nimsb_rg_know_better_maybe_flush_rewrites(): void
{
	if (get_option('nimsb_rg_know_better_rewrite_version') !== NIMSB_RG_KNOW_BETTER_REWRITE_VERSION) {
		flush_rewrite_rules(false);
		update_option('nimsb_rg_know_better_rewrite_version', NIMSB_RG_KNOW_BETTER_REWRITE_VERSION, true);
	}
}
add_action('init', 'nimsb_rg_know_better_maybe_flush_rewrites', 99);

function nimsb_rg_know_better_flush_on_switch(): void
{
	nimsb_rg_know_better_add_rewrite_rule();
	flush_rewrite_rules(false);
	update_option('nimsb_rg_know_better_rewrite_version', NIMSB_RG_KNOW_BETTER_REWRITE_VERSION, true);
}
add_action('after_switch_theme', 'nimsb_rg_know_better_flush_on_switch');

/**
 * Formats an SCF WYSIWYG or textarea value safely with paragraph preservation.
 */
function nimsb_rg_know_better_format_rich_text(string $raw): string
{
	$trimmed = trim($raw);
	if ($trimmed === '') {
		return '';
	}
	if (stripos($trimmed, '<p') === false && stripos($trimmed, '<ul') === false && stripos($trimmed, '<ol') === false) {
		$trimmed = wpautop($trimmed);
	}
	return wp_kses_post($trimmed);
}

/**
 * Render callback for `nimsb/research-group-know-better-header`.
 *
 * @param array<string, mixed> $attributes
 */
function nimsb_render_rg_kb_header_block(array $attributes, string $content = '', ?WP_Block $block = null): string
{
	$is_editor_preview = defined('REST_REQUEST') && REST_REQUEST;
	$post_id           = nimsb_rg_single_resolve_post_id($block, $is_editor_preview);

	$page_heading   = trim((string) ($attributes['pageTitle'] ?? __('Know Better Our Research', 'nimsb')));
	$back_template  = trim((string) ($attributes['backLabelTemplate'] ?? __('Back to %s', 'nimsb')));
	$show_back      = array_key_exists('showBackButton', $attributes) ? (bool) $attributes['showBackButton'] : true;
	$show_graphic   = array_key_exists('showGraphic', $attributes) ? (bool) $attributes['showGraphic'] : true;

	if ($page_heading === '') {
		$page_heading = __('Know Better Our Research', 'nimsb');
	}
	if ($back_template === '') {
		$back_template = __('Back to %s', 'nimsb');
	}

	$lab_title = $post_id > 0 ? get_the_title($post_id) : __('Research Group Name', 'nimsb');
	$back_url  = $post_id > 0 ? (string) get_permalink($post_id) : home_url('/research-groups/');

	if (strpos($back_template, '%s') !== false) {
		$back_label = str_replace('%s', $lab_title, $back_template);
	} else {
		$back_label = $back_template;
	}

	$back_html = '';
	if ($show_back) {
		$tag  = $is_editor_preview ? 'span' : 'a';
		$href = $is_editor_preview ? '' : sprintf(' href="%s"', esc_url($back_url));
		$back_html = sprintf(
			'<div class="nimsb-rg-kb-header__back-wrap"><%1$s class="nimsb-rg-single-banner__back nimsb-rg-kb-header__back"%2$s>%3$s<span>%4$s</span></%1$s></div>',
			$tag,
			$href,
			nimsb_rg_single_chevron_left_svg(),
			esc_html($back_label)
		);
	}

	$graphic_html = '';
	if ($show_graphic) {
		$graphic_url  = get_theme_file_uri('assets/images/research/element.svg');
		$graphic_html = sprintf(
			'<div class="nimsb-rg-kb-header__graphic"><img src="%s" alt="" aria-hidden="true" loading="eager" decoding="async" /></div>',
			esc_url($graphic_url)
		);
	}

	$wrapper_attributes = get_block_wrapper_attributes(array(
		'class' => 'nimsb-rg-kb-header',
	));

	return sprintf(
		'<header %1$s>'
		. '<div class="container">'
		. '<div class="nimsb-rg-kb-header__content">'
		. '<div class="nimsb-rg-kb-header__title-wrap">'
		. '%2$s'
		. '<h1 class="nimsb-rg-kb-header__heading">%3$s</h1>'
		. '<h2 class="nimsb-rg-kb-header__lab">%4$s</h2>'
		. '</div>'
		. '%5$s'
		. '</div>'
		. '</div>'
		. '</header>',
		$wrapper_attributes,
		$back_html,
		esc_html($page_heading),
		esc_html($lab_title),
		$graphic_html
	);
}

/**
 * Render callback for `nimsb/research-group-know-better-details`.
 * Renders Overview & Strategy cards alongside Main Interest, Methods & Animal Models features.
 *
 * @param array<string, mixed> $attributes
 */
function nimsb_render_rg_kb_details_block(array $attributes, string $content = '', ?WP_Block $block = null): string
{
	$is_editor_preview = defined('REST_REQUEST') && REST_REQUEST;
	$post_id           = nimsb_rg_single_resolve_post_id($block, $is_editor_preview);

	$overview_title      = trim((string) ($attributes['overviewTitle'] ?? __('Overview', 'nimsb')));
	$strategy_title      = trim((string) ($attributes['strategyTitle'] ?? __('Strategy', 'nimsb')));
	$main_interest_title = trim((string) ($attributes['mainInterestTitle'] ?? __('Main Interest', 'nimsb')));
	$methods_title       = trim((string) ($attributes['methodsTitle'] ?? __('Methods', 'nimsb')));
	$animal_models_title = trim((string) ($attributes['animalModelsTitle'] ?? __('Animal Models', 'nimsb')));
	$hide_empty_cards    = array_key_exists('hideEmptyCards', $attributes) ? (bool) $attributes['hideEmptyCards'] : true;

	$overview       = $post_id > 0 ? nimsb_rg_know_better_format_rich_text((string) nimsb_research_groups_get_field('overview', $post_id)) : '';
	$strategy       = $post_id > 0 ? nimsb_rg_know_better_format_rich_text((string) nimsb_research_groups_get_field('strategy', $post_id)) : '';
	$main_interests = $post_id > 0 ? nimsb_rg_know_better_format_rich_text((string) nimsb_research_groups_get_field('main_interests', $post_id)) : '';
	$method         = $post_id > 0 ? nimsb_rg_know_better_format_rich_text((string) nimsb_research_groups_get_field('method', $post_id)) : '';
	$animal_model   = $post_id > 0 ? nimsb_rg_know_better_format_rich_text((string) nimsb_research_groups_get_field('animal_model', $post_id)) : '';

	$left_cards_html = '';
	if ($overview !== '' || !$hide_empty_cards || $is_editor_preview) {
		$body = $overview !== ''
			? $overview
			: '<p class="nimsb-rg-kb-placeholder">' . esc_html__('Overview content will appear here from the SCF "Overview" field.', 'nimsb') . '</p>';
		$left_cards_html .= '<article class="nimsb-rg-kb-card">'
			. '<h3 class="nimsb-rg-kb-section__title">' . esc_html($overview_title !== '' ? $overview_title : __('Overview', 'nimsb')) . '</h3>'
			. '<div class="nimsb-rg-kb-card__content">' . $body . '</div>'
			. '</article>';
	}

	if ($strategy !== '' || !$hide_empty_cards || $is_editor_preview) {
		$body = $strategy !== ''
			? $strategy
			: '<p class="nimsb-rg-kb-placeholder">' . esc_html__('Strategy content will appear here from the SCF "Strategy" field.', 'nimsb') . '</p>';
		$left_cards_html .= '<article class="nimsb-rg-kb-card">'
			. '<h3 class="nimsb-rg-kb-section__title">' . esc_html($strategy_title !== '' ? $strategy_title : __('Strategy', 'nimsb')) . '</h3>'
			. '<div class="nimsb-rg-kb-card__content">' . $body . '</div>'
			. '</article>';
	}

	$features = array(
		array(
			'title' => $main_interest_title !== '' ? $main_interest_title : __('Main Interest', 'nimsb'),
			'icon'  => get_theme_file_uri('assets/images/research/main-interest.svg'),
			'body'  => $main_interests,
			'hint'  => __('Populated from SCF "Main Interests".', 'nimsb'),
		),
		array(
			'title' => $methods_title !== '' ? $methods_title : __('Methods', 'nimsb'),
			'icon'  => get_theme_file_uri('assets/images/research/method.svg'),
			'body'  => $method,
			'hint'  => __('Populated from SCF "Method".', 'nimsb'),
		),
		array(
			'title' => $animal_models_title !== '' ? $animal_models_title : __('Animal Models', 'nimsb'),
			'icon'  => get_theme_file_uri('assets/images/research/animal-model.svg'),
			'body'  => $animal_model,
			'hint'  => __('Populated from SCF "Animal Model".', 'nimsb'),
		),
	);

	$features_html = '';
	foreach ($features as $feature) {
		if ($feature['body'] === '' && $hide_empty_cards && !$is_editor_preview) {
			continue;
		}
		$body = $feature['body'] !== ''
			? $feature['body']
			: '<p class="nimsb-rg-kb-feature__placeholder">' . esc_html($feature['hint']) . '</p>';

		$features_html .= '<article class="nimsb-rg-kb-feature">'
			. sprintf(
				'<img class="nimsb-rg-kb-feature__icon" src="%s" alt="" aria-hidden="true" width="60" height="60" loading="lazy" decoding="async" />',
				esc_url($feature['icon'])
			)
			. '<h3 class="nimsb-rg-kb-feature__title">' . esc_html($feature['title']) . '</h3>'
			. '<div class="nimsb-rg-kb-feature__content">' . $body . '</div>'
			. '</article>';
	}

	if ($left_cards_html === '' && $features_html === '') {
		return '';
	}

	$grid_classes = 'nimsb-rg-kb-details__grid';
	if ($left_cards_html === '' || $features_html === '') {
		$grid_classes .= ' is-single-column';
	}

	$wrapper_attributes = get_block_wrapper_attributes(array(
		'class' => 'nimsb-rg-kb-section nimsb-rg-kb-details',
	));

	$columns_html = '';
	if ($left_cards_html !== '') {
		$columns_html .= '<div class="nimsb-rg-kb-details__main">' . $left_cards_html . '</div>';
	}
	if ($features_html !== '') {
		$columns_html .= '<aside class="nimsb-rg-kb-details__aside"><div class="nimsb-rg-kb-features">' . $features_html . '</div></aside>';
	}

	return sprintf(
		'<section %1$s><div class="container"><div class="%2$s">%3$s</div></div></section>',
		$wrapper_attributes,
		esc_attr($grid_classes),
		$columns_html
	);
}

/**
 * Render callback for `nimsb/research-group-know-better-projects`.
 *
 * @param array<string, mixed> $attributes
 */
function nimsb_render_rg_kb_projects_block(array $attributes, string $content = '', ?WP_Block $block = null): string
{
	static $rendering_project_ids = array();

	$is_editor_preview = defined('REST_REQUEST') && REST_REQUEST;
	$post_id           = nimsb_rg_single_resolve_post_id($block, $is_editor_preview);

	$section_title      = trim((string) ($attributes['sectionTitle'] ?? __('Projects', 'nimsb')));
	$empty_message      = trim((string) ($attributes['emptyMessage'] ?? __('No projects found for this research group.', 'nimsb')));
	$hide_when_empty    = !empty($attributes['hideWhenEmpty']);
	$label_start_date   = trim((string) ($attributes['startDateLabel'] ?? __('Start date', 'nimsb')));
	$label_end_date     = trim((string) ($attributes['endDateLabel'] ?? __('End Date', 'nimsb')));
	$label_funded_under = trim((string) ($attributes['fundedUnderLabel'] ?? __('Funded Under', 'nimsb')));
	$label_scheme       = trim((string) ($attributes['fundingSchemeLabel'] ?? __('Funding Scheme', 'nimsb')));
	$label_grant_id     = trim((string) ($attributes['grantIdLabel'] ?? __('Grant agreement ID', 'nimsb')));
	$label_doi          = trim((string) ($attributes['doiLabel'] ?? __('DOI', 'nimsb')));

	$projects = $post_id > 0 ? nimsb_research_groups_get_field('projects', $post_id) : array();
	if (!is_array($projects)) {
		$projects = array();
	}

	$project_ids = array();
	foreach ($projects as $project_item) {
		$pid = $project_item instanceof WP_Post ? (int) $project_item->ID : absint($project_item);
		if ($pid > 0 && get_post_status($pid) === 'publish' && !in_array($pid, $project_ids, true)) {
			$project_ids[] = $pid;
		}
	}

	if (empty($project_ids) && $hide_when_empty && !$is_editor_preview) {
		return '';
	}

	$projects_html = '';
	foreach ($project_ids as $project_id) {
		$project_title   = get_the_title($project_id);
		$project_content = '';
		if (!isset($rendering_project_ids[$project_id])) {
			$rendering_project_ids[$project_id] = true;
			$raw_content = (string) get_post_field('post_content', $project_id);
			if (trim($raw_content) !== '') {
				$project_content = (string) apply_filters('the_content', $raw_content);
			}
			unset($rendering_project_ids[$project_id]);
		}

		$meta_rows = array(
			array(
				'label' => $label_start_date !== '' ? $label_start_date : __('Start date', 'nimsb'),
				'value' => trim((string) nimsb_research_groups_get_field('start_date', $project_id)),
			),
			array(
				'label' => $label_end_date !== '' ? $label_end_date : __('End Date', 'nimsb'),
				'value' => trim((string) nimsb_research_groups_get_field('end_date', $project_id)),
			),
			array(
				'label' => $label_funded_under !== '' ? $label_funded_under : __('Funded Under', 'nimsb'),
				'value' => trim((string) nimsb_research_groups_get_field('funded_under', $project_id)),
			),
			array(
				'label' => $label_scheme !== '' ? $label_scheme : __('Funding Scheme', 'nimsb'),
				'value' => trim((string) nimsb_research_groups_get_field('funding_scheme', $project_id)),
			),
			array(
				'label' => $label_grant_id !== '' ? $label_grant_id : __('Grant agreement ID', 'nimsb'),
				'value' => trim((string) nimsb_research_groups_get_field('grant_agreement_id', $project_id)),
			),
			array(
				'label' => $label_doi !== '' ? $label_doi : __('DOI', 'nimsb'),
				'value' => trim((string) nimsb_research_groups_get_field('doi', $project_id)),
			),
		);

		$rows_html = '';
		foreach ($meta_rows as $row) {
			if ($row['value'] === '') {
				continue;
			}
			$rows_html .= '<div class="nimsb-rg-kb-project__row">'
				. '<dt class="nimsb-rg-kb-project__label">' . esc_html($row['label']) . '</dt>'
				. '<dd class="nimsb-rg-kb-project__value">' . esc_html($row['value']) . '</dd>'
				. '</div>';
		}

		$has_body       = $rows_html !== '';
		$article_class  = 'nimsb-rg-kb-project' . ($has_body ? '' : ' nimsb-rg-kb-project--header-only');
		$content_markup = $project_content !== ''
			? '<div class="nimsb-rg-kb-project__content">' . wp_kses_post($project_content) . '</div>'
			: '';
		$body_markup    = $has_body
			? '<div class="nimsb-rg-kb-project__body"><dl class="nimsb-rg-kb-project__info">' . $rows_html . '</dl></div>'
			: '';

		$projects_html .= sprintf(
			'<article class="%1$s"><div class="nimsb-rg-kb-project__header"><h3 class="nimsb-rg-kb-project__title">%2$s</h3>%3$s</div>%4$s</article>',
			esc_attr($article_class),
			esc_html($project_title),
			$content_markup,
			$body_markup
		);
	}

	if ($projects_html === '') {
		$empty_text    = $empty_message !== '' ? $empty_message : __('No projects found for this research group.', 'nimsb');
		$projects_html = '<p class="nimsb-rg-kb-projects__empty">' . esc_html($empty_text) . '</p>';
	}

	$wrapper_attributes = get_block_wrapper_attributes(array(
		'id'    => 'projects',
		'class' => 'nimsb-rg-kb-section nimsb-rg-kb-projects',
	));

	return sprintf(
		'<section %1$s><div class="container"><h2 class="nimsb-rg-kb-section__title">%2$s</h2>%3$s</div></section>',
		$wrapper_attributes,
		esc_html($section_title !== '' ? $section_title : __('Projects', 'nimsb')),
		$projects_html
	);
}

/**
 * Registers the 3 Know Better Our Research dynamic blocks in `nimsb-layout`.
 */
function nimsb_register_rg_know_better_blocks(): void
{
	$theme_version = wp_get_theme()->get('Version');

	wp_register_script(
		'nimsb-research-group-know-better-editor',
		get_theme_file_uri('assets/js/research-group-know-better-blocks.js'),
		array(
			'wp-blocks',
			'wp-block-editor',
			'wp-components',
			'wp-element',
			'wp-i18n',
			'wp-server-side-render',
		),
		$theme_version,
		true
	);
	wp_set_script_translations('nimsb-research-group-know-better-editor', 'nimsb');

	register_block_type(
		'nimsb/research-group-know-better-header',
		array(
			'api_version'     => 3,
			'category'        => 'nimsb-layout',
			'editor_script'   => 'nimsb-research-group-know-better-editor',
			'uses_context'    => array('postId', 'postType'),
			'attributes'      => array(
				'pageTitle' => array(
					'type'    => 'string',
					'default' => 'Know Better Our Research',
				),
				'backLabelTemplate' => array(
					'type'    => 'string',
					'default' => 'Back to %s',
				),
				'showBackButton' => array(
					'type'    => 'boolean',
					'default' => true,
				),
				'showGraphic' => array(
					'type'    => 'boolean',
					'default' => true,
				),
			),
			'supports'        => array(
				'anchor'          => true,
				'customClassName' => true,
				'html'            => false,
			),
			'render_callback' => 'nimsb_render_rg_kb_header_block',
		)
	);

	register_block_type(
		'nimsb/research-group-know-better-details',
		array(
			'api_version'     => 3,
			'category'        => 'nimsb-layout',
			'editor_script'   => 'nimsb-research-group-know-better-editor',
			'uses_context'    => array('postId', 'postType'),
			'attributes'      => array(
				'overviewTitle' => array(
					'type'    => 'string',
					'default' => 'Overview',
				),
				'strategyTitle' => array(
					'type'    => 'string',
					'default' => 'Strategy',
				),
				'mainInterestTitle' => array(
					'type'    => 'string',
					'default' => 'Main Interest',
				),
				'methodsTitle' => array(
					'type'    => 'string',
					'default' => 'Methods',
				),
				'animalModelsTitle' => array(
					'type'    => 'string',
					'default' => 'Animal Models',
				),
				'hideEmptyCards' => array(
					'type'    => 'boolean',
					'default' => true,
				),
			),
			'supports'        => array(
				'anchor'          => true,
				'customClassName' => true,
				'html'            => false,
			),
			'render_callback' => 'nimsb_render_rg_kb_details_block',
		)
	);

	register_block_type(
		'nimsb/research-group-know-better-projects',
		array(
			'api_version'     => 3,
			'category'        => 'nimsb-layout',
			'editor_script'   => 'nimsb-research-group-know-better-editor',
			'uses_context'    => array('postId', 'postType'),
			'attributes'      => array(
				'sectionTitle' => array(
					'type'    => 'string',
					'default' => 'Projects',
				),
				'emptyMessage' => array(
					'type'    => 'string',
					'default' => 'No projects found for this research group.',
				),
				'hideWhenEmpty' => array(
					'type'    => 'boolean',
					'default' => false,
				),
				'startDateLabel' => array(
					'type'    => 'string',
					'default' => 'Start date',
				),
				'endDateLabel' => array(
					'type'    => 'string',
					'default' => 'End Date',
				),
				'fundedUnderLabel' => array(
					'type'    => 'string',
					'default' => 'Funded Under',
				),
				'fundingSchemeLabel' => array(
					'type'    => 'string',
					'default' => 'Funding Scheme',
				),
				'grantIdLabel' => array(
					'type'    => 'string',
					'default' => 'Grant agreement ID',
				),
				'doiLabel' => array(
					'type'    => 'string',
					'default' => 'DOI',
				),
			),
			'supports'        => array(
				'anchor'          => true,
				'customClassName' => true,
				'html'            => false,
			),
			'render_callback' => 'nimsb_render_rg_kb_projects_block',
		)
	);
}
add_action('init', 'nimsb_register_rg_know_better_blocks');
