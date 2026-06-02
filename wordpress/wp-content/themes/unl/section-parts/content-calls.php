<?php

$open_calls = get_sub_field('ativar_open_calls');
$past_calls = get_sub_field('ativar_past_calls');



//Lista de artigos
$today = date('Ymd');

$list_open = array(
    'post_type' => 'calls',
    'posts_per_page' => -1,
    'post_status' => 'publish',
    'meta_key' => 'data_de_inicio',
    'orderby' => 'meta_value_num',
    'meta_type' => 'DATE',
    'order' => 'ASC',
    'meta_query' => array(
        array(
            'key' => 'data_de_inicio',
            'value' => $today,
            'type' => 'DATE',
            'compare' => '>='
        )
    )
);

$list_past = array(
    'post_type' => 'calls',
    'posts_per_page' => -1,
    'post_status' => 'publish',
    'meta_key' => 'data_de_inicio',
    'orderby' => 'meta_value_num',
    'meta_type' => 'DATE',
    'order' => 'DESC',
    'meta_query' => array(
        array(
            'key' => 'data_de_inicio',
            'value' => $today,
            'type' => 'DATE',
            'compare' => '<'
        )
    )
);

$queryListOpen = new WP_Query($list_open);
$queryListPast = new WP_Query($list_past);

?>
<div class="container-fluid container-fluid-artigos g-0 py-5 bg-light-bluee">
    <div class="container artigos-container">

        <!-- Open Calls  -->
        <?php if ($open_calls) { ?>
            <h2 class="title py-4 fs-1 c-black unl-heading"><?php echo __('Open Calls', 'unl'); ?></h2>
            <?php if ($queryListOpen->have_posts()) { ?>
                <div class="row list-posts">
                    <?php while ($queryListOpen->have_posts()) {
                        $queryListOpen->the_post(); ?>

                        <?php
                        $link = get_field('pdf', get_the_id());
                        $data = get_field('data_de_inicio', get_the_id());
                        $date = DateTime::createFromFormat('Ymd', $data);
                        ?>

                        <div class="col-12 col-sm-6 col-md-4 col-list mb-4">
                            <div class="inner-post post-list vertical-list" style="height: 100%;">
                                <div class="inner-radius overflow-hidden" style="height: 100%;">
                                    <div class="thumbnail">
                                        <?php if ($link) : ?>
                                            <a href="<?php echo $link; ?>" target="_blank">
                                                <?php the_post_thumbnail('artigos'); ?>
                                            </a>
                                        <?php else : ?>
                                            <?php the_post_thumbnail('artigos'); ?>
                                        <?php endif; ?>
                                    </div>
                                    <div class="content-box p-3">
                                        <div class="inner-content  " style="height: 100%;">
                                            <h2 class="unl-card-heading"><a class="c-black post-list-title fw-bold fs-4 text-decoration-none unl-card-heading" href="<?php echo get_the_permalink(); ?>"><?php echo get_the_title(); ?></a></h2>

                                            <p class="mb-0 text-uppercase unl-card-subheading" style="color: rgba(153, 153, 153, 1);"><?php echo $date->format('d F, Y'); ?></p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php } ?>
                </div>
            <?php } else { ?>
                <p><?php echo __('Upcoming positions will soon be announced here.', 'unl'); ?></p>
            <?php } ?>
        <?php } ?>

        <!-- Past Calls  -->
        <?php if ($open_calls) { ?>
            <h2 class="title py-4 fs-1 c-black unl-heading"><?php echo __('Past Calls', 'unl'); ?></h2>

            <?php if ($queryListPast->have_posts()) { ?>
                <div class="row list-posts">
                    <?php while ($queryListPast->have_posts()) {
                        $queryListPast->the_post(); ?>

                        <?php
                        $link = get_field('pdf', get_the_id());
                        $data = get_field('data_de_inicio', get_the_id());
                        $date = DateTime::createFromFormat('Ymd', $data);
                        ?>
                        <div class="col-12 col-sm-6 col-md-4 col-list mb-4">
                            <div class="inner-post post-list vertical-list" style="height: 100%;">
                                <div class="inner-radius overflow-hidden" style="height: 100%;">
                                    <?php if ($link) : ?>
                                        <a href="<?php echo $link; ?>" target="_blank">
                                            <?php the_post_thumbnail('artigos'); ?>
                                        </a>
                                    <?php else : ?>
                                        <?php the_post_thumbnail('artigos'); ?>
                                    <?php endif; ?>
                                    <div class="content-box p-3">
                                        <div class="inner-content  " style="height: 100%;">
                                            <h2 class="unl-card-heading"><a class="c-black post-list-title fw-bold fs-4 text-decoration-none unl-card-heading" href="<?php echo get_the_permalink(); ?>"><?php echo get_the_title(); ?></a></h2>

                                            <p class="mb-0 text-uppercase unl-card-subheading" style="color: rgba(153, 153, 153, 1);"><?php echo $date->format('d F, Y'); ?></p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php } ?>
                </div>
            <?php } else { ?>
                <p><?php echo __('Upcoming positions will soon be announced here.', 'unl'); ?></p>
            <?php } ?>
        <?php } ?>
    </div>
</div>