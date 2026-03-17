<?php
$eventos = array(
    'post_type' => $type,
    'posts_per_page' => 3,
    'cat' => $categories,
    'tag__in' => $tags
);

$queryEventos = new WP_Query($eventos);




?>


<?php if ($sectionTitle) : ?>
    <div class="row">
        <div class="section-title mb-5 col-12 d-flex flex-wrap align-items-center">
            <h2 class="text-uppercase c-dark-green fs-4" style="font-weight: 900;"><?php echo $sectionTitle; ?></h2>

            <a style="position: relative; z-index: 2; color: #fff; " class="d-table bg-gradient-green c-white py-2 px-4 radius-25 text-decoration-none" href="<?php echo get_post_type_archive_link($type[0]); ?>"><?php echo __('Mais '.$type[0], 'unl'); ?></a>
        </div>
    </div>
<?php endif; ?>


<!--Row list-->
<?php if ($queryEventos->have_posts()) { ?>
    <div class="row pb-5 list-posts">
        <?php while ($queryEventos->have_posts()) {
            $queryEventos->the_post(); ?>

            <?php //variáveis 
                $startDate = get_field('start_date', get_the_id());
                $endDate = get_field('end_date', get_the_id());
            ?>

            <div class="col-12 col-sm-6 col-md-4 col-list">
                <div class="inner-post post-list eventos" style="height: 100%;">
                    <div class="inner-radius overflow-hidden" style="height: 100%;">
                        <!--Event Image-->
                        <div class="thumbnail"><a href="<?php get_the_permalink(); ?>"><?php echo get_the_post_thumbnail(get_the_id(), 'artigos-verticais'); ?></a></div>

                        <div class="content-box p-2 p-sm-4" style="height: 100%;">
                            <!--Event Date-->
                            <p class="event-date-box mb-2 w-100 position-relative fw-bolder fs-5"><span class="bg-white d-inline-flex align-items-center pe-4"><img class="me-2" src="<?php echo get_home_url() . '/wp-content/uploads/2023/11/calendar_icon.svg'; ?>" alt="Event Date"><?php echo $startDate; ?></span></p>
                            <!--Event Title-->
                            <h2><a class="c-black post-list-title fs-6 text-decoration-none" href="<?php get_the_permalink(); ?>"><?php echo get_the_title(); ?></a></h2>
                            <!--Event Excerpt-->
                            <?php echo get_the_excerpt(); ?>
                            <!--Event Category-->
                            <?php //Categories
                                $terms = get_the_terms(get_the_id(), 'eventosCat');
                                if($terms){ ?>
                                    <div class="d-flex flex-wrap taxonomies-list">
                                        <?php foreach($terms as $term){ ?>
                                            <p class="mb-1 taxonomy-unit"><a class="taxonomy-link text-uppercase text-decoration-none fw-bolder" href="<?php echo get_term_link( $term->term_id, 'eventosCat'); ?>"><?php echo $term->name; ?></a><span class="taxonomy-comma me-1">,</span></p>
                                        <?php  } ?>
                                    </div>
                                <?php } ?>
                        </div> 
                    </div>
                </div>
            </div>
        <?php } ?>
    </div>
<?php } ?>