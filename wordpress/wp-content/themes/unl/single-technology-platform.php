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

<main id="primary" class="site-main">
    <style>
        .technology-platform-single {
            overflow-x: hidden;
        }

        .technology-platform-single__team-title {
            align-items: center;
            color: var(--secondary-blue);
            display: flex;
            gap: 0.5rem;
            margin-bottom: 0.5rem;
        }

        .technology-platform-single__team-bullet {
            background-color: var(--secondary-pink);
            border-radius: 50%;
            display: inline-block;
            flex-shrink: 0;
            height: 0.8rem;
            width: 0.8rem;
            margin-right: 10px;
        }

        .technology-platform-single__team-divider {
            border: 0;
            border-top: 2px solid var(--secondary-blue);
            margin: 0 0 1.5rem;
            opacity: 1;
            width: 100%;
        }

        .technology-platform-single__team-text {
            color: var(--secondary-blue);
        }

        #teams .inner-article-col {
            background-color: var(--secondary-pink) !important;
            border-radius: 1rem;
            color: var(--secondary-blue);
            display: flex;
            flex-direction: column;
            overflow: hidden;
            transition: color 0.3s ease;
        }

        #teams .has-bio .inner-article-col {
            cursor: pointer;
        }

        #teams .js-profile:hover .inner-article-col,
        #teams .js-profile:focus-visible .inner-article-col {
            color: #fff;
        }

        #teams .inner-article-col>img {
            aspect-ratio: 1 / 1;
            flex-shrink: 0;
            object-fit: cover;
            object-position: top;
            width: 100%;
        }

        #teams .inner-article-col .content-col-inner {
            display: flex;
            flex: 1 1 auto;
            flex-direction: column;
            min-height: 0;
        }

        #teams .inner-article-col .team-member__small-bio {
            flex: 1 1 auto;
            min-height: 0;
            overflow-wrap: break-word;
            word-wrap: break-word;
        }

        #teams .inner-article-col .team-member__small-bio>div {
            min-width: 0;
            overflow-wrap: break-word;
            word-wrap: break-word;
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
        $banner       = get_field('banner');
        $section_team = get_field('section_team');
        $team_title   = $section_team['section_title'] ?? '';
        $team_text    = $section_team['section_text'] ?? '';
        $team_members = $section_team['team'] ?? array();
    ?>

        <article id="post-<?php the_ID(); ?>" <?php post_class('technology-platform-single single-post'); ?>>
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
                <section class="row pb-5 n__box-shadow">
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
                </section>

                <?php if (!empty($team_title) || !empty($team_text) || !empty($team_members)) : ?>
                    <section id="teams" class="row pb-5 pt-3">
                        <div class="col-12 mx-auto">
                            <?php if (!empty($team_title)) : ?>
                                <h2 class="technology-platform-single__team-title text-uppercase">
                                    <span class="technology-platform-single__team-bullet" aria-hidden="true"></span><?php echo esc_html($team_title); ?>
                                </h2>
                                <hr class="technology-platform-single__team-divider">
                            <?php endif; ?>
                            <?php if (!empty($team_text)) : ?>
                                <div class="technology-platform-single__team-text mb-4">
                                    <?php echo apply_filters('the_content', $team_text); ?>
                                </div>
                            <?php endif; ?>
                            <?php if (!empty($team_members)) : ?>
                                <div class="relationship-articles row">
                                    <?php foreach ($team_members as $member_index => $member) : ?>
                                        <?php
                                        $member_id = is_object($member) ? $member->ID : (int) $member;
                                        if (!$member_id) {
                                            continue;
                                        }
                                        $member_name   = get_the_title($member_id);
                                        $member_avatar = get_field('avatar', $member_id);
                                        $member_role   = get_field('role', $member_id);
                                        $member_email  = get_field('email', $member_id);
                                        $member_orcid  = get_field('orcid', $member_id);
                                        $member_linkedin = get_field('linkedin', $member_id);
                                        $member_content = apply_filters('the_content', get_post_field('post_content', $member_id));
                                        $member_photo  = get_the_post_thumbnail_url($member_id, 'medium');
                                        $avatar_fallback = 'female' === $member_avatar
                                            ? get_template_directory_uri() . '/assets/avatar-female.png'
                                            : get_template_directory_uri() . '/assets/avatar-male.png';
                                        $member_photo_url = $member_photo ? $member_photo : $avatar_fallback;
                                        $has_member_content = !empty(trim(wp_strip_all_tags($member_content)));
                                        $profile_key = 'profile-technology-platform-team-' . get_the_ID() . '-' . $member_index;
                                        ?>
                                        <div class="<?php echo $has_member_content ? 'js-profile has-bio ' : ''; ?>col-6 col-md-4 col-lg-3 mb-3"<?php echo $has_member_content ? ' data-bs-toggle="modal" data-bs-target="#' . esc_attr($profile_key) . '" tabindex="0"' : ''; ?>>
                                            <div class="inner-article-col position-relative pb-4" style="height: 100%;">
                                                <img src="<?php echo esc_url($member_photo_url); ?>" alt="<?php echo esc_attr($member_name); ?>">
                                                <div class="content-col-inner p-3">
                                                    <div class="team-member__small-bio team-member__role p-2 d-flex justify-content-between">
                                                        <div class="mb-3" style="font-family: 'video', serif;">
                                                            <p class="mb-2"><strong><?php echo esc_html($member_name); ?></strong></p>
                                                            <?php if ($member_role) : ?>
                                                                <p class="role mb-0 video"><?php echo esc_html($member_role); ?></p>
                                                            <?php endif; ?>
                                                        </div>
                                                        <p class="plus my-3 ms-4 text-end position-absolute my-3 start-0 bottom-0 ms-4" style="font-weight: 700; font-size: 1.8rem;">
                                                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 37 36" fill="none" aria-hidden="true" focusable="false">
                                                                <path d="M1.95605 18.0312L35.7506 17.8846" stroke="currentColor" stroke-width="5" stroke-linecap="round"></path>
                                                                <path d="M18.7783 1.20898L18.9275 35.0009" stroke="currentColor" stroke-width="5" stroke-linecap="round"></path>
                                                            </svg>
                                                        </p>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <?php if ($has_member_content) : ?>
                                        <div class="modal fade" id="<?php echo esc_attr($profile_key); ?>" tabindex="-1" aria-labelledby="modalBioLabel" aria-hidden="true">
                                            <div class="modal-dialog modal-dialog-scrollable modal-dialog-centered modal-lg">
                                                <div class="modal-content">
                                                    <div class="modal-header">
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                    </div>
                                                    <div class="modal-body">
                                                        <div class="d-flex justify-content-between align-items-start">
                                                            <div class="n__bio-meta">
                                                                <img class="n__bio-meta__photo" src="<?php echo esc_url($member_photo_url); ?>"
                                                                    alt="<?php echo esc_attr($member_name); ?>">
                                                                <div>
                                                                    <?php if ($member_name) : ?>
                                                                        <h5 class="text-uppercase fw-bold mb-1 text-white"><?php echo esc_html($member_name); ?></h5>
                                                                    <?php endif; ?>
                                                                    <?php if ($member_role) : ?>
                                                                        <span class="bio-popup__role mb-3"><?php echo esc_html($member_role); ?></span>
                                                                    <?php endif; ?>
                                                                </div>
                                                                <?php if ($member_email || $member_orcid || $member_linkedin) : ?>
                                                                    <div class="d-flex gap-2">
                                                                        <?php if ($member_orcid) : ?>
                                                                            <a data-bs-toggle="tooltip" data-bs-title="ORCID Profile" style="width: 33px; aspect-ratio: 1/1;" target="_blank" href="<?php echo esc_url($member_orcid); ?>" class="n_bio-meta-link">
                                                                                <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/orcid-svgrepo-com.svg'); ?>" alt="ORCID Logo">
                                                                            </a>
                                                                        <?php endif; ?>
                                                                        <?php if ($member_email) : ?>
                                                                            <a data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Email" style="padding: 6px; width: 33px; height: 33px; border-radius: 40px;" href="mailto:<?php echo esc_attr($member_email); ?>" class="bg-white d-flex justify-content-center align-items-center n_bio-meta-link">
                                                                                <img style="width: 100%; height: 100%; object-fit: scale-down;" src="<?php echo esc_url(get_template_directory_uri() . '/assets/paper-plane-icon.svg'); ?>" alt="Email Icon">
                                                                            </a>
                                                                        <?php endif; ?>
                                                                        <?php if ($member_linkedin) : ?>
                                                                            <a data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="LinkedIn" style="padding: 5px; width: 33px; height: 33px; border-radius: 40px;" href="<?php echo esc_url($member_linkedin); ?>" class="bg-white d-flex justify-content-center align-items-center n_bio-meta-link">
                                                                                <img style="width: 100%; height: 100%; object-fit: scale-down;" src="<?php echo esc_url(get_template_directory_uri() . '/assets/brand-linkedin.svg'); ?>" alt="LinkedIn Icon">
                                                                            </a>
                                                                        <?php endif; ?>
                                                                    </div>
                                                                <?php endif; ?>
                                                            </div>
                                                            <img class="bio__pattern" src="<?php echo random_pattern(); ?>">
                                                        </div>
                                                        <div class="bio-popup__content">
                                                            <?php echo wp_kses_post($member_content); ?>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <?php endif; ?>
                                    <?php endforeach; ?>
                                </div>
                            <?php endif; ?>
                        </div>
                    </section>
                <?php endif; ?>
            </div>
        </article>

    <?php endwhile; ?>
</main>

<?php
get_footer();
