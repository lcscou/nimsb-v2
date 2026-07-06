<?php
$intro_text = get_sub_field('intro_text');
$cards = get_sub_field("cards");
$programs = get_sub_field("innovation_programs");
$innovation_program = get_sub_field("innovation_program");
?>

<section id="towards-innovation" class="innovation-page container-fluid">
    <div class="row">
        <div class="w-100">
            <div class="innovation-page__container container" style="color: var(--dark-blue); ">
                <?php if($intro_text) : ?>
                    <div class="innovation-page__intro">
                        <?php echo wp_kses($intro_text, array('p' => array(), 'h6' => array(), 'h5' => array(), 'h4' => array(), 'h3' => array(), 'h2' => array(), 'h1' => array(), 'strong' => array(), 'em' => array())); ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>


<?php if ($cards) : ?>
<section id="venture-as-taget-phases" class="innovation-page__phases container-fluid bg-white">
        <div class="row">
            <div class="container">
                <div class="innovation-page__phases--wrapper container">
                    <div class="phases__main-title fs-4"><?php echo wp_kses($cards["main_title"], array('p' => array(), 'h6' => array(), 'h5' => array(), 'h4' => array(), 'h3' => array(), 'h2' => array(), 'h1' => array(), 'strong' => array(), 'em' => array(), 'span' => array())); ?></div>
                    <div class="phases__container d-flex w-100">
                        <?php foreach ($cards["card"] as $card) : ?>
                            <div class="phase d-flex w-100">
                                <div class="col-12 col-md-10  phase__text-wrapper">
                                    <h3 class="phase__title" style="font-weight: 600;"><?php echo esc_html($card["title"]); ?></h3>
                                    <h4 class="phase__subtitle"><?php echo esc_html($card["subtitle"]); ?></h4>
                                    <div class="phase__text">
                                        <?php echo $card["text"]; ?>
                                        <?php //echo wp_kses($card["text"], array('p' => array(), 'h6' => array(), 'h5' => array(), 'h4' => array(), 'h3' => array(), 'h2' => array(), 'h1' => array(), 'strong' => array(), 'em' => array(), 'ul' => array(), 'ol' => array(), 'li' => array())); ?>
                                    </div>
                                </div>
                                <div class="col-12 col-md-2 phase__img-wrapper">
                                    <img class="phase__icon" src="<?php echo esc_attr($card["icon"]["url"]); ?>" alt="<?php echo esc_attr($card["icon"]["alt"]); ?>">
                                </div>
                            </div>

                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>

</section>
<?php endif; ?>

<?php if ($programs) : ?>
<section id="venture-as-innovation-training-programs" class="programs container-fluid">
        <div class="row">
            <div class="container">
                <div class="programs__wrapper container">
                    <?php if( $programs["title"] ) : ?>
                    <div class="programs__main-title fs-4"><?php echo $programs["title"]; //echo wp_kses($programs["title"], array('p' => array(), 'h6' => array(), 'h5' => array(), 'h4' => array(), 'h3' => array(), 'h2' => array(), 'h1' => array(), 'strong' => array(), 'em' => array(), 'span' => array())); ?></div>
                    <?php endif; ?>
                    <?php if( $programs["intro_text"] ) : ?>
                    <div class="programs__text">
                        <?php echo $programs["intro_text"]; //echo wp_kses($programs["intro_text"], array('p' => array(), 'h6' => array(), 'h5' => array(), 'h4' => array(), 'h3' => array(), 'h2' => array(), 'h1' => array(), 'strong' => array(), 'em' => array())); ?>
                    </div>
                    <?php endif; ?>
                    <?php if( $programs["schematics"] ) : ?>
                        <div class="schematics">
                            <?php echo $programs["schematics"]; //echo wp_kses($programs["schematics"], array('p' => array(), 'h6' => array(), 'h5' => array(), 'h4' => array(), 'h3' => array(), 'h2' => array(), 'h1' => array(), 'strong' => array(), 'em' => array(), 'span' => array(), 'img' => array('src' => array(), 'alt' => array(), 'width' => array(), 'height' => array(), 'align' => array()))); ?>
                        </div>
                    <?php endif; ?>
                    
                </div>
            </div>
        </div>

</section>
<?php endif; ?>

<?php if ($innovation_program) : ?>
<section class="program-details container-fluid">
    <div class="row">
        <div class="program-details__container container">
            <?php foreach ($innovation_program as $program) : ?>
            <div class="program-details__wrapper container">
                <div class="program-icon-text d-flex">
                    <?php if( $program["icon"] ) : ?>
                    <div class="program__icon">
                        <img src="<?php echo esc_attr($program["icon"]["url"]);?>" alt="<?php echo esc_attr($program["icon"]["alt"]);?>">
                    </div>
                    <?php endif; ?>
                    <?php if($program["title"] && $program["subtitle"]) : ?>
                    <div class="program__text--wrapper">
                        <h3 class="program__title fs-4" style="font-weight: 600;">
                            <?php echo esc_html($program["title"]); ?>
                        </h3>
                        <h4 class="program__subtitle fs-4">
                            <?php echo esc_html($program["subtitle"]); ?>
                        </h4>
                    </div>
                    <?php endif; ?>
                </div>
                <div class="program__detailed-text">
                    <?php echo $program["text"]; //echo wp_kses($program["text"], array('p' => array(), 'h6' => array(), 'h5' => array(), 'h4' => array(), 'h3' => array(), 'h2' => array(), 'h1' => array(), 'strong' => array(), 'em' => array(), 'span' => array(), 'img' => array('src' => array(), 'alt' => array(), 'width' => array(), 'height' => array(), 'align' => array()))); ?>
                </div>
                
                
            </div>
            <?php endforeach ; ?>
        </div>
    </div>

</section>
<?php endif; ?>