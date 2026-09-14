<?php

/**
 * The template for displaying single News posts.
 *
 * @package UNL
 */

get_header();

while (have_posts()) :
    the_post();

    $news_archive_link = get_post_type_archive_link('news');
    ?>

    <article id="post-<?php the_ID(); ?>" <?php post_class('single-news'); ?>>

        <?php if (has_post_thumbnail()) : ?>
            <div class="container">
                <div class="single-news__hero">
                    <?php the_post_thumbnail('horizontal-artigos', array('class' => 'single-news__hero-image')); ?>
                </div>
            </div>
        <?php endif; ?>

        <div class="container">
            <div class="single-news__header">
                <?php the_title('<h1 class="single-news__title unl-heading">', '</h1>'); ?>
                <p class="single-news__date"><?php echo esc_html(get_the_date('d F, Y')); ?></p>
            </div>

            <div class="single-news__content entry-content">
                <?php the_content(); ?>
            </div>

            <?php if ($news_archive_link) : ?>
                <div class="single-news__back">
                    <a href="<?php echo esc_url($news_archive_link); ?>" class="single-news__back-btn">
                        <?php echo unl_get_chevron_right_icon(array('width' => '16', 'height' => '16', 'style' => 'transform: rotate(180deg);')); ?>
                        <span><?php esc_html_e('Back to news and events', 'unl'); ?></span>
                    </a>
                </div>
            <?php endif; ?>
        </div>

    </article><!-- #post-<?php the_ID(); ?> -->

    <?php
    $related_news = new WP_Query(
        array(
            'post_type' => 'news',
            'post_status' => 'publish',
            'posts_per_page' => 4,
            'post__not_in' => array(get_the_ID()),
            'orderby' => 'date',
            'order' => 'DESC',
        )
    );
    ?>

    <?php if ($related_news->have_posts()) : ?>
        <section class="single-news-related">
            <div class="container">
                <p class="single-news-related__label"><?php esc_html_e('News and events you might also be interested in', 'unl'); ?></p>

                <div class="single-news-related__slider">
                    <?php while ($related_news->have_posts()) : $related_news->the_post(); ?>
                        <div class="single-news-related__cell">
                            <a href="<?php the_permalink(); ?>" class="single-news-related__card">
                                <div class="single-news-related__media">
                                    <?php $news_list_image = unl_get_news_list_image('artigos_lista', array('class' => 'single-news-related__image')); ?>
                                    <?php if ($news_list_image) : ?>
                                        <?php echo $news_list_image; ?>
                                    <?php else : ?>
                                        <span class="single-news-related__placeholder" aria-hidden="true"></span>
                                    <?php endif; ?>
                                </div>
                                <h3 class="single-news-related__title unl-card-heading"><?php the_title(); ?></h3>
                            </a>
                        </div>
                    <?php endwhile; ?>
                </div>
            </div>
        </section>
    <?php endif; ?>

    <?php wp_reset_postdata(); ?>

<?php endwhile; ?>

<?php
get_footer();
