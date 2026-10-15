<?php

$background_img = get_sub_field('background_image');
$team_group = get_sub_field('team_group');
?>

<section class="team container-fluid">

    <div class="row team__wrapper">
        <div class="w-100">
            <div class="container">
                <?php if ($team_group) : ?>

                    <div class="team-cards mb-4 mb-md-5">
                        <?php foreach ($team_group as $index => $team) : ?>
                            <button class="js-team-card team-card col-12 p-4" data-index="<?php echo $index; ?>">
                                <p class="text-uppercase text-start fw-bold fs-5 mb-4 col-10"><?php echo esc_html($team["card_title"]); ?></p>
                                <div class="text-end mt-auto">
                                    <!-- <svg class="team-icon" xmlns="http://www.w3.org/2000/svg" width="17" height="32" viewBox="0 0 17 32" fill="none">
                                        <path d="M1 31L16 16" stroke="#0047D4" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                        <path d="M16 16L1.00001 1" stroke="#0047D4" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                    </svg>
                                    <svg class="team-icon__active" xmlns="http://www.w3.org/2000/svg" width="32" height="25" viewBox="0 0 32 25" fill="none">
                                        <path d="M1.5 3.43359L13 14.9336" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                        <path d="M13 14.9336L24.5 3.43359" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                    </svg> -->
                                    <?php echo unl_get_chevron_right_icon(array('width' => '10', 'height' => '18')); ?>
                                </div>
                            </button>
                        <?php endforeach; ?>
                    </div>

                    <?php foreach ($team_group as $index => $team) : ?>

                        <div class="js-team-page team-page" data-index="<?php echo $index; ?>">
                            
                        <div class="team-content w-100">
                                <?php if (!empty($team["person_new"])) : ?>
                                    <div class="team__leaders team__members-grid profiles  n__person">
                                    <?php foreach (($team["person_new"] ?: array()) as $leader_index => $member) : ?>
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
                                        $member_linkedin = get_field('linkedin', $member_id);
                                        $member_content = apply_filters('the_content', get_post_field('post_content', $member_id));
                                        $has_member_content = !empty(trim(wp_strip_all_tags($member_content)));
                                        $member_photo = get_the_post_thumbnail_url($member_id, 'medium');
                                        $avatar_fallback = 'female' === $member_avatar
                                            ? get_template_directory_uri() . '/assets/avatar-female.png'
                                            : get_template_directory_uri() . '/assets/avatar-male.png';
                                        $member_photo_url = $member_photo ? $member_photo : $avatar_fallback;
                                        $person_modal_id = 'team-leader-modal-' . get_the_ID() . '-' . $index . '-' . $leader_index;
                                        ?>
                                        <button type="button"
                                            class="<?php echo $has_member_content ? 'js-profile has-bio ' : ''; ?>team-profile__wrapper justify-content-center d-flex p-0 border-0 bg-transparent"
                                            <?php echo $has_member_content ? ' data-bs-toggle="modal" data-bs-target="#' . esc_attr($person_modal_id) . '" aria-label="' . esc_attr(sprintf(__('Open %s profile', 'unl'), $member_name)) . '"' : ''; ?>>
                                            <div class="profile__team-member ">
                                                <img class="profile__photo" src="<?php echo esc_url($member_photo_url); ?>" alt="<?php echo esc_attr($member_name); ?>">
                                                <div class="position-relative profile__team-member--bio p-3 d-flex justify-content-between">
                                                    <div class="bio__text pb-4">
                                                        <?php if ($member_name) : ?>
                                                            <p class="mb-1"><strong><?php echo esc_html($member_name); ?></strong></p>
                                                        <?php endif; ?>
                                                        <?php if ($member_role) : ?>
                                                            <p style="font-size: .85rem;" class="mb-2"><?php echo esc_html($member_role); ?></p>
                                                        <?php endif; ?>
                                                    </div>
                                                    <?php if ($has_member_content) : ?>
                                                        <div class="profile__icon">
                                                            <p class="plus my-3 ms-4 text-end position-absolute start-0 bottom-0" style="font-weight: 700; font-size: 1.8rem;">
                                                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 37 36" fill="none" aria-hidden="true" focusable="false">
                                                                    <path d="M1.95605 18.0312L35.7506 17.8846" stroke="var(--primary-blue)" stroke-width="5" stroke-linecap="round"></path>
                                                                    <path d="M18.7783 1.20898L18.9275 35.0009" stroke="var(--primary-blue)" stroke-width="5" stroke-linecap="round"></path>
                                                                </svg>
                                                            </p>
                                                        </div>
                                                    <?php endif; ?>
                                                </div>
                                            </div>
                                        </button>
                                        <?php if ($has_member_content) : ?>
                                            <div class="modal fade" id="<?php echo esc_attr($person_modal_id); ?>" tabindex="-1" aria-labelledby="modalBioLabel" aria-hidden="true">
                                                <div class="modal-dialog modal-dialog-scrollable modal-dialog-centered modal-lg">
                                                    <div class="modal-content">
                                                        <div class="modal-header">
                                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                        </div>
                                                        <div class="modal-body">
                                                            <div class="d-flex justify-content-between align-items-start">
                                                                <div class="n__bio-meta">
                                                                    <img class="n__bio-meta__photo" src="<?php echo esc_url($member_photo_url); ?>" alt="<?php echo esc_attr($member_name); ?>">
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
                                                                                <a data-bs-toggle="tooltip" data-bs-title="ORCID Profile" style="width: 45px; aspect-ratio: 1/1;" target="_blank" href="<?php echo esc_url($member_orcid); ?>" class="n_bio-meta-link">
                                                                                    <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/orcid-svgrepo-com.svg'); ?>" alt="ORCID Logo">
                                                                                </a>
                                                                            <?php endif; ?>
                                                                            <?php if ($member_email) : ?>
                                                                                <a data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Email" style="padding: 6px; width: 33px; height: 33px; border-radius: 40px;" href="mailto:<?php echo esc_attr($member_email); ?>" class="bg-white d-flex justify-content-center align-items-center n_bio-meta-link">
                                                                                    <img style="width: 75%; height: 75%; object-fit: scale-down;" src="<?php echo esc_url(get_template_directory_uri() . '/assets/paper-plane-icon.svg'); ?>" alt="Email Icon">
                                                                                </a>
                                                                            <?php endif; ?>
                                                                            <?php if ($member_linkedin) : ?>
                                                                                <a data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="LinkedIn" style=" width: 45px; height: 45px; border-radius: 40px;" href="<?php echo esc_url($member_linkedin); ?>" class="bg-white d-flex justify-content-center align-items-center n_bio-meta-link">
                                                                                    <img style="width: 70%; height: 70%; object-fit: contain;" src="<?php echo esc_url(get_template_directory_uri() . '/assets/brand-linkedin.svg'); ?>" alt="LinkedIn Icon">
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
                                <div class="team__description p-4">
                                    <?php if ($team["intro_text"]) : ?>
                                        <h2 class="team__area--title fs-3 text-uppercase"><?php echo esc_html($team["card_title"]); ?></h2>
                                        <p><?php echo esc_html($team["intro_text"]); ?></p>
                                        <div class="btns__wrapper mt-3">
                                            <button class="js-open-btn btn btn__hollow" role="button">Open all tabs</button>
                                            <button class="js-close-btn btn btn__hollow" role="button">Close all tabs</button>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                            <div class="team__accordions col-12 mt-4">
                                <?php foreach ($team["departments"]["department"] as $dept_index => $department) : ?>
                                    <?php if ($department['desativo'] != 1) : ?>
                                        <div class="team__accordion">
                                            <details class="js-team__details team__details">
                                                <summary class="team__area--title__summary">
                                                    <h2 class="team__area--title-sum fs-5 py-3 px-4 mb-3"><?php echo esc_html($department["department_title"]); ?>
                                                        <!-- <svg class="control-icon control-icon-expand" xmlns="http://www.w3.org/2000/svg" width="17" height="23" viewBox="0 0 17 32" fill="none">
                                            <path d="M1 31L16 16" stroke="#0047D4" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                            <path d="M16 16L1.00001 1" stroke="#0047D4" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                            </svg>

                                            <svg class="control-icon control-icon-close" xmlns="http://www.w3.org/2000/svg" width="26" height="23" viewBox="0 0 26 25" fill="none">
                                            <path d="M1.5 3.43359L13 14.9336" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                            <path d="M13 14.9336L24.5 3.43359" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                            </svg> -->
                                                        <?php echo unl_get_chevron_right_icon(array('width' => '10', 'height' => '18')); ?>
                                                    </h2>
                                                </summary>
                                                <div class="team__area--items bg-blue my-3 p-3">
                                                    <h3 class="team__area--items-title text-center"><?php echo esc_html($department["department_title"]); ?></h3>
                                                    <p class="text-center c-white"><?php echo esc_html($department["department_intro"]); ?></p>
                                                    <div class="profiles team__members-grid">
                                                        <?php foreach (($department["persons"] ?: array()) as $person_index => $member) : ?>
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
                                                            $member_linkedin = get_field('linkedin', $member_id);
                                                            $member_content = apply_filters('the_content', get_post_field('post_content', $member_id));
                                                            $has_member_content = !empty(trim(wp_strip_all_tags($member_content)));
                                                            $member_photo = get_the_post_thumbnail_url($member_id, 'medium');
                                                            $avatar_fallback = 'female' === $member_avatar
                                                                ? get_template_directory_uri() . '/assets/avatar-female.png'
                                                                : get_template_directory_uri() . '/assets/avatar-male.png';
                                                            $member_photo_url = $member_photo ? $member_photo : $avatar_fallback;
                                                            $person_modal_id = 'team-person-modal-' . get_the_ID() . '-' . $index . '-' . $dept_index . '-' . $person_index;
                                                            ?>
                                                            <button type="button"
                                                                class="<?php echo $has_member_content ? 'js-profile has-bio ' : ''; ?>team-profile__wrapper justify-content-center d-flex p-0 border-0 bg-transparent"
                                                                <?php echo $has_member_content ? ' data-bs-toggle="modal" data-bs-target="#' . esc_attr($person_modal_id) . '" aria-label="' . esc_attr(sprintf(__('Open %s profile', 'unl'), $member_name)) . '"' : ''; ?>>
                                                                <div class="profile__team-member mb-3">
                                                                    <img class="profile__photo" src="<?php echo esc_url($member_photo_url); ?>" alt="<?php echo esc_attr($member_name); ?>">
                                                                    <div class="position-relative profile__team-member--bio p-3 d-flex justify-content-between">
                                                                        <div class="bio__text pb-4">
                                                                            <?php if ($member_name) : ?>
                                                                                <p class="mb-1"><strong><?php echo esc_html($member_name); ?></strong></p>
                                                                            <?php endif; ?>
                                                                            <?php if ($member_role) : ?>
                                                                                <p style="font-size: .85rem;" class="mb-2"><?php echo esc_html($member_role); ?></p>
                                                                            <?php endif; ?>
                                                                        </div>
                                                                        <?php if ($has_member_content) : ?>
                                                                            <div class="profile__icon">
                                                                                <p class="plus my-3 ms-4 text-end position-absolute start-0 bottom-0" style="font-weight: 700; font-size: 1.8rem;">
                                                                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 37 36" fill="none" aria-hidden="true" focusable="false">
                                                                                        <path d="M1.95605 18.0312L35.7506 17.8846" stroke="var(--primary-blue)" stroke-width="5" stroke-linecap="round"></path>
                                                                                        <path d="M18.7783 1.20898L18.9275 35.0009" stroke="var(--primary-blue)" stroke-width="5" stroke-linecap="round"></path>
                                                                                    </svg>
                                                                                </p>
                                                                            </div>
                                                                        <?php endif; ?>
                                                                    </div>
                                                                </div>
                                                            </button>
                                                            <?php if ($has_member_content) : ?>
                                                                <div class="modal fade" id="<?php echo esc_attr($person_modal_id); ?>" tabindex="-1" aria-labelledby="modalBioLabel" aria-hidden="true">
                                                                    <div class="modal-dialog modal-dialog-scrollable modal-dialog-centered modal-lg">
                                                                        <div class="modal-content">
                                                                            <div class="modal-header">
                                                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                                            </div>
                                                                            <div class="modal-body">
                                                                                <div class="d-flex justify-content-between align-items-start">
                                                                                    <div class="n__bio-meta">
                                                                                        <img class="n__bio-meta__photo" src="<?php echo esc_url($member_photo_url); ?>" alt="<?php echo esc_attr($member_name); ?>">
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
                                                                                                    <a data-bs-toggle="tooltip" data-bs-title="ORCID Profile" style="width: 45px; aspect-ratio: 1/1;" target="_blank" href="<?php echo esc_url($member_orcid); ?>" class="n_bio-meta-link">
                                                                                                        <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/orcid-svgrepo-com.svg'); ?>" alt="ORCID Logo">
                                                                                                    </a>
                                                                                                <?php endif; ?>
                                                                                                <?php if ($member_email) : ?>
                                                                                                    <a data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Email" style="padding: 6px; width: 33px; height: 33px; border-radius: 40px;" href="mailto:<?php echo esc_attr($member_email); ?>" class="bg-white d-flex justify-content-center align-items-center n_bio-meta-link">
                                                                                                        <img style="width: 75%; height: 75%; object-fit: scale-down;" src="<?php echo esc_url(get_template_directory_uri() . '/assets/paper-plane-icon.svg'); ?>" alt="Email Icon">
                                                                                                    </a>
                                                                                                <?php endif; ?>
                                                                                                <?php if ($member_linkedin) : ?>
                                                                                                    <a data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="LinkedIn" style=" width: 45px; height: 45px; border-radius: 40px;" href="<?php echo esc_url($member_linkedin); ?>" class="bg-white d-flex justify-content-center align-items-center n_bio-meta-link">
                                                                                                        <img style="width: 70%; height: 70%; object-fit: contain;" src="<?php echo esc_url(get_template_directory_uri() . '/assets/brand-linkedin.svg'); ?>" alt="LinkedIn Icon">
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
                                                </div>
                                            </details>
                                        </div>
                                    <?php endif; ?>
                                <?php endforeach; ?>
                            </div>
                        </div>

                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const teamCards = document.querySelectorAll('.js-team-card');
        const teamPages = document.querySelectorAll('.js-team-page');

        function closeAllPages() {
            // Remove active classes from all elements
            teamPages.forEach(page => page.classList.remove('page-active'));
            teamCards.forEach(card => card.classList.remove('card-active'));

            // On mobile, move all pages back to their original container
            if (window.innerWidth <= 768) {
                const teamSection = document.querySelector('.team .container');
                const teamCardsContainer = document.querySelector('.team-cards');

                if (teamSection && teamCardsContainer) {
                    teamPages.forEach(page => {
                        if (page.parentElement === teamCardsContainer) {
                            page.remove();
                            teamSection.appendChild(page);
                        }
                    });
                }
            }
        }

        function showPage(index) {
            // Validate index
            if (index === null || index === undefined) {
                console.error('Invalid index provided to showPage function');
                return;
            }

            // Convert NodeList to Array for easier debugging
            const pagesArray = Array.from(teamPages);
            const cardsArray = Array.from(teamCards);

            // Find elements by their data-index attribute
            const pageToShow = pagesArray.find(page => parseInt(page.getAttribute('data-index')) === parseInt(index));
            const cardToActivate = cardsArray.find(card => parseInt(card.getAttribute('data-index')) === parseInt(index));

            // Check if this card is already active - if so, close it
            if (cardToActivate && cardToActivate.classList.contains('card-active')) {
                closeAllPages();
                return;
            }

            // Remove active classes from all elements
            teamPages.forEach(page => page.classList.remove('page-active'));
            teamCards.forEach(card => card.classList.remove('card-active'));

            // Add active classes to matching elements
            if (pageToShow && cardToActivate) {
                pageToShow.classList.add('page-active');
                cardToActivate.classList.add('card-active');
                setupPageButtons(pageToShow);

                // On mobile, move the active page right after the active card
                if (window.innerWidth <= 768) {
                    // Store original parent for desktop restoration
                    if (!pageToShow.dataset.originalParent) {
                        pageToShow.dataset.originalParent = pageToShow.parentElement ? pageToShow.parentElement.className : '';
                    }

                    // Get the team cards container
                    const teamCardsContainer = cardToActivate.parentElement;

                    // First, remove any pages that are already in the teamCardsContainer
                    // (from previous card clicks)
                    teamPages.forEach(page => {
                        if (page !== pageToShow && page.parentElement === teamCardsContainer) {
                            const teamSection = document.querySelector('.team .container');
                            if (teamSection) {
                                page.remove();
                                teamSection.appendChild(page);
                            }
                        }
                    });

                    // Remove the active page from its current position
                    pageToShow.remove();

                    // Find the next card sibling (after removing pages, this should be valid)
                    const nextCard = cardToActivate.nextElementSibling;

                    // Insert page after the active card
                    if (nextCard && nextCard.parentElement === teamCardsContainer) {
                        teamCardsContainer.insertBefore(pageToShow, nextCard);
                    } else {
                        // If no next card or nextCard is not a child, append to end
                        teamCardsContainer.appendChild(pageToShow);
                    }
                } else {
                    // On desktop, restore original position if it was moved
                    const teamSection = document.querySelector('.team .container');
                    if (teamSection && pageToShow.parentElement !== teamSection && pageToShow.parentElement.classList.contains('team-cards')) {
                        // Page is in wrong location, move it back to container
                        pageToShow.remove();
                        teamSection.appendChild(pageToShow);
                    }
                }
            } else {
                console.error(`Could not find matching elements for index: ${index}`);
            }
        }

        // Handle window resize to restore desktop layout
        let resizeTimeout;
        window.addEventListener('resize', function() {
            clearTimeout(resizeTimeout);
            resizeTimeout = setTimeout(function() {
                const teamSection = document.querySelector('.team .container');
                const teamCardsContainer = document.querySelector('.team-cards');

                if (window.innerWidth > 768) {
                    // Desktop: Restore all pages to their original position in the container
                    if (teamSection && teamCardsContainer) {
                        teamPages.forEach(page => {
                            if (page.parentElement === teamCardsContainer) {
                                page.remove();
                                teamSection.appendChild(page);
                            }
                        });
                    }
                    // If no card is active on desktop, show the first one
                    const activeCard = document.querySelector('.js-team-card.card-active');
                    if (!activeCard) {
                        const firstCard = document.querySelector('.js-team-card');
                        if (firstCard) {
                            const firstCardIndex = firstCard.getAttribute('data-index');
                            showPage(firstCardIndex);
                        }
                    }
                } else {
                    // Mobile: Ensure active page is positioned correctly
                    const activeCard = document.querySelector('.js-team-card.card-active');
                    const activePage = document.querySelector('.js-team-page.page-active');
                    if (activeCard && activePage && activePage.parentElement !== teamCardsContainer) {
                        // Page is not in cards container, move it
                        const nextCard = activeCard.nextElementSibling;
                        activePage.remove();
                        if (nextCard) {
                            teamCardsContainer.insertBefore(activePage, nextCard);
                        } else {
                            teamCardsContainer.appendChild(activePage);
                        }
                    }
                }
            }, 250);
        });
        // Show first card's page by default on desktop only
        if (teamCards.length > 0 && window.innerWidth > 768) {
            const firstCardIndex = teamCards[0].getAttribute('data-index');
            showPage(firstCardIndex);
        }

        if (teamPages.length > 0) {
            const firstPage = Array.from(teamPages).find(page => parseInt(page.getAttribute('data-index')) === 0);
            if (firstPage && window.innerWidth > 768) {
                setupPageButtons(firstPage);
            }
        }

        // Add click handlers to cards
        teamCards.forEach(card => {
            card.addEventListener('click', () => {
                const index = card.getAttribute('data-index');
                showPage(index);
            });
        });

        function setupPageButtons(page) {
            const btnOpen = page.querySelector('.js-open-btn');
            const btnClose = page.querySelector('.js-close-btn');
            const tabs = page.querySelectorAll('.js-team__details');

            if (btnOpen && btnClose) {
                btnOpen.addEventListener('click', () => {
                    tabs.forEach(tab => {
                        tab.setAttribute('open', 'true');
                    });
                });

                btnClose.addEventListener('click', () => {
                    tabs.forEach(item => {
                        item.removeAttribute('open');
                    });
                });
            }
        }
    });
</script>