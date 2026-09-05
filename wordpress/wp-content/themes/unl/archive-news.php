<?php

/**
 * Template Name: Archive News
 *
 * @package UNL
 */

get_header();

$current_page = max(1, get_query_var('paged'), get_query_var('page'));
?>

<main id="primary" class="site-main">
    <?php
    get_template_part(
        'template-parts/components/posts-cards-list',
        '',
        array(
            'post_type' => 'news',
            'posts_per_page' => 9,
            'paged' => $current_page,
            'section_title' => 'News and Events',
            'wrapper_class' => 'archive-news-template__cards',
            'empty_message' => __('There are no news posts available right now.', 'unl'),
        )
    );
    ?>
</main>

<?php
get_footer();
