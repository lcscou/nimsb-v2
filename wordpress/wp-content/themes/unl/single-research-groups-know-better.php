<?php get_header();

$overview = get_field('overview');
$strategy = get_field('strategy');
$main_interests = get_field('main_interests');
$method = get_field('method');
$animal_model = get_field('animal_model');

?>
<main>
    <header class="research-header">
        <div class="container">
            <div class="research-header__content">
                <div class="research-header__title">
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
            <article class="research-project">
                <div class="research-project__header">
                    <h4>LIMBo: Zooming the link between diet and brain health</h4>
                    <h5 class="research-project__subtitle">
                        How dietary phenolics delay neurodegenerative diseases
                    </h5>
                </div>
                <div class="research-project__body">
                    <div class="research-project__info">
                        <div class="research-project__row">
                            <div class="research-project__label">
                                Principal Investigator
                            </div>
                            <div class="research-project__value">
                                Cláudia Nunes dos Santos
                            </div>
                        </div>
                        <div class="research-project__row">
                            <div class="research-project__label">Start date</div>
                            <div class="research-project__value">1 April 2019</div>
                        </div>
                        <div class="research-project__row">
                            <div class="research-project__label">End Date</div>
                            <div class="research-project__value">30 September 2025</div>
                        </div>
                        <div class="research-project__row">
                            <div class="research-project__label">Funded Under</div>
                            <div class="research-project__value">
                                European Research Council
                            </div>
                        </div>
                        <div class="research-project__row">
                            <div class="research-project__label">Funding Scheme</div>
                            <div class="research-project__value">
                                ERC - Starting Grant
                            </div>
                        </div>
                        <div class="research-project__row">
                            <div class="research-project__label">
                                Grant agreement ID
                            </div>
                            <div class="research-project__value">804229</div>
                        </div>
                        <div class="research-project__row">
                            <div class="research-project__label">DOI</div>
                            <div class="research-project__value">10.3030/804229</div>
                        </div>
                    </div>
                </div>
            </article>
        </div>
    </section>
</main>
<?php get_footer(); ?>