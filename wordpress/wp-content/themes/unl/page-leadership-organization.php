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

$scientific_and_impact_advisory_board = get_field('scientific_and_impact_advisory_board');
$scientific_and_impact_advisory_board_title = $scientific_and_impact_advisory_board['title'] ?? '';
$scientific_and_impact_advisory_board_text = $scientific_and_impact_advisory_board['text'] ?? '';
?>
<style>
    .inner-article-col.bg-white>img {
        flex-shrink: 0;
        aspect-ratio: 1 / 1;
        object-fit: cover;
        object-position: top;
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
        text-decoration: none;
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
        font-size: 1rem;
        font-weight: 400;
        margin-bottom: 0;
        padding: 1rem .75rem;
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

        .has-bio .inner-article-col:hover {
            color: var(--secondary-pink);
        }

    }

    .site-main:has(.leadership) {
        & .leadership-directors {
            .inner-article-col {
                border-radius: 1rem;
                overflow: hidden;
                color: var(--secondary-blue);
                background-color: var(--soft-purple) !important;
            }

            .inner-article-col:hover {
                color: white;
            }
        }
    }

    .leadership-container .container {
        max-width: 1100px;
    }
</style>
<main class="site-main py-5 leadership-container">
    <div style="color: var(--blue); z-index: 9999; position: relative;" class="container mb-5 position-relative z-2">
        <div>
            <h2 class="n__title mb-4 text-uppercase"><?php the_title(); ?></h2>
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
                                <!-- <?php if (!empty($board_title)) : ?>
                                    <h2 class="text-uppercase"><?php echo esc_html($board_title); ?></h2>
                                <?php endif; ?> -->
                                <?php if (!empty($board_text)) : ?>
                                    <?php echo apply_filters('the_content', $board_text); ?>
                                <?php endif; ?>
                            </div>
                        </div>
                        <div class="col-12 p-4 p-md-5 bg-mesh-blue">
                            <?php if (!empty($board_title)) : ?>
                                <h3 class="mb-4 text-uppercase pb-3"><?php echo esc_html($board_title); ?></h3>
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
                                            $member_linkedin = get_field('linkedin', $member_id);
                                            $member_content = apply_filters('the_content', get_post_field('post_content', $member_id));
                                            $has_member_content = !empty(trim(wp_strip_all_tags($member_content)));
                                            $member_photo = get_the_post_thumbnail_url($member_id, 'medium');
                                            $avatar_fallback = 'female' === $member_avatar
                                                ? get_template_directory_uri() . '/assets/avatar-female.png'
                                                : get_template_directory_uri() . '/assets/avatar-male.png';
                                            $member_photo_url = $member_photo ? $member_photo : $avatar_fallback;
                                            $profile_key = 'profile-board-' . get_the_ID() . '-' . $row_index . '-' . $member_index;
                                            ?>
                                            <div class="<?php echo $has_member_content ? 'js-profile has-bio ' : ''; ?>col-6 col-md-4 mb-3" <?php echo $has_member_content ? ' data-bs-toggle="modal" data-bs-target="#' . esc_attr($profile_key) . '" tabindex="0"' : ''; ?>>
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
                                                                            <span style="font-size: " class="bio-popup__role mb-3"><?php echo esc_html($member_role); ?></span>
                                                                        <?php endif; ?>
                                                                    </div>
                                                                    <!-- <?php if ($member_email || $member_orcid) : ?>
                                                                        <div class="d-flex gap-2">
                                                                            <?php if ($member_orcid) : ?>
                                                                                <a data-bs-toggle="tooltip" data-bs-title="ORCID Profile" style="width: 33px; aspect-ratio: 1/1;" target="_blank" href="<?php echo esc_url($member_orcid); ?>" class="n_bio-meta-link">
                                                                                    <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/orcid-svgrepo-com.svg'); ?>" alt="ORCID Logo">
                                                                                </a>
                                                                            <?php endif; ?>
                                                                            <?php if ($member_email) : ?>
                                                                                <a data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Email" style="padding: 6px; width: 33px; height: 33px;  border-radius: 40px;" href="mailto:<?php echo esc_attr($member_email); ?>" class="bg-white  d-flex justify-content-center align-items-center n_bio-meta-link">
                                                                                    <img style="width: 100%; height: 100%; object-fit: scale-down; " src="<?php echo esc_url(get_template_directory_uri() . '/assets/paper-plane-icon.svg'); ?>" alt="Email Icon">
                                                                                </a>
                                                                            <?php endif; ?>
                                                                            <?php if ($member_linkedin) : ?>
                                                                                <a data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="LinkedIn" style="padding: 5px; width: 33px; height: 33px;  border-radius: 40px;" href="<?php echo esc_url($member_linkedin); ?>" class="bg-white  d-flex justify-content-center align-items-center n_bio-meta-link">
                                                                                    <img style="width: 100%; height: 100%; object-fit: scale-down; " src="<?php echo esc_url(get_template_directory_uri() . '/assets/brand-linkedin.svg'); ?>" alt="LinkedIn Icon">
                                                                                </a>
                                                                            <?php endif; ?>
                                                                        </div>
                                                                    <?php endif; ?> -->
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
                                <h3 class="mb-4 text-white text-uppercase pb-3"><?php echo esc_html($coordination_title); ?></h3>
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
                                        $has_member_content = !empty(trim(wp_strip_all_tags($member_content)));
                                        $member_photo = get_the_post_thumbnail_url($member_id, 'medium');
                                        $avatar_fallback = 'female' === $member_avatar
                                            ? get_template_directory_uri() . '/assets/avatar-female.png'
                                            : get_template_directory_uri() . '/assets/avatar-male.png';
                                        $member_photo_url = $member_photo ? $member_photo : $avatar_fallback;
                                        $profile_key = 'profile-coordination-' . get_the_ID() . '-' . $member_index;
                                        ?>
                                        <div class="<?php echo $has_member_content ? 'has-bio ' : ''; ?>col-6 col-md-4 mb-3" <?php echo $has_member_content ? ' data-bs-toggle="modal" data-bs-target="#' . esc_attr($profile_key) . '" tabindex="0"' : ''; ?>>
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
                                                        <p class="plus  ms-4 text-end position-absolute my-4 start-0 bottom-0 ms-4" font-weight: 700; font-size: 1.8rem;">
                                                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 37 36" fill="none" aria-hidden="true" focusable="false">
                                                                <path d="M1.95605 18.0312L35.7506 17.8846" stroke="currentColor" stroke-width="5" stroke-linecap="round"></path>
                                                                <path d="M18.7783 1.20898L18.9275 35.0009" stroke="currentColor" stroke-width="5" stroke-linecap="round"></path>
                                                            </svg>
                                                        </p>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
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
                                                                        <span style="font-size: " class="bio-popup__role mb-3"><?php echo esc_html($member_role); ?></span>
                                                                    <?php endif; ?>
                                                                </div>
                                                                <?php if ($member_email || $member_orcid) : ?>
                                                                    <div class="d-flex gap-2">
                                                                        <?php if ($member_orcid) : ?>
                                                                            <a data-bs-toggle="tooltip" data-bs-title="ORCID Profile" style="width: 33px; aspect-ratio: 1/1;" target="_blank" href="<?php echo esc_url($member_orcid); ?>" class="n_bio-meta-link">
                                                                                <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/orcid-svgrepo-com.svg'); ?>" alt="ORCID Logo">
                                                                            </a>
                                                                        <?php endif; ?>
                                                                        <?php if ($member_email) : ?>
                                                                            <a data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Email" style="padding: 6px; width: 33px; height: 33px;  border-radius: 40px;" href="mailto:<?php echo esc_attr($member_email); ?>" class="bg-white  d-flex justify-content-center align-items-center n_bio-meta-link">
                                                                                <img style="width: 100%; height: 100%; object-fit: scale-down; " src="<?php echo esc_url(get_template_directory_uri() . '/assets/paper-plane-icon.svg'); ?>" alt="Email Icon">
                                                                            </a>
                                                                        <?php endif; ?>
                                                                        <?php if ($member_linkedin) : ?>
                                                                            <a data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="LinkedIn" style="padding: 5px; width: 33px; height: 33px;  border-radius: 40px;" href="<?php echo esc_url($member_linkedin); ?>" class="bg-white  d-flex justify-content-center align-items-center n_bio-meta-link">
                                                                                <img style="width: 100%; height: 100%; object-fit: scale-down; " src="<?php echo esc_url(get_template_directory_uri() . '/assets/brand-linkedin.svg'); ?>" alt="LinkedIn Icon">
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
                                        $institution_link = 'associate-partner' === get_post_type($institution_id)
                                            ? get_field('link', $institution_id)
                                            : '';
                                        $institution_link_scheme = is_string($institution_link)
                                            ? strtolower((string) wp_parse_url($institution_link, PHP_URL_SCHEME))
                                            : '';
                                        $institution_link = is_string($institution_link)
                                            && filter_var($institution_link, FILTER_VALIDATE_URL)
                                            && in_array($institution_link_scheme, array('http', 'https'), true)
                                                ? $institution_link
                                                : '';
                                        ?>
                                        <div class="col-6 col-md-3 mb-3">
                                            <?php if ($institution_link) : ?>
                                                <a class="coordination-institutions__card" href="<?php echo esc_url($institution_link); ?>" target="_blank" rel="noopener noreferrer">
                                            <?php else : ?>
                                                <div class="coordination-institutions__card">
                                            <?php endif; ?>
                                                <div class="coordination-institutions__figure">
                                                    <?php if ($institution_image) : ?>
                                                        <img src="<?php echo esc_url($institution_image); ?>" alt="<?php echo esc_attr($institution_title); ?>">
                                                    <?php endif; ?>
                                                </div>
                                                <?php if (!empty($institution_title)) : ?>
                                                    <p class="coordination-institutions__title"><?php echo esc_html($institution_title); ?></p>
                                                <?php endif; ?>
                                            <?php if ($institution_link) : ?>
                                                </a>
                                            <?php else : ?>
                                                </div>
                                            <?php endif; ?>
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
                                <h3 class="mb-4 text-white text-uppercase pb-3"><?php echo esc_html($supervisory_title); ?></h3>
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
                                        $has_member_content = !empty(trim(wp_strip_all_tags($member_content)));
                                        $member_photo = get_the_post_thumbnail_url($member_id, 'medium');
                                        $avatar_fallback = 'female' === $member_avatar
                                            ? get_template_directory_uri() . '/assets/avatar-female.png'
                                            : get_template_directory_uri() . '/assets/avatar-male.png';
                                        $member_photo_url = $member_photo ? $member_photo : $avatar_fallback;
                                        $profile_key = 'profile-supervisory-' . get_the_ID() . '-0';
                                    ?>
                                        <div class="<?php echo $has_member_content ? 'js-open-popup js-profile has-bio ' : ''; ?>col-12 col-md-3 mb-3" <?php echo $has_member_content ? ' data-bs-toggle="modal" data-bs-target="#' . esc_attr($profile_key) . '" tabindex="0"' : ''; ?>>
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
                                                                        <span style="font-size: " class="bio-popup__role mb-3"><?php echo esc_html($member_role); ?></span>
                                                                    <?php endif; ?>
                                                                </div>
                                                                <?php if ($member_email || $member_orcid) : ?>
                                                                    <div class="d-flex gap-2">
                                                                        <?php if ($member_orcid) : ?>
                                                                            <a data-bs-toggle="tooltip" data-bs-title="ORCID Profile" style="width: 33px; aspect-ratio: 1/1;" target="_blank" href="<?php echo esc_url($member_orcid); ?>" class="n_bio-meta-link">
                                                                                <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/orcid-svgrepo-com.svg'); ?>" alt="ORCID Logo">
                                                                            </a>
                                                                        <?php endif; ?>
                                                                        <?php if ($member_email) : ?>
                                                                            <a data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Email" style="padding: 6px; width: 33px; height: 33px;  border-radius: 40px;" href="mailto:<?php echo esc_attr($member_email); ?>" class="bg-white  d-flex justify-content-center align-items-center n_bio-meta-link">
                                                                                <img style="width: 100%; height: 100%; object-fit: scale-down; " src="<?php echo esc_url(get_template_directory_uri() . '/assets/paper-plane-icon.svg'); ?>" alt="Email Icon">
                                                                            </a>
                                                                        <?php endif; ?>
                                                                        <?php if ($member_linkedin) : ?>
                                                                            <a data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="LinkedIn" style="padding: 5px; width: 33px; height: 33px;  border-radius: 40px;" href="<?php echo esc_url($member_linkedin); ?>" class="bg-white  d-flex justify-content-center align-items-center n_bio-meta-link">
                                                                                <img style="width: 100%; height: 100%; object-fit: scale-down; " src="<?php echo esc_url(get_template_directory_uri() . '/assets/brand-linkedin.svg'); ?>" alt="LinkedIn Icon">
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
                                    <?php } ?>
                                <?php endif; ?>
                                <div class="col-12 <?php echo !empty($supervisory_first_member) ? 'col-md-9' : 'col-md-12'; ?> px-4 px-md-5 <?php echo empty($supervisory_text) ? ' d-none' : ''; ?>">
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
                                        $has_member_content = !empty(trim(wp_strip_all_tags($member_content)));
                                        $member_photo = get_the_post_thumbnail_url($member_id, 'medium');
                                        $avatar_fallback = 'female' === $member_avatar
                                            ? get_template_directory_uri() . '/assets/avatar-female.png'
                                            : get_template_directory_uri() . '/assets/avatar-male.png';
                                        $member_photo_url = $member_photo ? $member_photo : $avatar_fallback;
                                        $profile_key = 'profile-supervisory-' . get_the_ID() . '-' . ($member_index + 1);
                                        ?>
                                        <div class="<?php echo $has_member_content ? 'has-bio ' : ''; ?>col-6 col-md-3 mb-3" <?php echo $has_member_content ? ' data-bs-toggle="modal" data-bs-target="#' . esc_attr($profile_key) . '" tabindex="0"' : ''; ?>>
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
                                                                        <span style="font-size: " class="bio-popup__role mb-3"><?php echo esc_html($member_role); ?></span>
                                                                    <?php endif; ?>
                                                                </div>
                                                                <?php if ($member_email || $member_orcid) : ?>
                                                                    <div class="d-flex gap-2">
                                                                        <?php if ($member_orcid) : ?>
                                                                            <a data-bs-toggle="tooltip" data-bs-title="ORCID Profile" style="width: 33px; aspect-ratio: 1/1;" target="_blank" href="<?php echo esc_url($member_orcid); ?>" class="n_bio-meta-link">
                                                                                <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/orcid-svgrepo-com.svg'); ?>" alt="ORCID Logo">
                                                                            </a>
                                                                        <?php endif; ?>
                                                                        <?php if ($member_email) : ?>
                                                                            <a data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Email" style="padding: 6px; width: 33px; height: 33px;  border-radius: 40px;" href="mailto:<?php echo esc_attr($member_email); ?>" class="bg-white  d-flex justify-content-center align-items-center n_bio-meta-link">
                                                                                <img style="width: 100%; height: 100%; object-fit: scale-down; " src="<?php echo esc_url(get_template_directory_uri() . '/assets/paper-plane-icon.svg'); ?>" alt="Email Icon">
                                                                            </a>
                                                                        <?php endif; ?>
                                                                        <?php if ($member_linkedin) : ?>
                                                                            <a data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="LinkedIn" style="padding: 5px; width: 33px; height: 33px;  border-radius: 40px;" href="<?php echo esc_url($member_linkedin); ?>" class="bg-white  d-flex justify-content-center align-items-center n_bio-meta-link">
                                                                                <img style="width: 100%; height: 100%; object-fit: scale-down; " src="<?php echo esc_url(get_template_directory_uri() . '/assets/brand-linkedin.svg'); ?>" alt="LinkedIn Icon">
                                                                            </a>
                                                                        <?php endif; ?>
                                                                    </div>
                                                                <?php endif; ?>
                                                            </div>
                                                            <img class="bio__pattern" src="<?php echo random_pattern(); ?>">
                                                            <!-- <?php echo str_repeat('lorem ', 10000); ?> -->
                                                        </div>
                                                        <div class="bio-popup__content">
                                                            <?php echo wp_kses_post($member_content); ?>
                                                        </div>
                                                    </div>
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
    <?php if (!empty($scientific_and_impact_advisory_board_title) || !empty($scientific_and_impact_advisory_board_text)) : ?>
        <section class="container-fluid p-0 relative z-1 mt-5">
            <div class="container-col container">
                <div class="leadership">
                    <div class="leadership-supervisory">
                        <div class="col-12 p-5">
                            <?php if (!empty($scientific_and_impact_advisory_board_title)) : ?>
                                <h4 class="mb-4 text-pink"><?php echo esc_html($scientific_and_impact_advisory_board_title); ?></h4>
                            <?php endif; ?>
                            <?php if (!empty($scientific_and_impact_advisory_board_text)) : ?>
                                <?php echo apply_filters('the_content', $scientific_and_impact_advisory_board_text); ?>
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
                    <div class="leadership-supervisory">
                        <div class="col-12 p-5">
                            <?php if (!empty($private_associates_title)) : ?>
                                <h3 class="mb-4 text-white text-uppercase pb-3"><?php echo esc_html($private_associates_title); ?></h3>
                                <!-- <h4 class="mb-4 text-pink"></h4> -->
                            <?php endif; ?>
                            <?php if (!empty($private_associates_text)) : ?>
                                <?php echo apply_filters('the_content', $private_associates_text); ?>
                            <?php endif; ?>
                            <?php if (!empty($private_associates_members)) : ?>
                                <div class="coordination-institutions row">
                                    <?php foreach ($private_associates_members as $associate) : ?>
                                        <?php
                                        $associate_id = is_object($associate) ? $associate->ID : (int) $associate;
                                        if (!$associate_id) {
                                            continue;
                                        }
                                        $associate_title = get_the_title($associate_id);
                                        $associate_image = get_the_post_thumbnail_url($associate_id, 'medium');
                                        $associate_link = 'associate-partner' === get_post_type($associate_id)
                                            ? get_field('link', $associate_id)
                                            : '';
                                        $associate_link_scheme = is_string($associate_link)
                                            ? strtolower((string) wp_parse_url($associate_link, PHP_URL_SCHEME))
                                            : '';
                                        $associate_link = is_string($associate_link)
                                            && filter_var($associate_link, FILTER_VALIDATE_URL)
                                            && in_array($associate_link_scheme, array('http', 'https'), true)
                                                ? $associate_link
                                                : '';
                                        ?>
                                        <div class="col-6 col-md-3 mb-3">
                                            <?php if ($associate_link) : ?>
                                                <a class="coordination-institutions__card" href="<?php echo esc_url($associate_link); ?>" target="_blank" rel="noopener noreferrer">
                                            <?php else : ?>
                                                <div class="coordination-institutions__card">
                                            <?php endif; ?>
                                                <div class="coordination-institutions__figure">
                                                    <?php if ($associate_image) : ?>
                                                        <img src="<?php echo esc_url($associate_image); ?>" alt="<?php echo esc_attr($associate_title); ?>">
                                                    <?php endif; ?>
                                                </div>
                                                <?php if (!empty($associate_title)) : ?>
                                                    <p class="coordination-institutions__title"><?php echo esc_html($associate_title); ?></p>
                                                <?php endif; ?>
                                            <?php if ($associate_link) : ?>
                                                </a>
                                            <?php else : ?>
                                                </div>
                                            <?php endif; ?>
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