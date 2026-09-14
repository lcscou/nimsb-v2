<?php

/**
 * Reusable posts cards list with pagination.
 *
 * Expected args:
 * - post_type (string)
 * - categories (array<int|string>) Category IDs or slugs.
 * - posts_per_page (int)
 * - paged (int)
 * - section_title (string)
 * - wrapper_class (string)
 * - empty_message (string)
 *
 * @package UNL
 */

$component_args = isset($args) && is_array($args) ? $args : array();

$defaults = array(
    'post_type' => 'post',
    'categories' => array(),
    'posts_per_page' => 9,
    'paged' => max(1, get_query_var('paged'), get_query_var('page')),
    'section_title' => __('News and Events', 'unl'),
    'wrapper_class' => '',
    'empty_message' => __('No posts found for this category.', 'unl'),
);

$component_args = wp_parse_args($component_args, $defaults);
$post_type = sanitize_key($component_args['post_type']);
$categories = (array) $component_args['categories'];

$query_args = array(
    'post_type' => $post_type ? $post_type : 'post',
    'post_status' => 'publish',
    'posts_per_page' => (int) $component_args['posts_per_page'],
    'paged' => max(1, (int) $component_args['paged']),
    'orderby' => 'date',
    'order' => 'DESC',
);

if (!empty($categories)) {
    $category_ids = array_values(array_filter(array_map('absint', $categories)));

    if (!empty($category_ids)) {
        $query_args['category__in'] = $category_ids;
    } else {
        $category_slugs = array_values(array_filter(array_map('sanitize_title', $categories)));
        if (!empty($category_slugs)) {
            $query_args['category_name'] = implode(',', $category_slugs);
        }
    }
}

$cards_query = new WP_Query($query_args);
$current_page = max(1, (int) $component_args['paged']);
$total_pages = max(1, (int) $cards_query->max_num_pages);

if (is_post_type_archive($query_args['post_type'])) {
    // Post type archives have no queried object ID; get_permalink(0) would wrongly fall back to the current post.
    $base_page_url = get_post_type_archive_link($query_args['post_type']);
} else {
    $queried_object_id = get_queried_object_id();
    $base_page_url = $queried_object_id ? get_permalink($queried_object_id) : '';
}

if (empty($base_page_url)) {
    $base_page_url = home_url('/');
}

if (!function_exists('unl_archive_news_build_page_url')) {
    /**
     * Build archive pagination URL, honoring pretty permalinks (/page/N/) when enabled,
     * since ?paged=N 404s on post type archives when a permalink structure is set.
     */
    function unl_archive_news_build_page_url($base_url, $page_number)
    {
        $page_number = max(1, (int) $page_number);
        $base_url = remove_query_arg('paged', $base_url);

        if ($page_number <= 1) {
            return esc_url($base_url);
        }

        if (get_option('permalink_structure')) {
            $parsed = wp_parse_url($base_url);
            $path = isset($parsed['path']) ? $parsed['path'] : '/';
            $url = trailingslashit($path) . user_trailingslashit('page/' . $page_number, 'paged');

            if (!empty($parsed['query'])) {
                $url .= '?' . $parsed['query'];
            }

            $url = home_url($url);
        } else {
            $url = add_query_arg('paged', $page_number, $base_url);
        }

        return esc_url($url);
    }
}
?>

<section class="archive-news-cards news <?php echo esc_attr($component_args['wrapper_class']); ?>">
   
<div class="container">
        <div class="archive-news-cards__header row">
            <div class="col-12">
                <h2 style="color: #0047d4;" class="archive-news-cards__title unl-heading pb-3"><?php echo esc_html($component_args['section_title']); ?></h2>
            </div>
        </div>

        <?php if ($cards_query->have_posts()) : ?>
            <div class="row list-posts-col archive-news-cards__grid">
                <?php while ($cards_query->have_posts()) : $cards_query->the_post(); ?>
                    <article class="archive-news-card news__container--single col-12 col-md-6 col-xl-4 col-list mb-4 px-3">
                        <div class="archive-news-card__inner">
                            <a class="archive-news-card__media" href="<?php the_permalink(); ?>" aria-label="<?php echo esc_attr(get_the_title()); ?>">
                                <?php $news_list_image = unl_get_news_list_image('artigos_lista', array('class' => 'archive-news-card__image')); ?>
                                <?php if ($news_list_image) : ?>
                                    <?php echo $news_list_image; ?>
                                <?php else : ?>
                                    <span class="archive-news-card__placeholder" aria-hidden="true"></span>
                                <?php endif; ?>
                            </a>

                            <div class="archive-news-card__content">
                                <div class="archive-news-card__header">
                                    <p class="archive-news-card__date text-uppercase" aria-label="<?php echo esc_attr(get_the_date()); ?>">
                                        <span class="day"><?php echo esc_html(get_the_date('d')); ?></span>
                                        <span class="month"><?php echo esc_html(get_the_date('M')); ?></span>
                                        <span class="year"><?php echo esc_html(get_the_date('Y')); ?></span>
                                    </p>

                                    <div class="archive-news-card__text">
                                        <h3 class="archive-news-card__title unl-card-heading">
                                            <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                                        </h3>
                                    </div>
                                </div>

                                <p class="archive-news-card__excerpt"><?php echo esc_html(wp_trim_words(get_the_excerpt(), 26, '...')); ?></p>
                            </div>
                        </div>
                    </article>
                <?php endwhile; ?>
            </div>

            <?php if ($total_pages > 1) : ?>
                <nav class="archive-news-cards__pagination" aria-label="<?php esc_attr_e('News pagination', 'unl'); ?>">
                    <ul class="page-numbers">
                        <?php
                        $show_all_pages = $total_pages <= 7;
                        $start_page = $show_all_pages ? 1 : max(1, $current_page - 1);
                        $end_page = $show_all_pages ? $total_pages : min($total_pages, $current_page + 1);

                        if ($current_page > 1) :
                        ?>
                            <li>
                                <a class="prev page-numbers" href="<?php echo unl_archive_news_build_page_url($base_page_url, $current_page - 1); ?>"><?php esc_html_e('Prev', 'unl'); ?></a>
                            </li>
                        <?php endif; ?>

                        <?php if (!$show_all_pages && $start_page > 1) : ?>
                            <li><a class="page-numbers" href="<?php echo unl_archive_news_build_page_url($base_page_url, 1); ?>">1</a></li>
                            <?php if ($start_page > 2) : ?>
                                <li><span class="page-numbers dots">...</span></li>
                            <?php endif; ?>
                        <?php endif; ?>

                        <?php for ($page_number = $start_page; $page_number <= $end_page; $page_number++) : ?>
                            <?php if ($page_number === $current_page) : ?>
                                <li><span class="page-numbers current"><?php echo esc_html($page_number); ?></span></li>
                            <?php else : ?>
                                <li><a class="page-numbers" href="<?php echo unl_archive_news_build_page_url($base_page_url, $page_number); ?>"><?php echo esc_html($page_number); ?></a></li>
                            <?php endif; ?>
                        <?php endfor; ?>

                        <?php if (!$show_all_pages && $end_page < $total_pages) : ?>
                            <?php if ($end_page < ($total_pages - 1)) : ?>
                                <li><span class="page-numbers dots">...</span></li>
                            <?php endif; ?>
                            <li><a class="page-numbers" href="<?php echo unl_archive_news_build_page_url($base_page_url, $total_pages); ?>"><?php echo esc_html($total_pages); ?></a></li>
                        <?php endif; ?>

                        <?php if ($current_page < $total_pages) : ?>
                            <li>
                                <a class="next page-numbers" href="<?php echo unl_archive_news_build_page_url($base_page_url, $current_page + 1); ?>"><?php esc_html_e('Next', 'unl'); ?></a>
                            </li>
                        <?php endif; ?>
                    </ul>
                </nav>
            <?php endif; ?>

        <?php else : ?>
            <p class="archive-news-cards__empty"><?php echo esc_html($component_args['empty_message']); ?></p>
        <?php endif; ?>
    </div>
</section>

<?php wp_reset_postdata(); ?>