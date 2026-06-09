<?php

/**
 * Template Name: Archive News
 *
 * @package UNL
 */

get_header();

$news_category = get_category_by_slug('news');
$news_categories = array('news');

if ($news_category && !is_wp_error($news_category)) {
    $news_categories = array((int) $news_category->term_id);
}

$current_page = max(1, get_query_var('paged'), get_query_var('page'));
?>

<main id="primary" class="site-main">
    <?php while (have_posts()):
        the_post(); ?>
        <article id="post-<?php the_ID(); ?>" <?php post_class('archive-news-template news__archive'); ?>>
            <?php if (!empty(get_the_content())): ?>
                <div class="container archive-news-template__content">
                    <div class="row">
                        <div class="col-12 col-lg-10">
                            <div class="entry-content">
                                <?php the_content(); ?>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endif; ?>

            <?php
            get_template_part(
                'template-parts/components/posts-cards-list',
                '',
                array(
                    'categories' => $news_categories,
                    'posts_per_page' => 9,
                    'paged' => $current_page,
                    'section_title' => get_the_title(),
                    'wrapper_class' => 'archive-news-template__cards',
                    'empty_message' => __('There are no news posts available right now.', 'unl'),
                )
            );
            ?>
        </article>
    <?php endwhile; ?>
</main>

<?php
get_footer();
