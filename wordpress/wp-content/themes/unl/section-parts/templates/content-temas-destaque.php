<?php
//Artigo Destaque

if ($tipo == 'listagem_fila') {
    $destaque = array(
        'post_type' => array('post', 'page'),
        'posts_per_page' => 1,
        'orderby' => 'menu_order',
        'order' => 'ASC',
        'meta_query' => array(
            array(
                'key'       => 'sortable',
                'value'     => 1,
            ),
        ),
    );
} else {

    $destaque = array(
        'post_type' => $type,
        'posts_per_page' => 1,
        'cat' => $categories,
        'tag__in' => $tags
    );
}

$queryDestaque = new WP_Query($destaque);



//Tags
$terms = get_terms(array(
    'taxonomy'   => 'category',
    'hide_empty' => true,
    'number' => 5,
    'exclude' => array(3, 31)
));



?>



<!--Row destaque-->
<?php if ($queryDestaque->have_posts()) { ?>
    <div class="row py-5 align-items-streth w-100 justify-content-between">

        <!--Coluna Temas-->
        <div class="col-12 col-md-4 col-temas">
            <?php if ($sectionTitle) : ?>
                <div class="section-title mb-5 d-flex flex-wrap align-items-center">
                    <h2 class="text-uppercase c-dark-green fs-4 unl-heading"><?php echo $sectionTitle; ?></h2>
                    <!-- <a href=""><?php print_r($type); ?></a> -->
                    <a style="position: relative; z-index: 2; color: #fff !important; " class="d-table bg-gradient-green c-white py-2 px-4 radius-25 text-decoration-none" href="<?php if ($link) {
                                                                                                                                                                                        echo $link;
                                                                                                                                                                                    } else {
                                                                                                                                                                                        echo '#';
                                                                                                                                                                                    } ?>"><?php echo __('Mais ' . $sectionTitle, 'unl'); ?></a>
                </div>
            <?php endif; ?>
            <div class="terms">
                <?php if (!empty($terms)) : ?>
                    <?php foreach ($terms as $tag) { ?>
                        <a class="w-100 text-center px-3 py-3 d-block mb-3 border radius-25 text-decoration-none tag-list fw-normal fs-6" href="<?php echo get_term_link($tag->term_id); ?>"><?php echo __('Pesquisar por ', 'unl') . '<strong>' . $tag->name . '</strong>'; ?></a>
                    <?php } ?>
                <?php endif; ?>
            </div>
        </div>

        <!--Coluna Destaque-->
        <div class="col-12 col-md-7 col-destaque">
            <?php
            while ($queryDestaque->have_posts()) {
                $queryDestaque->the_post();
                $post_not_in = get_the_id(); ?>
                <div class="content-destaque content-inner position-relative overflow-hidden" style="height: 100%;">
                    <?php echo get_the_post_thumbnail(get_the_id(), 'horizontal'); ?>
                    <div class="content bottom-0 start-0 w-100 p-5 position-absolute text-light bg-gradient-black">
                        <h2 class="title fs-4 fw-bold unl-card-heading"><?php echo get_the_title(); ?></h2>
                        <?php echo get_the_excerpt(); ?>
                        <div class="bottom-destaque botoes d-flex justify-content-between mt-4 align-items-end">
                            <a href="<?php echo get_the_permalink(); ?>" class="btn-more px-5 py-3 d-block border border-white c-white text-decoration-none radius-25 fw-bold"><?php echo __('Ler mais', 'unl'); ?></a>
                            <p class="mb-0 date c-white text-lowercase"><?php echo get_the_date('d \d\e F \d\e Y'); ?></p>
                        </div>
                    </div>
                </div>
            <?php
            }
            wp_reset_query();
            ?>
        </div>
    </div>
<?php } ?>



<!--Row list-->
<?php
$number = $numero_de_entradas;

//Lista de artigos
if ($tipo == 'listagem_fila') {
    $list = array(
        'post_type' => array('post', 'page'),
        'posts_per_page' => $number,
        'orderby' => 'menu_order',
        'order' => 'ASC',
        'meta_query' => array(
            array(
                'key'       => 'sortable',
                'value'     => 1,
            ),
        ),
        'post__not_in' => array($post_not_in)
    );
} else {
    $list = array(
        'post_type' => $type,
        'posts_per_page' => 3,
        'cat' => $categories,
        'tag__in' => $tags,
        'post__not_in' => array($post_not_in)
    );
}
$queryList = new WP_Query($list); ?>
<?php if ($queryList->have_posts()) { ?>
    <div class="row pb-5 list-posts">
        <?php while ($queryList->have_posts()) {
            $queryList->the_post(); ?>
            <div class="col-12 col-sm-6 col-md-4 col-list mb-4">
                <div class="inner-post post-list" style="height: 100%;">
                    <div class="inner-radius overflow-hidden" style="height: 100%;">
                        <div class="thumbnail"><a href="<?php echo get_the_permalink(); ?>"><?php echo get_the_post_thumbnail(get_the_id(), 'artigos-verticais'); ?></a></div>
                        <div class="content-box p-3" style="height: 100%;">
                            <h2 class="unl-card-heading" style="line-height: 1;"><a class="c-green post-list-title fw-bold fs-5 text-decoration-none unl-card-heading" href="<?php echo get_the_permalink(); ?>"><?php echo get_the_title(); ?></a></h2>
                            <?php echo get_the_excerpt(); ?>
                            <a class="d-table text-decoration-none mt-3 c-green" href="<?php echo get_the_permalink(); ?>"><?php echo __('Ler mais', 'nava-unl'); ?></a>
                        </div>
                    </div>
                </div>
            </div>
        <?php } ?>
    </div>
<?php } ?>