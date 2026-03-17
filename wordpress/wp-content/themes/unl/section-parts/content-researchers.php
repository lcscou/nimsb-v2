<?php
$col_repeater = get_sub_field('col_repeater');


?>

<!--Call to Actions Repeater-->
<?php if ($col_repeater) { ?>

    <?php $count = 0;
    foreach ($col_repeater as $col) { ?>
        <!--Variables-->
        <?php
        $title = $col['title'];
        $content = $col['content'];
        $researchers = $col['researchers'];
        $bg_image = "";

        /**
         * Estilos
         */
        $estilos = $col['estilos'];
        $size = $estilos['size'];
        $background = $estilos['background'];
        $textColor = $estilos['text_color'];
        $spaces = $estilos['spaces'];

        if ($background == 'image') {
            $bg_image = ' style="background-image: url(' . $image['url'] . '); background-repeat: no-repeat; background-position: center;"';
        }

        //Text Color
        $color = '';
        if ($textColor == 'light') {
            $color = ' text-light';
        } elseif ($textColor == 'light') {
            $color = ' text-dark';
        }

        //Paddings
        $pTop = '';
        if ($spaces['paddings']['top']) {
            $pTop = ' pt-' . $spaces['paddings']['top'];
        }
        $pBottom = '';
        if ($spaces['paddings']['bottom']) {
            $pBottom = ' pb-' . $spaces['paddings']['bottom'];
        }
        $pStart = '';
        if ($spaces['paddings']['start']) {
            $pStart = ' ps-' . $spaces['paddings']['start'];
        }
        $pEnd = '';
        if ($spaces['paddings']['end']) {
            $pEnd = ' pe-' . $spaces['paddings']['end'];
        }

        //Margins
        $mTop = '';
        if ($spaces['margins']['top']) {
            $mTop = ' mt-' . $spaces['margins']['top'];
        }
        $mBottom = '';
        if ($spaces['margins']['bottom']) {
            $mBottom = ' mb-' . $spaces['margins']['bottom'];
        }
        $mStart = '';
        if ($spaces['margins']['start']) {
            $mStart = ' ms-' . $spaces['margins']['start'];
        }
        $mEnd = '';
        if ($spaces['margins']['end']) {
            $mEnd = ' me-' . $spaces['margins']['end'];
        }


        //Columns ID
        $col_id = '';
        if ($title && $background != 'image') {
            $col_id = 'id="' . sanitize_title($title) . '" ';
        }

        $class_anchor = "";
        if (get_field('enable_anchors', get_the_id()) == 1) :
            $class_anchor = 'anchor';
        endif;

        ?>


        <div class="container-fluid container-fluid-col container-fluid-col g-0 py-5  <?php echo $background . $color; ?> <?php echo $pTop . $pBottom . $pStart . $pEnd . $mTop . $mBottom . $mStart . $mEnd; ?>" <?php echo $bg_image; ?>>
            <div class="container container-col col-container">
                <div class="row col-repeater">
                    <div <?php echo $col_id; ?> class="<?php echo $class_anchor; ?> col-12 col-md-<?php echo $size ?>">

                        <!--Type Text-->
                        <?php if ($title) : ?>
                            <div class="row row-title w-100">
                                <div class="section-title mb-5 col-12">
                                    <h2 class="title-g-medium me-0 me-md-5" style="font-weight: 900; line-height: 1.2;"><?php echo $title; ?></h2>
                                </div>
                            </div>
                        <?php endif; ?>
                        
                        <?php if ($researchers) : ?>
                            <div class="row row-researchers">
                                <?php foreach ($researchers as $researcher) : ?>
                                    <div class="col-researcher col-12 col-sm-6 col-md-4 col-xl-3 mb-2">
                                        <div class="research-inner">
                                            <?php if($researcher['titulo']) : ?><h3 class="title c-green fs-5 fw-bold"><?php echo $researcher['titulo']; ?></h3><?php endif; ?>
                                            <?php if($researcher['local']) : ?><p class="local mb-0 c-gray"><?php echo $researcher['local']; ?></p><?php endif; ?>
                                            <?php if($researcher['content']) : ?><div class="content"><?php echo $researcher['content']; ?></div><?php endif; ?>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                    </div>
                    <?php $count++; ?>
                </div>
            </div>
        </div>
    <?php } ?>
<?php } ?>