<?php
$sectionTitle = get_sub_field('titulo_seccao');
$centered_text = get_sub_field('texto_centrado');
$call_to_actions = get_sub_field('call_to_action');
$background = get_sub_field('background');
$template = get_sub_field('template');
$call_list = get_sub_field('call_to_actions');
$link = null;
$btn_plus = '';

$btn_icon = get_home_url() . '/wp-content/uploads/2024/01/btn-plus.svg';


// if( $background === 'white') {
//     $bg_color = 'bg-white';
// } else if ($background === 'blue-gradient') {
//     $bg_color = 'gadrient';
// } else {
//     $bg_color = 'bg-blue';
// }

$bg_color      = '';
$section_style = '';

if ($background) {
    switch ($background) {
        case 'white':
            $bg_color = 'bg-white';
            break;
        case 'bg-malha-white':
            $bg_color = 'bg-malha-white';
            break;
        case 'bg-malha-blue':
            $bg_color = 'bg-malha-blue';
            break;
        case 'media':
            $bg_color = 'bg-media';
            $section_bg_image = get_sub_field('section_background_image');
            $bg_image_url = '';
            if (is_array($section_bg_image) && !empty($section_bg_image['url'])) {
                $bg_image_url = $section_bg_image['url'];
            } elseif (is_numeric($section_bg_image)) {
                $bg_image_url = wp_get_attachment_image_url($section_bg_image, 'full');
            } elseif (is_string($section_bg_image)) {
                $bg_image_url = $section_bg_image;
            }
            if ($bg_image_url) {
                $section_style = ' style="background-image: url(\'' . esc_url($bg_image_url) . '\'); background-size: cover; background-position: center; background-repeat: no-repeat;"';
            }
            break;
        default:
            $bg_color = 'bg-blue';
    }
}
?>
<section class="<?php echo ($link || $template != 'images') ? 'call__section' : ''; ?> container-fluid <?php echo $bg_color; ?> py-5" <?php echo $section_style; ?>>
    <div class="container container-call call-container <?php echo $template; ?>">


        <!--Section Title-->
        <?php if ($sectionTitle) : ?>
            <div class="row">
                <div class="col-12">
                    <div class="section-title mb-3">
                        <h2 class="text-uppercase title-g  text-white unl-heading unl-heading-call-to-action <?php echo $bg_color === 'white' ? '' : 'call__title text-blue mx-auto'; ?> <?php echo $centered_text ? 'd-block text-center' : ''; ?>"><?php echo $sectionTitle; ?></h2>
                    </div>
                </div>
            </div>
        <?php endif; ?>



        <?php if ($call_list) { ?>
            <div class="row call-repeater mt-3 gap-5 gap-md-0">

                <?php
                $count_call = 0;
                $count_arr = [];
                foreach ($call_list as $calls) :
                    $count_call++;
                    $count_arr[] =  $count_call;
                endforeach;

                // array_unique($count_arr);
                ?>


                <?php foreach ($call_list as $call) {
                    //setup_postdata($call); 
                ?>
                    <!--Variables-->
                    <?php
                    $background_color = get_field('cor_de_background', $call);
                    $titulo = get_the_title($call);
                    $is_news = get_post_type($call) === 'news';
                    $news_list_image = $is_news ? unl_get_news_list_image('call_to_action', array('class' => 'img-bg-col', 'alt' => $titulo), $call) : '';
                    $background_image = $is_news ? $news_list_image : wp_get_attachment_image_src(get_post_thumbnail_id($call), "call_to_action");
                    $raw_excerpt = get_the_excerpt($call);
                    $content = '';
                    if (!empty($raw_excerpt)) {
                        $content = wp_kses_post(wpautop(wp_trim_words($raw_excerpt, 20, '...')));
                    }
                    $link = get_field('link', $call);
                    // $link_url = is_array($link) ? ($link['url'] ?? get_the_permalink($call)) : (is_string($link) ? $link : get_the_permalink($call));
                    $link_url =  get_the_permalink($call);
                    $link_target = is_array($link) ? ($link['target'] ?? '_self') : '_self';

                    $size_arr = end($count_arr);

                    if (intval($size_arr) == 0) {
                        $size_col = 12;
                    } elseif (intval($size_arr) == 1) {
                        $size_col = 6;
                    } elseif (intval($size_arr) == 2) {
                        $size_col = 4;
                    } elseif (intval($size_arr) == 3 || $size_arr > 3) {
                        $size_col = 3;
                    }

                    ?>

                    <?php if ($template == 'images') : $image = get_field('image_call_to_actions', $call); ?>

                        <div class="col-12 col-xl-6 mb-4">
                            <div class="inner-call-images position-relative">
                                <?php if (!get_field('desabilitar_link', $call)) : ?>
                                    <a class="d-block position-relative" href="<?php echo get_the_permalink($call); ?>">
                                    <?php endif; ?>
                                    <?php if ($image) : ?>
                                        <img class="w-100" src="<?php echo $image['sizes']['call_to_action_images']; ?>" alt="<?php echo $image['title']; ?>">
                                    <?php elseif ($is_news) : ?>
                                        <?php echo unl_get_news_list_image('call_to_action_images', array('class' => 'w-100', 'alt' => $titulo), $call); ?>
                                    <?php else : ?>
                                        <?php echo get_the_post_thumbnail($call, 'call_to_action_images'); ?>
                                    <?php endif; ?>
                                    <div class="content-call">
                                        <div class="inner-content-call">
                                            <h3 class="text-white text-uppercase fw-bold unl-card-heading"><?php echo get_the_title($call); ?></h3>
                                            <?php
                                            $subtitle = get_field('subtitle', $call);
                                            echo $subtitle ? '<p class="text-white mb-0 font-video fs-5 unl-card-subheading">' . $subtitle . '</p>' : '';
                                            ?>
                                        </div>
                                    </div>
                                    <?php if (!get_field('desabilitar_link', $call)) : ?>
                                    </a>
                                <?php endif; ?>
                            </div>
                        </div>

                    <?php else : ?>
                        <div class="call-col col-12 col-sm-6 col-xl-<?php echo $size_col ?> mb-0 mb-md-3">
                            <a class=" call__card--link d-block text-decoration-none" href="<?php echo esc_url($link_url); ?>" style="height: 100%;" target="<?php echo esc_attr($link_target); ?>">
                                <?php if ($background_image) : ?>
                                    <div class="call-before-bg-img">
                                        <div class="inner-container call-bg-image position-relative d-block">
                                            <?php if ($is_news) : ?>
                                                <?php echo $background_image; ?>
                                            <?php else : ?>
                                                <img class="img-bg-col" src="<?php echo $background_image[0]; ?>" alt="<?php echo $titulo; ?>">
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                    <div class="content py-3 px-2 <?php echo $background == 'bg-malha-white' ? 'bg-blue' : ''; ?> ">

                                        <?php if ($titulo) : ?>
                                            <h3 class="call__card--title fs-6 unl-card-heading h-fit "><?php echo $titulo; ?></h3>
                                        <?php endif; ?>
                                    </div>
                                <?php else :  ?>
                                    <div class="inner-container position-relative d-block <?php echo $template; ?>">
                                        <div class="content  bg-white">
                                            <?php if (!empty($content)) : ?>
                                                <?php echo $content; ?>
                                            <?php endif; ?>
                                            <?php if ($titulo) : ?>
                                                <span class="fs-6 fw-bold c-green unl-card-heading"><?php echo $titulo; ?></span>
                                            <?php endif; ?>
                                        </div>
                                        <?php echo $btn_plus; ?>
                                    </div>
                                <?php endif; ?>
                            </a>
                        </div>
                    <?php endif; ?>
                <?php  }  ?>
            </div>
        <?php } ?>
    </div>
</section>