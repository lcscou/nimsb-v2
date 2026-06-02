<?php
$title = get_sub_field('title');
$subtitle = get_sub_field('subtitle');
$image = get_sub_field('background_image');
$content = get_sub_field('content');
?>

<section class="header-block container-fluid">
    <div class="container col-12 mx-auto bg-container-banner bg-white" style="box-shadow: 0px 0px 32px rgba(0, 0, 0, .2);">
        <div class="row banner-bg-text" style="background-image: url('<?php echo $image['url']; ?>'); background-position: center;">
            <div class="header-block__wrapper py-5 px-4">
                <?php if ($title) : ?>
                    <h1 class="title header-block__title title-g text-blue my-3 font-video spacing-5 unl-heading">
                        <?php echo $title; ?>
                    </h1>
                <?php endif; ?>

                <?php if ($subtitle) : ?>
                    <div class="header-block__subtitle text-blue font-video spacing-5 unl-subheading">
                        <?php echo wp_kses($subtitle, array(
                            'p' => array('style' => array()),
                            'h6' => array('style' => array()),
                            'h5' => array('style' => array()),
                            'h4' => array('style' => array()),
                            'h3' => array('style' => array()),
                            'h2' => array('style' => array()),
                            'h1' => array('style' => array()),
                            'strong' => array('style' => array()),
                            'em' => array('style' => array()),
                            'span' => array('style' => array())
                        )); ?>
                    </div>
                <?php endif; ?>

            </div>
        </div>
        <?php if ($content) : ?>
            <div class="row px-4 py-5 text-blue">
                <div class="col-12 g-0">
                    <?php echo $content; ?>
                </div>
            </div>
        <?php endif; ?>
    </div>
</section>