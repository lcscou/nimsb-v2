<?php

$sectionTitle = get_sub_field('titulo_seccao');
$link = get_sub_field('link');
$listing_options = get_sub_field('opcoes_de_listagem');

if (!is_array($listing_options)) {
    $listing_options = array();
}

$categories = isset($listing_options['categoria']) ? (array) $listing_options['categoria'] : array();
$numero_de_posts = isset($listing_options['numero_de_entradas']) ? $listing_options['numero_de_entradas'] : '';
$template = '';

if (isset($listing_options['template'])) {
    $template = is_array($listing_options['template']) ? (string) reset($listing_options['template']) : (string) $listing_options['template'];
}

$tags = isset($listing_options['tags']) ? (array) $listing_options['tags'] : array();
$post_not_in = '';
$old_webinars = 'nimsbinars';
$specific_category_id = get_cat_ID('nimsbinars');

?>

<div class="news container-fluid container-fluid-artigos g-0 py-5">
    <div class="container artigos-container">
        <?php

        // if ($template[0] == 'temas-destaque') {

        //     require 'templates/content-temas-destaque.php';
        // } elseif ($template[0] == 'vertical-list') {

        if (in_array($specific_category_id, $categories, true)) {
            require 'templates/content-webinars-1_0.php';
        } else {
            require 'templates/content-vertical-list.php';
        }
        // }  else {

        //     require 'templates/content-eventos.php';
        // }
        ?>
    </div>
</div>
