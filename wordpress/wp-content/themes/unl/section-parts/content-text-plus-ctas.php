<?php
$text = get_sub_field('text_text_ctas');
$cta = get_sub_field('buttons_text_ctas');
$background_color = get_sub_field('background_color');
$ctas_title = get_sub_field('title_for_ctas_section');
$ctas_text = get_sub_field('text_for_ctas_section');
$ctas_video = get_sub_field('video_for_ctas_section');
?>

<section class="text-plus-ctas container-fluid" style="background-color: <?php echo esc_attr($background_color); ?>">
    <div class="container col-12 col-md-10 mx-auto">
        <div class="row">
            <?php if ($text) : ?>
                <div class="text-plus-ctas__wrapper my-3">
                    <?php echo wp_kses($text, array(
                        'p' => array('style' => array()),
                        'h6' => array('style' => array()),
                        'h5' => array('style' => array()),
                        'h4' => array('style' => array()),
                        'h3' => array('style' => array()),
                        'h2' => array('style' => array()),
                        'h1' => array('style' => array()),
                        'strong' => array('style' => array()),
                        'em' => array('style' => array()),
                        'span' => array('style' => array()),
                        'ul' => array('style' => array()),
                        'ol' => array('style' => array()),
                        'li' => array('style' => array()),
                        'a' => array(
                            'href' => array(),
                            'title' => array(),
                            'target' => array(),
                            'rel' => array(),
                            'class' => array(),
                            'style' => array()
                        )
                    )); ?>
                </div>
            <?php endif; ?>

            <?php if ($cta) : ?>
                <div class="text-plus-ctas__buttons py-5 px-3 px-md-5 mx-auto">
                    <div class="text-plus-ctas__buttons-content col-12 col-md-6">
                        <?php if ($ctas_title) : ?>
                            <h2 class="text-plus-ctas__title text-blue mb-0 py-2 unl-heading"><?php echo esc_html($ctas_title); ?></h2>
                        <?php endif; ?>

                        <?php if ($ctas_text) : ?>
                            <div class="text-plus-ctas__text col-md-8 text-blue mb-0 py-2"><?php echo wp_kses_post($ctas_text); ?></div>
                        <?php endif; ?>
                        <div class="text-plus-ctas__buttons--wrapper d-flex col-12 col-md-8 py-2">
                            <?php foreach ($cta as $button) : ?>
                                <a href="<?php echo esc_url($button['link']['url']); ?>"
                                    class="btn btn__purple text-plus-ctas__btn<?php echo esc_attr($button['style']); ?>"
                                    target="<?php echo esc_attr($button['link']['target']); ?>">
                                    <?php echo esc_html($button['link']['title']); ?>
                                    <svg class="btn__arrow" xmlns="http://www.w3.org/2000/svg" width="13" height="19" viewBox="0 0 17 32" fill="none">
                                        <path d="M1 31L16 16" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                        <path d="M16 16L1.00001 1" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                    </svg>
                                </a>

                            <?php endforeach; ?>
                        </div>
                    </div>
                    <div class="text-plus-ctas__buttons-video col-12 col-md-6">
                        <?php if ($ctas_video) : ?>
                            <!-- <video width="100%" height="100%" controls>
                                <source src="<?php //echo esc_url($ctas_video); 
                                                ?>" type="video/mp4">
                                Your browser does not support the video tag.
                            </video> -->
                            <?php echo $ctas_video; ?>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>