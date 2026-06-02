<?php
$sectionTitle = get_sub_field('titulo_seccao');
$tipo = get_sub_field('tipo');
$slides = get_sub_field('slides');

if (!is_array($slides)) {
    $slides = array();
}

$bg_image = '';
$bg_color = '';
$not_after = '';

$general_bg = get_sub_field('image_background');
$general_bg_url = is_array($general_bg) ? ($general_bg['url'] ?? '') : (is_string($general_bg) ? $general_bg : '');

/**
 * Estilos
 */
$estilos = get_sub_field('estilos');
$size = $estilos['size'];
$background = $estilos['background'];
$textColor = $estilos['text_color'];
$spaces = $estilos['spaces'];


$bg_clip = get_sub_field('video_de_fundo');
$bg_clip_url = is_array($bg_clip) ? ($bg_clip['url'] ?? '') : (is_string($bg_clip) ? $bg_clip : '');
$bg_clip_title = is_array($bg_clip) ? ($bg_clip['title'] ?? '') : '';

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

$id_fluid = '';
$id_container = '';

if ($size == "full" && $sectionTitle) {
    $id_fluid = "id='" . strtolower(sanitize_html_class($sectionTitle)) . "'";
}

if ($size != "full" && $sectionTitle) {
    $id_container = "id='" . strtolower(sanitize_html_class($sectionTitle)) . "'";
}
?>

<?php if ($size == "full" || $general_bg_url != "") : ?>
    <div <?php echo $id_fluid; ?> class="slider__section container-fluid container-fluid-slider g-0 <?php echo $background . $color; ?> <?php echo $pTop . $pBottom . $pStart . $pEnd . $mTop . $mBottom . $mStart . $mEnd; ?> <?php echo (!empty($general_bg_url) ? "slider__section--bg" : ""); ?>" style="background-image: url(<?php echo esc_url($general_bg_url); ?>); background-position: center; background-repeat: no-repeat; background-size: cover;">
    <?php endif; ?>
    <?php if ($size != "full") : ?>
        <div <?php echo $id_container; ?> class="slider__section container slide-container <?php echo $background . $color; ?> <?php echo $pTop . $pBottom . $pStart . $pEnd . $mTop . $mBottom . $mStart . $mEnd; ?> ">
        <?php endif; ?>

        <?php if ($sectionTitle) : ?>
            <div class="container">
                <div class="row">
                    <div class="col-12">
                        <div class="section-title mb-5 mx-auto <?php echo $not_after; ?>">
                            <h2 class="text-uppercase fs-4 unl-heading" style="<?php echo $bg_color; ?>"><?php echo $sectionTitle; ?></h2>
                        </div>
                    </div>
                </div>
            </div>
        <?php endif; ?>

        <?php if ($tipo == 'list-posts') : ?>
            <div class="container">
                <div class="row slide-list g-0 py-5 align-items-center w-100" style="<?php echo $bg_image . '' . $bg_color; ?>">
                    <?php
                    $index = 0;
                    foreach ($slides as $slide) :
                        if (!is_array($slide)) {
                            $index++;
                            continue;
                        }
                        $slide_bg_opts = isset($slide['opcoes_de_background']) && is_array($slide['opcoes_de_background']) ? $slide['opcoes_de_background'] : array();
                        $slide_bg_img = $slide_bg_opts['imagem_de_background'] ?? '';
                        $slide_bg_color = $slide_bg_opts['cor_do_background'] ?? '';
                        if ($slide_bg_img) {
                            $bg_image = 'background-image: url(' . $slide_bg_img . '); background-position: center; background-repeat: no-repeat; background-size: cover;';
                            $bg_color = 'background-color: transparent; ';
                            $not_after = 'not_after';
                        }
                        if ($slide_bg_color) {
                            $bg_color = 'background-color: ' . $slide_bg_color . '; ';
                        }
                        $colunas = isset($slide['grupo_colunas']['colunas']) && is_array($slide['grupo_colunas']['colunas']) ? $slide['grupo_colunas']['colunas'] : array();
                    ?>
                        <div class="col-12 col-sm-6 col-md-4 col-list mb-4 px-3">
                            <div class="inner-post post-list" style="height: 100%;">
                                <div class="inner-radius overflow-hidden" style="height: 100%;">
                                    <div class="thumbnail">
                                        <a href="<?php echo esc_url($slide['link_slide'] ?? '#'); ?>">
                                            <img src="<?php echo esc_url($slide['imagem']['sizes']['horizontal'] ?? ''); ?>" alt="<?php echo esc_attr($slide['imagem']['title'] ?? ''); ?>">
                                        </a>
                                    </div>
                                    <?php foreach ($colunas as $coluna) : ?>
                                        <div class="content-box">
                                            <div class="inner-content p-3" style="height: 100%; color: var(--black) !important;">
                                                <?php echo $coluna['content']; ?>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        </div>
                    <?php $index++;
                    endforeach; ?>
                </div>
            </div>
        <?php else : ?>

            <?php if ($bg_clip_url) : ?>
                <?php if (pathinfo($bg_clip_url, PATHINFO_EXTENSION) == 'gif') : ?>
                    <img src="<?php echo esc_url($bg_clip_url); ?>" alt="<?php echo esc_attr($bg_clip_title); ?>" class="slider__section--bg-clip">
                    <?php // Else if it's youtube add an iframe with the link 
                    ?>
                <?php elseif (strpos($bg_clip_url, 'youtube') !== false) : ?>
                    <iframe src="<?php echo esc_url($bg_clip_url); ?>" class="slider__section--bg-clip" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
                    <?php // Else if it's vimeo add an iframe with the link 
                    ?>
                <?php elseif (strpos($bg_clip_url, 'vimeo') !== false) : ?>
                    <iframe src="<?php echo esc_url($bg_clip_url); ?>" class="slider__section--bg-clip" frameborder="0" allow="autoplay; fullscreen" allowfullscreen></iframe>
                    <?php // Else if it's a video add a video tag 
                    ?>
                <?php else : ?>
                    <video autoplay muted loop playsinline preload="auto" class="slider__section--bg-clip">
                        <source src="<?php echo esc_url($bg_clip_url); ?>" type="video/mp4">
                    </video>
                <?php endif; ?>
            <?php endif; ?>

            <?php $index = 0;
            foreach ($slides as $slide) :
                if (!is_array($slide)) {
                    $index++;
                    continue;
                }
                $slide_bg_opts = isset($slide['opcoes_de_background']) && is_array($slide['opcoes_de_background']) ? $slide['opcoes_de_background'] : array();
                $slide_bg_img = $slide_bg_opts['imagem_de_background'] ?? null;
                $slide_bg_color = $slide_bg_opts['cor_do_background'] ?? '';
                if ($slide_bg_img && !$bg_clip_url) {
                    $slide_bg_banner = is_array($slide_bg_img) ? ($slide_bg_img['sizes']['banner-homepage'] ?? ($slide_bg_img['url'] ?? '')) : $slide_bg_img;
                    $bg_image = 'background-image: url(' . $slide_bg_banner . '); background-position: center; background-repeat: no-repeat; background-size: cover;';
                    $bg_color = 'background-color: transparent; ';
                    $not_after = 'not_after';
                }
                if ($slide_bg_color) {
                    $bg_color = 'background-color: ' . $slide_bg_color . '; ';
                }

                $link_slide = $slide['link_slide'] ?? '';
                $colunas = isset($slide['grupo_colunas']['colunas']) && is_array($slide['grupo_colunas']['colunas']) ? $slide['grupo_colunas']['colunas'] : array();
            ?>
                <div class="slide-index-<?php echo $index; ?> row slider g-0 py-5 align-items-center w-100" link_slide="<?php echo $link_slide; ?>" style="<?php echo $bg_image . '' . $bg_color; ?>">
                    <div class="col-12 ">
                        <div class="container">
                            <div class="slide__wrap row text-light">
                                <?php foreach ($colunas as $coluna) : ?>
                                    <div class="slide__wrap--content col-12 col-md-6 p-5" style="background: rgb(0 71 212 / 60%);">
                                        <?php echo $coluna['content']; ?>
                                        <?php if ($coluna['link']) { ?>
                                            <a class="btn btn__slider bg-gradient-green mt-4 py-3 px-5 radius-25 text-decoration-none" href="<?php echo $coluna['link']; ?>" target="_blank">
                                                <span class="me-3 text-white"><strong><?php echo __('Read more', 'unl'); ?></strong></span>
                                                <svg width="20" height="20" xmlns="http://www.w3.org/2000/svg" id="Camada_2" data-name="Camada 2" viewBox="0 0 35.2 58.16">
                                                    <defs>
                                                        <style>
                                                            .cls-1 {
                                                                fill: #fff;
                                                                stroke-width: 0px;
                                                            }
                                                        </style>
                                                    </defs>
                                                    <g id="Layer_3" data-name="Layer 3">
                                                        <path class="cls-1" d="M6.34,58.16c-1.52,0-3.05-.58-4.22-1.73-2.36-2.33-2.38-6.13-.05-8.49l18.65-18.88L1.77,10.26C-.58,7.92-.59,4.12,1.74,1.77c2.33-2.35,6.13-2.37,8.49-.03l23.2,23.03c2.35,2.33,2.37,6.12.04,8.48l-22.86,23.13c-1.17,1.19-2.72,1.78-4.27,1.78Z" />
                                                    </g>
                                                </svg>
                                            </a>
                                        <?php } ?>
                                    </div>
                                <?php endforeach; ?>
                                <?php if ($slide['imagem']) : ?>
                                    <div class="slide__wrap--image col-12 col-md-6">
                                        <img id="slide-image" class="slide__image" src="<?php echo $slide['imagem']['link']; ?>" alt="<?php echo $slide['imagem']['title']; ?>">
                                        <?php if ($link_slide) : ?>
                                            <a class="btn btn__slider bg-gradient-green mt-4 py-3 px-5 radius-25 text-decoration-none" href="<?php echo $link_slide; ?>" target="_blank">
                                                <span class="me-3 text-white"><strong><?php echo __('Read more', 'unl'); ?></strong></span>
                                                <svg width="20" height="20" xmlns="http://www.w3.org/2000/svg" id="Camada_2" data-name="Camada 2" viewBox="0 0 35.2 58.16">
                                                    <defs>
                                                        <style>
                                                            .cls-1 {
                                                                fill: #fff;
                                                                stroke-width: 0px;
                                                            }
                                                        </style>
                                                    </defs>
                                                    <g id="Layer_3" data-name="Layer 3">
                                                        <path class="cls-1" d="M6.34,58.16c-1.52,0-3.05-.58-4.22-1.73-2.36-2.33-2.38-6.13-.05-8.49l18.65-18.88L1.77,10.26C-.58,7.92-.59,4.12,1.74,1.77c2.33-2.35,6.13-2.37,8.49-.03l23.2,23.03c2.35,2.33,2.37,6.12.04,8.48l-22.86,23.13c-1.17,1.19-2.72,1.78-4.27,1.78Z" />
                                                    </g>
                                                </svg>
                                            </a>
                                        <?php endif; ?>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            <?php $index++;
            endforeach; ?>
        <?php endif; ?>

        </div>
        <?php if ($size == "full") : ?>
    </div>
<?php endif; ?>