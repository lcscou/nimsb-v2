<?php
$template = get_sub_field('template');
$sectionTitle = get_sub_field('titulo_seccao');
$conteudos = get_sub_field('conteudos');



/**
 * Estilos
 */
$estilos = get_sub_field('estilos');
$size = $estilos['size'];
$background = $estilos['background'];
$textColor = $estilos['text_color'];
$spaces = $estilos['spaces'];

//Text Color
$color = '';
if ($textColor == 'light') {
    $color = ' text-light';
} elseif ($textColor == 'light') {
    $color = ' text-dark';
}

//Paddings
$pTop = '';
if ($spaces['paddings']['top']) {
    $pTop = ' pt-' . $spaces['paddings']['top'];
}
$pBottom = '';
if ($spaces['paddings']['bottom']) {
    $pBottom = ' pb-' . $spaces['paddings']['bottom'];
}
$pStart = '';
if ($spaces['paddings']['start']) {
    $pStart = ' ps-' . $spaces['paddings']['start'];
}
$pEnd = '';
if ($spaces['paddings']['end']) {
    $pEnd = ' pe-' . $spaces['paddings']['end'];
}

//Margins
$mTop = '';
if ($spaces['margins']['top']) {
    $mTop = ' mt-' . $spaces['margins']['top'];
}
$mBottom = '';
if ($spaces['margins']['bottom']) {
    $mBottom = ' mb-' . $spaces['margins']['bottom'];
}
$mStart = '';
if ($spaces['margins']['start']) {
    $mStart = ' ms-' . $spaces['margins']['start'];
}
$mEnd = '';
if ($spaces['margins']['end']) {
    $mEnd = ' me-' . $spaces['margins']['end'];
}



//Tags
$terms = get_terms(array(
    'taxonomy'   => 'post_tag',
    'hide_empty' => false,
    'number' => 5
));



if ($template[0] == 'temas-destaque') : ?>

    <!--Related posts ids-->
    <?php $arrayIDs = [];
    foreach ($conteudos as $conteudo) {
        $arrayIDs[] = $conteudo->ID;
    } ?>


    <?php if ($size == "full") : ?>
        <div class="container-fluid container-fluid-call container-fluid-call g-0 py-5 <?php echo $background . $color; ?>">
        <?php endif; ?>
        <?php if ($size != "full") : ?>
            <div class="container container-call call-container <?php echo $background . $color; ?> <?php echo $pTop . $pBottom . $pStart . $pEnd . $mTop . $mBottom . $mStart . $mEnd; ?> ">
            <?php else : ?>
                <div class="container container-call call-container">
                <?php endif; ?>

                <!--Section Title-->
                <?php if ($sectionTitle) : ?>
                    <div class="row section-title">
                        <div class="col-12">
                            <div class="section-title mb-5">
                                <h2 class="text-uppercase c-dark-green fs-4 unl-heading"><?php echo $sectionTitle; ?></h2>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>
                <!--Row destaque-->
                <?php if ($conteudos) { ?>
                    <div class="row py-5 align-items-streth w-100 justify-content-between">

                        <!--Coluna Temas-->
                        <div class="col-12 col-md-4 col-temas">
                            <!--Section Title-->
                            <?php if ($sectionTitle) : ?>
                                <div class="section-title mb-5">
                                    <h2 class="text-uppercase c-dark-green fs-4 unl-heading"><?php echo $sectionTitle; ?></h2>
                                </div>
                            <?php endif; ?>
                            <!--Temas-->
                            <div class="terms">
                                <?php if (!empty($terms)) : ?>
                                    <?php foreach ($terms as $tag) { ?>
                                        <a class="w-100 text-center px-3 py-3 d-block bg-light-green mb-3 border-light-green radius-25 text-decoration-none tag-list c-green fw-normal fs-6" href="<?php echo get_term_link($tag->term_id); ?>"><?php echo __('Pesquisar por ', 'unl') . $tag->name; ?></a>
                                    <?php } ?>
                                <?php endif; ?>
                            </div>
                        </div>

                        <!--Coluna Destaque-->

                        <div class="col-12 col-md-7 col-destaque">
                            <div class="content-destaque content-inner position-relative border-bottom-top-radius-30 overflow-hidden" style="height: 100%;">
                                <?php echo get_the_post_thumbnail($arrayIDs[0]); ?>
                                <div class="content bottom-0 start-0 w-100 p-5 position-absolute text-light bg-gradient-black">
                                    <h2 class="title fs-4 fw-bold unl-card-heading"><?php echo get_the_title($arrayIDs[0]); ?></h2>
                                    <?php echo get_the_excerpt($arrayIDs[0]); ?>
                                    <div class="bottom-destaque botoes d-flex justify-content-between mt-4 align-items-end">
                                        <a href="<?php echo get_the_permalink($arrayIDs[0]); ?>" class="btn-more px-5 py-3 d-block border border-white c-white text-decoration-none border-bottom-top-radius fw-bold"><?php echo __('Ler mais', 'unl'); ?></a>
                                        <p class="mb-0 date c-white text-lowercase"><?php echo get_the_date('d \d\e F \d\e Y', $arrayIDs[0]); ?></p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!--Row lista-->
                    <?php if (count($arrayIDs) >= 1) {
                        $new_arr = array_slice($arrayIDs, 1); ?>
                        <div class="row pb-5 list-posts">
                            <?php foreach ($new_arr as $listID) { ?>
                                <div class="col-12 col-sm-6 col-md-4 col-list">
                                    <div class="inner-post post-list">
                                        <div class="inner-radius border-bottom-top-radius-30 overflow-hidden">
                                            <div class="thumbnail"><?php echo get_the_post_thumbnail($listID); ?></div>
                                            <div class="content-box bg-light-green p-3">
                                                <h2 class="c-green post-list-title fw-bold fs-4 unl-card-heading"><?php echo get_the_title($listID); ?></h2>
                                                <?php echo get_the_excerpt($listID); ?>
                                                <a class="d-table text-decoration-none mt-3 c-green" href="<?php get_the_permalink($listID); ?>"><?php echo __('Ler mais', 'nava-unl'); ?></a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            <?php } ?>
                        </div>
                    <?php } ?>
                <?php } ?>
                </div>
                <?php if ($size == "full") : ?>
            </div>
        <?php endif; ?>
    <?php elseif ($template[0] == 'timeline') : ?>

        <?php if ($conteudos) { ?>
            <div class="container-fluid bg-green timeline py-5 position-relative">
                <?php if ($sectionTitle) : ?>
                    <div class="row">
                        <div class="col-12 ps-0 ps-md-5">
                            <div class="row ps-0 ps-md-5">
                                <div class="col-12 section-title position-relative">
                                    <svg class="icon-title" xmlns="http://www.w3.org/2000/svg" width="28" height="14" viewBox="0 0 28 14" fill="none">
                                        <path d="M21.339 5.82324e-07C21.2331 2.2729 20.1376 4.47006 18.1663 5.85764C14.8169 8.21597 10.2363 7.34516 7.93523 3.91244C7.13013 2.71126 6.71814 1.35589 6.65838 1.86574e-06L-3.13127e-06 2.44784e-06C0.0623827 2.68869 0.857532 5.38921 2.45358 7.77116C6.8345 14.3068 15.5549 15.9651 21.9318 11.4752C25.7781 8.76713 27.8889 4.44104 28 0L21.339 5.82324e-07Z" fill="white" />
                                    </svg>
                                    <h2 class="text-uppercase c-white fs-4 ps-5 unl-heading"><?php echo $sectionTitle; ?></h2>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>
                <div class="row py-5">
                    <div class="col-12 ps-0 ps-md-5 pb-5">
                        <div class="row ps-0 ps-md-5 slider-timeline">
                            <?php foreach ($conteudos as $conteudo) { ?>
                                <div class="col-12 col-sm-6 col-md-3 timeline-col pb-5">
                                    <div class="inner-timeline text-center">
                                        <?php echo get_the_post_thumbnail($conteudo); ?>
                                        <h3 class="text-light pt-2 fs-5 fw-bolder text-center unl-card-heading"><?php echo get_the_title($conteudo); ?></h3>
                                        <!--Anos-->
                                        <?php if (get_field('anos', $conteudo)) { ?>
                                            <p class="text-center">(<?php echo get_field('anos', $conteudo); ?>)</p>
                                        <?php } ?>
                                    </div>
                                </div>
                            <?php } ?>
                        </div>
                    </div>
                </div>
            </div>
        <?php } ?>

    <?php elseif ($template[0] == 'coordinators') : ?>

        <?php if ($conteudos) { ?>
            <div class="container-fluid py-5 position-relative">
                <div class="container">
                    <?php if ($sectionTitle) : ?>
                        <div class="row row-title w-100">
                            <div class="col-12 col-md-8 mx-auto">
                                <div class="section-title mb-5">
                                    <h2 class="title-g-medium me-0 me-md-5 unl-heading" style="line-height: 1.2;"><?php echo $sectionTitle; ?></h2>
                                </div>
                            </div>
                        </div>
                    <?php endif; ?>
                    <div class="row">
                        <div class="col-12 col-md-8 mx-auto">
                            <div class="row">
                                <?php foreach ($conteudos as $conteudo) { ?>
                                    <div class="col-12 col-sm-6 col-md-3 pb-3">
                                        <div class="inner-person text-center">
                                            <?php echo get_the_post_thumbnail($conteudo, 'pessoas'); ?>
                                            <h3 class="c-green pt-2 fs-5 fw-bolder text-center unl-card-heading"><?php echo get_the_title($conteudo); ?></h3>
                                            <!--Anos-->
                                            <?php if (get_field('local', $conteudo)) { ?>
                                                <p class="text-center c-gray">(<?php echo get_field('local', $conteudo); ?>)</p>
                                            <?php } ?>
                                        </div>
                                    </div>
                                <?php } ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        <?php } ?>
    <?php
endif;
    ?>