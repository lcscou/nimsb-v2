<?php get_header();

$overview = get_field('overview');
$strategy = get_field('strategy');
$main_interests = get_field('main_interests');
$method = get_field('method');
$animal_model = get_field('animal_model');
$projects = get_field('projects');
$hide_know_better_our_research_button = get_field('hide_know_better_our_research_button');

if($hide_know_better_our_research_button) {
    wp_redirect(get_the_permalink());
    exit;
}
?>
<main>
    <header class="research-header">
        <div class="container">
            <div class="research-header__content">
                <div class="research-header__title">
                    <div class="technology-platform-single__back-btn-wrapper mb-3">
                        <a href="<?php echo get_the_permalink(); ?>" class="btn btn__hollow ">
                            <i class="bi bi-chevron-left" aria-hidden="true"></i><?php printf(esc_html__('Back to %s', 'unl'), get_the_title()); ?>
                        </a>
                    </div>
                    <h1>Know Better Our Research</h1>
                    <h3><?php the_title(); ?></h3>

                </div>

                <div class="research-project__logo">
                    <img src="<?php echo get_asset('element.svg'); ?>" alt="" />
                </div>
            </div>
        </div>
    </header>
    <section class="research-section">
        <div class="container">
            <div class="row g-4">
                <div class="col-lg-7">
                    <article class="research-card">
                        <h4 class="research-section__title">Overview</h4>
                        <div>
                            <?php echo $overview; ?>
                        </div>
                    </article>
                    <article class="research-card">
                        <h4 class="research-section__title">Strategy</h4>
                        <div>
                            <?php echo $strategy; ?>
                        </div>
                    </article>
                </div>
                <div class="col-lg-5">
                    <div class="research-features">
                        <article class="research-feature-card">
                            <img src="<?php echo get_asset('main-interest.svg'); ?>" alt="Interest" />
                            <h4 class="research-feature-card__title">Main Interest</h4>
                            <div>
                                <?php echo $main_interests; ?>
                            </div>
                        </article>
                        <article class="research-feature-card">
                            <img src="<?php echo get_asset('method.svg'); ?>" alt="Methods" />
                            <h4 class="research-feature-card__title">Methods</h4>
                            <div>
                                <?php echo $method; ?>
                            </div>
                        </article>
                        <article class="research-feature-card">
                            <img src="<?php echo get_asset('animal-model.svg'); ?>" alt="Methods" />
                            <h4 class="research-feature-card__title">Animal Models</h4>
                            <div>
                                <?php echo $animal_model; ?>
                            </div>
                        </article>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <section id="projects" class="research-section">
        <div class="container">
            <h4 class="research-section__title">Projects</h4>
            <?php if (!empty($projects)) : ?>
                <?php foreach ($projects as $project) : ?>
                    <?php
                    $project_id = is_object($project) ? $project->ID : (int) $project;

                    if (!$project_id) {
                        continue;
                    }

                    $start_date = get_field('start_date', $project_id);
                    $end_date = get_field('end_date', $project_id);
                    $funded_under = get_field('funded_under', $project_id);
                    $funding_scheme = get_field('funding_scheme', $project_id);
                    $grant_agreement_id = get_field('grant_agreement_id', $project_id);
                    $doi = get_field('doi', $project_id);
                    $short_description = get_field('short_description', $project_id);
                    ?>
                    <article class="research-project">
                        <div class="research-project__header">
                            <h4 class="research-project__title"><?php echo esc_html(get_the_title($project_id)); ?></h4>
                            <?php if ($short_description) : ?>
                                <div class="research-project__short-description">
                                    <?php echo wp_kses_post(wpautop($short_description)); ?>
                                </div>
                            <?php endif; ?>
                        </div>
                        <div class="research-project__body">
                            <div class="research-project__info">
                                <?php if ($start_date) : ?>
                                    <div class="research-project__row">
                                        <div class="research-project__label">Start date</div>
                                        <div class="research-project__value"><?php echo esc_html($start_date); ?></div>
                                    </div>
                                <?php endif; ?>

                                <?php if ($end_date) : ?>
                                    <div class="research-project__row">
                                        <div class="research-project__label">End Date</div>
                                        <div class="research-project__value"><?php echo esc_html($end_date); ?></div>
                                    </div>
                                <?php endif; ?>

                                <?php if ($funded_under) : ?>
                                    <div class="research-project__row">
                                        <div class="research-project__label">Funded Under</div>
                                        <div class="research-project__value"><?php echo esc_html($funded_under); ?></div>
                                    </div>
                                <?php endif; ?>

                                <?php if ($funding_scheme) : ?>
                                    <div class="research-project__row">
                                        <div class="research-project__label">Funding Scheme</div>
                                        <div class="research-project__value"><?php echo esc_html($funding_scheme); ?></div>
                                    </div>
                                <?php endif; ?>

                                <?php if ($grant_agreement_id) : ?>
                                    <div class="research-project__row">
                                        <div class="research-project__label">Grant agreement ID</div>
                                        <div class="research-project__value"><?php echo esc_html($grant_agreement_id); ?></div>
                                    </div>
                                <?php endif; ?>

                                <?php if ($doi) : ?>
                                    <div class="research-project__row">
                                        <div class="research-project__label">DOI</div>
                                        <div class="research-project__value"><?php echo esc_html($doi); ?></div>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </article>
                <?php endforeach; ?>
            <?php else : ?>
                <p>No projects found for this research group.</p>
            <?php endif; ?>
        </div>
    </section>
</main>
<?php get_footer(); ?>