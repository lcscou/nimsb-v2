<?php $page_id = get_queried_object_id(); ?>
<?php $class_align = ''; ?>
<?php $class = get_sub_field('class_css'); ?>


<?php
// Reset post data
wp_reset_postdata();

// New query for specific category
$specific_category = array(
    'post_type' => 'post',
    'posts_per_page' => $numero_de_posts,
    // 'category_name' => 'nimsbinars',
    'orderby' => 'date',
    'order' => 'DESC'
);

// Se houver categorias, adiciona
if (!empty($categories)) {
    $specific_category['category__in'] = $categories;
}

// Se houver tags, adiciona
if (!empty($tags)) {
    $specific_category['tag__in'] = $tags;
}

$categoryQuery = new WP_Query($specific_category);
?>
<details class="webinars1__details">


    <?php if ($sectionTitle) : ?>

        <summary class="webinars1 mb-5 d-flex flex-wrap align-items-center">
            <h2 class="webinars1__title text-uppercase fs-4 unl-heading">
                <?php echo $sectionTitle; ?>
            </h2>
            <svg class="webinars1__icon" xmlns="http://www.w3.org/2000/svg" width="17" height="23" viewBox="0 0 17 32" fill="none">
                <path d="M1 31L16 16" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                <path d="M16 16L1.00001 1" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
            </svg>
            <?php if (!empty($link)) : ?>
                <a style="position: relative; z-index: 2; color: #fff !important;"
                    class="d-table bg-gradient-green c-white py-2 px-4 radius-25 text-decoration-none"
                    href="<?php echo esc_url($link); ?>">
                    <?php echo sprintf(__('Mais %s', 'unl'), $sectionTitle); ?>
                </a>
            <?php endif; ?>
        </summary>
    <?php endif; ?>

    <?php
    if ($categoryQuery->have_posts()) { ?>
        <div class="webinars1__wrapper <?php echo $class; ?>">
            <!-- <div class="col-12 mx-auto"> -->
            <div class="container-scroll mx-auto">
                <div class="webinars1__container row list-posts">
                    <?php while ($categoryQuery->have_posts()) {
                        $categoryQuery->the_post();
                        $link = get_field('link', get_the_id());
                        $target = $link ? 'target="_blank"' : '';
                    ?>
                        <!-- <div class="webinars1__webinar col-list mb-4"> -->
                        <div class="webinars1__webinar col-list col-md-4 col-lg-4 mb-4">
                            <div class="inner-post post-list vertical-list" style="height: 100%;">
                                <div class="inner-radius overflow-hidden" style="height: 100%;">
                                    <div class="webinars1__webinar--thumbnail"><a href="<?php if ($link) : echo $link;
                                                                                        else : echo get_the_permalink();
                                                                                        endif; ?>" <?php echo $target; ?>><?php the_post_thumbnail('artigos'); ?></a></div>

                                    <div class="content-box px-3">
                                        <div class="inner-content  <?php echo $class_align; ?>" style="height: 100%;">
                                            <div class="news__lead  mb-3">

                                                <p class="webinars1__webinar--date text-uppercase" style="color: var(--soft-purple);">
                                                    <?php
                                                    $date = get_the_date('d M Y');
                                                    $date_parts = explode(' ', $date);
                                                    ?>
                                                    <span class="day"><?php echo $date_parts[0]; ?></span>
                                                    <span class="month"><?php echo $date_parts[1]; ?></span>
                                                    <span class="year"><?php echo $date_parts[2]; ?></span>
                                                </p>

                                                <h2 class="d-none"><a class="c-black post-list-title fw-bold fs-4 text-decoration-none" href="<?php if ($link) : echo $link;
                                                                                                                                                else : echo get_the_permalink();
                                                                                                                                                endif; ?>" <?php echo $target; ?>><?php echo get_the_title(); ?></a></h2>
                                                <?php if (get_field('fonte', get_the_id())) : ?>
                                                    <p class="mb-2" style="color: rgba(153, 153, 153, 1);"><?php echo get_field('fonte', get_the_id()); ?></p>
                                                <?php endif; ?>

                                            </div>
                                            <?php the_excerpt(); ?>

                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php } ?>
                </div>
            </div>
        </div>
    <?php } ?>
</details>
<?php
wp_reset_postdata();
?>