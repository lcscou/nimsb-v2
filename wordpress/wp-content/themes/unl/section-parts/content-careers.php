<?php
$sectionTitle = get_sub_field('section_title');
$title = get_sub_field('title');
$latest_positions = get_sub_field('latest_positions');
$open_positions = get_sub_field('open_positions');
$closed_positions = get_sub_field('closed_positions');
?>

<div class="container-fluid py-5" style="background-color: #F3F8FC;">
    <div class="container container-call call-container">

        <?php if ($sectionTitle) : ?>
            <div class="row">
                <div class="col-12 mx-auto">
                    <div class="section-title mb-5 mt-5">
                        <h2 class="fs-1 mx-auto pe-0 text-center text-black unl-heading"><?php echo $sectionTitle; ?></h2>
                    </div>
                </div>
            </div>
        <?php endif; ?>

        <!-- Latest  -->
        <?php if ($latest_positions['positions']) : ?>
            <div class="row mb-5">
                <!-- <div class="col-12 col-md-8 mx-auto"> -->
                <div class="col-12 mx-auto">
                    <div class="inner-latest">
                        <?php echo $title ? '<h2 class="text-blue mb-4 unl-subheading">' . $title . '</h2>' : ''; ?>
                        <?php if ($latest_positions['positions']) : ?>
                            <?php foreach ($latest_positions['positions'] as $latest) : ?>
                                <div class="lastest-box">
                                    <div class="lastest-box__content">
                                        <h3 class="text-black fs-4 unl-card-heading" style="line-height: 1.3;"><?php echo $latest['titulo']; ?></h3>
                                        <?php echo $latest['descricao']; ?>
                                        <?php echo $latest['link'] ? '<a href="' . $latest['link'] . '" class="btn btn-latest" target="_blank">' .  __('More details', 'unl') . '</a>' : ''; ?>
                                    </div>
                                    <div class="icon"><img src="<?php echo $latest['icon']; ?>" alt="<?php echo $latest['titulo']; ?>"></div>
                                </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                        <?php if ($latest_positions['botoes']) : ?>
                            <div class="lastest-btns d-flex flex-wrap py-4 gap-3">
                                <?php foreach ($latest_positions['botoes'] as $btns) : ?>
                                    <a href="<?php echo $btns['link']; ?>" class=" btn btn-latest" target="_blank"><?php echo $btns['label']; ?></a>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>

                    </div>
                </div>
            </div>
        <?php endif; ?>

        <?php if (!empty($open_positions['for_phd_students']) || !empty($closed_positions['for_researchers']) || !empty($closed_positions['for_staff'])) : ?>
            <div class="row accordion-repeater">
                <!-- Panels Opens and Closed  -->
                <div class="col-12 mx-auto">
                    <div class="inner-career">
                        <h3 class="mb-5 unl-card-heading" style="color: #ddb5fa;"><?php echo __('OTHER POSITIONS', 'unl'); ?></h3>

                        <div class="botoes-career d-flex">
                            <?php if ($open_positions) {
                                echo '<p id="open-positions" class="btn me-3 btn-positions  btn-latest">';
                                echo __('Open positions', 'unl') . '<svg xmlns="http://www.w3.org/2000/svg" style="width: 10px; transition: all .5s; position: relative; right: -20px;" id="Camada_2" data-name="Camada 2" viewBox="0 0 35.2 58.16">
                                        <g data-name="Layer 3" fill="var(--blue)">
                                            <path class="cls-1" d="M6.34,58.16c-1.52,0-3.05-.58-4.22-1.73-2.36-2.33-2.38-6.13-.05-8.49l18.65-18.88L1.77,10.26C-.58,7.92-.59,4.12,1.74,1.77c2.33-2.35,6.13-2.37,8.49-.03l23.2,23.03c2.35,2.33,2.37,6.12.04,8.48l-22.86,23.13c-1.17,1.19-2.72,1.78-4.27,1.78Z" />
                                        </g>
                                    </svg>';
                                echo '</p>';
                            } ?>
                            <?php if ($closed_positions) {

                                echo '<p id="closed-positions" class="btn btn-positions  btn-latest">';
                                echo __('Closed positions', 'unl') . '<svg xmlns="http://www.w3.org/2000/svg" style="width: 10px; transition: all .5s; position: relative; right: -20px;" id="Camada_2" data-name="Camada 2" viewBox="0 0 35.2 58.16">
                                        <g data-name="Layer 3" fill="var(--blue)">
                                            <path class="cls-1" d="M6.34,58.16c-1.52,0-3.05-.58-4.22-1.73-2.36-2.33-2.38-6.13-.05-8.49l18.65-18.88L1.77,10.26C-.58,7.92-.59,4.12,1.74,1.77c2.33-2.35,6.13-2.37,8.49-.03l23.2,23.03c2.35,2.33,2.37,6.12.04,8.48l-22.86,23.13c-1.17,1.19-2.72,1.78-4.27,1.78Z" />
                                        </g>
                                    </svg>';
                                echo '</p>';
                            } ?>
                        </div>

                        <div class="panel-open panel-positions d-none" option="open-positions">
                            <?php if ($open_positions['for_phd_students']) : ?>
                                <button class="accordion py-3 px-4 mb-2" style="font-weight: 900; font-size: 1.2rem; border-color: var(--light-purple); border: 1px solid;"><?php echo __('For PhD Students', 'unl'); ?>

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
                                <!-- <h3 class="mt-4" style="font-weight: 600;"><?php //echo __('For PhD Students', 'unl'); 
                                                                                ?></h3> -->

                                <div class="panel panel-positions__group" style="background: transparent !important;">
                                    <hr><?php echo $open_positions['for_phd_students']; ?>
                                </div>
                            <?php endif; ?>
                            <?php if ($open_positions['for_researchers']) : ?>
                                <button class="accordion py-3 px-4 mb-2" style="font-weight: 900; font-size: 1.2rem; border-color: var(--light-purple); border: 1px solid;"><?php echo __('For Researchers', 'unl'); ?>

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
                                <!-- <h3 class="mt-4" style="font-weight: 600;"><?php //echo __('For Researchers', 'unl'); 
                                                                                ?></h3> -->

                                <div class="panel panel-positions__group" style="background: transparent !important;">
                                    <hr><?php echo $open_positions['for_researchers']; ?>
                                </div>
                            <?php endif; ?>
                            <?php if ($open_positions['for_technology_platforms']) : ?>
                                <button class="accordion py-3 px-4 mb-2" style="font-weight: 900; font-size: 1.2rem; border-color: var(--light-purple); border: 1px solid;"><?php echo __('For Technology Platforms', 'unl'); ?>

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
                                <!-- <h3 class="mt-4" style="font-weight: 600;"><?php //echo __('For Staff', 'unl'); 
                                                                                ?></h3> -->

                                <div class="panel panel-positions__group" style="background: transparent !important;">
                                    <hr><?php echo $open_positions['for_technology_platforms']; ?>
                                </div>
                            <?php endif; ?>
                            <?php if ($open_positions['for_staff']) : ?>
                                <button class="accordion py-3 px-4 mb-2" style="font-weight: 900; font-size: 1.2rem; border-color: var(--light-purple); border: 1px solid;"><?php echo __('For Staff', 'unl'); ?>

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
                                <!-- <h3 class="mt-4" style="font-weight: 600;"><?php //echo __('For Staff', 'unl'); 
                                                                                ?></h3> -->

                                <div class="panel panel-positions__group" style="background: transparent !important;">
                                    <hr><?php echo $open_positions['for_staff']; ?>
                                </div>
                            <?php endif; ?>
                        </div>

                        <div class="panel-closed d-none panel-positions d-none" option="closed-positions">
                            <?php echo $closed_positions['positions']; ?>
                        </div>
                    </div>
                </div>
            </div>
        <?php endif; ?>


    </div>
</div>



<style>
    /* .accordion {
        background-color: transparent;
        cursor: pointer;
        width: 100%;
        text-align: left;
        border: none;
        outline: none;
        transition: 0.4s;
        position: relative;
    }

    .panel {

        max-height: 0;
        overflow: hidden;
        transition: max-height 0.2s ease-out;
    }

    .panel.active {

        padding: 1.5rem 0;
    }

    .acc-arrow {

        display: block;
        width: 15px;
        height: 15px;
        border-bottom: 2px solid rgba(0, 0, 0, 0.8);
        border-right: 2px solid rgba(0, 0, 0, 0.8);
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

    .accordion.active,
    .accordion:hover {

        color: var(--blue);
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