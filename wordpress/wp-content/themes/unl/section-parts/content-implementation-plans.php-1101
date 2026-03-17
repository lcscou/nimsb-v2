<?php

$background = get_sub_field('background_color');
$intro_text = get_sub_field('intro_text');
$plans = get_sub_field('plan');

?>
<div class="container-fluid implementation-plans <?php echo $background ? 'back-' . $background : ''; ?>">
    <div class="container implementation-plans-container">
        <div class="scrollbar">
            <h3 class="implementation-plans__title"><?php echo esc_html($intro_text); ?></h3>
    
            <ul class="implementation-plans__list">
                <?php foreach ($plans as $key => $plan) { ?>
                    <li class="implementation-plans__item">
                        <h4 class="implementation-plans__item-title"><?php echo esc_html($plan['plan_title']); ?></h4>
                        <div class="implementation-plans__item-content">
                            <?php echo wp_kses_post($plan['plan_text']); ?>
                        </div>
                    </li>
                <?php } ?>
            </ul>
        </div>
    </div>
</div>