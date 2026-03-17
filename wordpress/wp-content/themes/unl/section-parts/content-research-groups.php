<?php
$intro_text = get_sub_field('intro_text');
$research_groups = get_sub_field('research_group');
?>

<section class="research-groups container-fluid">
    <div class="container">
        <div class="row">
            <!-- <div class="w-100"> -->
            <!-- <div class="container"> -->
            <div class="col-12">
                <?php if ($intro_text) : ?>
                    <div class="research-groups__intro text-white"><?php echo $intro_text; ?></div>
                <?php endif; ?>

                <?php if ($research_groups) : ?>
                    <!-- Cards Section -->
                    <div class="research-groups__cards justify-content-between mb-5">
                        <?php foreach ($research_groups as $index => $group) : ?>
                            <button class="js-team-card research-groups__card p-3" data-index="<?php echo $index; ?>" style="background-image: url(<?php echo $group["lab_background_image"]["url"]; ?>);">
                                <p class="research-groups__card--title text-uppercase fw-bold fs-5">
                                    <?php echo esc_html($group["lab_title"]); ?>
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
                        <?php endforeach; ?>
                    </div>


                    <!-- Team Pages -->
                    <?php foreach ($research_groups as $index => $group) : ?>
                        <div class="js-team-page team-page" data-index="<?php echo $index; ?>">
                            <div class="team-content w-100">
                                <!-- About Section -->
                                <?php if ($group["lab_title"]) : ?>
                                    <div class="title-wrapper">
                                        <h2 class="research-groups__lab-title fs-3">
                                            <span class="marker">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="23" height="23" viewBox="0 0 27 27" fill="none">
                                                    <circle cx="13.5" cy="13.5" r="13.5" fill="#D48BD4" />
                                                </svg>
                                            </span>
                                            <?php echo esc_html($group["lab_title"]) . " "; ?>
                                            <span class="research-groups__lab-title--complement">about</span>
                                        </h2>
                                    </div>
                                <?php endif; ?>

                                <!-- Lab About Section -->
                                <?php if ($group['lab_about']) : ?>
                                    <div class="about col-12">
                                        <div class="about__profile col-md-3">
                                            <div class="researcher">
                                                <?php if ($group['lab_about']['profile_image']) : ?>
                                                    <div class="js-open-popup" data-popup="bio" tabindex="0" style="cursor: pointer;">
                                                        <img class="researcher__photo" src="<?php echo esc_attr($group['lab_about']['profile_image']["url"]); ?>" alt="<?php echo esc_attr($group['lab_about']['profile_image']["alt"]); ?>">
                                                    </div>
                                                <?php endif; ?>

                                                <?php if ($group['lab_about']['profile_name'] || $group['lab_about']['profile_role']) : ?>
                                                    <div class="researcher__role p-3 js-open-popup" data-popup="bio" tabindex="0" style="cursor: pointer;">
                                                        <?php echo $group['lab_about']["profile_name"] ? '<p class="font-video mb-2 fw-bold" style="color: var(--light-purple);">' . $group['lab_about']["profile_name"] . '</p>' : ''; ?>
                                                        <?php echo $group['lab_about']["profile_role"] ? '<p class="text-uppercase">' . $group['lab_about']["profile_role"] . '</p>' : ''; ?>
                                                        <div class="profile__icon">
                                                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 37 36" fill="none">
                                                                <path d="M1.95605 18.0312L35.7506 17.8846" stroke="currentColor" stroke-width="5" stroke-linecap="round"></path>
                                                                <path d="M18.7783 1.20898L18.9275 35.0009" stroke="currentColor" stroke-width="5" stroke-linecap="round"></path>
                                                            </svg>
                                                        </div>
                                                    </div>
                                                <?php endif; ?>
                                                <?php //if($group['lab_about']["bio_text"]) : 
                                                ?>
                                                <!-- <div class="researcher__role p-3">
                                                                <?php //echo wp_kses($group['lab_about']["bio_text"], array('p' => array(), 'h6' => array(), 'h5' => array(), 'h4' => array(), 'h3' => array(), 'h2' => array(), 'h1' => array(), 'strong' => array(), 'em' => array())); 
                                                                ?>
                                                            </div> -->
                                                <?php //endif; 
                                                ?>
                                            </div>

                                            <?php if ($group['lab_about']['bio_text'] || $group['lab_about']['email'] || $group['lab_about']['research_area_button']) : ?>
                                                <div class="mt-3">

                                                    <?php if ($group['lab_about']['email']) : ?>
                                                        <a class="btn btn__transparent w-100" href="mailto:<?php echo esc_attr($group['lab_about']['email']); ?>" role="link" tabindex="0">
                                                            <?php echo esc_html("Send email", "lpm"); ?>
                                                        </a>
                                                    <?php endif; ?>

                                                    <?php if ($group['lab_about']['research_area_button']) : ?>
                                                        <a class="btn btn__transparent w-100 mt-3" href="<?php echo esc_attr($group['lab_about']['research_area_button']['url']); ?>" role="link" tabindex="0" target="<?php echo esc_attr($group['lab_about']['research_area_button']['target']); ?>">
                                                            <?php echo esc_html($group['lab_about']['research_area_button']['title']); ?>
                                                        </a>
                                                    <?php endif; ?>
                                                </div>
                                            <?php endif; ?>
                                        </div>

                                        <div class="about__description col-md-8">
                                            <?php
                                            if (isset($group['lab_about']["lab_about_text"])) {
                                                echo wp_kses($group['lab_about']["lab_about_text"], array('p' => array(), 'h6' => array(), 'h5' => array(), 'h4' => array(), 'h3' => array(), 'h2' => array(), 'h1' => array(), 'strong' => array(), 'em' => array(), 'ul' => array(), 'ol' => array(), 'li' => array()));
                                            }
                                            ?>
                                            <div class="d-flex flex-wrap justify-content-between mt-auto">


                                                <?php if ($group['lab_about']['publications_popup_text']) : ?>
                                                    <button class="btn btn__purple js-open-popup btn-latest" data-popup="publications" role="button" tabindex="0">
                                                        <?php echo esc_html("Publications", "lpm"); ?>
                                                    </button>
                                                <?php endif; ?>

                                                <?php if ($group['lab_about']['awards_popup_text']) : ?>
                                                    <button class="btn btn__purple js-open-popup btn-latest" data-popup="awards" role="button" tabindex="0">
                                                        <?php echo esc_html("Awards", "lpm"); ?>
                                                    </button>
                                                <?php endif; ?>

                                                <?php if ($group['lab_about']['links_popup_text']) : ?>
                                                    <button class="btn btn__purple js-open-popup btn-latest" data-popup="links" role="button" tabindex="0">
                                                        <?php echo esc_html("Links", "lpm"); ?>
                                                    </button>
                                                <?php endif; ?>
                                            </div>
                                        </div>

                                        <!-- Popups -->
                                        <div class="js-popup bio popup">
                                            <div class="popup__content col-6 p-5">
                                                <span role="button" tabindex="0" class="js-close-popup close__popup ml-auto mb-2">&times;</span>
                                                <div class="popup__text c-white">
                                                    <img class="popup__photo--small" src="<?php echo esc_attr($group['lab_about']['profile_image']["url"]); ?>" alt="<?php echo esc_attr($group['lab_about']['profile_image']["alt"]); ?>">
                                                    <?php echo $group['lab_about']["profile_name"] ? '<p class="font-video mb-2 name" style="color: var(--light-purple);">' . $group['lab_about']["profile_name"] . '</p>' : ''; ?>
                                                    <?php echo $group['lab_about']["profile_role"] ? '<p class="font-video role text-uppercase">' . $group['lab_about']["profile_role"] . '</p>' : ''; ?>
                                                    <?php echo $group['lab_about']['bio_text']; ?>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="js-popup publications popup">
                                            <div class="popup__content col-10 col-md-6 p-5">
                                                <span role="button" tabindex="0" class="js-close-popup close__popup ml-auto mb-2">&times;</span>
                                                <div class="popup__text c-white">
                                                    <h4 class="popup__title"><?php echo esc_html("Publications", "lpm"); ?></h4>
                                                    <?php echo wp_kses(
                                                        $group['lab_about']['publications_popup_text'],
                                                        array(
                                                            'p' => array(),
                                                            'h6' => array(),
                                                            'h5' => array(),
                                                            'h4' => array(),
                                                            'h3' => array(),
                                                            'h2' => array(),
                                                            'h1' => array(),
                                                            'strong' => array(),
                                                            'em' => array(),
                                                            'ul' => array(),
                                                            'ol' => array(),
                                                            'li' => array(),
                                                            'a' => array()
                                                        )
                                                    ); ?>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="js-popup awards popup">
                                            <div class="popup__content col-6 p-5">
                                                <span role="button" tabindex="0" class="js-close-popup close__popup ml-auto mb-2">&times;</span>
                                                <div class="popup__text c-white">
                                                    <h4 class="popup__title"><?php echo esc_html("Awards", "lpm") ?></h4>
                                                    <?php echo $group['lab_about']['awards_popup_text']; ?>
                                                    <?php //echo wp_kses($group['lab_about']['awards_popup_text'], array('p' => array(), 'h6' => array(), 'h5' => array(), 'h4' => array(), 'h3' => array(), 'h2' => array(), 'h1' => array(), 'strong' => array(), 'em' => array(), 'ul' => array(), 'ol' => array(), 'li' => array(), 'a' => array())); ?>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="js-popup links popup">
                                            <div class="popup__content col-6 p-5">
                                                <span role="button" tabindex="0" class="js-close-popup close__popup ml-auto mb-2">&times;</span>
                                                <div class="popup__text c-white">
                                                    <h4 class="popup__title"><?php echo esc_html("Links", "lpm") ?></h4>
                                                    <?php echo $group['lab_about']['links_popup_text']; ?>
                                                    <?php //echo wp_kses($group['lab_about']['links_popup_text'], array('p' => array(), 'h6' => array(), 'h5' => array(), 'h4' => array(), 'h3' => array(), 'h2' => array(), 'h1' => array(), 'strong' => array(), 'em' => array(), 'ul' => array(), 'ol' => array(), 'li' => array(), 'a' => array())); ?>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                <?php endif; ?>
                                <!-- End Lab About Section -->

                                <!-- Lab Projects Section -->
                                <?php if ($group['lab_projects']) : ?>
                                    <div class="w-100">
                                        <?php if ($group["lab_title"]) : ?>
                                            <div class="title-wrapper">
                                                <h2 class="research-groups__lab-title fs-3">
                                                    <span class="marker">
                                                        <svg xmlns="http://www.w3.org/2000/svg" width="23" height="23" viewBox="0 0 27 27" fill="none">
                                                            <circle cx="13.5" cy="13.5" r="13.5" fill="#D48BD4" />
                                                        </svg>
                                                    </span>
                                                    <?php echo esc_html($group["lab_title"]) . " "; ?>
                                                    <span class="research-groups__lab-title--complement">Projects</span>
                                                </h2>
                                            </div>
                                        <?php endif; ?>

                                        <div class="projects col-12 bg-malha-white">
                                            <h4 class="projects__subtitle fs-3"><?php echo esc_html($group['lab_projects']['lab_projects_subtitle']); ?></h4>
                                            <div class="projects__cards--container">
                                                <?php
                                                $projects = $group['lab_projects']['project'];
                                                $index = 0;
                                                foreach ($projects as $project) : ?>
                                                    <a class="project__link fs-3 js-open-popup" style="font-weight: 100;" role="button" data-popup="project<?php echo $index; ?>" tabindex="<?php echo $index; ?>" href="<?php echo esc_attr($project['project_link']['url']); ?>" target="<?php echo esc_attr($project['project_link']['target']); ?>">
                                                        <p class="mb-2"><?php echo esc_html($project['project_title']); ?></p>
                                                        <?php
                                                        $description = $project['project_description'];
                                                        $parts = explode('<!--more-->', $description);
                                                        $before_more = isset($parts[0]) ? $parts[0] : '';
                                                        $after_more = isset($parts[1]) ? $parts[1] : '';
                                                        ?>
                                                        <?php echo '<div class="mb-0" style="font-size: .8rem;">' . apply_filters('the_content', $before_more) . '</div>'; ?>
                                                        <div class="text-end mt-auto">
                                                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 37 36" fill="none">
                                                                <path d="M1.95605 18.0312L35.7506 17.8846" stroke="currentColor" stroke-width="5" stroke-linecap="round" />
                                                                <path d="M18.7783 1.20898L18.9275 35.0009" stroke="currentColor" stroke-width="5" stroke-linecap="round" />
                                                            </svg>
                                                        </div>
                                                    </a>

                                                    <div class="js-popup project<?php echo $index; ?> popup" data-index="<?php echo $index; ?>">
                                                        <div class="popup__content col-6 p-5">
                                                            <span role="button" tabindex="0" class="js-close-popup close__popup ml-auto mb-2">&times;</span>
                                                            <div class="popup__text c-white">
                                                                <?php echo $project['project_title'] ? '<p class="font-video mb-2" style="color: var(--light-purple);">' . $project['project_title'] . '</p>' : ''; ?>
                                                                <?php echo apply_filters('the_content', $before_more); ?>
                                                                <?php echo apply_filters('the_content', $after_more); ?>
                                                            </div>
                                                        </div>
                                                    </div>
                                                <?php $index++;
                                                endforeach; ?>
                                            </div>
                                        </div>







                                    </div>
                                <?php endif; ?>

                                <!-- Lab Team Section -->
                                <?php if ($group['lab_team']) : ?>
                                    <div class="w-100">
                                        <?php if ($group["lab_title"]) : ?>
                                            <div class="title-wrapper">
                                                <h2 class="research-groups__lab-title fs-3">
                                                    <span class="marker">
                                                        <svg xmlns="http://www.w3.org/2000/svg" width="23" height="23" viewBox="0 0 27 27" fill="none">
                                                            <circle cx="13.5" cy="13.5" r="13.5" fill="#D48BD4" />
                                                        </svg>
                                                    </span>
                                                    <?php echo esc_html($group["lab_title"]) . " "; ?>
                                                    <span class="research-groups__lab-title--complement">Team</span>
                                                </h2>
                                            </div>
                                        <?php endif; ?>

                                        <div class="profiles team__profiles justify-content-center">
                                            <div class="team__subtitle--wrapper col-12">
                                                <h4 class="team__subtitle fs-3 mx-auto w-100">
                                                    <?php echo esc_html($group['lab_team']['lab_team_subtitle']); ?>
                                                </h4>
                                            </div>

                                            <?php foreach ($group["lab_team"]['lab_team_member'] as $key => $person) : ?>
                                                <div class="js-open-popup js-profile team-profile__wrapper justify-content-center col-12 col-md-2 d-flex" data-popup="profile-<?php echo $key; ?>" tabindex="0">
                                                    <div class="profile__team-member mb-3">
                                                        <?php if ($person["photo"]) : ?>
                                                            <img class="profile__photo" src="<?php echo esc_attr($person["photo"]["url"]); ?>" alt="<?php echo esc_attr($person["photo"]["alt"]); ?>">
                                                        <?php endif; ?>

                                                        <?php if ($person["bio"]) : ?>
                                                            <div class="profile__team-member--bio p-3 d-flex justify-content-between">
                                                                <div class="bio__text">
                                                                    <?php echo wp_kses($person["bio"], array('p' => array(), 'h6' => array(), 'h5' => array(), 'h4' => array(), 'h3' => array(), 'h2' => array(), 'h1' => array(), 'strong' => array(), 'em' => array())); ?>
                                                                </div>
                                                                <div class="profile__icon">
                                                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 37 36" fill="none">
                                                                        <path d="M1.95605 18.0312L35.7506 17.8846" stroke="currentColor" stroke-width="5" stroke-linecap="round" />
                                                                        <path d="M18.7783 1.20898L18.9275 35.0009" stroke="currentColor" stroke-width="5" stroke-linecap="round" />
                                                                    </svg>
                                                                </div>
                                                            </div>
                                                        <?php endif; ?>
                                                    </div>
                                                </div>

                                                <!-- Profile Popup -->
                                                <div class="js-popup popup popup--profile profile-<?php echo $key; ?>">
                                                    <div class="popup__content col-10 col-md-6 p-5">
                                                        <span role="button" class="js-close-popup close__popup ml-auto mb-2">&times;</span>
                                                        <div class="popup__text c-white">
                                                            <img class="popup__photo--small" src="<?php echo esc_attr($person["photo"]["url"]); ?>" alt="<?php echo esc_attr($person["photo"]["alt"]); ?>">
                                                            <div class="bio__text bio__text--popup">
                                                                <?php echo wp_kses($person["bio"], array('p' => array(), 'h6' => array(), 'h5' => array(), 'h4' => array(), 'h3' => array(), 'h2' => array(), 'h1' => array(), 'strong' => array(), 'em' => array())); ?>
                                                            </div>
                                                            <?php echo wp_kses($person['bio_popup_text'], array('p' => array(), 'h6' => array(), 'h5' => array(), 'h4' => array(), 'h3' => array(), 'h2' => array(), 'h1' => array(), 'strong' => array(), 'em' => array(), 'ul' => array(), 'ol' => array(), 'li' => array(), 'a' => array())); ?>
                                                        </div>
                                                    </div>
                                                </div>
                                            <?php endforeach; ?>
                                        </div>
                                    </div>
                                <?php endif; ?>

                                <!-- Publications Section -->
                                <?php if ($group['publication']) : ?>
                                    <div class="w-100">
                                        <?php if ($group["lab_title"]) : ?>
                                            <div class="title-wrapper">
                                                <h3 class="publications__title fs-5">
                                                    <span class="marker">
                                                        <svg xmlns="http://www.w3.org/2000/svg" width="23" height="23" viewBox="0 0 27 27" fill="none">
                                                            <circle cx="13.5" cy="13.5" r="13.5" fill="#D48BD4" />
                                                        </svg>
                                                    </span>
                                                    <?php echo esc_html($group["lab_title"]) . " "; ?>
                                                    <span class="publications__title--complement">Publications</span>
                                                </h3>
                                            </div>
                                        <?php endif; ?>

                                        <div class="publications__content">
                                            <ul class="publication__list">
                                                <?php foreach ($group["publication"] as $book) : ?>
                                                    <li class="publication__item">
                                                        <?php echo $book['publication_title']; ?>
                                                    </li>
                                                <?php endforeach; ?>
                                            </ul>
                                        </div>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
            <!-- </div> -->
            <!-- </div> -->
        </div>
    </div>
</section>

<script defer>
    document.addEventListener('DOMContentLoaded', function() {
        // Cards functionality
        const teamCards = document.querySelectorAll('.js-team-card');
        const teamPages = document.querySelectorAll('.js-team-page');

        function showPage(index) {
            // Remove active classes from all elements
            teamPages.forEach(page => page.classList.remove('page-active'));
            teamCards.forEach(card => card.classList.remove('card-active'));

            // Find and activate matching elements
            const pageToShow = document.querySelector(`.js-team-page[data-index="${index}"]`);
            const cardToActivate = document.querySelector(`.js-team-card[data-index="${index}"]`);

            if (pageToShow && cardToActivate) {
                pageToShow.classList.add('page-active');
                cardToActivate.classList.add('card-active');
            }
        }

        // Show first card's page by default
        // if (teamCards.length > 0) {
        //     const firstCardIndex = teamCards[0].getAttribute('data-index');
        //     showPage(firstCardIndex);
        // }

        // Add click handlers to cards
        teamCards.forEach(card => {
            card.addEventListener('click', () => {
                const index = card.getAttribute('data-index');
                showPage(index);
            });
        });

        // Popup functionality
        const btns = document.querySelectorAll('.js-open-popup');
        const closeBtns = document.querySelectorAll('.js-close-popup');

        btns.forEach(btn => {
            btn.addEventListener('click', () => {
                const popupType = btn.getAttribute('data-popup');
                const popup = btn.closest('.js-team-page').querySelector(`.js-popup.${popupType}`);
                popup.classList.add('show-popup');
            });
        });

        closeBtns.forEach(closeBtn => {
            closeBtn.addEventListener('click', () => {
                const popup = closeBtn.closest('.js-popup');
                popup.classList.remove('show-popup');
            });
        });

        // Random background patterns for cards
        const popups = document.querySelectorAll('.popup__content');
        const patterns = ['pattern-1', 'pattern-2', 'pattern-3', 'pattern-4', 'pattern-5', 'pattern-6', 'pattern-7', 'pattern-8'];

        popups.forEach(popup => {
            const randomPattern = patterns[Math.floor(Math.random() * patterns.length)];
            popup.classList.add(randomPattern);
        });
    });
</script>