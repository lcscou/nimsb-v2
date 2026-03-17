<?php

$sectionTitle = get_sub_field('titulo_seccao');
$link = get_sub_field('link');
$categories = get_sub_field('opcoes_de_listagem')['categoria'];
$numero_de_posts = get_sub_field('opcoes_de_listagem')['numero_de_entradas'];
$template = get_sub_field('opcoes_de_listagem')['template'];
$tags = get_sub_field('opcoes_de_listagem')['tags'];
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

        if (in_array($specific_category_id, $categories)) {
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
