<?php
get_header();
if (!function_exists('unl_render_technology_platform_items')) {
    /**
     * Render technology platform items filtered by the category meta field.
     *
     * @param string $category Meta value used in the category field.
     */
    function unl_render_technology_platform_items($category)
    {
        $query = new WP_Query(array(
            'post_type' => 'technology-platform',
            'post_status' => 'publish',
            'posts_per_page' => -1,
            'orderby' => 'menu_order title',
            'order' => 'ASC',
            'no_found_rows' => true,
            'meta_query' => array(
                array(
                    'key' => 'category',
                    'value' => $category,
                    'compare' => '=',
                ),
            ),
        ));
        if (!$query->have_posts()) {
            return;
        }
        while ($query->have_posts()) {
            $query->the_post();
?>
            <h5 style="font-weight: 600; font-size: 1rem; color: #d7b7f5;"><?php echo esc_html(get_the_title()); ?></h5>
            <p><?php echo esc_html(wp_strip_all_tags(get_the_content())); ?></p>
<?php
        }
        wp_reset_postdata();
    }
}
$technology_platforms_intro_text = get_field('technology_platforms_intro_text', 'option') ? get_field('technology_platforms_intro_text', 'option') : '';
?>
<main id="primary" class="site-main">
    <!-- <div class="inner-effects " > -->
    <article id="post-1353" class="container-fluid post-1353 page type-page status-publish has-post-thumbnail hentry">
        <!--Page Thumbnail-->
        <!-- <div class="row">
            <div class="col-12 g-0 content-thumbnail mb-3 text-center mx-auto thumb-bg-image "
                style=" background-image: url(https://mediumorchid-capybara-348184.hostingersite.com/wp-content/uploads/2025/07/tech.svg); background-position: center;">
                <img width="1320" height="500"
                    src="https://mediumorchid-capybara-348184.hostingersite.com/wp-content/uploads/2025/07/tech.png"
                    class="attachment-horizontal-artigos size-horizontal-artigos wp-post-image" alt="" decoding="async"
                    fetchpriority="high"
                    srcset="https://mediumorchid-capybara-348184.hostingersite.com/wp-content/uploads/2025/07/tech.png 1320w, https://mediumorchid-capybara-348184.hostingersite.com/wp-content/uploads/2025/07/tech-300x114.png 300w, https://mediumorchid-capybara-348184.hostingersite.com/wp-content/uploads/2025/07/tech-1024x388.png 1024w, https://mediumorchid-capybara-348184.hostingersite.com/wp-content/uploads/2025/07/tech-768x291.png 768w"
                    sizes="(max-width: 1320px) 100vw, 1320px">
            </div>
        </div> -->
        <!-- <div class="container">
            <div class="row">
                <div class="col-12 col-md-8 mx-auto">
                    <figcaption class="wp-caption-text">tech</figcaption>
                </div>
            </div>
        </div> -->
        <!--Breadcrumb-->
        <div class="container-fluid breadcrumbs pt-4">
            <div class="container">
                <div class="row">
                    <div class="col-12 text-white hite">
                        <ul class="breadcrumbs list-unstyled p-0 m-0 d-inline-flex flex-wrap">
                            <li><a href="https://mediumorchid-capybara-348184.hostingersite.com">Home</a></li> <span
                                class="separator d-block ms-2 c-gray">&gt;</span>
                            <li class="ms-2"><span
                                    style="color: var(--blue); text-decoration: none; font-size: .8rem; text-transform: uppercase;">Technology
                                    Platforms</span></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
        <!--Page Title-->
        <div class="container">
            <div class="row title-page py-3">
                <div class="title__wrapper col-12 mx-auto">
                    <!-- <div class="title__wrapper col-12 col-md-10 mx-auto"> -->
                    <h1 class="title title-g text-blue my-3"><?php the_archive_title(); ?></h1>
                </div>
            </div>
        </div>
        <div class="container-fluid graphs-icons-white-page position-relative">
            <div class="container my-5">
                <div class="row">
                    <div class="col-12 mx-auto bg-white p-3"
                        style="border-radius: 100px; box-shadow: 1px -1px 69px 0px rgba(0,0,0,0.44); -webkit-box-shadow: 1px -1px 69px 0px rgba(0,0,0,0.44); -moz-box-shadow: 1px -1px 69px 0px rgba(0,0,0,0.44);">
                        <!--Page Content-->
                        <div class="container-fluid container-fluid-col container-fluid-col  ">
                            <div class="container container-col col-container">
                                <!--Call to Actions Repeater-->
                                <div class="row col-repeater ">
                                    <!--Variables-->
                                    <!-- <div class="col-12 col-sm-6 col-xl-auto py-4 px-5" > -->
                                    <div
                                        class=" max-size col-12  mx-auto d-flex flex-wrap col-md-12  py-5  position-relative col__column ">
                                        <!--Type Text-->
                                        <div class="content w-100 ">
                                            <div class="p-4 border"
                                                style="border-color: #5462e6 !important; border-radius: 32px;">
                                                <p style="text-align: center;"><span style="color: #5462e6;"><?php echo $technology_platforms_intro_text; ?></span></p>
                                            </div>
                                        </div>
                                    </div>
                                    <!--Variables-->
                                    <!-- <div class="col-12 col-sm-6 col-xl-auto py-4 px-5" > -->
                                    <div
                                        class=" max-size col-12  mx-auto d-flex flex-wrap col-md-12  text-light py-5  position-relative col__column ">
                                        <!--Type Text-->
                                        <div class="content w-100 ">
                                            <div class="row">
                                                <div class="col-12 col-md-6 col-xl-7">
                                                    <div class="inner-col p-5"
                                                        style="background-color: #5462e6; border-radius: 32px; height: 100%;">
                                                        <h4
                                                            style="font-weight: 500; text-align: left; color: #d7b7f5 !important;">
                                                            OMICS &amp;<br>
                                                            DATA ANALYSIS</h4>
                                                        <p>&nbsp;</p>
                                                        <div class="n__technology-platforms">
                                                            <?php unl_render_technology_platform_items('omics-and-data-analysis'); ?>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-12 col-md-6 col-xl-5">
                                                    <div class="inner-col p-5"
                                                        style="background-color: #5462e6; border-radius: 32px; height: 100%;">
                                                        <h4
                                                            style="font-weight: 500; text-align: left; color: #d7b7f5 !important;">
                                                            DISEASE<br>
                                                            MODELS</h4>
                                                        <p>&nbsp;</p>
                                                        <div class="n__technology-platforms">
                                                            <?php unl_render_technology_platform_items('disease-models'); ?>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <style>
                            .relationship-articles .inner-article-col>img {
                                max-height: 250px;
                                object-fit: cover;
                                object-position: top;
                            }
                        </style>
                        <div class="container-fluid container-fluid-col container-fluid-col  ">
                            <div class="container container-col col-container">
                                <!--Call to Actions Repeater-->
                                <div class="row col-repeater facilities-btn">
                                    <!--Variables-->
                                    <!-- <div class="col-12 col-sm-6 col-xl-auto py-4 px-5" > -->
                                    <div
                                        class=" max-size col-12  mx-auto d-flex flex-wrap col-md-12 light py-5  position-relative col__column ">
                                        <!--Type Text-->
                                        <div class="content w-100 ">
                                            <div class="lista-botoes row">
                                                <div class="col-12 col-md-6 mx-auto">
                                                    <a class="d-flex justify-content-between align-items-center btn mt-4 py-3 px-4 radius-25 text-decoration-none"
                                                        href="https://mediumorchid-capybara-348184.hostingersite.com/"><span
                                                            class="me-4 text-white"><strong>ADDITIONAL NOVA FACILITIES
                                                                (<span
                                                                    style="font-weight: 200; font-size: .8rem;">Coming
                                                                    soon...</span>)</strong></span><svg
                                                            xmlns="http://www.w3.org/2000/svg" width="26" height="22"
                                                            viewBox="0 0 26 22" fill="none">
                                                            <path d="M15 1L25 11M25 11L15 21M25 11H5.96046e-07"
                                                                stroke="white"></path>
                                                        </svg></a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <style>
                            .relationship-articles .inner-article-col>img {
                                max-height: 250px;
                                object-fit: cover;
                                object-position: top;
                            }
                        </style>
                    </div>
                </div>
            </div>
        </div>
    </article>
</main>
<?php get_footer(); ?>