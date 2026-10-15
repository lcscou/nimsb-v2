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
            <h2 class="title title-g  my-3 unl-heading">Open Science & Research Data Management</h2>
            <p>NIMSB is committed to making research more transparent, accessible, reproducible and reusable. We integrate Open Science and responsible Research Data Management throughout the research lifecycle, while protecting personal data, confidential information, intellectual property and other legitimate restrictions.</p>
            <div class="display-flex mb-3">
                <a class="btn " href="<?php echo get_asset("nimsb_DMP_v1.pdf") ;?>" target="_blank">
                    <span class="me-3"><strong>view data management plan</strong></span>
                    <svg style="fill: currentColor;" class="unl-icon-chevron-right" width="26" height="26" aria-hidden="true" focusable="false" viewBox="0 0 294 485" xmlns="http://www.w3.org/2000/svg">
                        <path d="M52.8316 484.673C40.1316 484.673 27.4399 479.873 17.6899 470.24C-1.95173 450.832 -2.1434 419.173 17.2649 399.532L172.682 242.223L14.7733 85.4816C-4.8184 66.0316 -4.9434 34.3732 14.5149 14.7732C33.9733 -4.82676 65.6316 -4.93509 85.2233 14.5149L278.532 206.398C298.098 225.823 298.257 257.415 278.873 277.023L88.3983 469.815C78.6233 479.715 65.7233 484.673 52.8316 484.673Z"></path>
                    </svg>
                </a>
                <a class="btn " href="<?php echo get_asset("nimsb_OSPG_v1.pdf") ;?>" target="_blank">
                    <span class="me-3"><strong>view open science policy</strong></span>
                    <svg style="fill: currentColor;" class="unl-icon-chevron-right" width="26" height="26" aria-hidden="true" focusable="false" viewBox="0 0 294 485" xmlns="http://www.w3.org/2000/svg">
                        <path d="M52.8316 484.673C40.1316 484.673 27.4399 479.873 17.6899 470.24C-1.95173 450.832 -2.1434 419.173 17.2649 399.532L172.682 242.223L14.7733 85.4816C-4.8184 66.0316 -4.9434 34.3732 14.5149 14.7732C33.9733 -4.82676 65.6316 -4.93509 85.2233 14.5149L278.532 206.398C298.098 225.823 298.257 257.415 278.873 277.023L88.3983 469.815C78.6233 479.715 65.7233 484.673 52.8316 484.673Z"></path>
                    </svg>
                </a>
            </div>  
        </div>
        <div class="pb-5">
            <div style="border-radius: 30px;" class="border border-primary p-5 bg-mesh-blue ">
                <h4 class="pb-2">Open and responsible research at NIMSB</h4>
                <p>Open Science strengthens research quality, collaboration and societal impact by making knowledge and research outputs accessible and reusable whenever appropriate. At NIMSB, Open Science is supported by responsible data management, research integrity, Open Access, FAIR principles and the long-term preservation of research outputs.</p>
                <p>Our approach is aligned with European and national Open Science expectations and with initiatives including Horizon Europe, the European Open Science Cloud, OpenAIRE, FCT and national research infrastructures. Openness is implemented responsibly, taking account of ethical, legal, contractual, security and intellectual property requirements.</p>
            </div>
        </div>
        <div class="pb-5">
            <h4 class="pb-3">Areas of action</h4>
            <p>Open Science strengthens research quality, collaboration and societal impact by making knowledge and research outputs accessible and reusable whenever appropriate. At NIMSB, Open Science is supported by responsible data management, research integrity, Open Access, FAIR principles and the long-term preservation of research outputs.</p>
            <p>Our approach is aligned with European and national Open Science expectations and with initiatives including Horizon Europe, the European Open Science Cloud, OpenAIRE, FCT and national research infrastructures. Openness is implemented responsibly, taking account of ethical, legal, contractual, security and intellectual property requirements.</p>
            <div class="row g-4 row-cols-1 row-cols-md-4 row-cols-lg-4 row-cols-xl-5">
                <div class="col">
                    <div style="border-radius: 30px;" class="p-4 text-white bg-blue h-100 ">
                        <img width="35" src="<?php echo get_asset("open-access.svg"); ?>" />
                        <h5 class="my-3 text-highlight">Open<br /> Access</h5>
                        <p style="font-size: .8em;">Supporting open access to scientific publications and the responsible dissemination of research results.</p>
                    </div>
                </div>
                <div class="col">
                    <div style="border-radius: 30px;" class="p-4 text-white bg-blue h-100 ">
                        <img width="25" src="<?php echo get_asset("fair-research-data.svg"); ?>" />
                        <h5 class="my-3 text-highlight">FAIR Research Data</h5>
                        <p style="font-size: .8em;">Promoting data that are Findable, Accessible, Interoperable and Reusable throughout the research lifecycle.</p>
                    </div>
                </div>
                <div class="col">
                    <div style="border-radius: 30px;" class="p-4 text-white bg-blue h-100 ">
                        <img width="35" src="<?php echo get_asset("responsible-sharing.svg"); ?>" />
                        <h5 class="my-3 text-highlight">Responsible Sharing</h5>
                        <p style="font-size: .8em;">Enabling research outputs to be shared and reused while respecting ethical, legal and legitimate access restrictions.</p>
                    </div>
                </div>
                <div class="col">
                    <div style="border-radius: 30px;" class="p-4 text-white bg-blue h-100 ">
                        <img width="35" src="<?php echo get_asset("reproducible-research.svg"); ?>" />
                        <h5 class="my-3 text-highlight">Reproducible Research</h5>
                        <p style="font-size: .8em;">Encouraging clear documentation, metadata, protocols, software and workflows that support transparency.</p>
                    </div>
                </div>
                <div class="col">
                    <div style="border-radius: 30px;" class="p-4 text-white bg-blue h-100 ">
                        <img width="35" src="<?php echo get_asset("skills-engagement.svg"); ?>" />
                        <h5 class="my-3 text-highlight">Skills & Engagement</h5>
                        <p style="font-size: .8em;">Building Open Science and data management awareness through guidance, training, collaboration and public engagement.</p>
                    </div>
                </div>
            </div>
        </div>
        <div class="pb-5">
            <h4 class="pb-3">Supporting the research data lifecycle</h4>
            <p>Responsible data management begins when research is planned and continues through data collection, documentation, storage, analysis, sharing, preservation and reuse. NIMSB is developing a coordinated framework to support researchers across these stages.</p>
            <div class="row g-4 row-cols-sm-1 row-cols-md-2 row-cols-lg-2 row-cols-xl-3 ">
                <div class="col">
                    <div class=" bg-blue text-white radius-30 p-4 h-100">
                        <h6 class="text-highlight">01. PLAN</h6>
                        <p>Define responsibilities and data needs.</p>
                    </div>
                </div>
                <div class="col">
                    <div class=" bg-blue text-white radius-30 p-4 h-100">
                        <h6 class="text-highlight">02. COLLECT</h6>
                        <p>Record methods and provenance</p>
                    </div>
                </div>
                <div class="col">
                    <div class=" bg-blue text-white radius-30 p-4 h-100">
                        <h6 class="text-highlight">03. ORGANISE</h6>
                        <p style="font-size: .8em">Apply structured naming & documentation.</p>
                    </div>
                </div>
                <div class="col">
                    <div class=" bg-blue text-white radius-30 p-4 h-100">
                        <h6 class="text-highlight">04. STORE & PROTECT</h6>
                        <p style="font-size: .8em">Use appropriate storage & access controls.</p>
                    </div>
                </div>
                <div class="col">
                    <div class=" bg-blue text-white radius-30 p-4 h-100">
                        <h6 class="text-highlight">05. SHARE & PRESERVE</h6>
                        <p style="font-size: .8em">Select suitable repositories & licences.</p>
                    </div>
                </div>
                <div class="col">
                    <div class=" bg-blue text-white radius-30 p-4 h-100">
                        <h6 class="text-highlight">06. REUSE</h6>
                        <p style="font-size: .8em">Support discovery & new research.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="bg-blue py-5">
        <div class="container">
            <div class="pb-5">
                <h4 class="text-highlight">Building the foundations for better research data</h4>
                <div class="row mt-5 mb-4 text-blue">
                    <div class="col">
                        <div style="padding: 2.3rem;" class="bg-white d-flex flex-column radius-30 h-100">
                            <div class="flex-grow-1">
                                <h6 style="font-size: .8rem;" class="text-uppercase text-highlight-darker fw-bold">Implementation Active</h6>
                                <h4>Electronic Laboratory Notebooks</h4>
                                <p>NIMSB is implementing eLabFTW as its institutional Electronic Laboratory Notebook solution. Electronic laboratory notebooks can strengthen experimental documentation, traceability, collaboration and reproducibility by connecting protocols, samples, observations and related research outputs.</p>
                            </div>
                            <div class="d-flex align-items-center  gap-3 ">
                                <img width="30" src="<?php echo get_asset("icon-check-circle.svg"); ?>" alt="">
                                <p class="m-0">Structured documentation
                                    & sample traceability</p>
                            </div>
                        </div>
                    </div>
                    <div class="col">
                        <div style="padding: 2.3rem;" class="bg-white d-flex flex-column  radius-30 h-100">
                            <div class="flex-grow-1">
                                <h6 style="font-size: .8rem;" class="text-uppercase text-highlight-darker fw-bold">Implementation Active</h6>
                                <h4>FAIR Data and Metadata</h4>
                                <p>NIMSB promotes high-quality metadata, persistent identifiers (PIDs) and appropriate domain standards to improve the discovery, interpretation, citation and reuse of research outputs across global biomedical networks.</p>
                            </div>
                            <div class="d-flex align-items-center gap-3 ">
                                <img width="30" src="<?php echo get_asset("icon-check-circle.svg"); ?>" alt="">
                                <p class="m-0">Standardized schema & persistent identifiers</p>
                            </div>
                        </div>
                    </div>
                    <div class="col">
                        <div style="padding: 2.3rem;" class="bg-white d-flex flex-column  radius-30 h-100">
                            <div class="flex-grow-1">
                                <h6 style="font-size: .8rem;" class="text-uppercase text-highlight-darker fw-bold">Implementation Active</h6>
                                <h4>Trusted Repositories & Preservation</h4>
                                <p>Research outputs should be deposited in appropriate trusted repositories whenever possible. Priority is given to discipline-specific repositories (bioimaging, genomics, proteomics), followed by national, institutional and trusted multidisciplinary platforms.</p>
                            </div>
                            <div class="d-flex align-items-center gap-3 ">
                                <img width="30" src="<?php echo get_asset("icon-check-circle.svg"); ?>" alt="">
                                <p class="m-0">Domain-specific & national repository alignment</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="bg-white p-5 radius-30 text-blue">
                    <h4 class="">FAIR Principles at a Glance</h4>
                    <p>Operationalizing data stewardship across four core dimensions.</p>
                    <div class="row row-cols-1 row-cols-md-2 row-cols-lg-4 g-4">
                        <div class="col">
                            <div class="bg-blue text-white p-4 radius-30 h-100">
                                <h6 class="text-highlight-darker fw-bold fs-2">F</h6>
                                <h6 class="text-white fw-bold  text-uppercase">Findable</h6>
                                <p style="font-size: .8rem;" class="m-0">Described with rich metadata and persistent identifiers (DOIs, ORCIDs).</p>
                            </div>
                        </div>
                        <div class="col">
                            <div class="bg-blue text-white p-4 radius-30 h-100">
                                <h6 class="text-highlight-darker fw-bold fs-2">A</h6>
                                <h6 class="text-white fw-bold  text-uppercase">Accessible</h6>
                                <p style="font-size: .8rem;" class="m-0">Retrievable by standard protocols under clear authorization conditions.</p>
                            </div>
                        </div>
                        <div class="col">
                            <div class="bg-blue text-white p-4 radius-30 h-100">
                                <h6 class="text-highlight-darker fw-bold fs-2">I</h6>
                                <h6 class="text-white fw-bold  text-uppercase">Interoperable</h6>
                                <p style="font-size: .8rem;" class="m-0">Structured using controlled vocabularies and open formats.</p>
                            </div>
                        </div>
                        <div class="col">
                            <div class="bg-blue text-white p-4 radius-30 h-100">
                                <h6 class="text-highlight-darker fw-bold fs-2">R</h6>
                                <h6 class="text-white fw-bold  text-uppercase">Reusable</h6>
                                <p style="font-size: .8rem;" class="m-0">Documented with precise provenance and clear usage licences.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="py-5">
        <div class="container text-blue">
            <h4>Our policies and commitments</h4>
            <p>NIMSB’s public deliverables describe the institutional framework for Open Science and Research Data Management. Together, they set out our principles, responsibilities, implementation direction and commitment to responsible, FAIR and reusable research.</p>
            <div class="p-4 border border-blue radius-30">
                <h5>Public Deliverables Status Note</h5>
                <p>These public deliverables reflect NIMSB’s current implementation framework (2024–2029) and will be updated as institutional services, technical platforms, and policy guidelines develop.</p>
            </div>
            <div class="row py-4">
                <div class="col">
                    <div class="d-flex flex-column p-4 border h-100 border-blue radius-30">
                        <div class="flex-grow-1">
                            <p class="text-highlight-darker m-0 fw-bold mb-2 ">Public Deliverable 2024–2029</p>
                            <h5>Data Management Plan</h5>
                            <p>The institutional framework for planning, organising, documenting, storing, protecting, sharing and preserving research data at NIMSB.</p>
                        </div>
                        <div>
                            <a class="btn " href="<?php echo get_asset("nimsb_DMP_v1.pdf") ;?>">
                                <span class="me-3"><strong>Read Document</strong></span>
                                <svg style="fill: currentColor;" class="unl-icon-chevron-right" width="26" height="26" aria-hidden="true" focusable="false" viewBox="0 0 294 485" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M52.8316 484.673C40.1316 484.673 27.4399 479.873 17.6899 470.24C-1.95173 450.832 -2.1434 419.173 17.2649 399.532L172.682 242.223L14.7733 85.4816C-4.8184 66.0316 -4.9434 34.3732 14.5149 14.7732C33.9733 -4.82676 65.6316 -4.93509 85.2233 14.5149L278.532 206.398C298.098 225.823 298.257 257.415 278.873 277.023L88.3983 469.815C78.6233 479.715 65.7233 484.673 52.8316 484.673Z"></path>
                                </svg>
                            </a>
                        </div>
                    </div>
                </div>
                <div class="col">
                    <div class="d-flex flex-column p-4 border h-100 border-blue radius-30">
                        <div class="flex-grow-1">
                            <p class="text-highlight-darker m-0 fw-bold mb-2 ">Public Deliverable 2024–2029</p>
                            <h5>Open Science Policy and Guidelines</h5>
                            <p>NIMSB’s principles and commitments concerning open research practices, Open Access, research integrity, training, public engagement and research assessment.</p>
                        </div>
                        <div>
                            <a class="btn " href="<?php echo get_asset("nimsb_OSPG_v1.pdf") ;?>">
                                <span class="me-3"><strong>Read Document</strong></span>
                                <svg style="fill: currentColor;" class="unl-icon-chevron-right" width="26" height="26" aria-hidden="true" focusable="false" viewBox="0 0 294 485" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M52.8316 484.673C40.1316 484.673 27.4399 479.873 17.6899 470.24C-1.95173 450.832 -2.1434 419.173 17.2649 399.532L172.682 242.223L14.7733 85.4816C-4.8184 66.0316 -4.9434 34.3732 14.5149 14.7732C33.9733 -4.82676 65.6316 -4.93509 85.2233 14.5149L278.532 206.398C298.098 225.823 298.257 257.415 278.873 277.023L88.3983 469.815C78.6233 479.715 65.7233 484.673 52.8316 484.673Z"></path>
                                </svg>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            <div class="pb-5">
                <div style="border-radius: 30px;" class="border border-primary p-5 bg-blue text-white bg-mesh-white ">
                    <h4 class="pb-2 text-highlight-darker">Open Science and Data Management at NIMSB</h4>
                    <p>Open Science and Research Data Management activities are coordinated through NIMSB’s Data Management and Research Computing support function. For institutional information, collaboration opportunities or questions concerning NIMSB’s public Open Science and data management framework, please contact us.</p>
                    <a class="btn " href="/contacts/">
                        <span class="me-3"><strong>Contact Us</strong></span>
                        <svg style="fill: currentColor;" class="unl-icon-chevron-right" width="26" height="26" aria-hidden="true" focusable="false" viewBox="0 0 294 485" xmlns="http://www.w3.org/2000/svg">
                            <path d="M52.8316 484.673C40.1316 484.673 27.4399 479.873 17.6899 470.24C-1.95173 450.832 -2.1434 419.173 17.2649 399.532L172.682 242.223L14.7733 85.4816C-4.8184 66.0316 -4.9434 34.3732 14.5149 14.7732C33.9733 -4.82676 65.6316 -4.93509 85.2233 14.5149L278.532 206.398C298.098 225.823 298.257 257.415 278.873 277.023L88.3983 469.815C78.6233 479.715 65.7233 484.673 52.8316 484.673Z"></path>
                        </svg>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
<?php get_footer(); ?>