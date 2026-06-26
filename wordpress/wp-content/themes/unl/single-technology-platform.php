<?php

/**
 * Template for displaying single technology platform posts.
 *
 * @package UNL
 */

$is_external = get_field('is_external');
$link        = get_field('link');
if ($is_external && !empty($link) && is_array($link) && !empty($link['url'])) {
    wp_redirect(esc_url_raw($link['url']), 302);
    exit;
}

get_header();
?>

<main id="primary" class="site-main min-dvh-100 overflow-hidden">
    <style>
        .min-dvh-100{
            height: 100dvh;
        }
        .n__box-shadow {
            box-shadow: 0px 12px 25px -9px rgba(87, 98, 222, 0.54);
            padding: 30px;
            border-radius: 30px;
            margin-bottom: 100px;
            z-index: 99999;
        }

        .technology-platform-single__banner {
            background: var(--secondary-blue);
            line-height: 0;
            overflow: hidden;
            width: 100%;
        }

        .technology-platform-single__banner img {
            display: block;
            height: auto;
            max-height: 360px;
            object-fit: cover;
            object-position: center;
            width: 100%;
        }

        .technology-platform-single__title {
            color: var(--secondary-blue);
            font-family: "video light", sans-serif;
            font-size: clamp(1.7rem, 3vw, 2.45rem);
            font-weight: 500;
            line-height: 1.25;
            margin: 0;
            text-transform: uppercase;
        }

        .technology-platform-single__content {
            color: var(--secondary-blue);
            border: 1px solid var(--secondary-blue);
            border-radius: 30px;
            padding: 30px;
            padding-bottom: 10px;
        }

        .technology-platform-single__content img {
            height: auto;
            max-width: 100%;
        }

        @media (max-width: 767.98px) {
            .technology-platform-single__banner img {
                min-height: 180px;
            }
        }

        .technology-platform-single__back-btn-wrapper {
            margin-bottom: 2rem;
        }

        .technology-platform-single__back-btn {
            align-items: center;
            display: inline-flex;
            gap: 0.5rem;
            text-decoration: none;
            transition: all 0.3s ease;
        }

        .technology-platform-single__back-btn i {
            display: inline-block;
            transition: transform 0.3s ease;
        }

        .technology-platform-single__back-btn:hover i {
            transform: translateX(-4px);
        }
    </style>

    <?php
    while (have_posts()) :
        the_post();
        $banner = get_field('banner');
    ?>

        <article  id="post-<?php the_ID(); ?>" <?php post_class('technology-platform-single single-post'); ?>>
            <?php if ($banner): ?>
                <div class="technology-platform-single__banner">
                    <img src="<?php echo esc_url($banner['url']); ?>" alt="<?php echo esc_attr($banner['alt'] ? $banner['alt'] : get_the_title()); ?>">
                </div>
            <?php endif; ?>

            <div class="container">
                <div class="row title-page py-5">
                    <div class="title__wrapper col-12 mx-auto">
                        <div class="technology-platform-single__back-btn-wrapper">
                            <a href="<?php echo esc_url(get_post_type_archive_link('technology-platform')); ?>" class="btn btn__hollow technology-platform-single__back-btn">
                                <i class="bi bi-chevron-left" aria-hidden="true"></i><?php esc_html_e('Back to Technology Platforms List', 'unl'); ?>
                            </a>
                        </div>
                        <?php the_title('<h1 class="technology-platform-single__title">', '</h1>'); ?>
                    </div>
                </div>
            </div>

            <div class="container">
                <div class="row pb-5 n__box-shadow">
                    <div class="col-12 mx-auto">
                        <div class="technology-platform-single__content entry-content">
                            <?php
                            the_content();

                            wp_link_pages(
                                array(
                                    'before' => '<div class="page-links">' . esc_html__('Pages:', 'unl'),
                                    'after' => '</div>',
                                )
                            );
                            ?>
                        </div>
                    </div>
                </div>
            </div>
        </article>

    <?php endwhile; ?>
</main>

<?php
get_footer();
