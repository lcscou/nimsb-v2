<?php
$sectionTitle = get_sub_field('titulo_seccao');
$brackground = get_sub_field('brackground');
$text_color = get_sub_field('text_color');
$background_image = get_sub_field('background_image');
$background_color = get_sub_field('background_color');
$background_video = get_sub_field('background_video');
$titulo = get_sub_field('titulo');
$content = get_sub_field('content');
$link = get_sub_field('link');

?>

<div class="container-fluid container-fluid-call container-fluid-banner g-0 py-5 text-light">
    <div class="container container-banner">

        <?php

        $style = "";
        $video = '';
        if ($brackground) {
            if ($brackground == 'imagem' && $background_image) {
                $style = 'style="background-image: url(' . $background_image . '); background-size: cover;"';
            } elseif ($brackground == 'cor' && $background_color) {
                $style = 'style="background-color: ' . $background_color . ';"';
            } elseif ($brackground == 'video' && $background_video) {
                $style = 'style="height:' . $background_video['height'] . 'px;"';

                if($titulo || $content) {
                    $video .= '<div class="video" style="position:absolute; top:0; left: 0; width: 100%; min-height:' . $background_video['height'] . 'px;">';
                }else{
                    $video .= '<div class="video" style="padding:56.25% 0 0 0;position:relative; top:0; left: 0; min-height:' . $background_video['height'] . 'px;">';
                }
                    $video .= '<video class="top-0 start-0" style="position:absolute;top:0;left:0;width:100%;height:100%;" muted autoplay loop>';
                        $video .= '<source src="' . $background_video['url'] . '" type="' . $background_video['mime_type'] . '">';
                        $video .= '<source src="movie.ogg" type="video/ogg">';
                    $video .= '</video> ';
                $video .= '</div>';
            }
        }
        
        ?>

        <!--Call to Actions Repeater-->
        <div class="row">
            <?php if($titulo || $content) { ?>
                <div class="banner-col position-relative col-12 p-5" <?php echo $style; ?>>
                    <div class="content position-relative c-<?php echo $text_color; ?>" style="max-width: 600px; z-index: 2;">
                        <h2 class="title-g"><?php echo $titulo; ?></h2>
                        <?php echo $content; ?>
                        <?php if ($link) { ?>
                            <div class="bottom-destaque botoes mt-5 d-flex justify-content-between mt-4 align-items-end">
                                <a href="<?php echo $link; ?>" class="btn-more px-5 py-3 d-block border border-white c-white text-decoration-none fw-bold radius-25"><?php echo __('Ler mais', 'unl'); ?></a>
                            </div>
                        <?php } ?>
                    </div>

                    <?php if($brackground == 'video' && $background_video){ ?>
                        <!-- <div class="banner-col col-12"> -->
                            <?php  echo $video; ?>
                        <!-- </div> -->
                    <?php } ?>
                </div>
            <?php } elseif($brackground == 'imagem' && $background_image){ ?>
                <div class="banner-col col-12">
                    <?php if($link){ ?>
                        <a href="<?php echo $link; ?>"><img src="<?php echo $background_image; ?>" alt="Banner"></a>
                    <?php } else { ?> 
                        <img src="<?php echo $background_image; ?>" alt="Banner">
                    <?php } ?>
                </div>
            <?php } else { ?>

                <?php if($brackground == 'video' && $background_video){ ?>
                    <!-- <div class="banner-col col-12"> -->
                        <?php echo $video; ?>
                    <!-- </div> -->
                <?php } ?>
            <?php } ?>
        </div>


    </div>
</div>

<!-- 
<div><iframe src="https://player.vimeo.com/video/905272127?h=a01c2ab0cf&amp;badge=0&amp;autopause=0&amp;player_id=0&amp;app_id=58479" frameborder="0" allow="autoplay; fullscreen; picture-in-picture" style="position:absolute;top:0;left:0;width:100%;height:100%;" title="“São os inúmeros os desafios de quem vive com falência intestinal”"></iframe></div><script src="https://player.vimeo.com/api/player.js"></script> -->