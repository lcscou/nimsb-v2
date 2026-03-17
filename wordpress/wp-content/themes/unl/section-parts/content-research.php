<?php
$people = get_sub_field('people');
$accordions = get_sub_field('accordions');
?>


<div class="container-fluid">

    <div class="row">
        <!-- People  -->
        <div class="col-12 col-md-4 bg-light-bluee people-col mb-4 mb-md-0">
            <?php if ($people) : ?>
                <div class="people-team p-2 p-md-4">
                    <?php
                    $count_array = count($people);
                    $first_element = array_shift($people);
                    $image_first = $first_element['person_image'];
                    $name_first = $first_element['name'];
                    $role_first = $first_element['role'];
                    ?>
                    <div class="person my-3">
                        <?php
                        echo $image_first ? '<img src="' . $first_element['person_image']['url'] . '" alt="' . $first_element['person_image']['title'] . '">' : '';
                        echo $name_first ? '<h3 class="text-black fw-bold fs-5 mt-4">' . $name_first . '</h3>' : '';
                        echo $role_first ? '<p class="mb-0">' . $role_first . '</p>' : '';
                        ?>
                    </div>
                    <?php if ($count_array > 1) : ?>
                        <div class="people-list row mt-3">
                            <div class="col-12 mb-3">
                                <h2 class="title-team text-uppercase fs-5 fw-bold mb-0 position-relative" style="color: #7092FF; line-height: 1.5;"><?php echo __('Team', 'unl'); ?> <span class="acc-arrow" style="display: none;"></span></h2>
                            </div>
                            <?php foreach ($people as $person) : ?>
                                <div class="col-6 person mb-3">
                                    <?php
                                    $image = $person['person_image'];
                                    $name = $person['name'];
                                    $role = $person['role'];

                                    echo $image ? '<img src="' . $person['person_image']['sizes']['thumbnail'] . '" alt="' . $person['person_image']['title'] . '">' : '';
                                    echo $name ? '<h3 class="text-black fw-bold fs-5 mt-4">' . $name . '</h3>' : '';
                                    echo $role ? '<p class="mb-0">' . $role . '</p>' : '';
                                    ?>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
        </div>

        <!-- Content -->
        <div class="col-12 col-md-8 content-research-accordions p-2 p-md-4">


            <!--Call to Actions Repeater-->
            <?php if ($accordions) { ?>

                <?php foreach ($accordions as $accordion) { ?>
                    <!--Content-->
                    <?php if ($accordion['content']) : ?>
                        <div class="row">
                            <div class="col-12">
                                <?php echo $accordion['content']; ?>
                            </div>
                        </div>
                    <?php endif; ?>

                    <div class="row accordion-repeater my-5">
                        <?php $lines = $accordion['accordions']; ?>
                        <?php if ($lines) { ?>
                            <div class="col-12">
                                <?php $count_acc = 0;
                                foreach ($lines['accordions'] as $acc) { ?>
                                    <hr class="my-0" style="background-color: #999;">
                                    <button class="accordion c-dark py-4 px-0" style="font-weight: 900; font-size: 2rem;"><?php echo $acc['title']; ?><span class="acc-arrow"></span></button>
                                    <div class="panel"><?php echo $acc['content_accordion']; ?></div>
                                <?php $count_acc++;
                                } ?>
                            </div>
                        <?php } ?>
                    </div>
                <?php } ?>
            <?php } ?>


        </div>
    </div>

</div>




<style>
    .accordion {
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
    }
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