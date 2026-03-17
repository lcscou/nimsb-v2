<?php
$background_image = get_sub_field('background_image');
$photo = get_sub_field('photo');
$content = get_sub_field('content');
$bg_image = "";

if ($background_image) {
    $bg_image = ' style="background-image: url(' . wp_get_attachment_image_url($background_image['ID']) . '); background-size: cover; background-position: center;"';
    $bg_color = ' style="background-color: #000;"';
    $style_content = ' style="color: #000; padding-left: 100px;"';
    $py = ' py-5';
    
} else {
    
    $py = ' py-0';
    $style_content = ' style="padding-left: 100px;"';
}

?>

<div class="container-fluid container-fluid-quote g-0 py-5" <?php echo $bg_image; ?>>

    <div class="container container-quote <?php echo $py; ?>">
        <div class="row align-items-center <?php echo $py; ?>">
            <div class="col-12 col-md-9 mx-auto <?php echo $py; ?>">
                <?php if ($photo) { ?>
                <div class="row align-items-center py-3 px-4 ps-0 row-bg position-relative">
                    <div class="col-auto">
                        <div class="photo-quote"><img src="<?php echo wp_get_attachment_image_url($photo['ID']); ?>" alt="<?php echo $photo['title']; ?>"></div>
                    </div>
                <?php }else{ ?>
                <div class="row align-items-center py-3 px-4 ps-0 position-relative">
                <?php } ?>
                    <div class="col col-content-quote position-relative" <?php echo $style_content; ?>>
                        <?php if ($content) { ?>
                            <?php echo $content; ?>
                        <?php } ?>
                    </div>
                </div>
            </div>
        </div>


    </div>
</div>

<style>
    /* .container-fluid-quote{

        overflow: hidden;
    } */
    .col-content-quote::after {

        content: url('<?php echo get_home_url(); ?>/wp-content/uploads/2023/12/aspas.svg');
        position: absolute;
        left: 20px;
        top: 0;
    }
</style>