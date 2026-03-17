<?php

/**
 * The template for displaying the footer
 *
 * Contains the closing of the #content div and all content after.
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package UNL
 */

$general = get_field('general', 'option');
$bg_hf = $general['hf_background_color'];
if ($bg_hf) {
    $background_hf_color = "style='background-color: #0047d4; box-shadow: 0px -10px 70px rgba(0, 0, 0, .5);'";
} else {
    $background_hf_color = "";
}


$footer_1 = get_field('footer_1', 'option');
$footer_2 = get_field('footer_2', 'option');
$footer_info = get_field('footer_info', 'option');
if (!is_array($footer_info)) {
    $footer_info = array();
}

$social_twitter = $footer_info['twitter'] ?? '';
$social_linkedin = $footer_info['linkedin'] ?? '';
$social_facebook = $footer_info['facebook'] ?? '';
$social_instagram = $footer_info['instagram'] ?? '';
$social_youtube = $footer_info['youtube'] ?? '';
$social_bluesky = $footer_info['bluesky'] ?? '';

?>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.10.2/dist/umd/popper.min.js" integrity="sha384-7+zCNj/IqJ95wo16oMtfsKbZ9ccEh31eOz1HGyDuCQ6wgnyJNSYdrPa03rtR1zdB" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.min.js" integrity="sha384-QJHtvGhmr9XOIpI6YVutG+2QOK9T+ZnN4kzFN1RtK3zEFEIsxhlmWl5/YESvpZ13" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/simple-parallax-js@5.6.1/dist/simpleParallax.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.10.1/browser/overlayscrollbars.browser.es6.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const { OverlayScrollbars } = OverlayScrollbarsGlobal;
    
    // Shared options for vertical-only scrollbars
    var verticalOnlyOptions = {
        overflow: {
            x: 'hidden',
            y: 'scroll'
        },
        scrollbars: {
            theme: 'os-theme-light',
            autoHide: 'never',
            visibility: 'auto'
        }
    };
    
    // Expose globally for popup - to update scrollbars when popup opens
    window.updateOverlayScrollbars = function(el) {
        if (!el) return null;
        var instance = OverlayScrollbars(el);
        if (instance) {
            // Force update to recalculate dimensions
            instance.update(true);
        }
        return instance;
    };
    
    // Initialize on scrollbar, container-scroll, popup, team, and positions lists with vertical scrollbar only
    document.querySelectorAll('.scrollbar, .container-scroll, .popup__content .popup__text, .team-member__content, .panel-positions').forEach(function(el) {
        OverlayScrollbars(el, verticalOnlyOptions);
    });
});
</script>



<footer id="colophon" class="site-footer container-fluid text-light" <?php echo $background_hf_color; ?>>
    <div class="row logos px-2 px-md-5 pt-5 pb-2 align-items-center justify-content-between">
        <?php if ($footer_1) : $col_number = []; ?>
            <?php $count = '';
            foreach ($footer_1 as $content_f1) : $count++;
                $col_number[] = $count;
            endforeach; ?>
            <?php foreach ($footer_1 as $content_footer1) : ?>
                <?php $n = 12 / end($col_number); ?>
                <!-- <div class="col-6 col-sm-4 col-md-3 col-xl-<?php //echo $n; 
                                                                ?> text-center"> -->
                <div class="col-6 col-sm-4 col-md-3 col-xl-auto text-center">
                    <?php echo $content_footer1['content']; ?>
                </div>
            <?php endforeach;  ?>
        <?php endif;  ?>
    </div>
    <hr>
    <div class="row px-2 px-md-5 py-3 justify-content-between site-footer__bottom">
        <div class="col-12">
            <!-- <img src="/wp-content/uploads/2024/03/nova-logo-branco.svg" alt="UNL"> -->
            <div class="info-footer my-4">
                <?php if ($footer_info['ativar_footer_contacto'] == 1) : ?>
                    <?php echo $footer_info['contacto']; ?>
                <?php endif; ?>
                <?php if ($social_twitter || $social_linkedin || $social_facebook || $social_instagram || $social_youtube || $social_bluesky) : ?>
                    <div class="social-network d-flex flex-wrap justify-content-center">
                        <?php if ($social_linkedin) : ?>
                            <a class="me-3" href="<?php echo esc_url($social_linkedin); ?>" target="_blank"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512"><!--!Font Awesome Free 6.5.1 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2024 Fonticons, Inc.-->
                                    <path fill="#0039b4" d="M100.3 448H7.4V148.9h92.9zM53.8 108.1C24.1 108.1 0 83.5 0 53.8a53.8 53.8 0 0 1 107.6 0c0 29.7-24.1 54.3-53.8 54.3zM447.9 448h-92.7V302.4c0-34.7-.7-79.2-48.3-79.2-48.3 0-55.7 37.7-55.7 76.7V448h-92.8V148.9h89.1v40.8h1.3c12.4-23.5 42.7-48.3 87.9-48.3 94 0 111.3 61.9 111.3 142.3V448z" />
                                </svg></a>
                        <?php endif; ?>
                        <?php if ($social_youtube) : ?>
                            <a class="me-3" href="<?php echo esc_url($social_youtube); ?>" target="_blank">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 576 512"><!--!Font Awesome Free 6.7.2 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2025 Fonticons, Inc.--><path fill="#0039b4" d="M549.7 124.1c-6.3-23.7-24.8-42.3-48.3-48.6C458.8 64 288 64 288 64S117.2 64 74.6 75.5c-23.5 6.3-42 24.9-48.3 48.6-11.4 42.9-11.4 132.3-11.4 132.3s0 89.4 11.4 132.3c6.3 23.7 24.8 41.5 48.3 47.8C117.2 448 288 448 288 448s170.8 0 213.4-11.5c23.5-6.3 42-24.2 48.3-47.8 11.4-42.9 11.4-132.3 11.4-132.3s0-89.4-11.4-132.3zm-317.5 213.5V175.2l142.7 81.2-142.7 81.2z"/></svg>
                            </a>
                        <?php endif; ?>
                        <?php if ($social_bluesky) : ?>
                            <a class="me-3" href="<?php echo esc_url($social_bluesky); ?>" target="_blank">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512"><!--!Font Awesome Free 6.7.2 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2025 Fonticons, Inc.--><path fill="#0039b4" d="M111.8 62.2C170.2 105.9 233 194.7 256 242.4c23-47.6 85.8-136.4 144.2-180.2c42.1-31.6 110.3-56 110.3 21.8c0 15.5-8.9 130.5-14.1 149.2C478.2 298 412 314.6 353.1 304.5c102.9 17.5 129.1 75.5 72.5 133.5c-107.4 110.2-154.3-27.6-166.3-62.9l0 0c-1.7-4.9-2.6-7.8-3.3-7.8s-1.6 3-3.3 7.8l0 0c-12 35.3-59 173.1-166.3 62.9c-56.5-58-30.4-116 72.5-133.5C100 314.6 33.8 298 15.7 233.1C10.4 214.4 1.5 99.4 1.5 83.9c0-77.8 68.2-53.4 110.3-21.8z"/></svg>
                            </a>
                        <?php endif; ?>
                        <?php if ($social_facebook) : ?>
                            <a class="me-3" href="<?php echo esc_url($social_facebook); ?>" target="_blank"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 320 512"><!--!Font Awesome Free 6.5.1 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2024 Fonticons, Inc.-->
                                    <path fill="#0039b4" d="M80 299.3V512H196V299.3h86.5l18-97.8H196V166.9c0-51.7 20.3-71.5 72.7-71.5c16.3 0 29.4 .4 37 1.2V7.9C291.4 4 256.4 0 236.2 0C129.3 0 80 50.5 80 159.4v42.1H14v97.8H80z" />
                                </svg></a>
                        <?php endif; ?>
                        <?php if ($social_instagram) : ?>
                            <a class="me-3" href="<?php echo esc_url($social_instagram); ?>" target="_blank"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512"><!--!Font Awesome Free 6.5.1 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2024 Fonticons, Inc.-->
                                    <path fill="#0039b4" d="M224.1 141c-63.6 0-114.9 51.3-114.9 114.9s51.3 114.9 114.9 114.9S339 319.5 339 255.9 287.7 141 224.1 141zm0 189.6c-41.1 0-74.7-33.5-74.7-74.7s33.5-74.7 74.7-74.7 74.7 33.5 74.7 74.7-33.6 74.7-74.7 74.7zm146.4-194.3c0 14.9-12 26.8-26.8 26.8-14.9 0-26.8-12-26.8-26.8s12-26.8 26.8-26.8 26.8 12 26.8 26.8zm76.1 27.2c-1.7-35.9-9.9-67.7-36.2-93.9-26.2-26.2-58-34.4-93.9-36.2-37-2.1-147.9-2.1-184.9 0-35.8 1.7-67.6 9.9-93.9 36.1s-34.4 58-36.2 93.9c-2.1 37-2.1 147.9 0 184.9 1.7 35.9 9.9 67.7 36.2 93.9s58 34.4 93.9 36.2c37 2.1 147.9 2.1 184.9 0 35.9-1.7 67.7-9.9 93.9-36.2 26.2-26.2 34.4-58 36.2-93.9 2.1-37 2.1-147.8 0-184.8zM398.8 388c-7.8 19.6-22.9 34.7-42.6 42.6-29.5 11.7-99.5 9-132.1 9s-102.7 2.6-132.1-9c-19.6-7.8-34.7-22.9-42.6-42.6-11.7-29.5-9-99.5-9-132.1s-2.6-102.7 9-132.1c7.8-19.6 22.9-34.7 42.6-42.6 29.5-11.7 99.5-9 132.1-9s102.7-2.6 132.1 9c19.6 7.8 34.7 22.9 42.6 42.6 11.7 29.5 9 99.5 9 132.1s2.7 102.7-9 132.1z" />
                                </svg></a>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
        <div class="col-12 copy-menu d-flex flex-column justify-content-between">
            <p>Views and opinions expressed are, however, those of the author(s) only and do not necessarily reflect those of the European Union or European Research Executive Agency (REA). Neither the European Union nor the granting authority can be held responsible for them.</p>
            <p class="mb-3 mb-sm-0 text-uppercase" style="font-size: .9rem;"> © NOVA ISB <?php echo date('Y'); ?> - All rights reserved</p>
        </div>
    </div>
</footer><!-- #colophon -->
</div><!-- #page -->

<?php wp_footer(); ?>

</body>

</html>