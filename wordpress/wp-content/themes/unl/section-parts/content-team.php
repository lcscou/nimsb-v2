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
                                    <svg style="width: 10px;" xmlns="http://www.w3.org/2000/svg" id="Camada_2" data-name="Camada 2" viewBox="0 0 35.2 58.16">
                                        <defs>
                                            <style>
                                                .cls-1 {
                                                    fill: #fff;
                                                    stroke-width: 0px;
                                                }
                                            </style>
                                        </defs>
                                        <g id="Layer_3" data-name="Layer 3">
                                            <path class="cls-1" d="M6.34,58.16c-1.52,0-3.05-.58-4.22-1.73-2.36-2.33-2.38-6.13-.05-8.49l18.65-18.88L1.77,10.26C-.58,7.92-.59,4.12,1.74,1.77c2.33-2.35,6.13-2.37,8.49-.03l23.2,23.03c2.35,2.33,2.37,6.12.04,8.48l-22.86,23.13c-1.17,1.19-2.72,1.78-4.27,1.78Z" />
                                        </g>
                                    </svg>
                                </div>
                            </button>
                        <?php endforeach; ?>
                    </div>

                    <?php foreach ($team_group as $index => $team) : ?>

                        <div class="js-team-page team-page" data-index="<?php echo $index; ?>">
                            <div class="team-content w-100">
                                <?php if ($team['persons_photo'] || $team["persons_bio"] || $team["persons_full_bio"]) : ?>
                                    <div class="team-member__profile profile bg-purple col-12 col-md-3">
                                        <?php if ($team['persons_photo']) : ?>
                                            <div>
                                                <img class="team-member__photo" src="<?php echo esc_attr($team['persons_photo']["url"]); ?>" alt="<?php echo esc_attr($team['persons_photo']["alt"]); ?>">
                                            </div>
                                        <?php endif; ?>
                                        <?php if ($team["persons_bio"]) : ?>
                                            <div class="js-team-member-popup team-member__role p-3 text-blue">
                                                <?php echo wp_kses($team["persons_bio"], array('p' => array(), 'h6' => array(), 'h5' => array(), 'h4' => array(), 'h3' => array(), 'h2' => array(), 'h1' => array(), 'strong' => array(), 'em' => array())); ?>
                                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 37 36" fill="none">
                                                    <path d="M1.95605 18.0312L35.7506 17.8846" stroke="currentColor" stroke-width="5" stroke-linecap="round"></path>
                                                    <path d="M18.7783 1.20898L18.9275 35.0009" stroke="currentColor" stroke-width="5" stroke-linecap="round"></path>
                                                </svg>
                                            </div>
                                        <?php endif; ?>
                                        <?php if ($team["persons_full_bio"]) : ?>
                                            <div class="popup popup--team js-popup">
                                                <div class="team-member__data col-6 p-5">
                                                    <span role="button" class="close__profile js-close-popup ml-auto mb-2">&times;</span>
                                                    <div class="team-member__content scrollbar">
                                                        <img class="team-member__photo" src="<?php echo esc_attr($team['persons_photo']["url"]); ?>" alt="<?php echo esc_attr($team['persons_photo']["alt"]); ?>">
                                                        <div class="js-team-member-popup team-member__role p-3 text-blue">
                                                            <?php echo wp_kses($team["persons_bio"], array('p' => array(), 'h6' => array(), 'h5' => array(), 'h4' => array(), 'h3' => array(), 'h2' => array(), 'h1' => array(), 'strong' => array(), 'em' => array())); ?>
                                                        </div>
                                                        <?php echo wp_kses($team["persons_full_bio"], array('p' => array(), 'h6' => array(), 'h5' => array(), 'h4' => array(), 'h3' => array(), 'h2' => array(), 'h1' => array(), 'strong' => array(), 'em' => array())); ?>
                                                    </div>
                                                </div>
                                            </div>
                                        <?php endif; ?>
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
                                <?php foreach ($team["departments"]["department"] as $department) : ?>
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
                                                        <svg xmlns="http://www.w3.org/2000/svg" id="Camada_2" data-name="Camada 2" viewBox="0 0 35.2 58.16">
                                                            <defs>
                                                                <style>
                                                                    .cls-1 {
                                                                        fill: #fff;
                                                                        stroke-width: 0px;
                                                                    }
                                                                </style>
                                                            </defs>
                                                            <g id="Layer_3" data-name="Layer 3">
                                                                <path class="cls-1" d="M6.34,58.16c-1.52,0-3.05-.58-4.22-1.73-2.36-2.33-2.38-6.13-.05-8.49l18.65-18.88L1.77,10.26C-.58,7.92-.59,4.12,1.74,1.77c2.33-2.35,6.13-2.37,8.49-.03l23.2,23.03c2.35,2.33,2.37,6.12.04,8.48l-22.86,23.13c-1.17,1.19-2.72,1.78-4.27,1.78Z" />
                                                            </g>
                                                        </svg>
                                                    </h2>
                                                </summary>
                                                <div class="team__area--items bg-blue my-3 p-3">
                                                    <h3 class="team__area--items-title text-center"><?php echo esc_html($department["department_title"]); ?></h3>
                                                    <p class="text-center c-white"><?php echo esc_html($department["department_intro"]); ?></p>
                                                    <div class="profiles justify-content-center row">
                                                        <?php foreach ($department["person"] as $person) : ?>
                                                            <div class="profile-wrapper accordion-profile justify-content-center col-12 col-md-3 d-flex">

                                                                <div class="profile <?php echo !$person["persons_small_bio"] || !$person["persons_photo"] ? 'no-profile' : ''; ?> <?php echo $person["purple_background"] == 1 ? 'bg-purple' : ''; ?> mb-3 w-100">
                                                                    <?php if ($person["persons_photo"]) : ?>
                                                                        <div class="team-member__photo-wrap">
                                                                            <img class="team-member__photo" src="<?php echo esc_attr($person["persons_photo"]["url"]); ?>" alt="<?php echo esc_attr($person["persons_photo"]["alt"]); ?>">
                                                                        </div>
                                                                    <?php endif; ?>
                                                                    <?php if ($person["persons_small_bio"]) : ?>
                                                                        <div class="js-team-member-popup js-profile team-member__small-bio team-member__role p-3 d-flex justify-content-between">

                                                                        
                                                                            <div>
                                                                                <?php echo wp_kses($person["persons_small_bio"], array('p' => array(), 'h6' => array(), 'h5' => array(), 'h4' => array(), 'h3' => array(), 'h2' => array(), 'h1' => array(), 'strong' => array(), 'em' => array())); ?>
                                                                            </div>
                                                                            <div class="text-end">
                                                                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 37 36" fill="none">
                                                                                    <path d="M1.95605 18.0312L35.7506 17.8846" stroke="currentColor" stroke-width="5" stroke-linecap="round" />
                                                                                    <path d="M18.7783 1.20898L18.9275 35.0009" stroke="currentColor" stroke-width="5" stroke-linecap="round" />
                                                                                </svg>
                                                                            </div>
                                                                        </div>
                                                                    <?php endif; ?>
                                                                    <?php if ($person["persons_full_bio"]) : ?>
                                                                        <!-- <div class="team-member__full-bio">
                                                                        <div class="team-member__data col-6 p-5">
                                                                            <span role="button" class="close__profile ml-auto mb-2">&times;</span>
                                                                            <div class="team-member__content">
                                                                                <?php //echo wp_kses($person["persons_full_bio"], array('p' => array(), 'h6' => array(), 'h5' => array(), 'h4' => array(), 'h3' => array(), 'h2' => array(), 'h1' => array(), 'strong' => array(), 'em' => array())); 
                                                                                ?>
                                                                            </div>
                                                                        </div>
                                                                    </div> -->
                                                                        <div class="popup popup--team js-popup">
                                                                            <div class="team-member__data col-6 p-5">
                                                                                <span role="button" class="close__profile js-close-popup ml-auto mb-2">&times;</span>
                                                                                <div class="team-member__content scrollbar">
                                                                                    <img class="team-member__photo" src="<?php echo esc_attr($person["persons_photo"]["url"]); ?>" alt="<?php echo esc_attr($person["persons_photo"]["alt"]); ?>">
                                                                                    <div class="js-team-member-popup team-member__role p-3 text-blue">
                                                                                        <?php echo wp_kses($person["persons_small_bio"], array('p' => array(), 'h6' => array(), 'h5' => array(), 'h4' => array(), 'h3' => array(), 'h2' => array(), 'h1' => array(), 'strong' => array(), 'em' => array())); ?>
                                                                                    </div>
                                                                                    <?php echo wp_kses($person["persons_full_bio"], array('p' => array(), 'h6' => array(), 'h5' => array(), 'h4' => array(), 'h3' => array(), 'h2' => array(), 'h1' => array(), 'strong' => array(), 'em' => array()));
                                                                                    ?>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    <?php endif; ?>
                                                                </div>

                                                            </div>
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


        // Bio popup functionality with iOS Safari scroll lock
        const smallBios = document.querySelectorAll('.js-team-member-popup');
        let scrollPosition = 0;
        
        function openPopup(popup) {
            // Store scroll position before locking
            scrollPosition = window.pageYOffset || document.documentElement.scrollTop;
            
            // Add popup-open class to body (enables scroll lock CSS)
            document.body.classList.add('popup-open');
            document.body.style.top = `-${scrollPosition}px`;
            
            popup.classList.add('show-popup');
            
            // Update OverlayScrollbars now that popup is visible
            // (recalculates dimensions for proper scrolling on iOS)
            requestAnimationFrame(function() {
                const scrollableContent = popup.querySelector('.team-member__content');
                if (scrollableContent && typeof window.updateOverlayScrollbars === 'function') {
                    window.updateOverlayScrollbars(scrollableContent);
                }
            });
            
            // iOS Safari: Prevent touch events on overlay from scrolling body
            popup.addEventListener('touchmove', function(e) {
                const scrollableContent = popup.querySelector('.team-member__content');
                // Check if target is inside the OverlayScrollbars viewport
                const osViewport = scrollableContent ? scrollableContent.querySelector('.os-viewport') : null;
                if (osViewport && osViewport.contains(e.target)) {
                    // Allow scrolling inside the OverlayScrollbars viewport
                    return;
                }
                if (scrollableContent && scrollableContent.contains(e.target)) {
                    // Allow scrolling inside the scrollable content
                    return;
                }
                // Prevent scrolling on the overlay backdrop
                e.preventDefault();
            }, { passive: false });
        }
        
        function closePopup(popup) {
            popup.classList.remove('show-popup');
            
            // Remove scroll lock from body
            document.body.classList.remove('popup-open');
            document.body.style.top = '';
            
            // Restore scroll position
            window.scrollTo(0, scrollPosition);
        }
        
        smallBios.forEach(bio => {
            bio.addEventListener('click', function(event) {
                const profile = bio.closest('.profile');
                const popup = profile.querySelector('.popup--team');
                if (popup) {
                    openPopup(popup);
                    
                    const closeBtn = popup.querySelector('.close__profile');
                    if (closeBtn) {
                        // Remove any existing listeners to prevent duplicates
                        const newCloseBtn = closeBtn.cloneNode(true);
                        closeBtn.parentNode.replaceChild(newCloseBtn, closeBtn);
                        
                        newCloseBtn.addEventListener('click', function() {
                            closePopup(popup);
                        });
                    }
                    
                    // Close on backdrop click
                    popup.addEventListener('click', function(e) {
                        if (e.target === popup) {
                            closePopup(popup);
                        }
                    });
                }
            });
        });
    });
</script>