<?php
get_header();
if (!function_exists('unl_render_technology_platform_items')) {
    /**
     * Render technology platform archive cards.
     *
     * @param string $category Optional meta value used in the category field.
     */
    function unl_render_technology_platform_items($category = '')
    {
        $order_by = get_field('technology_platforms_order_by', 'option') ?: 'title';
        $order    = get_field('technology_platforms_order', 'option') ?: 'ASC';

        $query_args = array(
            'post_type'      => 'technology-platform',
            'post_status'    => 'publish',
            'posts_per_page' => -1,
            'no_found_rows'  => true,
        );

        if ($order_by === 'order') {
            $query_args['meta_key'] = 'order';
            $query_args['orderby']  = array(
                'meta_value_num' => $order,
                'title'          => 'ASC',
            );
        } else {
            $query_args['orderby']  = array(
                $order_by => $order,
            );
        }

        if ($category) {
            $query_args['meta_query'] = array(
                array(
                    'key'     => 'category',
                    'value'   => $category,
                    'compare' => '=',
                ),
            );
        }
        $query = new WP_Query($query_args);
        if (!$query->have_posts()) {
            return;
        }
        echo '<div class="technology-platform-card-list">';
        while ($query->have_posts()) {
            $query->the_post();
            $thumbnail_id = get_post_thumbnail_id();
            $is_external  = get_field('is_external');
            $link         = get_field('link');
            $card_url     = get_permalink();
            $target_attr  = '';

            if ($is_external && !empty($link) && is_array($link) && !empty($link['url'])) {
                $card_url = $link['url'];
                if (!empty($link['target'])) {
                    $target_attr = ' target="' . esc_attr($link['target']) . '"';
                    if ($link['target'] === '_blank') {
                        $target_attr .= ' rel="noopener"';
                    }
                }
            }
?>
            <a class="technology-platform-card" href="<?php echo esc_url($card_url); ?>"<?php echo $target_attr; ?>>
                <?php if ($thumbnail_id): ?>
                    <?php echo wp_get_attachment_image($thumbnail_id, 'large', false, array('class' => 'technology-platform-card__image')); ?>
                <?php endif; ?>
                <span class="technology-platform-card__title"><?php echo esc_html(get_the_title()); ?></span>
            </a>
<?php
        }
        echo '</div>';
        wp_reset_postdata();
    }
}
$technology_platforms_intro_text = get_field('technology_platforms_intro_text', 'option') ? get_field('technology_platforms_intro_text', 'option') : '';
$technology_platforms_bottom_text = get_field('technology_platforms_bottom_text', 'option') ? get_field('technology_platforms_bottom_text', 'option') : '';
$technology_platforms_banner_field = get_field('technology_platforms_banner', 'option');
$technology_platforms_banner_url   = '';

if (is_array($technology_platforms_banner_field) && !empty($technology_platforms_banner_field['url'])) {
    $technology_platforms_banner_url = (string) $technology_platforms_banner_field['url'];
} elseif (is_numeric($technology_platforms_banner_field)) {
    $banner_image_url = wp_get_attachment_image_url((int) $technology_platforms_banner_field, 'full');
    if ($banner_image_url) {
        $technology_platforms_banner_url = $banner_image_url;
    }
} elseif (is_string($technology_platforms_banner_field) && !empty($technology_platforms_banner_field)) {
    $technology_platforms_banner_url = $technology_platforms_banner_field;
}

$technology_platforms_page_title_field = get_field('technology_platforms_page_title', 'option');
$technology_platforms_page_title       = is_string($technology_platforms_page_title_field) ? trim($technology_platforms_page_title_field) : '';
$banner_style                          = $technology_platforms_banner_url ? sprintf(" style=\"background-image: url('%s');\"", esc_url($technology_platforms_banner_url)) : '';
?>
<main id="primary" class="site-main">
    <style>
        .technology-platform-archive {
            padding-bottom: 4rem;
        }

        .technology-platform-archive__intro,
        .technology-platform-archive__bottom {
            color: var(--blue);
        }

        .technology-platform-card-list {
            display: grid;
            gap: 1rem;
            margin: 1rem 0 3rem;
        }

        .technology-platform-card {
            background: var(--blue);
            border-radius: 30px;
            color: #fff;
            display: flex;
            min-height: 96px;
            overflow: hidden;
            position: relative;
            text-decoration: none;
            transition: transform 180ms ease, box-shadow 180ms ease;
        }

        .technology-platform-card:hover,
        .technology-platform-card:focus {
            box-shadow: 0 14px 34px rgba(36, 50, 232, 0.24);
            color: #fff;
            text-decoration: none;
            transform: translateY(-2px);
        }

        .technology-platform-card__image {
            height: 100%;
            inset: 0;
            mask-image: linear-gradient(to right, transparent 0%, rgba(0, 0, 0, 0.25) 26%, #000 62%);
            -webkit-mask-image: linear-gradient(to right, transparent 0%, rgba(0, 0, 0, 0.25) 26%, #000 62%);
            object-fit: cover;
            object-position: center;
            position: absolute;
            width: 100%;
        }

        .technology-platform-card__title {
            align-self: center;
            color: #fff;
            display: block;
            font-family: "video light", sans-serif;
            font-size: 1.05rem;
            font-weight: 500;
            letter-spacing: 0.2em;
            line-height: 1.28;
            max-width: 280px;
            padding: 1.25rem 2rem;
            position: relative;
            text-transform: uppercase;
            z-index: 1;
        }

        @media (min-width: 768px) {
            .technology-platform-card-list {
                gap: 1.125rem;
            }

            .technology-platform-card {
                border-radius: 28px;
                min-height: 130px;
            }

            .technology-platform-card__title {
                font-size: 1rem;
                max-width: 300px;
                padding-left: 2rem;
            }
        }

        @media (max-width: 575.98px) {
            .technology-platform-card {
                border-radius: 22px;
                min-height: 110px;
            }

            .technology-platform-card__image {
                mask-image: linear-gradient(to right, transparent 0%, rgba(0, 0, 0, 0.35) 42%, #000 78%);
                -webkit-mask-image: linear-gradient(to right, transparent 0%, rgba(0, 0, 0, 0.35) 42%, #000 78%);
            }

            .technology-platform-card__title {
                font-size: 0.95rem;
                max-width: 230px;
                padding: 1rem 1.25rem;
            }
        }

        .n__page-title-banner {
            height: 300px;
            display: flex;
            align-items: center;
            background-size: cover;
            background-repeat: no-repeat;
        }

        .n__page-title-banner * {
            text-transform: unset;
        }
    </style>
    <div<?php echo $banner_style; ?> class="n__page-title-banner">
        <div class="container">
            <?php if ($technology_platforms_page_title): ?>
                <?php echo wp_kses_post($technology_platforms_page_title); ?>
            <?php endif; ?>
        </div>
        </div>
        <!-- <div class="inner-effects " > -->
        <article id="post-1353" class="container-fluid technology-platform-archive post-1353 page type-page status-publish has-post-thumbnail hentry">
            <div class="container">
                <div class="my-5">
                    <?php echo $technology_platforms_intro_text; ?>
                </div>
                <div class="row">
                    <div class="col-12 ">
                        <?php unl_render_technology_platform_items(); ?>
                    </div>
                </div>
                <?php if ($technology_platforms_bottom_text): ?>
                    <div class="technology-platform-archive__bottom">
                        <?php echo $technology_platforms_bottom_text; ?>
                    </div>
                <?php endif; ?>
            </div>
        </article>
</main>
<?php get_footer(); ?>