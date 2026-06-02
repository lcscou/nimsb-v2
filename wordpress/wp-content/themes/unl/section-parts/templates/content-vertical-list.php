<?php $page_id = get_queried_object_id(); ?>
<?php $class_align = ''; ?>
<?php $class = get_sub_field('class_css'); ?>

<?php if ($page_id == 9676) : ?>
    <?php $class_align = 'justify-content-between d-flex flex-column'; ?>
<?php endif; ?>


<?php if ($sectionTitle) : ?>
    <div class="section-title mb-5 d-flex flex-wrap align-items-center">
        <h2 class="text-uppercase fs-4 unl-heading"><?php echo $sectionTitle; ?></h2>
        <!-- <a href=""><?php //print_r($type); 
                        ?></a> -->
        <?php if (!empty($link)) { ?>
            <a style="position: relative; z-index: 2; color: #fff !important; " class="d-table bg-gradient-green c-white py-2 px-4 radius-25 text-decoration-none" href="<?php echo $link; ?>"><?php echo __('Mais ' . $sectionTitle, 'unl'); ?></a>
        <?php } ?>
    </div>
<?php endif; ?>

<!--Row list-->
<?php


// print_r($tags);  

//Lista de artigos
// if ($tipo == 'listagem_fila') {
//     $list = array(
//         'post_type' => array('post', 'page'),
//         'posts_per_page' => $numero_de_entradas,
//         'orderby' => 'menu_order',
//         'order' => 'ASC',
//         'meta_query' => array(
//             array(
//                 'key'       => 'sortable',
//                 'value'     => 1,
//             ),
//         ),
//     );
// } else {
$list = array(
    'post_type' => 'post',
    'posts_per_page' => $numero_de_posts,
);

// Se houver categorias, adiciona
if (!empty($categories)) {
    $list['category__in'] = $categories;
}

// Se houver tags, adiciona
if (!empty($tags)) {
    $list['tag__in'] = $tags;
}
// }
$queryList = new WP_Query($list); ?>
<?php if ($queryList->have_posts()) { ?>
    <!-- <div class="row pb-5 list-posts"> -->
    <div class="row <?php echo $class; ?> <?php echo $template ? 'list-template-' . $template : ''; ?>">
        <div class="col-12 mx-auto">
            <div class="row list-posts-col">
                <?php while ($queryList->have_posts()) {
                    $queryList->the_post();
                    $link = get_field('link', get_the_id());
                    $target = "";
                    if ($link) {
                        $target = 'target="_blank"';
                    }
                ?>
                    <?php if ($template == 'nimsbinars') : ?>

                        <div class="col-12 col-md-6 col-lg-4 mb-4">
                            <div class="inner-post post-list vertical-list" style="height: 100%;">
                                <div class="inner-radius overflow-hidden" style="height: 100%; border: 1px solid #0047d4; border-radius: 32px; color: var(--blue);">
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
                    <?php elseif ($template == 'nimsbinars10') : ?>

                        <div class="col-12 col-md-6 col-lg-2 mb-4">
                            <div class="inner-post post-list vertical-list" style="height: 100%;">
                                <div class="inner-radius overflow-hidden" style="height: 100%; border: 1px solid #0047d4; border-radius: 32px; color: var(--blue);">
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
                    <?php else : ?>
                        <div class="news__container--single col-12 col-md-6 col-xl-4 col-list mb-4 px-4 px-md-2">
                            <div class="inner-post post-list vertical-list" style="height: 100%;">
                                <div class="inner-radius overflow-hidden" style="height: 100%;">
                                    <div class="thumbnail"><a href="<?php if ($link) : echo $link;
                                                                    else : echo get_the_permalink();
                                                                    endif; ?>" <?php echo $target; ?>><?php the_post_thumbnail('artigos_lista'); ?></a></div>

                                    <div class="content-box px-3">
                                        <div class="inner-content  <?php echo $class_align; ?>" style="height: 100%;">
                                            <div class="news__lead  mb-3">

                                                <p class="news__lead--date text-uppercase" style="color: rgba(153, 153, 153, 1); font-size: .7rem;">
                                                    <?php
                                                    $date = get_the_date('d M Y');
                                                    $date_parts = explode(' ', $date);
                                                    ?>
                                                    <span class="day"><?php echo $date_parts[0]; ?></span>
                                                    <span class="month"><?php echo $date_parts[1]; ?></span>
                                                    <span class="year"><?php echo $date_parts[2]; ?></span>
                                                </p>

                                                <h2 class="unl-card-heading"><a class="c-black post-list-title fw-bold fs-4 text-decoration-none unl-card-heading" href="<?php if ($link) : echo $link;
                                                                                                                                                                            else : echo get_the_permalink();
                                                                                                                                                                            endif; ?>" <?php echo $target; ?>>
                                                        <?php echo get_the_title(); ?></a></h2>
                                                <?php if (get_field('fonte', get_the_id())) : ?>
                                                    <p class="mb-2 unl-card-subheading" style="color: rgba(153, 153, 153, 1);"><?php echo get_field('fonte', get_the_id()); ?></p>
                                                <?php endif; ?>

                                            </div>
                                            <?php the_excerpt(); ?>

                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endif; ?>
                <?php } ?>
            </div>
        </div>
    </div>
<?php } ?>