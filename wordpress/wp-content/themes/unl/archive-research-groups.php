<?php

/**
 * The template for displaying the Research Groups archive.
 *
 * @package UNL
 */

get_header();

$filters      = unl_get_research_groups_filters_from_request();
$query        = unl_query_research_groups($filters);
$intro_text   = get_field('intro_text', 'option');
$research_areas = get_terms(
	array(
		'taxonomy'   => 'research-area',
		'hide_empty' => true,
	)
);

if (is_wp_error($research_areas)) {
	$research_areas = array();
}

$breadcrumbs = array(
	array(
		'label' => __('Home', 'unl'),
		'url'   => home_url('/'),
	),
);

$research_page = get_page_by_path('research');
if ($research_page instanceof WP_Post) {
	$breadcrumbs[] = array(
		'label' => get_the_title($research_page),
		'url'   => get_permalink($research_page),
	);
}

$archive_title = post_type_archive_title('', false);
if (!$archive_title) {
	$archive_title = __('Research Groups', 'unl');
}

$breadcrumbs[] = array(
	'label' => $archive_title,
	'url'   => '',
);

$research_groups_banner_field = get_field('research_groups_banner', 'option');
$research_groups_banner_url   = '';

if (is_array($research_groups_banner_field) && !empty($research_groups_banner_field['url'])) {
	$research_groups_banner_url = (string) $research_groups_banner_field['url'];
} elseif (is_numeric($research_groups_banner_field)) {
	$banner_image_url = wp_get_attachment_image_url((int) $research_groups_banner_field, 'full');
	if ($banner_image_url) {
		$research_groups_banner_url = $banner_image_url;
	}
} elseif (is_string($research_groups_banner_field) && !empty($research_groups_banner_field)) {
	$research_groups_banner_url = $research_groups_banner_field;
}

$research_groups_page_title_field = get_field('research_groups_page_title', 'option');
$research_groups_page_title       = is_string($research_groups_page_title_field) ? trim($research_groups_page_title_field) : '';
$banner_style                     = $research_groups_banner_url ? sprintf(" style=\"background-image: url('%s');\"", esc_url($research_groups_banner_url)) : '';
?>

<main id="primary" class="site-main">
	<div<?php echo $banner_style; ?> class="n__page-title-banner">
		<div class="container">
			<?php if ($research_groups_page_title) : ?>
				<?php echo wp_kses_post($research_groups_page_title); ?>
			<?php endif; ?>
		</div>
		</div>
		<section class="research-groups-archive">
			<div class="container-fluid breadcrumbs pt-4">
				<div class="container">
					<!-- <div class="row">
					<div class="col-12">
						<ul class="breadcrumbs list-unstyled p-0 m-0 d-inline-flex flex-wrap">
							<?php foreach ($breadcrumbs as $index => $crumb) : ?>
								<li class="<?php echo $index > 0 ? 'ms-2' : ''; ?>">
									<?php if (!empty($crumb['url']) && $index < count($breadcrumbs) - 1) : ?>
										<a href="<?php echo esc_url($crumb['url']); ?>"><?php echo esc_html($crumb['label']); ?></a>
									<?php else : ?>
										<span><?php echo esc_html($crumb['label']); ?></span>
									<?php endif; ?>
								</li>

								<?php if ($index < count($breadcrumbs) - 1) : ?>
									<span class="separator d-block ms-2">&gt;</span>
								<?php endif; ?>
							<?php endforeach; ?>
						</ul>
					</div>
				</div> -->
				</div>
			</div>

			<div class="container">
				<div class="row">
					<div class="col-12">
						<div class="research-groups-archive__header">
							<h1 class="research-groups-archive__title"><?php echo esc_html($archive_title); ?></h1>
							<?php if ($intro_text) : ?>
								<div class="research-groups-archive__intro"><?php echo wp_kses_post($intro_text); ?></div>
							<?php endif; ?>
						</div>

						<form
							class="research-groups-archive__filters js-research-groups-filter<?php echo unl_research_groups_has_active_filters($filters) ? ' is-filter-active' : ''; ?>"
							method="get"
							action="<?php echo esc_url(get_post_type_archive_link('research-groups')); ?>">
							<label class="research-groups-archive__field research-groups-archive__field--search">
								<span class="screen-reader-text"><?php esc_html_e('Search by lab name', 'unl'); ?></span>
								<i class="bi bi-search research-groups-archive__search-icon" aria-hidden="true"></i>
								<input
									type="search"
									name="name"
									class="research-groups-archive__input"
									value="<?php echo esc_attr($filters['name']); ?>"
									placeholder="<?php esc_attr_e('Search by lab name', 'unl'); ?>"
									autocomplete="off">
							</label>

							<label class="research-groups-archive__field">
								<span class="screen-reader-text"><?php esc_html_e('Research area', 'unl'); ?></span>
								<select name="research_area" class="research-groups-archive__select">
									<option value=""><?php esc_html_e('All research areas', 'unl'); ?></option>
									<?php foreach ($research_areas as $research_area) : ?>
										<option value="<?php echo esc_attr($research_area->slug); ?>" <?php selected($filters['research_area'], $research_area->slug); ?>>
											<?php echo esc_html($research_area->name); ?>
										</option>
									<?php endforeach; ?>
								</select>
							</label>

							<label class="research-groups-archive__field">
								<span class="screen-reader-text"><?php esc_html_e('Location', 'unl'); ?></span>
								<select name="location" class="research-groups-archive__select">
									<option value=""><?php esc_html_e('All locations', 'unl'); ?></option>
									<?php foreach (unl_get_research_groups_location_choices() as $location_value => $location_label) : ?>
										<option value="<?php echo esc_attr($location_value); ?>" <?php selected($filters['location'], $location_value); ?>>
											<?php echo esc_html($location_label); ?>
										</option>
									<?php endforeach; ?>
								</select>
							</label>

							<div class="research-groups-archive__actions">
								<button
									type="button"
									class="research-groups-archive__clear js-research-groups-clear"
									<?php echo unl_research_groups_has_active_filters($filters) ? '' : ' hidden'; ?>>
									<i class="bi bi-arrow-counterclockwise" style="font-size: 1.2rem;"></i>
								</button>
								<button type="submit" class="research-groups-archive__submit">
									<?php esc_html_e('Search', 'unl'); ?>
								</button>
							</div>
						</form>

						<div class="research-groups-archive__results js-research-groups-results" aria-live="polite">
							<?php echo unl_render_research_groups_cards_html($query); ?>
						</div>
					</div>
				</div>
			</div>
		</section>
</main>

<?php
get_footer();
