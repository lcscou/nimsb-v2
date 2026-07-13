<?php

$content = get_sub_field('content');
$link_our_work = get_sub_field('link_our_work');
$link_education_and_training = get_sub_field('link_education_and_training');
$link_innovation = get_sub_field('link_innovation');
$link_get_involved = get_sub_field('link_get_involved');
?>

<section class="bg-blue bg-malha py-5">
    <div class="container-fluid px-5  ">
        <div class="row  gx-5 ">
            <div style="max-width: 1200px; margin: 0 auto;" class="col-12  text-light text-center d-flex flex-column justify-content-center align-items-center mb-5">
                <?php echo $content; ?>
            </div>
            <div class="col-12 ">
                <div class="d-flex flex-column flex-sm-row  justify-content-center align-items-center gap-3">
                    <a href="<?php echo $link_our_work['url']; ?>"
                        style="height:fit-content; color: white; text-decoration: none; width: 200px;     z-index: 9;"
                        class="lottie-hover-trigger d-flex flex-column justify-content-center align-items-center">
                        <lottie-player loop speed="0.6"
                            style="border: 1px solid white; width: 120px; height: 120px; aspect-ratio: 1 / 1; padding: 30px; border-radius: 30px;"
                            src="<?php echo get_asset('icon-motions/motion-our-work-v2.json'); ?>"
                            loop="true"></lottie-player>
                        <div class="d-flex justify-content-center">
                            <span style="width: 1px; height: 40px; display: inline-block; background-color: white;"></span>
                        </div>
                        <h5
                            style="letter-spacing: 2px; border: 1px solid white; padding: 10px 15px; border-radius: 30px; max-width: 200px; text-align: center; font-size: 1rem;">
                            <?php echo $link_our_work['title']; ?></h5>
                    </a>
                    <a href="<?php echo $link_education_and_training['url']; ?>"
                        style="height:fit-content; color: white; text-decoration: none; width: 200px;  z-index: 9;"
                        class="lottie-hover-trigger icon-hover-animation d-flex flex-column justify-content-center align-items-center">
                        <lottie-player loop speed="0.8" id="my-lottie"
                            style="border: 1px solid white; width: 120px; height: 120px; aspect-ratio: 1 / 1; padding: 30px; border-radius: 30px;"
                            src="<?php echo get_asset('icon-motions/motion-education.json'); ?>" loop="true">
                        </lottie-player>
                        <div class="d-flex justify-content-center">
                            <span style="width: 1px; height: 40px; display: inline-block; background-color: white;"></span>
                        </div>
                        <h5
                            style="letter-spacing: 2px; border: 1px solid white; padding: 10px 15px; border-radius: 30px; max-width: 200px; text-align: center; font-size: 1rem;">
                            <?php echo $link_education_and_training['title']; ?></h5>
                    </a>
                    <a href="<?php echo $link_innovation['url']; ?>"
                        style="height:fit-content; color: white; text-decoration: none; width: 200px;  z-index: 9;"
                        class="lottie-hover-trigger d-flex flex-column justify-content-center align-items-center">
                        <lottie-player loop speed="0.6"
                            style="border: 1px solid white; width: 120px; height: 120px; aspect-ratio: 1 / 1; padding: 30px; border-radius: 30px;"
                            src="<?php echo get_asset('icon-motions/motion-innovation.json'); ?>" loop="true">
                        </lottie-player>
                        <div class="d-flex justify-content-center">
                            <span style="width: 1px; height: 40px; display: inline-block; background-color: white;"></span>
                        </div>
                        <h5
                            style="letter-spacing: 2px; border: 1px solid white; padding: 10px 15px; border-radius: 30px; max-width: 200px; text-align: center; font-size: 1rem;">
                            <?php echo $link_innovation['title']; ?></h5>
                    </a>
                    <a href="<?php echo $link_get_involved['url']; ?>"
                        style="height:fit-content; color: white; text-decoration: none; width: 200px;  z-index: 9;"
                        class="lottie-hover-trigger d-flex flex-column justify-content-center align-items-center">
                        <lottie-player loop id="move"
                            style="border: 1px solid white; width: 120px; height: 120px; aspect-ratio: 1 / 1; padding: 30px; border-radius: 30px;"
                            src="<?php echo get_asset('icon-motions/motion-get-involved-v2.json'); ?>" loop="true">
                        </lottie-player>
                        <div class="d-flex justify-content-center">
                            <span style="width: 1px; height: 40px; display: inline-block; background-color: white;"></span>
                        </div>
                        <h5
                            style="letter-spacing: 2px; border: 1px solid white; padding: 10px 15px; border-radius: 30px; max-width: 200px; text-align: center; font-size: 1rem;">
                            <?php echo $link_get_involved['title']; ?></h5>
                    </a>
                </div>
            </div>
        </div>

    </div>
</section>