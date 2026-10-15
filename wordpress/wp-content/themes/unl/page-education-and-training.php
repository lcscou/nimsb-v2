<?php get_header();
$use_new_banner_layout = get_field('use_new_banner_layout');
$n_banner_page_title = get_field('n_banner_page_title');
$n_banner_background_image = get_field('n_banner_background_image');
$n_banner_background_color = get_field('n_banner_background_color');
$n_banner_banner_height = get_field('n_banner_banner_height');
?>
<div class="main">
    <?php if ($use_new_banner_layout):; ?>
        <div style="height: <?php echo $n_banner_banner_height; ?>; background-color: <?php echo $n_banner_background_color; ?>; background-image: url('<?php echo $n_banner_background_image['url']; ?>'); background-position: center;" class="n__page-title-banner">
            <div class="container text-white">
                <?php if ($n_banner_page_title) : ?>
                    <?php echo wp_kses_post($n_banner_page_title); ?>
                <?php else: ?>
                    <h1><?php the_title(); ?></h1>
                <?php endif; ?>
            </div>
        </div>
    <?php endif; ?>
</div>
<div class="site-main py-5">
    <div class="container text-blue">
        <div class="pb-5">
            <h2 class="title title-g  my-3 unl-heading">EDUCATION AND TRAINING</h2>
            <p>NIMSB is building a dynamic education and training environment to support its mission of advancing precision medicine through systems biology. Training activities are closely aligned with the institute’s strategic areas:</p>
            <ul>
                <li><b>Early disease detection</b> – exploring the cellular and molecular mechanisms underlying disease processes.</li>
                <li><b>Novel disease models</b> – integrating computational, quantitative, and data-driven approaches to understand biological complexity.</li>
                <li><b>Innovative therapeutic strategies</b> – developing translational innovative strategies to improve diagnostics, therapeutics, and personalized medicine.</li>
                <li><b>Our programs</b> aim to equip researchers, clinicians, and technical professionals with the skills needed to drive future biomedical innovation.</li>
            </ul>
            <p>Our programs aim to equip researchers, clinicians, and technical professionals with the skills needed to drive future biomedical innovation.</p>
        </div>
        <div class="pb-5">
            <h3 class="pb-2">PhD programme</h3>
            <p>NIMSB brings together researchers from diverse scientific backgrounds to address fundamental and translational challenges in human health and disease, providing a vibrant environment for advanced doctoral training.</p>
            <p>PhD students are enrolled in NOVA University doctoral programs, with their research activities primarily carried out at NIMSB as the host institution, while degrees are awarded by NOVA. Through NIMSB’s strategic partnerships, such as with theMax Delbrück Center for Molecular Medicine (MDC), PhD students may have the opportunity to engage with international research environments and develop part of their work within MDC laboratories.</p>
            <p>Such activities should be included in NIMSB’s plan of activities and strategy and be developed under a doctoral program available from NOVA, namely:</p>
            <ul class="text-pink fw-bold">
                <li><a target="_blank" href="https://www.nms.unl.pt/en-us/education/programs/doctoral-degrees/health-sciences">Doctoral Programme in Health Sciences, NOVA Medical School (NMS)</a></li>
                <li><a target="_blank" href="https://www.itqb.unl.pt/education/phd-molecular-bioscience">PhD in Molecular Biosciences, ITQB NOVA</a></li>
                <li><a target="_blank" href="https://novaims.unl.pt/en/education/programs/doctoral-program-in-information-management/doctoral-program-in-information-management/">PhD in Information Management, NOVA IMS</a></li>
                <li><a target="_blank" href="https://www.fct.unl.pt/en/education/course/phd-biology">PhD in Biology, NOVA-FCT</a></li>
                <li><a target="_blank" href="https://www.fct.unl.pt/en/education/course/phd-biotechnology">PhD in Biotechnology, NOVA-FCT</a></li>
            </ul>
        </div>
        <div class="pb-5">
            <h3 class="pb-2">PhD candidates at NIMSB</h3>
            <ul>
                <li><b>Are integrated into internationally competitive research groups.</b></li>
                <li>Benefit from interdisciplinary supervision and close mentorship.</li>
                <li>Have <b>access to state-of-the-art research facilities.</b></li>
                <li>Receive a <b>competitive four-year-funded fellowship</b> (renewable annually) complemented by additional financial support provided by NIMSB (€1,359.64 Standard FCT/NIMSB stipend + NIMSB monthly top-up €200 = 1,559.64).</li>
                <li><b>Receive structured support</b> to develop both scientific and transferable skills.</li>
            </ul>
        </div>
        <div style="border-radius: 30px;" class="border border-primary p-5 bg-mesh-blue ">
            <h3 class="pb-2">Join NIMSB</h3>
            <p>Prospective students should apply through NIMSB fellowship calls and NOVA doctoral programs.</p>
            <p><b>NIMSB is now offering exciting opportunities for students to join them for a PhD!</b></p>
            <p><b>Applications are now open for 9 PhD fellowships.</b> until October 16th, 2026,for outstanding candidates interested in systems biology and precision medicine.</p>
            <p>This is your opportunity to be part of cutting-edge science and help shape the future of precision medicine!</p>
            <a class="btn n_btn-pink" href="https://mediumorchid-capybara-348184.hostingersite.com/about-us/mission-and-values/" target="_blank">
                <span class="me-3"><strong>APPLY HERE</strong></span>
                <svg style="fill: currentColor;" class="unl-icon-chevron-right" width="26" height="26" aria-hidden="true" focusable="false" viewBox="0 0 294 485" xmlns="http://www.w3.org/2000/svg">
                    <path d="M52.8316 484.673C40.1316 484.673 27.4399 479.873 17.6899 470.24C-1.95173 450.832 -2.1434 419.173 17.2649 399.532L172.682 242.223L14.7733 85.4816C-4.8184 66.0316 -4.9434 34.3732 14.5149 14.7732C33.9733 -4.82676 65.6316 -4.93509 85.2233 14.5149L278.532 206.398C298.098 225.823 298.257 257.415 278.873 277.023L88.3983 469.815C78.6233 479.715 65.7233 484.673 52.8316 484.673Z"></path>
                </svg>
            </a>
        </div>
    </div>
    <div class="pt-5">

        <?php
        if (have_rows('sections')):
            // Loop through rows.
            while (have_rows('sections')):
                the_row();
                if (get_row_layout() == 'slider'):

                    get_template_part('section-parts/content', 'slider');
                elseif (get_row_layout() == 'artigos'):
                    get_template_part('section-parts/content', 'artigos');
                elseif (get_row_layout() == 'call_to_actions'):
                    get_template_part('section-parts/content', 'call-to-actions');
                elseif (get_row_layout() == 'colunas'):
                    get_template_part('section-parts/content', 'colunas');
                elseif (get_row_layout() == 'accordion'):
                    get_template_part('section-parts/content', 'accordion');
                elseif (get_row_layout() == 'what_we_do'):
                    get_template_part('section-parts/content', 'what-we-do');
                elseif (get_row_layout() == 'calls'):
                    get_template_part('section-parts/content', 'calls');
                elseif (get_row_layout() == 'research'):
                    get_template_part('section-parts/content', 'research');
                elseif (get_row_layout() == 'careers'):
                    get_template_part('section-parts/content', 'careers');
                elseif (get_row_layout() == 'team'):
                    get_template_part('section-parts/content', 'team');
                elseif (get_row_layout() == 'teams_new_version'):
                    get_template_part('section-parts/content', 'teams-new_version');
                elseif (get_row_layout() == 'research_groups'):
                    get_template_part('section-parts/content', 'research-groups');
                elseif (get_row_layout() == 'innovation'):
                    get_template_part('section-parts/content', 'innovation');
                elseif (get_row_layout() == 'header'):
                    get_template_part('section-parts/content', 'header');
                elseif (get_row_layout() == 'text_plus_btns'):
                    get_template_part('section-parts/content', 'text-plus-ctas');
                elseif (get_row_layout() == 'implementation_plans'):
                    get_template_part('section-parts/content', 'implementation-plans');
                endif;
                wp_reset_postdata();
            endwhile;
        endif;
        ?>
    </div>
    <div class="container">
        <div class="bg-mesh-blue border border-blue radius-30 p-5 d-flex flex-column justify-content-center align-items-center text-blue">
            <h3 class="fw-bold mb-5">A new call is OPEN NOW.</h3>
            <a class="btn " href="mailto:nimsb.educational@unl.pt" target="_blank">
                <span class=""><strong>Let’s talk </strong></span>
                <svg style="fill: currentColor;" class="unl-icon-chevron-right mx-2" width="26" height="26" aria-hidden="true" focusable="false" viewBox="0 0 294 485" xmlns="http://www.w3.org/2000/svg">
                    <path d="M52.8316 484.673C40.1316 484.673 27.4399 479.873 17.6899 470.24C-1.95173 450.832 -2.1434 419.173 17.2649 399.532L172.682 242.223L14.7733 85.4816C-4.8184 66.0316 -4.9434 34.3732 14.5149 14.7732C33.9733 -4.82676 65.6316 -4.93509 85.2233 14.5149L278.532 206.398C298.098 225.823 298.257 257.415 278.873 277.023L88.3983 469.815C78.6233 479.715 65.7233 484.673 52.8316 484.673Z"></path>
                </svg>
                <span style="text-transform: none;" class=""><strong>Reach out to us at <span class="text-highlight-darker">nimsb.educational@unl.pt</span> </strong></span>
            </a>
        </div>

        <div class="py-5 text-blue">
            <h3 class="pb-2">Courses & Training Opportunities</h3>
            <p>NIMSB is developing a portfolio of training activities, including:</p>
            <ul>
                <li>Doctoral and Master’s level courses</li>
                <li>Summer schools and specialized workshops</li>
                <li>Advanced training for clinicians, researchers, and technical staff</li>
            </ul>
            <p>These initiatives aim to strengthen the link between research and clinical practice while addressing emerging skill needs.</p>
        </div>
        <div class="pb-5 text-blue">
            <h3 class="pb-2">Training Approach</h3>
            <p>Education and training at NIMSB are:</p>
            <ul>
                <li>Developed with research groups, platforms, and partners</li>
                <li>Aligned with evolving scientific and technological priorities</li>
                <li>Focused on interdisciplinarity and career development</li>
            </ul>
        </div>
    </div>

</div>
<?php get_footer(); ?>