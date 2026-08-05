<?php get_header();
$board_of_directors = get_field('board_of_directors');
$board_title = $board_of_directors['title'] ?? '';
$board_text = $board_of_directors['text'] ?? '';
$board_member_rows = $board_of_directors['members_row'] ?? array();
$coordination_committee = get_field('nimsb-nova_coordination_committee');
$coordination_title = $coordination_committee['title'] ?? '';
$coordination_text = $coordination_committee['text'] ?? '';
$coordination_members = $coordination_committee['members'] ?? array();
$coordination_members_institutions = $coordination_committee['associate_partner'] ?? array();
$supervisory_board = get_field('supervisory_board');
$supervisory_title = $supervisory_board['title'] ?? '';
$supervisory_text = $supervisory_board['text'] ?? '';
$supervisory_members = $supervisory_board['members'] ?? array();
$private_associates = get_field('private_associates');
$private_associates_title = $private_associates['title'] ?? '';
$private_associates_text = $private_associates['text'] ?? '';
$private_associates_members = $private_associates['members'] ?? array();
?>
<style>
    .inner-article-col.bg-white>img {
        flex-shrink: 0;
        aspect-ratio: 1 / 1;
        object-fit: cover;
    }

    .site-main:has(.leadership) {
        color: var(--blue);
        position: relative;
        /* z-index: 1; */
        overflow: hidden;
        background-color: white;
    }

    .leadership-directors {
        position: relative;
    }

    .site-main:has(.leadership) {
        &:before {
            background-image: url(/wp-content/themes/unl/assets/blob5.svg);
            top: -40px;
            /* left: 10px; */
            left: -70px;
            width: 190px;
            /* outline: 1px solid red; */
        }
    }

    .coordination-institutions__figure {
        border: 1px solid white;
        aspect-ratio: 1 / 1;
        border-radius: 30px;
        background: #1b50cc;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 1rem;
        overflow: hidden;
    }

    .coordination-institutions {
        margin-top: 1rem;
    }

    .coordination-institutions__card {
        display: flex;
        flex-direction: column;
        gap: .5rem;
    }

    .coordination-institutions__figure img {
        max-width: 100%;
        max-height: 100%;
        width: auto;
        height: auto;
        object-fit: contain;
    }

    .coordination-institutions__title {
        background: #f3f3f3;
        border-radius: 9999px;
        color: var(--blue);
        font-size: .72rem;
        font-weight: 700;
        margin-bottom: 0;
        padding: .45rem .75rem;
        text-align: center;
        text-transform: uppercase;
    }

    .site-main:has(.leadership) {
        & .container-col:has(.leadership-directors) {
            &:before {
                background-image: url(/wp-content/themes/unl/assets/blob5.svg);
                top: -90px;
                right: -160px;
                aspect-ratio: 1 / 1;
            }
        }

        .inner-article-col {
            border-radius: 2rem !important;
        }
    }
</style>
<main class="site-main py-5  ">
    <div style="color: var(--blue); z-index: 99999999; position: relative;" class="container mb-5 position-relative z-2">
        <div>
            <h2 class="n__title mb-4"><?php the_title(); ?></h2>
        </div>
        <?php the_content(); ?>
    </div>


    <?php if (!empty($board_title) || !empty($board_text) || !empty($board_member_rows)) : ?>
        <section class="container-fluid p-0 relative z-1">
            <div class="container-col container">
                <div class="leadership">
                    <div class="leadership-directors">
                        <div class="col-12 lastest-box p-4 p-md-5<?php echo empty($board_text) ? ' d-none' : ''; ?>">
                            <div class="content">
                                <?php if (!empty($board_title)) : ?>
                                    <h2><?php echo esc_html($board_title); ?></h2>
                                <?php endif; ?>
                                <?php if (!empty($board_text)) : ?>
                                    <?php echo apply_filters('the_content', $board_text); ?>
                                <?php endif; ?>
                            </div>
                        </div>
                        <div class="col-12 p-4 p-md-5 bg-mesh">
                            <?php if (!empty($board_title)) : ?>
                                <h3 class="mb-4"><?php echo esc_html($board_title); ?></h3>
                            <?php endif; ?>
                            <?php if (!empty($board_member_rows)) : ?>
                                <?php foreach ($board_member_rows as $row_index => $member_row) : ?>
                                    <?php
                                    $row_members = $member_row['members'] ?? array();
                                    if (empty($row_members)) {
                                        continue;
                                    }
                                    ?>
                                    <div class="relationship-articles row">
                                        <?php foreach ($row_members as $member_index => $member) : ?>
                                            <?php
                                            $member_id = is_object($member) ? $member->ID : (int) $member;
                                            if (!$member_id) {
                                                continue;
                                            }
                                            $member_name = get_the_title($member_id);
                                            $member_avatar = get_field('avatar', $member_id);
                                            $member_role = get_field('role', $member_id);
                                            $member_email = get_field('email', $member_id);
                                            $member_orcid = get_field('orcid', $member_id);
                                            $member_cienciavitae = get_field('cienciavitae', $member_id);
                                            $member_content = apply_filters('the_content', get_post_field('post_content', $member_id));
                                            $member_photo = get_the_post_thumbnail_url($member_id, 'medium');
                                            $avatar_fallback = 'female' === $member_avatar
                                                ? get_template_directory_uri() . '/assets/avatar-female.png'
                                                : get_template_directory_uri() . '/assets/avatar-male.png';
                                            $member_photo_url = $member_photo ? $member_photo : $avatar_fallback;
                                            $profile_key = 'profile-board-' . get_the_ID() . '-' . $row_index . '-' . $member_index;
                                            ?>
                                            <div class="js-open-popup js-profile col-6 col-md-4 mb-3" data-popup="<?php echo esc_attr($profile_key); ?>" tabindex="0">
                                                <div class="inner-article-col bg-white position-relative pb-4" style="height: 100%;">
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
                                            <div class="js-popup popup popup--profile <?php echo esc_attr($profile_key); ?>">
                                                <div class="popup__content col-10 col-md-6 p-5">
                                                    <span role="button" tabindex="0" class="js-close-popup close__popup ml-auto mb-2">&times;</span>
                                                    <div class="popup__text c-white">
                                                        <img class="popup__photo--small" src="<?php echo esc_url($member_photo_url); ?>" alt="<?php echo esc_attr($member_name); ?>">
                                                        <div class="bio__text bio__text--popup">
                                                            <p class="mb-1"><strong><?php echo esc_html($member_name); ?></strong></p>
                                                            <?php if ($member_role) : ?>
                                                                <p><?php echo esc_html($member_role); ?></p>
                                                            <?php endif; ?>
                                                        </div>
                                                        <?php if ($member_email || $member_orcid || !empty($member_cienciavitae['url'])) : ?>
                                                            <div class="mt-3">
                                                                <?php if (!empty($member_cienciavitae['url'])) : ?>
                                                                    <p class="mb-1">
                                                                        <strong><?php echo esc_html__('CiênciaVitae:', 'unl'); ?></strong>
                                                                        <a href="<?php echo esc_url($member_cienciavitae['url']); ?>" target="<?php echo esc_attr(!empty($member_cienciavitae['target']) ? $member_cienciavitae['target'] : '_blank'); ?>" rel="noopener">
                                                                            <?php echo esc_html($member_cienciavitae['url']); ?>
                                                                        </a>
                                                                    </p>
                                                                <?php endif; ?>
                                                                <?php if ($member_orcid) : ?>
                                                                    <p class="mb-1"><strong><?php echo esc_html__('ORCID:', 'unl'); ?></strong> <?php echo esc_html($member_orcid); ?></p>
                                                                <?php endif; ?>
                                                                <?php if ($member_email) : ?>
                                                                    <p class="mb-0"><strong><?php echo esc_html__('Email:', 'unl'); ?></strong> <a href="mailto:<?php echo esc_attr($member_email); ?>"><?php echo esc_html($member_email); ?></a></p>
                                                                <?php endif; ?>
                                                            </div>
                                                        <?php endif; ?>
                                                        <?php echo $member_content; ?>
                                                    </div>
                                                </div>
                                            </div>
                                        <?php endforeach; ?>
                                    </div>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    <?php endif; ?>
    <?php if (!empty($coordination_title) || !empty($coordination_text) || !empty($coordination_members) || !empty($coordination_members_institutions)) : ?>
        <section class="container-fluid p-0 relative z-1">
            <div class="container-col container">
                <div class="leadership">
                    <div class="leadership-coordination">
                        <div class="col-12 p-4 p-md-5<?php echo empty($coordination_text) ? ' d-none' : ''; ?>">
                            <div class="content">
                                <?php if (!empty($coordination_title)) : ?>
                                    <h2><?php echo esc_html($coordination_title); ?></h2>
                                <?php endif; ?>
                                <?php if (!empty($coordination_text)) : ?>
                                    <?php echo apply_filters('the_content', $coordination_text); ?>
                                <?php endif; ?>
                            </div>
                        </div>
                        <div class="col-12 p-4 p-md-5">
                            <?php if (!empty($coordination_title)) : ?>
                                <h3 class="mb-4 text-white"><?php echo esc_html($coordination_title); ?></h3>
                            <?php endif; ?>
                            <?php if (!empty($coordination_members)) : ?>
                                <div class="relationship-articles row">
                                    <?php foreach ($coordination_members as $member_index => $member) : ?>
                                        <?php
                                        $member_id = is_object($member) ? $member->ID : (int) $member;
                                        if (!$member_id) {
                                            continue;
                                        }
                                        $member_name = get_the_title($member_id);
                                        $member_avatar = get_field('avatar', $member_id);
                                        $member_role = get_field('role', $member_id);
                                        $member_email = get_field('email', $member_id);
                                        $member_orcid = get_field('orcid', $member_id);
                                        $member_cienciavitae = get_field('cienciavitae', $member_id);
                                        $member_content = apply_filters('the_content', get_post_field('post_content', $member_id));
                                        $member_photo = get_the_post_thumbnail_url($member_id, 'medium');
                                        $avatar_fallback = 'female' === $member_avatar
                                            ? get_template_directory_uri() . '/assets/avatar-female.png'
                                            : get_template_directory_uri() . '/assets/avatar-male.png';
                                        $member_photo_url = $member_photo ? $member_photo : $avatar_fallback;
                                        $profile_key = 'profile-coordination-' . get_the_ID() . '-' . $member_index;
                                        ?>
                                        <div class="js-open-popup js-profile col-6 col-md-4 mb-3" data-popup="<?php echo esc_attr($profile_key); ?>" tabindex="0">
                                            <div class="inner-article-col bg-white position-relative pb-4" style="height: 100%;">
                                                <img src="<?php echo esc_url($member_photo_url); ?>" alt="<?php echo esc_attr($member_name); ?>">
                                                <div class="content-col-inner p-3">
                                                    <div class="team-member__small-bio team-member__role p-3 d-flex justify-content-between">
                                                        <div class="mb-3" style="font-family: 'video', serif;">
                                                            <p class="mb-2"><strong><?php echo esc_html($member_name); ?></strong></p>
                                                            <?php if ($member_role) : ?>
                                                                <p class="role mb-0 video"><?php echo esc_html($member_role); ?></p>
                                                            <?php endif; ?>
                                                        </div>
                                                        <p class="plus my-3 ms-4 text-end position-absolute my-3 start-0 bottom-0 ms-4" font-weight: 700; font-size: 1.8rem;">
                                                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 37 36" fill="none" aria-hidden="true" focusable="false">
                                                                <path d="M1.95605 18.0312L35.7506 17.8846" stroke="currentColor" stroke-width="5" stroke-linecap="round"></path>
                                                                <path d="M18.7783 1.20898L18.9275 35.0009" stroke="currentColor" stroke-width="5" stroke-linecap="round"></path>
                                                            </svg>
                                                        </p>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="js-popup popup popup--profile <?php echo esc_attr($profile_key); ?>">
                                            <div class="popup__content col-10 col-md-6 p-5">
                                                <span role="button" tabindex="0" class="js-close-popup close__popup ml-auto mb-2">&times;</span>
                                                <div class="popup__text c-white">
                                                    <img class="popup__photo--small" src="<?php echo esc_url($member_photo_url); ?>" alt="<?php echo esc_attr($member_name); ?>">
                                                    <div class="bio__text bio__text--popup">
                                                        <p class="mb-1"><strong><?php echo esc_html($member_name); ?></strong></p>
                                                        <?php if ($member_role) : ?>
                                                            <p><?php echo esc_html($member_role); ?></p>
                                                        <?php endif; ?>
                                                    </div>
                                                    <?php if ($member_email || $member_orcid || !empty($member_cienciavitae['url'])) : ?>
                                                        <div class="mt-3">
                                                            <?php if (!empty($member_cienciavitae['url'])) : ?>
                                                                <p class="mb-1">
                                                                    <strong><?php echo esc_html__('CiênciaVitae:', 'unl'); ?></strong>
                                                                    <a href="<?php echo esc_url($member_cienciavitae['url']); ?>" target="<?php echo esc_attr(!empty($member_cienciavitae['target']) ? $member_cienciavitae['target'] : '_blank'); ?>" rel="noopener">
                                                                        <?php echo esc_html($member_cienciavitae['url']); ?>
                                                                    </a>
                                                                </p>
                                                            <?php endif; ?>
                                                            <?php if ($member_orcid) : ?>
                                                                <p class="mb-1"><strong><?php echo esc_html__('ORCID:', 'unl'); ?></strong> <?php echo esc_html($member_orcid); ?></p>
                                                            <?php endif; ?>
                                                            <?php if ($member_email) : ?>
                                                                <p class="mb-0"><strong><?php echo esc_html__('Email:', 'unl'); ?></strong> <a href="mailto:<?php echo esc_attr($member_email); ?>"><?php echo esc_html($member_email); ?></a></p>
                                                            <?php endif; ?>
                                                        </div>
                                                    <?php endif; ?>
                                                    <?php echo $member_content; ?>
                                                </div>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            <?php endif; ?>
                            <?php if (!empty($coordination_members_institutions)) : ?>
                                <div class="coordination-institutions row">
                                    <?php foreach ($coordination_members_institutions as $institution) : ?>
                                        <?php
                                        $institution_id = is_object($institution) ? $institution->ID : (int) $institution;
                                        if (!$institution_id) {
                                            continue;
                                        }
                                        $institution_title = get_the_title($institution_id);
                                        $institution_image = get_the_post_thumbnail_url($institution_id, 'medium');
                                        ?>
                                        <div class="col-6 col-md-3 mb-3">
                                            <div class="coordination-institutions__card">
                                                <div class="coordination-institutions__figure">
                                                    <?php if ($institution_image) : ?>
                                                        <img src="<?php echo esc_url($institution_image); ?>" alt="<?php echo esc_attr($institution_title); ?>">
                                                    <?php endif; ?>
                                                </div>
                                                <?php if (!empty($institution_title)) : ?>
                                                    <p class="coordination-institutions__title"><?php echo esc_html($institution_title); ?></p>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    <?php endif; ?>
    <?php if (!empty($supervisory_title) || !empty($supervisory_text) || !empty($supervisory_members)) : ?>
        <section class="container-fluid p-0 relative z-1">
            <div class="container-col container">
                <div class="leadership">
                    <div class="leadership-supervisory">
                        <div class="col-12 p-4 p-md-5">
                            <?php
                            $supervisory_member_items = is_array($supervisory_members) ? array_values($supervisory_members) : array();
                            $supervisory_first_member = $supervisory_member_items[0] ?? null;
                            $supervisory_remaining_members = array_slice($supervisory_member_items, 1);
                            ?>

                            <?php if (!empty($supervisory_title)) : ?>
                                <h3 class="mb-4 text-white"><?php echo esc_html($supervisory_title); ?></h3>
                            <?php endif; ?>

                            <div class="row align-items-start">
                                <?php if (!empty($supervisory_first_member)) : ?>
                                    <?php
                                    $member_id = is_object($supervisory_first_member) ? $supervisory_first_member->ID : (int) $supervisory_first_member;

                                    if ($member_id) {
                                        $member_name = get_the_title($member_id);
                                        $member_avatar = get_field('avatar', $member_id);
                                        $member_role = get_field('role', $member_id);
                                        $member_email = get_field('email', $member_id);
                                        $member_orcid = get_field('orcid', $member_id);
                                        $member_cienciavitae = get_field('cienciavitae', $member_id);
                                        $member_content = apply_filters('the_content', get_post_field('post_content', $member_id));
                                        $member_photo = get_the_post_thumbnail_url($member_id, 'medium');
                                        $avatar_fallback = 'female' === $member_avatar
                                            ? get_template_directory_uri() . '/assets/avatar-female.png'
                                            : get_template_directory_uri() . '/assets/avatar-male.png';
                                        $member_photo_url = $member_photo ? $member_photo : $avatar_fallback;
                                        $profile_key = 'profile-supervisory-' . get_the_ID() . '-0';
                                    ?>
                                        <div class="js-open-popup js-profile col-12 col-md-3 mb-3" data-popup="<?php echo esc_attr($profile_key); ?>" tabindex="0">
                                            <div class="inner-article-col bg-white position-relative pb-4" style="height: 100%;">
                                                <img src="<?php echo esc_url($member_photo_url); ?>" alt="<?php echo esc_attr($member_name); ?>">
                                                <div class="content-col-inner p-3">
                                                    <div class="team-member__small-bio team-member__role p-3 d-flex justify-content-between">
                                                        <div class="mb-3" style="font-family: 'video', serif;">
                                                            <p class="mb-2"><strong><?php echo esc_html($member_name); ?></strong></p>
                                                            <?php if ($member_role) : ?>
                                                                <p class="role mb-0 video"><?php echo esc_html($member_role); ?></p>
                                                            <?php endif; ?>
                                                        </div>
                                                        <p class="plus text-end position-absolute my-3 start-0 bottom-0 ms-4" style="font-weight: 700; font-size: 1.8rem;">
                                                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 37 36" fill="none" aria-hidden="true" focusable="false">
                                                                <path d="M1.95605 18.0312L35.7506 17.8846" stroke="currentColor" stroke-width="5" stroke-linecap="round"></path>
                                                                <path d="M18.7783 1.20898L18.9275 35.0009" stroke="currentColor" stroke-width="5" stroke-linecap="round"></path>
                                                            </svg>
                                                        </p>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="js-popup popup popup--profile <?php echo esc_attr($profile_key); ?>">
                                            <div class="popup__content col-10 col-md-6 p-5">
                                                <span role="button" tabindex="0" class="js-close-popup close__popup ml-auto mb-2">&times;</span>
                                                <div class="popup__text c-white">
                                                    <img class="popup__photo--small" src="<?php echo esc_url($member_photo_url); ?>" alt="<?php echo esc_attr($member_name); ?>">
                                                    <div class="bio__text bio__text--popup">
                                                        <p class="mb-1"><strong><?php echo esc_html($member_name); ?></strong></p>
                                                        <?php if ($member_role) : ?>
                                                            <p><?php echo esc_html($member_role); ?></p>
                                                        <?php endif; ?>
                                                    </div>
                                                    <?php if ($member_email || $member_orcid || !empty($member_cienciavitae['url'])) : ?>
                                                        <div class="mt-3">
                                                            <?php if (!empty($member_cienciavitae['url'])) : ?>
                                                                <p class="mb-1">
                                                                    <strong><?php echo esc_html__('CiênciaVitae:', 'unl'); ?></strong>
                                                                    <a href="<?php echo esc_url($member_cienciavitae['url']); ?>" target="<?php echo esc_attr(!empty($member_cienciavitae['target']) ? $member_cienciavitae['target'] : '_blank'); ?>" rel="noopener">
                                                                        <?php echo esc_html($member_cienciavitae['url']); ?>
                                                                    </a>
                                                                </p>
                                                            <?php endif; ?>
                                                            <?php if ($member_orcid) : ?>
                                                                <p class="mb-1"><strong><?php echo esc_html__('ORCID:', 'unl'); ?></strong> <?php echo esc_html($member_orcid); ?></p>
                                                            <?php endif; ?>
                                                            <?php if ($member_email) : ?>
                                                                <p class="mb-0"><strong><?php echo esc_html__('Email:', 'unl'); ?></strong> <a href="mailto:<?php echo esc_attr($member_email); ?>"><?php echo esc_html($member_email); ?></a></p>
                                                            <?php endif; ?>
                                                        </div>
                                                    <?php endif; ?>
                                                    <?php echo $member_content; ?>
                                                </div>
                                            </div>
                                        </div>
                                    <?php } ?>
                                <?php endif; ?>

                                <div class="col-12 <?php echo !empty($supervisory_first_member) ? 'col-md-9' : 'col-md-12'; ?> p-4 p-md-5<?php echo empty($supervisory_text) ? ' d-none' : ''; ?>">
                                    <div class="content">
                                        <?php if (!empty($supervisory_title)) : ?>
                                            <h2><?php echo esc_html($supervisory_title); ?></h2>
                                        <?php endif; ?>
                                        <?php if (!empty($supervisory_text)) : ?>
                                            <?php echo apply_filters('the_content', $supervisory_text); ?>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>

                            <?php if (!empty($supervisory_remaining_members)) : ?>
                                <div class="relationship-articles row">
                                    <?php foreach ($supervisory_remaining_members as $member_index => $member) : ?>
                                        <?php
                                        $member_id = is_object($member) ? $member->ID : (int) $member;
                                        if (!$member_id) {
                                            continue;
                                        }
                                        $member_name = get_the_title($member_id);
                                        $member_avatar = get_field('avatar', $member_id);
                                        $member_role = get_field('role', $member_id);
                                        $member_email = get_field('email', $member_id);
                                        $member_orcid = get_field('orcid', $member_id);
                                        $member_cienciavitae = get_field('cienciavitae', $member_id);
                                        $member_content = apply_filters('the_content', get_post_field('post_content', $member_id));
                                        $member_photo = get_the_post_thumbnail_url($member_id, 'medium');
                                        $avatar_fallback = 'female' === $member_avatar
                                            ? get_template_directory_uri() . '/assets/avatar-female.png'
                                            : get_template_directory_uri() . '/assets/avatar-male.png';
                                        $member_photo_url = $member_photo ? $member_photo : $avatar_fallback;
                                        $profile_key = 'profile-supervisory-' . get_the_ID() . '-' . ($member_index + 1);
                                        ?>
                                        <div class="js-open-popup js-profile col-6 col-md-3 mb-3" data-popup="<?php echo esc_attr($profile_key); ?>" tabindex="0">
                                            <div class="inner-article-col bg-white position-relative pb-4" style="height: 100%;">
                                                <img src="<?php echo esc_url($member_photo_url); ?>" alt="<?php echo esc_attr($member_name); ?>">
                                                <div class="content-col-inner p-3">
                                                    <div class="team-member__small-bio team-member__role p-3 d-flex justify-content-between">
                                                        <div class="mb-3" style="font-family: 'video', serif;">
                                                            <p class="mb-2"><strong><?php echo esc_html($member_name); ?></strong></p>
                                                            <?php if ($member_role) : ?>
                                                                <p class="role mb-0 video"><?php echo esc_html($member_role); ?></p>
                                                            <?php endif; ?>
                                                        </div>
                                                        <p class="plus text-end position-absolute my-3 start-0 bottom-0 ms-4" style="font-weight: 700; font-size: 1.8rem;">
                                                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 37 36" fill="none" aria-hidden="true" focusable="false">
                                                                <path d="M1.95605 18.0312L35.7506 17.8846" stroke="currentColor" stroke-width="5" stroke-linecap="round"></path>
                                                                <path d="M18.7783 1.20898L18.9275 35.0009" stroke="currentColor" stroke-width="5" stroke-linecap="round"></path>
                                                            </svg>
                                                        </p>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="js-popup popup popup--profile <?php echo esc_attr($profile_key); ?>">
                                            <div class="popup__content col-10 col-md-6 p-5">
                                                <span role="button" tabindex="0" class="js-close-popup close__popup ml-auto mb-2">&times;</span>
                                                <div class="popup__text c-white">
                                                    <img class="popup__photo--small" src="<?php echo esc_url($member_photo_url); ?>" alt="<?php echo esc_attr($member_name); ?>">
                                                    <div class="bio__text bio__text--popup">
                                                        <p class="mb-1"><strong><?php echo esc_html($member_name); ?></strong></p>
                                                        <?php if ($member_role) : ?>
                                                            <p><?php echo esc_html($member_role); ?></p>
                                                        <?php endif; ?>
                                                    </div>
                                                    <?php if ($member_email || $member_orcid || !empty($member_cienciavitae['url'])) : ?>
                                                        <div class="mt-3">
                                                            <?php if (!empty($member_cienciavitae['url'])) : ?>
                                                                <p class="mb-1">
                                                                    <strong><?php echo esc_html__('CiênciaVitae:', 'unl'); ?></strong>
                                                                    <a href="<?php echo esc_url($member_cienciavitae['url']); ?>" target="<?php echo esc_attr(!empty($member_cienciavitae['target']) ? $member_cienciavitae['target'] : '_blank'); ?>" rel="noopener">
                                                                        <?php echo esc_html($member_cienciavitae['url']); ?>
                                                                    </a>
                                                                </p>
                                                            <?php endif; ?>
                                                            <?php if ($member_orcid) : ?>
                                                                <p class="mb-1"><strong><?php echo esc_html__('ORCID:', 'unl'); ?></strong> <?php echo esc_html($member_orcid); ?></p>
                                                            <?php endif; ?>
                                                            <?php if ($member_email) : ?>
                                                                <p class="mb-0"><strong><?php echo esc_html__('Email:', 'unl'); ?></strong> <a href="mailto:<?php echo esc_attr($member_email); ?>"><?php echo esc_html($member_email); ?></a></p>
                                                            <?php endif; ?>
                                                        </div>
                                                    <?php endif; ?>
                                                    <?php echo $member_content; ?>
                                                </div>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    <?php endif; ?>
    <?php if (!empty($private_associates_title) || !empty($private_associates_text) || !empty($private_associates_members)) : ?>
        <section class="container-fluid p-0 relative z-1 mt-5">
            <div class="container-col container">
                <div class="leadership">
                    <div class="leadership-directors">
                        <div class="col-12 lastest-box p-4 p-md-5<?php echo empty($private_associates_text) ? ' d-none' : ''; ?>">
                            <div class="content">
                                <?php if (!empty($private_associates_title)) : ?>
                                    <h2><?php echo esc_html($private_associates_title); ?></h2>
                                <?php endif; ?>
                                <?php if (!empty($private_associates_text)) : ?>
                                    <?php echo apply_filters('the_content', $private_associates_text); ?>
                                <?php endif; ?>
                            </div>
                        </div>
                        <div class="col-12 p-4 p-md-5">
                            <?php if (!empty($private_associates_title)) : ?>
                                <h3 class="mb-4"><?php echo esc_html($private_associates_title); ?></h3>
                            <?php endif; ?>
                            <?php if (!empty($private_associates_members)) : ?>
                                <div class="relationship-articles row">
                                    <?php foreach ($private_associates_members as $member_index => $member) : ?>
                                        <?php
                                        $member_id = is_object($member) ? $member->ID : (int) $member;
                                        if (!$member_id) {
                                            continue;
                                        }
                                        $member_name = get_the_title($member_id);
                                        $member_avatar = get_field('avatar', $member_id);
                                        $member_role = get_field('role', $member_id);
                                        $member_email = get_field('email', $member_id);
                                        $member_orcid = get_field('orcid', $member_id);
                                        $member_cienciavitae = get_field('cienciavitae', $member_id);
                                        $member_content = apply_filters('the_content', get_post_field('post_content', $member_id));
                                        $member_photo = get_the_post_thumbnail_url($member_id, 'medium');
                                        $avatar_fallback = 'female' === $member_avatar
                                            ? get_template_directory_uri() . '/assets/avatar-female.png'
                                            : get_template_directory_uri() . '/assets/avatar-male.png';
                                        $member_photo_url = $member_photo ? $member_photo : $avatar_fallback;
                                        $profile_key = 'profile-associates-' . get_the_ID() . '-' . $member_index;
                                        ?>
                                        <div class="js-open-popup js-profile col-6 col-md-4 mb-3" data-popup="<?php echo esc_attr($profile_key); ?>" tabindex="0">
                                            <div class="inner-article-col bg-white position-relative pb-4" style="height: 100%;">
                                                <img src="<?php echo esc_url($member_photo_url); ?>" alt="<?php echo esc_attr($member_name); ?>">
                                                <div class="content-col-inner p-3">
                                                    <div class="team-member__small-bio team-member__role p-3 d-flex justify-content-between">
                                                        <div class="mb-3" style="font-family: 'video', serif;">
                                                            <p class="mb-2"><strong><?php echo esc_html($member_name); ?></strong></p>
                                                            <?php if ($member_role) : ?>
                                                                <p class="role mb-0 video"><?php echo esc_html($member_role); ?></p>
                                                            <?php endif; ?>
                                                        </div>
                                                        <p class="plus my-3 ms-4 text-end position-absolute my-3 start-0 bottom-0 ms-4" font-weight: 700; font-size: 1.8rem;">
                                                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 37 36" fill="none" aria-hidden="true" focusable="false">
                                                                <path d="M1.95605 18.0312L35.7506 17.8846" stroke="currentColor" stroke-width="5" stroke-linecap="round"></path>
                                                                <path d="M18.7783 1.20898L18.9275 35.0009" stroke="currentColor" stroke-width="5" stroke-linecap="round"></path>
                                                            </svg>
                                                        </p>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="js-popup popup popup--profile <?php echo esc_attr($profile_key); ?>">
                                            <div class="popup__content col-10 col-md-6 p-5">
                                                <span role="button" tabindex="0" class="js-close-popup close__popup ml-auto mb-2">&times;</span>
                                                <div class="popup__text c-white">
                                                    <img class="popup__photo--small" src="<?php echo esc_url($member_photo_url); ?>" alt="<?php echo esc_attr($member_name); ?>">
                                                    <div class="bio__text bio__text--popup">
                                                        <p class="mb-1"><strong><?php echo esc_html($member_name); ?></strong></p>
                                                        <?php if ($member_role) : ?>
                                                            <p><?php echo esc_html($member_role); ?></p>
                                                        <?php endif; ?>
                                                    </div>
                                                    <?php if ($member_email || $member_orcid || !empty($member_cienciavitae['url'])) : ?>
                                                        <div class="mt-3">
                                                            <?php if (!empty($member_cienciavitae['url'])) : ?>
                                                                <p class="mb-1">
                                                                    <strong><?php echo esc_html__('CiênciaVitae:', 'unl'); ?></strong>
                                                                    <a href="<?php echo esc_url($member_cienciavitae['url']); ?>" target="<?php echo esc_attr(!empty($member_cienciavitae['target']) ? $member_cienciavitae['target'] : '_blank'); ?>" rel="noopener">
                                                                        <?php echo esc_html($member_cienciavitae['url']); ?>
                                                                    </a>
                                                                </p>
                                                            <?php endif; ?>
                                                            <?php if ($member_orcid) : ?>
                                                                <p class="mb-1"><strong><?php echo esc_html__('ORCID:', 'unl'); ?></strong> <?php echo esc_html($member_orcid); ?></p>
                                                            <?php endif; ?>
                                                            <?php if ($member_email) : ?>
                                                                <p class="mb-0"><strong><?php echo esc_html__('Email:', 'unl'); ?></strong> <a href="mailto:<?php echo esc_attr($member_email); ?>"><?php echo esc_html($member_email); ?></a></p>
                                                            <?php endif; ?>
                                                        </div>
                                                    <?php endif; ?>
                                                    <?php echo $member_content; ?>
                                                </div>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    <?php endif; ?>
</main>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const popupButtons = document.querySelectorAll('.leadership .js-open-popup');
        const closeButtons = document.querySelectorAll('.leadership .js-close-popup');
        const popupContents = document.querySelectorAll('.leadership .popup__content');
        const patterns = ['pattern-1', 'pattern-2', 'pattern-3', 'pattern-4', 'pattern-5', 'pattern-6', 'pattern-7', 'pattern-8'];
        popupButtons.forEach(function(button) {
            button.addEventListener('click', function() {
                const popupType = button.getAttribute('data-popup');
                const popup = document.querySelector('.leadership .js-popup.' + popupType);
                if (popup) {
                    popup.classList.add('show-popup');
                }
            });
            button.addEventListener('keydown', function(event) {
                if (event.key === 'Enter' || event.key === ' ') {
                    event.preventDefault();
                    button.click();
                }
            });
        });
        closeButtons.forEach(function(closeButton) {
            closeButton.addEventListener('click', function() {
                const popup = closeButton.closest('.js-popup');
                if (popup) {
                    popup.classList.remove('show-popup');
                }
            });
            closeButton.addEventListener('keydown', function(event) {
                if (event.key === 'Enter' || event.key === ' ') {
                    event.preventDefault();
                    closeButton.click();
                }
            });
        });
        document.querySelectorAll('.leadership .js-popup').forEach(function(popup) {
            popup.addEventListener('click', function(event) {
                if (event.target === popup) {
                    popup.classList.remove('show-popup');
                }
            });
        });
        popupContents.forEach(function(content) {
            const randomPattern = patterns[Math.floor(Math.random() * patterns.length)];
            content.classList.add(randomPattern);
        });
    });
</script>
<?php get_footer(); ?>