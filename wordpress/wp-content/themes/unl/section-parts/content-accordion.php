<?php
$sectionTitle = get_sub_field('title');
$sectionSubTitle = get_sub_field('subtitle');
$content = get_sub_field('content');
$accordion_group = get_sub_field('accordion_group');
$use_images = get_sub_field('use_images');
$disable_buttons = get_sub_field('disable_buttons');
$background = get_sub_field('background');

?>

<div class="container-fluid <?php echo $background ? $background : ''; ?>">
    <div class="<?php echo ($use_images == true) ? "" : "container container-call call-container" ?>" style="color: #1b46cc">
    
        <!--Section Title-->
        <?php if ($sectionTitle) : ?>
            <div class="row">
                <div class="col-12 mx-auto">
                    <div class="my-5">
                        <h2 class="text-uppercase fs-2"><?php echo $sectionTitle; ?></h2>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    
    
        <!--Call to Actions Repeater-->
        <?php if ($accordion_group) { ?>
            <div class="row accordion-repeater mb-5">
                <?php //$count = 0;
                //foreach ($accordion_group as $accordion) { 
                ?>
                <!--Variables-->
                <?php $accordions = $accordion_group['accordion']; ?>
    
                <div class="<?php echo ($use_images == true) ? "research-lines" : "col-12 mx-auto" ?>">
    
                    <div class="btns__wrapper mt-3 mb-4 justify-content-between align-items-center">
                        <h4 class="mb-0"><?php echo $sectionSubTitle ? $sectionSubTitle : ''; ?></h4>
                        <?php if ($disable_buttons != 1) : ?>
                            <div class="d-flex gap-3">
                                <button class="accordion-open js-open-btn btn btn__hollow" role="button">Open all tabs</button>
                                <button class="accordion-close js-close-btn btn btn__hollow" role="button">Close all tabs</button>
                            </div>
                        <?php endif; ?>
                    </div>
    
    
    
                    <!--Content-->
                    <?php if ($content) : ?>
                        <div class="content py-4 <?php echo ($use_images == true) ? "container mx-auto" : "row"; ?>">
                            <div class="<?php echo ($use_images == true) ? "content__wrapper col-md-10 px-0" : ""; ?> col-12 mx-auto">
                                <?php echo $content; ?>
                            </div>
                        </div>
                    <?php endif; ?>
    
                    <?php $count_acc = 0;
                    foreach ($accordions as $acc) { ?>
                        <?php if ($use_images == false) : ?>
                            <!-- <hr class="my-0" style="background-color: #999;"> -->
    
    
                            <button class="accordion py-3 px-4 mb-2" style="font-weight: 900; font-size: 1.2rem;"><?php echo $acc['title']; ?>
    
                                <svg xmlns="http://www.w3.org/2000/svg" id="Camada_2" data-name="Camada 2" viewBox="0 0 35.2 58.16">
                                    <defs>
                                        <style>
                                            .cls-1 {
                                                fill: #fff;
                                                stroke-width: 0px;
                                            }
                                        </style>
                                    </defs>
                                    <g id="Layer_3" data-name="Layer 3">
                                        <path class="cls-1" d="M6.34,58.16c-1.52,0-3.05-.58-4.22-1.73-2.36-2.33-2.38-6.13-.05-8.49l18.65-18.88L1.77,10.26C-.58,7.92-.59,4.12,1.74,1.77c2.33-2.35,6.13-2.37,8.49-.03l23.2,23.03c2.35,2.33,2.37,6.12.04,8.48l-22.86,23.13c-1.17,1.19-2.72,1.78-4.27,1.78Z" />
                                    </g>
                                </svg>
                            </button>
                            <div class="panel"><?php echo $acc['content']; ?></div>
                        <?php endif; ?>
    
                        <?php if ($use_images) : ?>
                            <?php $image = $acc['image']; ?>
                            <div class="col-12 research__topic--image-bg" style="background-image: url('<?php echo $image['url']; ?>');">
                                <h3 class="research__topic--title container col-md-8"><?php echo $acc['title']; ?></h3>
                            </div>
                            <div class="research__topic--content container col-md-8 pb-3 pt-5 mb-5">
                                <?php echo $acc['content']; ?>
                            </div>
    
                        <?php endif; ?>
                    <?php $count_acc++;
                    } ?>
                </div>
                <?php //$count++;
                //} 
                ?>
            </div>
        <?php } ?>
    
    
    </div>
</div>




<style>
    /* .accordion {
        cursor: pointer;
        width: 100%;
        text-align: left;
        border: none;
        outline: none;
        transition: 0.4s;
        position: relative;
        text-transform: uppercase;
        font-weight: 100 !important;
        letter-spacing: .2rem;
    }

    .panel {

        max-height: 0;
        overflow: hidden;
        transition: max-height 0.2s ease-out;
    }

    .panel strong {

        color: #ddb5fa;
    }

    .panel.active {

        padding: 1.5rem;
        background-color: #1b46cc;
        border-radius: 62px;
        color: #fff;
        margin-bottom: 1rem;
    }

    .acc-arrow {

        display: block;
        width: 15px;
        height: 15px;
        position: absolute;
        right: 1rem;
        top: 50%;
        transform: translate(0, -50%) rotate(45deg);
        transition: all .5s;
    }

    .accordion.active .acc-arrow,
    .accordion:hover .acc-arrow {

        border-bottom: 2px solid var(--blue);
        border-right: 2px solid var(--blue);
    }

    .accordion.active {

        color: var(--light-purple);
    }

    .accordion.active .acc-arrow {

        transform: translate(0, -50%) rotate(-135deg);
    } */
</style>


<script>
    // var acc = document.getElementsByClassName("accordion");
    // var i;

    // for (i = 0; i < acc.length; i++) {
    //     acc[i].addEventListener("click", function() {
    //         this.classList.toggle("active");
    //         console.log(this.nextElementSibling);
    //         this.nextElementSibling.classList.toggle("active");
    //         var panel = this.nextElementSibling;
    //         if (panel.style.maxHeight) {
    //             panel.style.maxHeight = null;
    //         } else {
    //             panel.style.maxHeight = panel.scrollHeight + "px";
    //         }
    //     });
    // }
</script>