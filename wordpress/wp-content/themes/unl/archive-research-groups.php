<?php

/**
 * The template for displaying the Research Groups archive.
 *
 * @package UNL
 */

get_header();

$research_groups_query = new WP_Query(
    array(
        'post_type'      => 'research-groups',
        'post_status'    => 'publish',
        'posts_per_page' => -1,
        'orderby'        => 'menu_order title',
        'order'          => 'ASC',
    )
);

$intro_text = get_field('intro_text', 'option');

$breadcrumbs = array(
    array(
        'label' => __('Home', 'unl'),
        'url'   => home_url('/'),
    ),
);

$research_page = get_page_by_path('research');
if ($research_page instanceof WP_Post) {
    $breadcrumbs[] = array(
        'label' => get_the_title($research_page),
        'url'   => get_permalink($research_page),
    );
}

$archive_title = post_type_archive_title('', false);
if (!$archive_title) {
    $archive_title = __('Research Groups', 'unl');
}

$breadcrumbs[] = array(
    'label' => $archive_title,
    'url'   => '',
);
?>


<main id="primary" class="site-main">
    <section class="research-groups container-fluid">
        <div class="container-fluid breadcrumbs pt-4">
            <div class="container">
                <div class="row">
                    <div class="col-12">
                        <ul class="breadcrumbs list-unstyled p-0 m-0 d-inline-flex flex-wrap">
                            <?php foreach ($breadcrumbs as $index => $crumb) : ?>
                                <li class="<?php echo $index > 0 ? 'ms-2' : ''; ?>">
                                    <?php if (!empty($crumb['url']) && $index < count($breadcrumbs) - 1) : ?>
                                        <a href="<?php echo esc_url($crumb['url']); ?>"><?php echo esc_html($crumb['label']); ?></a>
                                    <?php else : ?>
                                        <span style="color: var(--blue); text-decoration: none; font-size: .8rem; text-transform: uppercase;"><?php echo esc_html($crumb['label']); ?></span>
                                    <?php endif; ?>
                                </li>

                                <?php if ($index < count($breadcrumbs) - 1) : ?>
                                    <span class="separator d-block ms-2 c-gray">&gt;</span>
                                <?php endif; ?>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="row title-page py-3">
                        <div class="title__wrapper col-12 mx-auto">
                            <!-- <div class="title__wrapper col-12 col-md-10 mx-auto"> -->
                            <h1 class="title title-g text-blue my-3"><?php echo esc_html__('Research Groups', 'unl'); ?></h1>
                        </div>
                    </div>
                    <?php if ($intro_text) : ?>
                        <div class="research-groups__intro text-white"><?php echo $intro_text; ?></div>
                    <?php endif; ?>

                    <?php if ($research_groups_query->have_posts()) : ?>
                        <div class="research-groups__cards justify-content-between mb-5">
                            <?php
                            $card_index = 0;
                            while ($research_groups_query->have_posts()) :
                                $research_groups_query->the_post();
                                $background_image = get_the_post_thumbnail_url(get_the_ID(), 'large');
                                $title = get_the_title();
                            ?>
                                <button
                                    class="js-team-card research-groups__card p-3"
                                    data-index="<?php echo esc_attr($card_index); ?>"
                                    <?php if ($background_image) : ?>style="background-image: url(<?php echo esc_url($background_image); ?>);" <?php endif; ?>>
                                    <p class="research-groups__card--title text-uppercase fw-bold fs-5">
                                        <?php echo esc_html($title); ?>
                                        <span class="text-end mt-auto">
                                            <svg class="research-groups__card-icon" xmlns="http://www.w3.org/2000/svg" width="18" height="14" viewBox="0 0 17 32" fill="none">
                                                <path d="M1 31L16 16" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" />
                                                <path d="M16 16L1.00001 1" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" />
                                            </svg>
                                            <svg class="research-groups__card-icon--active" xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 32 25" fill="none">
                                                <path d="M1.5 3.43359L13 14.9336" stroke="white" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" />
                                                <path d="M13 14.9336L24.5 3.43359" stroke="white" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" />
                                            </svg>
                                        </span>
                                    </p>
                                </button>
                            <?php
                                $card_index++;
                            endwhile;
                            ?>
                        </div>

                        <?php
                        $page_index = 0;
                        $research_groups_query->rewind_posts();
                        while ($research_groups_query->have_posts()) :
                            $research_groups_query->the_post();
                            $group_id = get_the_ID();
                            $group_title = get_the_title();
                            $lab_about = get_field('lab_about', $group_id);
                            $publications = (is_array($lab_about) && !empty($lab_about['publications']) && is_array($lab_about['publications']))
                                ? $lab_about['publications']
                                : array();
                            $teams = get_field('teams', $group_id);
                            $projects = get_field('projects', $group_id);
                        ?>
                            <div class="js-team-page team-page" data-index="<?php echo esc_attr($page_index); ?>">
                                <div class="team-content w-100">
                                    <div class="title-wrapper">
                                        <h2 class="research-groups__lab-title fs-3">
                                            <span class="marker">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="23" height="23" viewBox="0 0 27 27" fill="none">
                                                    <circle cx="13.5" cy="13.5" r="13.5" fill="#D48BD4" />
                                                </svg>
                                            </span>
                                            <?php echo esc_html($group_title); ?>
                                            <span class="research-groups__lab-title--complement">about</span>
                                        </h2>
                                    </div>

                                    <?php if (!empty($lab_about)) : ?>
                                        <?php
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
                                        ?>
                                        <div class="about col-12">
                                            <div class="about__profile col-md-3">
                                                <div class="researcher">
                                                    <?php if (!empty($profile_image['url'])) : ?>
                                                        <div class="js-open-popup" data-popup="bio-<?php echo esc_attr($group_id); ?>" tabindex="0" style="cursor: pointer;">
                                                            <img class="researcher__photo" src="<?php echo esc_url($profile_image['url']); ?>" alt="<?php echo esc_attr($profile_image['alt']); ?>">
                                                        </div>
                                                    <?php endif; ?>

                                                    <?php if ($profile_name || $profile_role) : ?>
                                                        <div class="researcher__role p-3 js-open-popup" data-popup="bio-<?php echo esc_attr($group_id); ?>" tabindex="0" style="cursor: pointer;">
                                                            <?php if ($profile_name) : ?>
                                                                <p class="font-video mb-2 fw-bold" style="color: var(--light-purple);"><?php echo esc_html($profile_name); ?></p>
                                                            <?php endif; ?>
                                                            <?php if ($profile_role) : ?>
                                                                <p class="text-uppercase"><?php echo esc_html($profile_role); ?></p>
                                                            <?php endif; ?>
                                                            <div class="profile__icon">
                                                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 37 36" fill="none">
                                                                    <path d="M1.95605 18.0312L35.7506 17.8846" stroke="currentColor" stroke-width="5" stroke-linecap="round"></path>
                                                                    <path d="M18.7783 1.20898L18.9275 35.0009" stroke="currentColor" stroke-width="5" stroke-linecap="round"></path>
                                                                </svg>
                                                            </div>
                                                        </div>
                                                    <?php endif; ?>
                                                </div>

                                                <?php if ($email || !empty($research_area_button)) : ?>
                                                    <div class="mt-3">
                                                        <?php if ($email) : ?>
                                                            <a class="btn btn__transparent w-100" href="mailto:<?php echo esc_attr($email); ?>" role="link" tabindex="0">
                                                                <?php echo esc_html__('Send email', 'unl'); ?>
                                                            </a>
                                                        <?php endif; ?>

                                                        <?php if (!empty($research_area_button['url']) && !empty($research_area_button['title'])) : ?>
                                                            <a
                                                                class="btn btn__transparent w-100 mt-3"
                                                                href="<?php echo esc_url($research_area_button['url']); ?>"
                                                                role="link"
                                                                tabindex="0"
                                                                target="<?php echo esc_attr($research_area_button['target'] ?: '_self'); ?>">
                                                                <?php echo esc_html($research_area_button['title']); ?>
                                                            </a>
                                                        <?php endif; ?>
                                                    </div>
                                                <?php endif; ?>
                                            </div>

                                            <div class="about__description col-md-8">
                                                <?php
                                                if ($lab_about_text) {
                                                    echo wp_kses_post($lab_about_text);
                                                }
                                                ?>
                                                <div class="d-flex flex-wrap justify-content-between mt-auto">
                                                    <?php if ($publications_popup_text) : ?>
                                                        <button class="btn btn__purple js-open-popup btn-latest" data-popup="publications-<?php echo esc_attr($group_id); ?>" role="button" tabindex="0">
                                                            <?php echo esc_html__('Publications', 'unl'); ?>
                                                        </button>
                                                    <?php endif; ?>

                                                    <?php if ($awards_popup_text) : ?>
                                                        <button class="btn btn__purple js-open-popup btn-latest" data-popup="awards-<?php echo esc_attr($group_id); ?>" role="button" tabindex="0">
                                                            <?php echo esc_html__('Awards', 'unl'); ?>
                                                        </button>
                                                    <?php endif; ?>

                                                    <?php if ($links_popup_text) : ?>
                                                        <button class="btn btn__purple js-open-popup btn-latest" data-popup="links-<?php echo esc_attr($group_id); ?>" role="button" tabindex="0">
                                                            <?php echo esc_html__('Links', 'unl'); ?>
                                                        </button>
                                                    <?php endif; ?>
                                                </div>
                                            </div>

                                            <?php if ($bio_text || $profile_name || $profile_role || !empty($profile_image['url'])) : ?>
                                                <div class="js-popup bio-<?php echo esc_attr($group_id); ?> popup">
                                                    <div class="popup__content col-10 col-md-6 p-5">
                                                        <span role="button" tabindex="0" class="js-close-popup close__popup ml-auto mb-2">&times;</span>
                                                        <div class="popup__text c-white">
                                                            <?php if (!empty($profile_image['url'])) : ?>
                                                                <img class="popup__photo--small" src="<?php echo esc_url($profile_image['url']); ?>" alt="<?php echo esc_attr($profile_image['alt']); ?>">
                                                            <?php endif; ?>
                                                            <?php if ($profile_name) : ?>
                                                                <p class="font-video mb-2 name" style="color: var(--light-purple);"><?php echo esc_html($profile_name); ?></p>
                                                            <?php endif; ?>
                                                            <?php if ($profile_role) : ?>
                                                                <p class="font-video role text-uppercase"><?php echo esc_html($profile_role); ?></p>
                                                            <?php endif; ?>
                                                            <?php echo wp_kses_post($bio_text); ?>
                                                        </div>
                                                    </div>
                                                </div>
                                            <?php endif; ?>

                                            <?php if ($publications_popup_text) : ?>
                                                <div class="js-popup publications-<?php echo esc_attr($group_id); ?> popup">
                                                    <div class="popup__content col-10 col-md-6 p-5">
                                                        <span role="button" tabindex="0" class="js-close-popup close__popup ml-auto mb-2">&times;</span>
                                                        <div class="popup__text c-white">
                                                            <h4 class="popup__title"><?php echo esc_html__('Publications', 'unl'); ?></h4>
                                                            <?php echo wp_kses_post($publications_popup_text); ?>
                                                        </div>
                                                    </div>
                                                </div>
                                            <?php endif; ?>

                                            <?php if ($awards_popup_text) : ?>
                                                <div class="js-popup awards-<?php echo esc_attr($group_id); ?> popup">
                                                    <div class="popup__content col-10 col-md-6 p-5">
                                                        <span role="button" tabindex="0" class="js-close-popup close__popup ml-auto mb-2">&times;</span>
                                                        <div class="popup__text c-white">
                                                            <h4 class="popup__title"><?php echo esc_html__('Awards', 'unl'); ?></h4>
                                                            <?php echo wp_kses_post($awards_popup_text); ?>
                                                        </div>
                                                    </div>
                                                </div>
                                            <?php endif; ?>

                                            <?php if ($links_popup_text) : ?>
                                                <div class="js-popup links-<?php echo esc_attr($group_id); ?> popup">
                                                    <div class="popup__content col-10 col-md-6 p-5">
                                                        <span role="button" tabindex="0" class="js-close-popup close__popup ml-auto mb-2">&times;</span>
                                                        <div class="popup__text c-white">
                                                            <h4 class="popup__title"><?php echo esc_html__('Links', 'unl'); ?></h4>
                                                            <?php echo wp_kses_post($links_popup_text); ?>
                                                        </div>
                                                    </div>
                                                </div>
                                            <?php endif; ?>
                                        </div>
                                    <?php endif; ?>

                                    <?php if (!empty($projects) && is_array($projects)) : ?>
                                        <div class="w-100">
                                            <div class="title-wrapper">
                                                <h2 class="research-groups__lab-title fs-3">
                                                    <span class="marker">
                                                        <svg xmlns="http://www.w3.org/2000/svg" width="23" height="23" viewBox="0 0 27 27" fill="none">
                                                            <circle cx="13.5" cy="13.5" r="13.5" fill="#D48BD4" />
                                                        </svg>
                                                    </span>
                                                    <?php echo esc_html($group_title); ?>
                                                    <span class="research-groups__lab-title--complement">Projects</span>
                                                </h2>
                                            </div>

                                            <div class="projects col-12 bg-malha-white">
                                                <h4 class="projects__subtitle fs-3"><?php echo esc_html__('Know our Projects', 'unl'); ?></h4>
                                                <div class="projects__cards--container">
                                                    <?php
                                                    foreach ($projects as $project_index => $project_post) :
                                                        $project_id = $project_post instanceof WP_Post ? $project_post->ID : (int) $project_post;
                                                        if (!$project_id) {
                                                            continue;
                                                        }

                                                        $project_title = get_the_title($project_id);
                                                        $project_link = get_permalink($project_id);
                                                        $extended_content = get_extended(get_post_field('post_content', $project_id));
                                                        $before_more = apply_filters('the_content', $extended_content['main']);
                                                        $after_more = !empty($extended_content['extended']) ? apply_filters('the_content', $extended_content['extended']) : '';
                                                        $project_description = get_field('short_description', $project_id);
                                                        $popup_key = 'project-' . $group_id . '-' . $project_index;
                                                    ?>
                                                        <a class="project__link fs-3 js-open-popup" style="font-weight: 100;" role="button" data-popup="<?php echo esc_attr($popup_key); ?>" tabindex="0" href="<?php echo esc_url($project_link); ?>">
                                                            <p class="mb-2"><?php echo esc_html($project_title); ?></p>
                                                            <div class="mb-0" style="font-size: .8rem;"><?php echo $project_description; ?></div>
                                                            <div class="text-end mt-auto">
                                                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 37 36" fill="none">
                                                                    <path d="M1.95605 18.0312L35.7506 17.8846" stroke="currentColor" stroke-width="5" stroke-linecap="round" />
                                                                    <path d="M18.7783 1.20898L18.9275 35.0009" stroke="currentColor" stroke-width="5" stroke-linecap="round" />
                                                                </svg>
                                                            </div>
                                                        </a>

                                                        <div class="js-popup <?php echo esc_attr($popup_key); ?> popup">
                                                            <div class="popup__content col-10 col-md-6 p-5">
                                                                <span role="button" tabindex="0" class="js-close-popup close__popup ml-auto mb-2">&times;</span>
                                                                <div class="popup__text c-white">
                                                                    <?php if ($project_title) : ?>
                                                                        <p class="font-video mb-2" style="color: var(--light-purple);"><?php echo esc_html($project_title); ?></p>
                                                                    <?php endif; ?>
                                                                    <?php echo $before_more; ?>
                                                                    <?php echo $after_more; ?>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    <?php endforeach; ?>
                                                </div>
                                            </div>
                                        </div>
                                    <?php endif; ?>

                                    <?php if (!empty($teams) && is_array($teams)) : ?>
                                        <div class="w-100">
                                            <div class="title-wrapper">
                                                <h2 class="research-groups__lab-title fs-3">
                                                    <span class="marker">
                                                        <svg xmlns="http://www.w3.org/2000/svg" width="23" height="23" viewBox="0 0 27 27" fill="none">
                                                            <circle cx="13.5" cy="13.5" r="13.5" fill="#D48BD4" />
                                                        </svg>
                                                    </span>
                                                    <?php echo esc_html($group_title); ?>
                                                    <span class="research-groups__lab-title--complement">Team</span>
                                                </h2>
                                            </div>

                                            <div class="profiles team__profiles justify-content-center">
                                                <div class="team__subtitle--wrapper col-12">
                                                    <h4 class="team__subtitle fs-3 mx-auto w-100"><?php echo esc_html__('Team', 'unl'); ?></h4>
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
                                                    <div class="js-open-popup js-profile team-profile__wrapper justify-content-center col-12 col-md-2 d-flex" data-popup="<?php echo esc_attr($profile_key); ?>" tabindex="0">
                                                        <div class="profile__team-member mb-3">
                                                            <img class="profile__photo" src="<?php echo esc_url($team_photo_url); ?>" alt="<?php echo esc_attr($team_name); ?>">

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
                                                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 37 36" fill="none">
                                                                        <path d="M1.95605 18.0312L35.7506 17.8846" stroke="currentColor" stroke-width="5" stroke-linecap="round" />
                                                                        <path d="M18.7783 1.20898L18.9275 35.0009" stroke="currentColor" stroke-width="5" stroke-linecap="round" />
                                                                    </svg>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <div class="js-popup popup popup--profile <?php echo esc_attr($profile_key); ?>">
                                                        <div class="popup__content col-10 col-md-6 p-5">
                                                            <span role="button" tabindex="0" class="js-close-popup close__popup ml-auto mb-2">&times;</span>
                                                            <div class="popup__text c-white">
                                                                <img class="popup__photo--small" src="<?php echo esc_url($team_photo_url); ?>" alt="<?php echo esc_attr($team_name); ?>">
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
                                                                                <a href="<?php echo esc_url($team_cienciavitae['url']); ?>" target="<?php echo esc_attr($team_cienciavitae['target'] ?: '_blank'); ?>" rel="noopener">
                                                                                    <?php echo esc_html($team_cienciavitae['url']); ?>
                                                                                </a>
                                                                            </p>
                                                                        <?php endif; ?>
                                                                        <?php if ($team_orcid) : ?>
                                                                            <p class="mb-1"><strong><?php echo esc_html__('ORCID:', 'unl'); ?></strong> <?php echo esc_html($team_orcid); ?></p>
                                                                        <?php endif; ?>
                                                                        <?php if ($team_email) : ?>
                                                                            <p class="mb-0"><strong><?php echo esc_html__('Email:', 'unl'); ?></strong> <a href="mailto:<?php echo esc_attr($team_email); ?>"><?php echo esc_html($team_email); ?></a></p>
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

                                    <?php if (!empty($publications)) : ?>
                                        <div class="w-100">
                                            <div class="title-wrapper">
                                                <h3 class="publications__title fs-5">
                                                    <span class="marker">
                                                        <svg xmlns="http://www.w3.org/2000/svg" width="23" height="23" viewBox="0 0 27 27" fill="none">
                                                            <circle cx="13.5" cy="13.5" r="13.5" fill="#D48BD4" />
                                                        </svg>
                                                    </span>
                                                    <?php echo esc_html($group_title); ?>
                                                    <span class="publications__title--complement">Publications</span>
                                                </h3>
                                            </div>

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
                            </div>
                        <?php
                            $page_index++;
                        endwhile;
                        ?>
                    <?php else : ?>
                        <p><?php echo esc_html__('No research groups found.', 'unl'); ?></p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </section>
</main>

<?php
wp_reset_postdata();
?>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const teamCards = document.querySelectorAll('.js-team-card');
        const teamPages = document.querySelectorAll('.js-team-page');

        function showPage(index) {
            teamPages.forEach(function(page) {
                page.classList.remove('page-active');
            });

            teamCards.forEach(function(card) {
                card.classList.remove('card-active');
            });

            const pageToShow = document.querySelector('.js-team-page[data-index="' + index + '"]');
            const cardToActivate = document.querySelector('.js-team-card[data-index="' + index + '"]');

            if (pageToShow && cardToActivate) {
                pageToShow.classList.add('page-active');
                cardToActivate.classList.add('card-active');
            }
        }

        if (teamCards.length > 0) {
            const firstCardIndex = teamCards[0].getAttribute('data-index');
            showPage(firstCardIndex);
        }

        teamCards.forEach(function(card) {
            card.addEventListener('click', function() {
                const index = card.getAttribute('data-index');
                showPage(index);
            });
        });

        const popupButtons = document.querySelectorAll('.js-open-popup');
        const closeButtons = document.querySelectorAll('.js-close-popup');

        popupButtons.forEach(function(btn) {
            btn.addEventListener('click', function(event) {
                event.preventDefault();
                const popupType = btn.getAttribute('data-popup');
                const teamPage = btn.closest('.js-team-page');

                if (!teamPage) {
                    return;
                }

                const popup = teamPage.querySelector('.js-popup.' + popupType);
                if (popup) {
                    popup.classList.add('show-popup');
                }
            });
        });

        closeButtons.forEach(function(closeBtn) {
            closeBtn.addEventListener('click', function() {
                const popup = closeBtn.closest('.js-popup');
                if (popup) {
                    popup.classList.remove('show-popup');
                }
            });
        });

        document.addEventListener('click', function(event) {
            if (event.target.classList.contains('js-popup')) {
                event.target.classList.remove('show-popup');
            }
        });

        const popups = document.querySelectorAll('.popup__content');
        const patterns = ['pattern-1', 'pattern-2', 'pattern-3', 'pattern-4', 'pattern-5', 'pattern-6', 'pattern-7', 'pattern-8'];

        popups.forEach(function(popup) {
            const randomPattern = patterns[Math.floor(Math.random() * patterns.length)];
            popup.classList.add(randomPattern);
        });
    });
</script>

<?php
get_footer();
