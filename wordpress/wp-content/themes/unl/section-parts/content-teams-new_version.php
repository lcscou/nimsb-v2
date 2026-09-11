<?php
$section_title = get_sub_field('section_title');
$section_text = get_sub_field('text');
$team_items = get_sub_field('teams');
$background_color = get_sub_field('background_color') ?: 'white';
$malha = (bool) get_sub_field('malha');
$columns = (int) get_sub_field('columns');
$columns = $columns > 0 ? min(max($columns, 1), 6) : 4;
$section_style = '';
$card_style = '';
$section_classes = array('teams-new-version');
switch ($background_color) {
    case 'none':
        $section_style = 'background: transparent;';
        $card_style = 'background: #fff; color: var(--primary-blue);';
        $section_classes[] = 'teams-new-version--no-border';
        break;
    case 'white':
        $section_style = 'background: #fff;';
        $card_style = 'background: #fff; color: var(--primary-blue);';
        break;
    case '--primary-blue':
        $section_style = 'background: var(--primary-blue);';
        $card_style = 'background: var(--secondary-blue); color: #fff;';
        break;
    case '--secondary-blue':
        $section_style = 'background: var(--secondary-blue);';
        $card_style = 'background: var(--primary-blue); color: #fff;';
        break;
    case '--pink':
        $section_style = 'background: var(--secondary-pink);';
        $card_style = 'background: var(--primary-blue); color: #fff;';
        break;
    default:
        $section_style = 'background: #fff;';
        $card_style = 'background: #fff; color: var(--primary-blue);';
        break;
}
if ($malha) {
    $section_classes[] = 'bg-mesh';
}
if ($background_color === 'none') {
    $section_classes[] = 'teams-new-version--no-border';
}
?>
<div class="container">
    <section class="<?php echo esc_attr(implode(' ', $section_classes)) . ' p-5'; ?>" style="<?php echo esc_attr($section_style); ?>">
        <div>
            <?php if (!empty($section_title) || !empty($section_text) || !empty($team_items)) : ?>
                <div class="teams-new-version__header">
                    <?php if (!empty($section_title)) : ?>
                        <h3 class="teams-new-version__title mb-4 text-uppercase pb-3"><?php echo esc_html($section_title); ?></h3>
                    <?php endif; ?>
                    <?php if (!empty($section_text)) : ?>
                        <div class="teams-new-version__text mb-4"><?php echo apply_filters('the_content', $section_text); ?></div>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
            <?php if (!empty($team_items) && is_array($team_items)) : ?>
                <div class="teams-new-version__grid" style="--team-columns: <?php echo esc_attr($columns); ?>;">
                    <?php foreach ($team_items as $team_index => $team_item) : ?>
                        <?php
                        $team_id = $team_item instanceof WP_Post ? $team_item->ID : (int) $team_item;
                        if (!$team_id) {
                            continue;
                        }
                        $team_name = get_the_title($team_id);
                        $team_role = get_field('role', $team_id);
                        $team_email = get_field('email', $team_id);
                        $team_orcid = get_field('orcid', $team_id);
                        $team_linkedin = get_field('linkedin', $team_id);
                        $team_bio = apply_filters('the_content', get_post_field('post_content', $team_id));
                        $team_photo = get_the_post_thumbnail_url($team_id, 'medium');
                        $team_avatar = get_field('avatar', $team_id);
                        $avatar_fallback = 'female' === $team_avatar
                            ? get_template_directory_uri() . '/assets/avatar-female.png'
                            : get_template_directory_uri() . '/assets/avatar-male.png';
                        $team_photo_url = $team_photo ? $team_photo : $avatar_fallback;
                        $team_modal_id = 'teams-new-version-modal-' . get_the_ID() . '-' . $team_index;
                        $has_team_bio = !empty(trim(wp_strip_all_tags($team_bio)));
                        ?>
                        <div class="teams-new-version__item">
                            <button
                                type="button"
                                class="teams-new-version__card<?php echo $has_team_bio ? ' has-bio' : ''; ?>"
                                style="<?php echo esc_attr($card_style); ?>"
                                <?php if ($has_team_bio) : ?>
                                    data-bs-toggle="modal"
                                    data-bs-target="#<?php echo esc_attr($team_modal_id); ?>"
                                    aria-label="<?php echo esc_attr(sprintf(__('Open %s profile', 'unl'), $team_name)); ?>"
                                <?php endif; ?>>
                                <img src="<?php echo esc_url($team_photo_url); ?>" alt="<?php echo esc_attr($team_name); ?>">
                                <div class="teams-new-version__card-body">
                                    <div>
                                        <p class="mb-1"><strong><?php echo esc_html($team_name); ?></strong></p>
                                        <?php if (!empty($team_role)) : ?>
                                            <p class="mb-0 role"><?php echo esc_html($team_role); ?></p>
                                        <?php endif; ?>
                                    </div>
                                    <span class="teams-new-version__plus" aria-hidden="true">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 37 36" fill="none">
                                            <path d="M1.95605 18.0312L35.7506 17.8846" stroke="currentColor" stroke-width="5" stroke-linecap="round"></path>
                                            <path d="M18.7783 1.20898L18.9275 35.0009" stroke="currentColor" stroke-width="5" stroke-linecap="round"></path>
                                        </svg>
                                    </span>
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
                                                    <img class="n__bio-meta__photo" src="<?php echo esc_url($team_photo_url); ?>" alt="<?php echo esc_attr($team_name); ?>">
                                                    <div>
                                                        <?php if (!empty($team_name)) : ?>
                                                            <h5 class="text-uppercase fw-bold mb-1 text-white"><?php echo esc_html($team_name); ?></h5>
                                                        <?php endif; ?>
                                                        <?php if (!empty($team_role)) : ?>
                                                            <span class="bio-popup__role mb-3"><?php echo esc_html($team_role); ?></span>
                                                        <?php endif; ?>
                                                    </div>
                                                    <?php if (!empty($team_email) || !empty($team_orcid) || !empty($team_linkedin)) : ?>
                                                        <div class="d-flex gap-2">
                                                            <?php if (!empty($team_orcid)) : ?>
                                                                <a data-bs-toggle="tooltip" data-bs-title="ORCID Profile" style="width: 33px; aspect-ratio: 1/1;" target="_blank" rel="noopener" href="<?php echo esc_url($team_orcid); ?>" class="n_bio-meta-link">
                                                                    <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/orcid-svgrepo-com.svg'); ?>" alt="ORCID Logo">
                                                                </a>
                                                            <?php endif; ?>
                                                            <?php if (!empty($team_email)) : ?>
                                                                <a data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Email" style="padding: 6px; width: 33px; height: 33px; border-radius: 40px;" href="mailto:<?php echo esc_attr($team_email); ?>" class="bg-white d-flex justify-content-center align-items-center n_bio-meta-link">
                                                                    <img style="width: 100%; height: 100%; object-fit: scale-down;" src="<?php echo esc_url(get_template_directory_uri() . '/assets/paper-plane-icon.svg'); ?>" alt="Email Icon">
                                                                </a>
                                                            <?php endif; ?>
                                                            <?php if (!empty($team_linkedin)) : ?>
                                                                <a data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="LinkedIn" style="padding: 5px; width: 33px; height: 33px; border-radius: 40px;" href="<?php echo esc_url($team_linkedin); ?>" class="bg-white d-flex justify-content-center align-items-center n_bio-meta-link" target="_blank" rel="noopener">
                                                                    <img style="width: 100%; height: 100%; object-fit: scale-down;" src="<?php echo esc_url(get_template_directory_uri() . '/assets/brand-linkedin.svg'); ?>" alt="LinkedIn Icon">
                                                                </a>
                                                            <?php endif; ?>
                                                        </div>
                                                    <?php endif; ?>
                                                </div>
                                                <img class="bio__pattern" src="<?php echo esc_url(random_pattern()); ?>">
                                            </div>
                                            <div class="bio-popup__content">
                                                <?php echo wp_kses_post($team_bio); ?>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </section>
</div>
<style>
    .teams-new-version {
        margin: 50px 0;
        border-radius: 30px;
        border: 1px solid var(--primary-blue);
        position: relative;
        color: var(--primary-blue);
    }

    .teams-new-version--no-border {
        border: none;
    }

    .teams-new-version__header {
        margin-bottom: 2rem;
    }

    .teams-new-version__title {

        margin-bottom: 0.5rem;
    }

    .teams-new-version__text {
        color: inherit;
    }

    .teams-new-version__text p:last-child {
        margin-bottom: 0;
    }

    .teams-new-version__grid {
        display: grid;
        grid-template-columns: repeat(var(--team-columns, 4), minmax(0, 1fr));
        gap: 1.5rem;
        align-items: stretch;
    }

    .teams-new-version__item {
        display: flex;
        height: 100%;
    }

    .teams-new-version__card {
        border: none;
        padding: 0;
        text-align: left;
        width: 100%;
        overflow: hidden;
        border-radius: 30px;
        box-shadow: none;
        display: flex;
        flex-direction: column;
        height: 100%;
        min-height: 100%;

        color: var(--secondary-blue) !important;
        background: transparent;

    }

    .teams-new-version__card.has-bio {
        cursor: pointer;
    }

    .teams-new-version__card:hover {
        color: white !important;
    }

    .teams-new-version__card img {
        width: 100%;
        aspect-ratio: 1 / 1;
        object-fit: cover;
        display: block;
    }

    .teams-new-version__card-body {
        display: flex;
        position: relative;
        border-radius: 0 0 30px 30px;
        gap: 1rem;
        background-color: var(--soft-purple);
        padding: 1rem 1rem 4rem;
        width: 100%;
        flex: 1 1 auto;
        /* min-height: 80px; */


        font-family: "video", serif;
    }

    .teams-new-version__card-body strong {
        font-weight: 700;
    }

    .teams-new-version__card-body .role {
        font-size: 0.9rem;
    }

    .teams-new-version__plus {
        position: absolute;
        right: 1rem;
        bottom: 1rem;
    }

    .teams-new-version__plus svg {
        display: block;
    }

    @media (max-width: 991px) {
        .teams-new-version__grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 575px) {
        .teams-new-version__grid {
            grid-template-columns: 1fr;
        }
    }
</style>