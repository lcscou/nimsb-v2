<?php

/**
 * Template part for displaying posts
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package UNL
 */

?>

<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>

    <!-- Image -->
    <div class="container">
        <div class="row">
            <div class="col-12 col-md-10 mx-auto g-0 content-thumbnail mb-3 text-center">
                <?php the_post_thumbnail('horizontal-artigos'); ?>
            </div>
        </div>
        <div class="container">
            <div class="row">
                <div class="col-12 col-md-10 mx-auto">
                    <figcaption class="wp-caption-text"><?php if (get_the_title(get_post_thumbnail_id())) {
                                                            echo get_the_title(get_post_thumbnail_id());
                                                        }
                                                        if (get_the_post_thumbnail_caption()) {
                                                            echo ' - ' .  get_the_post_thumbnail_caption();
                                                        } ?></figcaption>
                </div>
            </div>
        </div>
    </div>

    <!--Title-->
    <div class="container">
        <div class="row">
            <div class="col-12 col-md-10 mx-auto">
                <div class="title-page mx-auto">
                    <?php
                    the_title('<h1 class="title title-m my-3 mb-2 unl-heading">', '</h1>');
                    ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Post Date -->
    <div class="container">
        <div class="row">
            <div class="col-12 col-md-10 mx-auto">
                <div class="entry-meta">
                    <?php
                    // unl_posted_on();
                    // unl_posted_by();
                    the_date();
                    ?>
                </div><!-- .entry-meta -->
            </div>
        </div>
    </div>

    <!-- content -->
    <div class="container">
        <div class="row py-4">
            <div class="col-12 col-md-10 mx-auto">
                <div class="entry-content">
                    <?php
                    the_content(
                        sprintf(
                            wp_kses(
                                /* translators: %s: Name of current post. Only visible to screen readers */
                                __('Continue reading<span class="screen-reader-text"> "%s"</span>', 'unl'),
                                array(
                                    'span' => array(
                                        'class' => array(),
                                    ),
                                )
                            ),
                            wp_kses_post(get_the_title())
                        )
                    );

                    wp_link_pages(
                        array(
                            'before' => '<div class="page-links">' . esc_html__('Pages:', 'unl'),
                            'after'  => '</div>',
                        )
                    );
                    ?>
                </div><!-- .entry-content -->
            </div>
        </div>
    </div>

    <!-- Back to Blog -->
    <div class="container">
        <div class="row">
            <div class="col-12 col-md-10 mx-auto">
                <div class="back-to-blog">
                    <?php $categories = get_the_category(); ?>
                    <a href="<?php echo $categories[0]->name == 'NIMSBinars' ? '/impact-on-society/nimsbinars/' : esc_url('/media-centre/news/'); ?>" class="btn btn-primary">

                        <svg width="26" height="26" viewBox="0 0 26 26" fill="none" xmlns="http://www.w3.org/2000/svg" style="transform:rotate(180deg)">
                            <path d="M9 5L17.027 12.7" stroke="white" stroke-width="2.5" stroke-linecap="round" />
                            <path d="M17.0273 12.7002L9.00032 21.5002" stroke="white" stroke-width="2.5" stroke-linecap="round" />
                        </svg>
                        <?php
                        if ($categories[0]->name == 'NIMSBinars') { ?>
                            <span class="me-3"><?php echo __('Back to ', 'unl') . $categories[0]->name; ?></span>
                        <?php } else { ?>
                            <span class="me-3"><?php echo __('Back to News and Events', 'unl'); ?></span>
                        <?php } ?>
                    </a>
                </div>
            </div>
        </div>
    </div>

</article><!-- #post-<?php the_ID(); ?> -->

<?php
// Related Query

$tags = get_the_tags(get_the_ID());
$tag_ids = $tags ? array_map(function ($tag) {
    return $tag->term_id;
}, $tags) : array();
$args = array(
    'post_type'      => 'post',
    'posts_per_page' => 9, // Number of related posts to display
    'post__not_in'   => array(get_the_ID()),
    'tax_query'      => array(
        'relation' => 'OR',
        array(
            'taxonomy' => 'post_tag',
            'field'    => 'term_id',
            'terms'    => $tag_ids,
        ),
    ),
);

$related_posts = new WP_Query($args);
?>

<?php if ($related_posts->have_posts()) : ?>
    <div class="related container-fluid bg-blue">
        <div class="container py-5">
            <div class="row title-related">
                <div class="col-12 mb-5">
                    <div class="content py-3 px-2 border" style="border-radius: 30px;">
                        <h3 class="call__card--title fs-4 text-uppercase mb-0 p-0 fw-lighter unl-card-heading"><?php echo __('News and events you might also be interested in', 'unl'); ?></h3>
                    </div>
                </div>
            </div>
            <!-- <div class="row slide-related gap-4" style="padding-left: 4rem; padding-right: 4rem;"> -->
            <div class="row slide-related">
                <?php while ($related_posts->have_posts()) {
                    $related_posts->the_post(); ?>

                    <div class="col-12 col-md-4 col-xl-3">
                        <div class="inner-content my-3 p-2">
                            <div class="post-thumb mb-3" style="border-radius: 30px; overflow: hidden;"><a href="<?php echo get_the_permalink(); ?>"><?php echo get_the_post_thumbnail(get_the_id(), 'artigos_lista'); ?></a></div>
                            <div class="content py-3 px-2 border" style="border-radius: 30px; padding: 0 !important;">
                                <h3 class="call__card--title fs-6 unl-card-heading"><?php echo get_the_title(); ?></h3>
                            </div>
                        </div>
                    </div>

                <?php } ?>
            </div>
        </div>
    </div>
<?php endif; ?>

<style>
    .slide-related .flickity-button.next {

        right: 0 !important;
    }

    .slide-related .flickity-button.previous {

        left: 0 !important;
    }

    .slide-related .flickity-button.next,
    .slide-related .flickity-button.previous {

        top: 50% !important;
        transform: translate(0, -50%);
        margin: 0 !important;
    }

    .slide-related .flickity-button-icon {
        fill: #fff !important;
    }
</style>