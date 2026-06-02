<?php
$newsletter = get_sub_field('ativar_newsletter');


?>

<!--Call to Actions Repeater-->
<?php if ($newsletter == 1) { ?>

    <div class="container-fluid container-fluid-col container-fluid-col g-0 py-5 bg-gray-2">
        <div class="container container-col col-container">
            <div class="row col-repeater">
                <div class="col-12 col-md-10 mx-auto">
                    <div class="row align-items-center">
                        <div class="col-12 col-md-5">
                            <h2 class="fw-bold c-black unl-heading"><?php echo __('Subscrever newsletter', 'unl'); ?></h2>
                            <p class="mb-0 fs-4 c-black unl-subheading"><?php echo __('Lorem ipsum dolor sit amet', 'unl'); ?></p>
                        </div>
                        <div class="col-12 col-md-7">
                            <?php if (is_active_sidebar('newsletter')) : ?>
                                <?php dynamic_sidebar('newsletter'); ?>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

<?php } ?>