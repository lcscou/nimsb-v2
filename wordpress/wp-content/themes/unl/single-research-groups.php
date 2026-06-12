<?php

/**
 * The template for displaying the Research Groups archive.
 *
 * @package UNL
 */
get_header();
$terms = get_the_terms(get_the_ID(), 'research-area');
$lab_about = get_field('lab_about');
$group_id = get_the_ID();
$profile_image = isset($lab_about['profile_image']) ? $lab_about['profile_image'] : null;
$profile_name = isset($lab_about['profile_name']) ? $lab_about['profile_name'] : '';
$profile_role = isset($lab_about['profile_role']) ? $lab_about['profile_role'] : '';
$bio_text = isset($lab_about['bio_text']) ? $lab_about['bio_text'] : '';
$email = isset($lab_about['email']) ? $lab_about['email'] : '';
$research_area_button = isset($lab_about['research_area_button']) ? $lab_about['research_area_button'] : null;
$lab_about_text = isset($lab_about['lab_about_text']) ? $lab_about['lab_about_text'] : '';
$publications_popup_text = isset($lab_about['publications_popup_text']) ? $lab_about['publications_popup_text'] : '';
$awards_popup_text = isset($lab_about['awards_popup_text']) ? $lab_about['awards_popup_text'] : '';
$links_popup_text = isset($lab_about['links_popup_text']) ? $lab_about['links_popup_text'] : '';
$teams = get_field('teams');
$publications = (is_array($lab_about) && !empty($lab_about['publications']) && is_array($lab_about['publications']))
    ? $lab_about['publications']
    : array();
$current_path = trim($_SERVER['REQUEST_URI'], '/');
$know_better_url = home_url(trailingslashit($current_path) . 'know-better-our-research');
?>
<style>
    .page-title-banner {
        height: 300px;
        text-transform: uppercase;
        background-color: var(--secondary-blue);
    }

    .page_title-featured-image {
        height: 250px;
        background-color: var(--primary-blue);
        border-radius: 30px;
    }

    .n__page {
        min-height: calc(100dvh - 100px);
    }

    .n__meta {
        height: calc(300px - (250px / 2));
        display: flex;
        flex-direction: column;
        justify-content: center;
    }

    .page_title-featured-image {
        overflow: hidden;
        border: 1px solid white;
    }

    .page_title-featured-image img {
        height: 100%;
        width: 100%;
        object-fit: cover;
    }

    #research-group-about {
        min-height: 300px;
        border-radius: 30px;
        background-color: var(--secondary-blue);
    }

    .page_title-featured-image-wrapper {
        margin-top: calc((250px / 2) * -1);
    }

    .section-about {
        margin: 50px 0;
    }

    .n__section-title {
        color: var(--secondary-pink);
        text-transform: uppercase;
        position: relative;
        display: flex;
        align-items: center;
        margin-bottom: 30px;
    }

    .n__section-title span {
        color: var(--secondary-blue);
        margin-left: 15px;
    }

    .n__section-title::before {
        content: "";
        display: block;
        width: 15px;
        height: 15px;
        border-radius: 50px;
        margin-right: 15px;
        background-color: var(--secondary-pink);
    }

    .research-group-about-wrapper {
        display: flex;
        padding: 50px;
        gap: 50px;
    }

    .n__left {
        width: 20%;
    }

    .n__right {
        width: 80%;
    }

    section {
        scroll-margin-top: 130px;
    }

    .n__researcher {
        border: 1px solid white;
        border-radius: 30px;
        overflow: hidden;
    }

    .publication__list::before {
        display: none;
    }

    .btn.n__btn-pink {
        background-color: var(--secondary-pink);
        color: var(--secondary-blue);
        border: none !important;
        font-weight: 600;
        line-height: normal;
    }

    .n__btn-outline {
        background-color: transparent;
        justify-content: center;
        line-height: normal;
    }

    .publications__content {
        padding-bottom: unset !important;
    }
</style>
<main class="n__page">
    <div class="page-title-banner">
        <div class="container">
            <div class="n__meta">
                <h1 class="text-white"><?php the_title(); ?> </h1>
                <h2 class="text-pink">
                    <?php if (! empty($terms) && ! is_wp_error($terms)) {
                        echo esc_html($terms[0]->name);
                    }; ?>
                </h2>
            </div>
        </div>
    </div>
    <div class="container page_title-featured-image-wrapper">
        <div class="page_title-featured-image">
            <img src="<?php echo get_the_post_thumbnail_url(); ?>" />
        </div>
    </div>
    <section class="section-about">
        <div class="container">
            <h3 class="n__section-title"><?php the_title(); ?> <span><?php _e('about', 'unl'); ?></span></h3>
            <div id="research-group-about">
                <div class="research-group-about-wrapper">
                    <div class="n__left">
                        <div class="n__researcher ">
                            <div class="js-open-popup" data-popup="bio" tabindex="0" style="cursor: pointer;">
                                <img class="researcher__photo"
                                    src="http://nimsb.local/wp-content/uploads/2025/03/jacinto-lab.jpg"
                                    alt="Jacinto Lab">
                            </div>
                            <div class="researcher__role p-3 " data-popup="bio" tabindex="0" style="cursor: pointer;">
                                <h5 class="font-video mb-2 font-lg fw-bold text-white">
                                    <?php esc_html_e($profile_name); ?></h5>
                                <p class="text-capitalize"><?php esc_html_e($profile_role); ?></p>
                                <div class="profile__icon">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 37 36"
                                        fill="none">
                                        <path d="M1.95605 18.0312L35.7506 17.8846" stroke="var(--secondary-pink)"
                                            stroke-width="5" stroke-linecap="round"></path>
                                        <path d="M18.7783 1.20898L18.9275 35.0009" stroke="var(--secondary-pink)"
                                            stroke-width="5" stroke-linecap="round"></path>
                                    </svg>
                                </div>
                            </div>
                            <!-- <div class="researcher__role p-3">
                                                                                                                            </div> -->
                        </div>
                        <a href="" class="btn btn-sm w-100 n__btn-outline mt-2"><?php _e('Send Email', 'unl'); ?></a>
                    </div>
                    <div class="n__right text-white">
                        <?php echo $lab_about_text; ?>
                        <div class="d-flex gap-3">
                            <a href="#publications"
                                class="btn n__btn-pink"><?php _e("Full list of publications", "unl"); ?></a>
                            <a href="<?php echo $know_better_url; ?>"
                                class="btn n__btn-pink"><?php _e('Know better our research', 'unl'); ?></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <section>
        <div class="container">
            <h3 class="n__section-title"><?php the_title(); ?> <span><?php _e('team', 'unl'); ?></span></h3>
            <?php if (!empty($teams) && is_array($teams)) : ?>
                <div class="w-100">
                    <div class="profiles team__profiles justify-content-center">
                        <div class="team__subtitle--wrapper col-12">
                            <h4 class="team__subtitle fs-3 mx-auto w-100"><?php echo esc_html__('Meet Our Team', 'unl'); ?>
                            </h4>
                        </div>
                        <?php
                        foreach ($teams as $team_index => $team_post) :
                            $team_id = $team_post instanceof WP_Post ? $team_post->ID : (int) $team_post;
                            if (!$team_id) {
                                continue;
                            }
                            $team_name = get_the_title($team_id);
                            $team_avatar = get_field('avatar', $team_id);
                            $team_role = get_field('role', $team_id);
                            $team_email = get_field('email', $team_id);
                            $team_orcid = get_field('orcid', $team_id);
                            $team_cienciavitae = get_field('cienciavitae', $team_id);
                            $team_photo = get_the_post_thumbnail_url($team_id, 'medium');
                            $avatar_fallback = 'female' === $team_avatar
                                ? get_template_directory_uri() . '/assets/avatar-female.png'
                                : get_template_directory_uri() . '/assets/avatar-male.png';
                            $team_photo_url = $team_photo ? $team_photo : $avatar_fallback;
                            $team_bio = apply_filters('the_content', get_post_field('post_content', $team_id));
                            $profile_key = 'profile-' . $group_id . '-' . $team_index;
                        ?>
                            <div class="js-open-popup js-profile team-profile__wrapper justify-content-center col-12 col-md-2 d-flex"
                                data-popup="<?php echo esc_attr($profile_key); ?>" tabindex="0">
                                <div class="profile__team-member mb-3">
                                    <img class="profile__photo" src="<?php echo esc_url($team_photo_url); ?>"
                                        alt="<?php echo esc_attr($team_name); ?>">
                                    <div class="profile__team-member--bio p-3 d-flex justify-content-between">
                                        <div class="bio__text">
                                            <?php if ($team_name) : ?>
                                                <p class="mb-1"><strong><?php echo esc_html($team_name); ?></strong></p>
                                            <?php endif; ?>
                                            <?php if ($team_role) : ?>
                                                <p class="mb-0"><?php echo esc_html($team_role); ?></p>
                                            <?php endif; ?>
                                        </div>
                                        <div class="profile__icon">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 37 36"
                                                fill="none">
                                                <path d="M1.95605 18.0312L35.7506 17.8846" stroke="currentColor"
                                                    stroke-width="5" stroke-linecap="round" />
                                                <path d="M18.7783 1.20898L18.9275 35.0009" stroke="currentColor"
                                                    stroke-width="5" stroke-linecap="round" />
                                            </svg>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="js-popup popup popup--profile <?php echo esc_attr($profile_key); ?>">
                                <div class="popup__content col-10 col-md-6 p-5">
                                    <span role="button" tabindex="0"
                                        class="js-close-popup close__popup ml-auto mb-2">&times;</span>
                                    <div class="popup__text c-white">
                                        <img class="popup__photo--small" src="<?php echo esc_url($team_photo_url); ?>"
                                            alt="<?php echo esc_attr($team_name); ?>">
                                        <div class="bio__text bio__text--popup">
                                            <?php if ($team_name) : ?>
                                                <p class="mb-1"><strong><?php echo esc_html($team_name); ?></strong></p>
                                            <?php endif; ?>
                                            <?php if ($team_role) : ?>
                                                <p><?php echo esc_html($team_role); ?></p>
                                            <?php endif; ?>
                                        </div>
                                        <?php echo $team_bio; ?>
                                        <?php if ($team_email || $team_orcid || !empty($team_cienciavitae['url'])) : ?>
                                            <div class="mt-3">
                                                <?php if (!empty($team_cienciavitae['url'])) : ?>
                                                    <p class="mb-1">
                                                        <strong><?php echo esc_html__('CiênciaVitae:', 'unl'); ?></strong>
                                                        <a href="<?php echo esc_url($team_cienciavitae['url']); ?>"
                                                            target="<?php echo esc_attr($team_cienciavitae['target'] ?: '_blank'); ?>"
                                                            rel="noopener">
                                                            <?php echo esc_html($team_cienciavitae['url']); ?>
                                                        </a>
                                                    </p>
                                                <?php endif; ?>
                                                <?php if ($team_orcid) : ?>
                                                    <p class="mb-1"><strong><?php echo esc_html__('ORCID:', 'unl'); ?></strong>
                                                        <?php echo esc_html($team_orcid); ?></p>
                                                <?php endif; ?>
                                                <?php if ($team_email) : ?>
                                                    <p class="mb-0"><strong><?php echo esc_html__('Email:', 'unl'); ?></strong> <a
                                                            href="mailto:<?php echo esc_attr($team_email); ?>"><?php echo esc_html($team_email); ?></a>
                                                    </p>
                                                <?php endif; ?>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </section>
    <section id="publications">
        <div class="container">
            <h3 class="n__section-title"><?php the_title(); ?> <span><?php _e('publications', 'unl'); ?></span></h3>
            <?php if (!empty($publications)) : ?>
                <div class="w-100 profiles team__profiles ">
                    <div class="publications__content">
                        <ul class="publication__list">
                            <?php foreach ($publications as $publication_row) : ?>
                                <?php if (!empty($publication_row['publication'])) : ?>
                                    <li class="publication__item">
                                        <?php
                                        echo wp_kses(
                                            $publication_row['publication'],
                                            array(
                                                'p' => array(),
                                                'br' => array(),
                                                'strong' => array(),
                                                'em' => array(),
                                                'a' => array(
                                                    'href' => array(),
                                                    'target' => array(),
                                                    'rel' => array(),
                                                ),
                                            )
                                        );
                                        ?>
                                    </li>
                                <?php endif; ?>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </section>
</main>
<?php
get_footer();
