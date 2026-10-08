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
$orcid = isset($lab_about['orcid']) ? $lab_about['orcid'] : '';
$linkedin = isset($lab_about['linkedin']) ? $lab_about['linkedin'] : '';
$bio_text = isset($lab_about['bio_text']) ? $lab_about['bio_text'] : '';
$email = isset($lab_about['email']) ? $lab_about['email'] : '';
$research_area_button = isset($lab_about['research_area_button']) ? $lab_about['research_area_button'] : null;
$lab_about_text = isset($lab_about['lab_about_text']) ? $lab_about['lab_about_text'] : '';
$publications_popup_text = isset($lab_about['publications_popup_text']) ? $lab_about['publications_popup_text'] : '';
$awards_popup_text = isset($lab_about['awards_popup_text']) ? $lab_about['awards_popup_text'] : '';
$links_popup_text = isset($lab_about['links_popup_text']) ? $lab_about['links_popup_text'] : '';
$has_bio_text = !empty(trim(wp_strip_all_tags($bio_text)));
$teams = get_field('teams');
$publications = (is_array($lab_about) && !empty($lab_about['publications']) && is_array($lab_about['publications']))
    ? $lab_about['publications']
    : array();
$current_path = trim($_SERVER['REQUEST_URI'], '/');
$know_better_url = home_url(trailingslashit($current_path) . 'know-better-our-research');
$hide_know_better_our_research_button = get_field('hide_know_better_our_research_button');
?>
<main class="n__page">
    <!-- Button trigger modal -->
    <!-- Modal -->
    <?php if ($has_bio_text) : ?>
    <div class="modal fade" id="modalBio" tabindex="-1" aria-labelledby="modalBioLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-scrollable modal-dialog-centered modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <!-- <h1 class="modal-title fs-5" id="modalBioLabel">Modal title</h1> -->
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="d-flex justify-content-between align-items-start">
                        <div class="n__bio-meta">
                            <img class="n__bio-meta__photo" src="<?php echo esc_url($profile_image['url']); ?>"
                                alt="<?php echo esc_attr($profile_name); ?>">
                            <div>
                               
                                <?php if ($profile_name) : ?>
                                    <h5 class="text-uppercase fw-bold mb-1 text-white"><?php echo esc_html($profile_name); ?></h5>
                                <?php endif; ?>
                                <?php if ($profile_role) : ?>
                                    <span  class="bio-popup__role mb-3"><?php echo esc_html($profile_role); ?></span>
                                <?php endif; ?>
                            </div>
                            <?php if ($email || $orcid) : ?>
                                <div class="d-flex gap-2">
                                    <?php if ($orcid) : ?>
                                        <a data-bs-toggle="tooltip" data-bs-title="ORCID Profile" style="width: 33px; aspect-ratio: 1/1;" target="_blank" href="<?php echo esc_url($orcid); ?>" class="n_bio-meta-link">
                                            <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/orcid-svgrepo-com.svg'); ?>" alt="ORCID Logo">
                                        </a>
                                    <?php endif; ?>
                                    <?php if ($email) : ?>
                                        <a data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Email" style="padding: 6px; width: 33px; height: 33px;  border-radius: 40px;" href="mailto:<?php echo esc_attr($email); ?>" class="bg-white  d-flex justify-content-center align-items-center n_bio-meta-link">
                                            <img style="width: 100%; height: 100%; object-fit: scale-down; " src="<?php echo esc_url(get_template_directory_uri() . '/assets/paper-plane-icon.svg'); ?>" alt="Email Icon">
                                        </a>
                                    <?php endif; ?>
                                    <?php if ($linkedin) : ?>
                                        <a data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="LinkedIn" style="padding: 5px; width: 33px; height: 33px;  border-radius: 40px;" href="<?php echo esc_url($linkedin); ?>" class="bg-white  d-flex justify-content-center align-items-center n_bio-meta-link">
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
                        <?php echo wp_kses_post($bio_text); ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <?php endif; ?>
    <div class="page-title-banner">
        <div class="container">
            <div class="n__meta">
                <div class="n__meta-title">
                    <h1 class="text-white"><?php the_title(); ?> </h1>
                    <h2 class="text-pink n__meta-subtitle">
                        <?php if (! empty($terms) && ! is_wp_error($terms)) {
                            echo esc_html($terms[0]->name);
                        }; ?>
                    </h2>
                </div>
                <div class="technology-platform-single__back-btn-wrapper">
                    <a href="<?php echo esc_url(get_post_type_archive_link('research-groups')); ?>" class="btn btn__hollow ">
                        <i class="bi bi-chevron-left" aria-hidden="true"></i><?php esc_html_e('Back to Research Groups List', 'unl'); ?>
                    </a>
                </div>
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
                        <div id="lab-researcher-bio" class="position-relative pb-4 n__researcher n__researcher--bio <?php echo $has_bio_text ? 'has-bio' : ''; ?>"<?php echo $has_bio_text ? ' data-bs-toggle="modal" data-bs-target="#modalBio" tabindex="0" role="button" aria-label="' . esc_attr(sprintf(__('Open %s profile', 'unl'), $profile_name)) . '"' : ''; ?>>
                            <div>
                                <img class="researcher__photo"
                                    src="<?php echo esc_url($profile_image['url']); ?>"
                                    alt="<?php echo esc_attr($profile_name); ?>">
                            </div>
                            <div class="researcher__role p-3">
                                <h5 class="font-video mb-2 font-lg fw-bold text-white">
                                    <?php echo esc_html($profile_name); ?></h5>
                                <p class="text-capitalize"><?php echo esc_html($profile_role); ?></p>
                           <p class="plus my-3 ms-4 text-end position-absolute my-3 start-0 bottom-0 ms-4" style="font-weight: 700; font-size: 1.8rem;">
                                                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 37 36" fill="none" aria-hidden="true" focusable="false">
                                                                    <path d="M1.95605 18.0312L35.7506 17.8846" stroke="var(--secondary-pink)" stroke-width="5" stroke-linecap="round"></path>
                                                                    <path d="M18.7783 1.20898L18.9275 35.0009" stroke="var(--secondary-pink)" stroke-width="5" stroke-linecap="round"></path>
                                                                </svg>
                                                            </p>
                            </div>
                            <!-- <div class="researcher__role p-3">
                                                                                                                            </div> -->
                        </div>
                        <a href="mailto:<?php echo esc_attr($email); ?>" class="btn btn-sm w-100 n__btn-outline mt-2"><?php _e('Send Email', 'unl'); ?></a>
                    </div>
                    <div class="n__right text-white">
                        <?php echo $lab_about_text; ?>
                        <div class="d-flex gap-3">
                            <?php if ($orcid):; ?>
                                <a target="_blank" href="<?php echo esc_url($orcid); ?>"
                                    class="btn n__btn-pink"><?php _e("Full list of publications", "unl"); ?></a>
                            <?php endif; ?>
                            <?php if (!$hide_know_better_our_research_button) : ?>
                                <a href="<?php echo $know_better_url; ?>"
                                    class="btn n__btn-pink"><?php _e('Know better our research', 'unl'); ?></a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
            <!-- NEW MODAL -->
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
                            $team_linkedin = get_field('linkedin', $team_id);
                            $team_photo = get_the_post_thumbnail_url($team_id, 'medium');
                            $avatar_fallback = 'female' === $team_avatar
                                ? get_template_directory_uri() . '/assets/avatar-female.png'
                                : get_template_directory_uri() . '/assets/avatar-male.png';
                            $team_photo_url = $team_photo ? $team_photo : $avatar_fallback;
                            $team_bio = apply_filters('the_content', get_post_field('post_content', $team_id));
                            $has_team_bio = !empty(trim(wp_strip_all_tags($team_bio)));
                            $team_modal_id = 'modalTeamBio-' . $group_id . '-' . $team_index;
                            $team_profile_attributes = $has_team_bio
                                ? ' data-bs-toggle="modal" data-bs-target="#' . esc_attr($team_modal_id) . '" aria-label="' . esc_attr(sprintf(__('Open %s profile', 'unl'), $team_name)) . '"'
                                : '';
                        ?>
                            <button type="button"
                                class="<?php echo $has_team_bio ? 'js-profile has-bio ' : ''; ?>team-profile__wrapper justify-content-center col-12 col-md-2 d-flex p-0 border-0 bg-transparent"
                                <?php echo $team_profile_attributes; ?>>
                                <div class="profile__team-member mb-3">
                                    <img class="profile__photo" src="<?php echo esc_url($team_photo_url); ?>"
                                        alt="<?php echo esc_attr($team_name); ?>">
                                    <div class="position-relative profile__team-member--bio p-3 d-flex justify-content-between">
                                        <div class="bio__text  pb-4">
                                            <?php if ($team_name) : ?>
                                                <p class="mb-1"><strong><?php echo esc_html($team_name); ?></strong></p>
                                            <?php endif; ?>
                                            <?php if ($team_role) : ?>
                                                <p style="font-size: .85rem;" class="mb-2"><?php echo esc_html($team_role); ?></p>
                                            <?php endif; ?>
                                        </div>
                                        <div class="profile__icon">

                                             <p class="plus my-3 ms-4 text-end position-absolute my-3 start-0 bottom-0 ms-4" style="font-weight: 700; font-size: 1.8rem;">
                                                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 37 36" fill="none" aria-hidden="true" focusable="false">
                                                                    <path d="M1.95605 18.0312L35.7506 17.8846" stroke="var(--primary-blue)" stroke-width="5" stroke-linecap="round"></path>
                                                                    <path d="M18.7783 1.20898L18.9275 35.0009" stroke="var(--primary-blue)" stroke-width="5" stroke-linecap="round"></path>
                                                                </svg>
                                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </button>
                            <?php if ($has_team_bio) : ?>
                            <div class="modal fade" id="<?php echo esc_attr($team_modal_id); ?>" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog modal-dialog-scrollable modal-dialog-centered modal-lg">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                        </div>
                                        <div class="modal-body">
                                        <div class="d-flex justify-content-between align-items-start">
                                            <div class="n__bio-meta">
                                                <img class="n__bio-meta__photo" src="<?php echo esc_url($team_photo_url); ?>"
                                                    alt="<?php echo esc_attr($team_name); ?>">
                                                <div>
                                                    <?php if ($team_name) : ?>
                                                        <h5 class="text-uppercase fw-bold mb-1 text-white"><?php echo esc_html($team_name); ?></h5>
                                                    <?php endif; ?>
                                                    <?php if ($team_role) : ?>
                                                        <span class="bio-popup__role mb-3"><?php echo esc_html($team_role); ?></span>
                                                    <?php endif; ?>
                                                </div>
                                                <?php if ($team_email || $team_orcid || $team_linkedin) : ?>
                                                    <div class="d-flex gap-2">
                                                        <?php if ($team_orcid) : ?>
                                                            <a data-bs-toggle="tooltip" data-bs-title="ORCID Profile" style="width: 33px; aspect-ratio: 1/1;" target="_blank" href="<?php echo esc_url($team_orcid); ?>" class="n_bio-meta-link">
                                                                <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/orcid-svgrepo-com.svg'); ?>" alt="ORCID Logo">
                                                            </a>
                                                        <?php endif; ?>
                                                        <?php if ($team_email) : ?>
                                                            <a data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Email" style="padding: 6px; width: 33px; height: 33px; border-radius: 40px;" href="mailto:<?php echo esc_attr($team_email); ?>" class="bg-white d-flex justify-content-center align-items-center n_bio-meta-link">
                                                                <img style="width: 100%; height: 100%; object-fit: scale-down;" src="<?php echo esc_url(get_template_directory_uri() . '/assets/paper-plane-icon.svg'); ?>" alt="Email Icon">
                                                            </a>
                                                        <?php endif; ?>
                                                        <?php if ($team_linkedin) : ?>
                                                            <a data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="LinkedIn" style="padding: 5px; width: 33px; height: 33px; border-radius: 40px;" href="<?php echo esc_url($team_linkedin); ?>" class="bg-white d-flex justify-content-center align-items-center n_bio-meta-link" target="_blank" rel="noopener">
                                                                <img style="width: 100%; height: 100%; object-fit: scale-down;" src="<?php echo esc_url(get_template_directory_uri() . '/assets/brand-linkedin.svg'); ?>" alt="LinkedIn Icon">
                                                            </a>
                                                        <?php endif; ?>
                                                    </div>
                                                <?php endif; ?>
                                            </div>
                                            <img class="bio__pattern" src="<?php echo random_pattern(); ?>">
                                        </div>
                                        <div class="bio-popup__content">
                                            <?php echo wp_kses_post($team_bio); ?>
                                        </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <?php endif; ?>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </section>
    <section id="publications">
        <div class="container">
            <h3 class="n__section-title"><?php the_title(); ?> <span><?php _e('Selected Publications', 'unl'); ?></span></h3>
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
<script>
    document.addEventListener('DOMContentLoaded', function() {
        function initTooltips(scope) {
            if (typeof bootstrap === 'undefined' || typeof bootstrap.Tooltip === 'undefined') {
                return;
            }
            const root = scope || document;
            root.querySelectorAll('[data-bs-toggle="tooltip"]').forEach(function(trigger) {
                const popupContainer = trigger.closest('.modal');
                bootstrap.Tooltip.getOrCreateInstance(trigger, {
                    container: popupContainer || document.body,
                    boundary: popupContainer || document.body
                });
            });
        }
        initTooltips(document);

        document.querySelectorAll('.modal').forEach(function(modal) {
            modal.addEventListener('shown.bs.modal', function() {
                initTooltips(modal);
            });
        });
    });
</script>
<?php
get_footer();
