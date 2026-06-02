<?php
$section_class = get_sub_field('section_css_class');
$section_background = get_sub_field('section_background');
$class_css = get_sub_field('class_css');
$col_repeater = get_sub_field('col_repeater');

if (!function_exists('unl_normalize_embed_content')) {
    /**
     * Normalize common YouTube embed URL issues from WYSIWYG content.
     */
    function unl_normalize_embed_content($html)
    {
        if (!is_string($html) || $html === '') {
            return $html;
        }

        $html = str_replace('youtube.com/embed/', 'youtube-nocookie.com/embed/', $html);
        $html = str_replace(';rel=', '&rel=', $html);

        return $html;
    }
}

$backgroundColor = '';

if ($section_background) {

    switch ($section_background) {
        case 'white':
            $backgroundColor = 'bg-white';
            break;
        case 'bg-gradient-green':
            $backgroundColor = 'bg-gradient-green';
            break;
        case 'bg-blue':
            $backgroundColor = 'bg-blue';
            break;
        case 'bg-malha-white':
            $backgroundColor = 'bg-malha-white';
            break;
        case 'bg-malha-blue':
            $backgroundColor = 'bg-malha-blue';
            break;
        default:
            $backgroundColor = 'bg-light-blue';
    }
}


?>

<div class="container-fluid container-fluid-col container-fluid-col <?php echo $backgroundColor; ?> <?php echo $section_class ? $section_class : ''; ?>">
    <div class="container container-col col-container">
        <!--Call to Actions Repeater-->
        <?php if ($col_repeater) { ?>
            <div class="row col-repeater <?php if ($class_css) {
                                                echo $class_css;
                                            } ?>">
                <?php $count = 0;
                foreach ($col_repeater as $col) { ?>
                    <!--Variables-->
                    <?php
                    // $tipo = $col['tipo'];
                    $col_css = $col['col_css'];
                    $title = $col['title'];
                    $content = unl_normalize_embed_content($col['content']);
                    $external_link = $col['external_link'];
                    $botoes = $col['botoes'];
                    $artigos = $col['artigos'];
                    $image = $col['image'] ?? null;
                    // $numbers = $col['numbers'];
                    // $relation_article = $col['relation_article'];
                    // $image = $col['image'];
                    // $links = $col['links'];
                    $bg_image = "";

                    $css_col = $col['col_css'] ?? '';

                    /**
                     * Estilos
                     */
                    $estilos = $col['estilos'];
                    $size = $estilos['size'];
                    $articles_style = $col['articles_style'];
                    $background = $estilos['background'];
                    $textColor = $estilos['text_color'];

                    if ($background == 'image' && !empty($image['url'])) {
                        $bg_image = ' style="background-image: url(' . $image['url'] . '); background-repeat: no-repeat; background-position: center;"';
                    }

                    $max = $size == 12 ? 'max-size' : '';

                    //Text Color
                    $color = '';
                    if ($textColor == 'light') {
                        $color = ' text-light';
                    } elseif ($textColor == 'light') {
                        $color = ' text-dark';
                    }


                    //Columns ID
                    $col_id = '';
                    if ($title && $background != 'image') {
                        $col_id = 'id="' . sanitize_title($title) . '" ';
                    }

                    $class_anchor = "";
                    if (get_field('enable_anchors', get_the_id()) == 1) :
                        $class_anchor = 'anchor';
                    endif;

                    ?>
                    <!-- <div class="col-12 col-sm-6 col-xl-auto py-4 px-5" <?php //echo $style; 
                                                                            ?>> -->
                    <div <?php echo $col_id; ?> class="<?php echo $class_anchor . ' ' . $max; ?> col-12  mx-auto d-flex flex-wrap col-md-<?php echo $size ?> <?php echo $background . $color; ?> py-5  position-relative col__column <?php echo $css_col; ?>" <?php echo $bg_image; ?>>
                        <!--Type Text-->
                        <?php if ($title) : ?>
                            <div class="row row-title w-100">
                                <div class="section-title mb-5 col-12">
                                    <!-- <h2 class="title-g-medium me-0 me-md-5" style="font-weight: 900; line-height: 1.2;"><?php echo $title; ?></h2> -->
                                    <h2 class="title-g-medium me-0 me-md-5 mb-0" style="font-weight: 900; line-height: 1.2;"><?php echo $title; ?></h2>
                                </div>
                            </div>
                        <?php endif; ?>
                        <div class="content w-100 <?php echo ($background == "outline") ? "col__border" : "" ?>">
                            <?php echo $content; ?>
                            <div class="cookie-consent-video-notice d-none" data-cookie-consent-video-notice>
                                <p class="mb-2"><?php echo esc_html__('Este video requer cookies de marketing para ser apresentado.', 'unl'); ?></p>
                                <button type="button" class="btn btn__hollow cookie-consent-video-notice__btn" data-load-blocked-video>
                                    <?php echo esc_html__('Carregar video', 'unl'); ?>
                                </button>
                                <button type="button" class="btn btn__hollow cookie-consent-video-notice__btn" data-open-cookie-settings>
                                    <?php echo esc_html__('Atualizar preferencias de cookies', 'unl'); ?>
                                </button>
                            </div>
                            <?php if ($botoes) : $number = count($botoes) > 2 ? 'auto' : '6'; ?>
                                <div class="lista-botoes row">
                                    <?php foreach ($botoes as $botao) : ?>
                                        <div class="col-12 col-md-<?php echo $number; ?> mx-auto">
                                            <a class="d-flex justify-content-between align-items-center btn mt-4 py-3 px-4 radius-25 text-decoration-none" href="<?php echo $botao['link']; ?>"><span class="me-4 text-white"><strong><?php echo $botao['label']; ?></strong></span><svg xmlns="http://www.w3.org/2000/svg" width="26" height="22" viewBox="0 0 26 22" fill="none">
                                                    <path d="M15 1L25 11M25 11L15 21M25 11H5.96046e-07" stroke="white"></path>
                                                </svg></a>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            <?php endif; ?>

                            <?php if ($artigos) : ?>
                                <div class="relationship-articles row">
                                    <?php $count = 1;
                                    foreach ($artigos as $artigo) :
                                        $role = get_field('subtitle', $artigo);
                                        $persons_full_bio = get_field('persons_full_bio', $artigo);
                                        $content = apply_filters('the_content', get_the_content(null, false, $artigo));
                                        $not_click = empty($content) ? 'not_click' : '';
                                        // $plus = empty($content) ? '' : '<p class="plus text-end position-absolute mb-0 end-0 bottom-0 me-3" style="font-weight: 700; font-size: 1.8rem;">+</p>';
                                        $plus = empty($content) ? '' : '<p class="plus text-end position-absolute mb-0 end-0 bottom-0 me-3" style="font-weight: 700; font-size: 1.8rem;"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 37 36" fill="none"><path d="M1.95605 18.0312L35.7506 17.8846" stroke="currentColor" stroke-width="5" stroke-linecap="round"></path><path d="M18.7783 1.20898L18.9275 35.0009" stroke="currentColor" stroke-width="5" stroke-linecap="round"></path></svg></p>';
                                        $col_xl = $articles_style ? 'col-xl-4' : 'col-xl-3';
                                    ?>
                                        <div class="article-col-relation js-team-member-popup col-6 col-sm-12 col-md-12 <?php echo $col_xl; ?> mb-3 <?php echo ($not_click); ?>">
                                            <div class="inner-article-col bg-white position-relative pb-4" style="height: 100%;">
                                                <?php echo get_the_post_thumbnail($artigo, 'pessoas'); ?>

                                                <?php
                                                // Check $artigo post type and its metadata
                                                if (get_post_type($artigo) == 'personas') {
                                                    $persons_full_bio = get_field('persons_full_bio', $artigo);
                                                    var_dump($persons_full_bio);
                                                }
                                                ?>
                                                <div class="content-col-inner p-3">
                                                    <div class="js-team-member-popup js-profile team-member__small-bio team-member__role p-3 d-flex justify-content-between">
                                                        <div style="font-family: 'video', serif;">
                                                            <p class="mb-2"><strong><?php echo get_the_title($artigo); ?></strong></p>
                                                            <?php echo $role ? '<p class="role mb-2 video">' . $role . '</p>' : ''; ?>
                                                        </div>
                                                        <?php echo $plus; ?>
                                                    </div>
                                                    <div class="content-person d-none popup popup--team js-popup">
                                                        <div class="team-member__data col-6 p-5">
                                                            <span role="button" class="close__profile js-close-popup ml-auto mb-2">&times;</span>
                                                            <div class="team-member__content scrollbar">
                                                                <img class="team-member__photo" src="<?php echo get_the_post_thumbnail_url($artigo); ?>" alt="<?php echo get_the_title($artigo); ?>">
                                                                <div class="js-team-member-popup team-member__role p-3 text-blue">
                                                                    <p class="mb-2"><strong><?php echo get_the_title($artigo); ?></strong></p>
                                                                    <?php echo $role ? '<p class="role">' . $role . '</p>' : ''; ?>
                                                                </div>
                                                                <?php echo $content; ?>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>

                                            </div>
                                        </div>
                                        <?php if ($articles_style && $count == 2) : echo '</div><div class="relationship-articles row last-row">';
                                        endif; ?>
                                    <?php $count++;
                                    endforeach; ?>
                                </div>
                            <?php endif; ?>
                        </div>

                        <?php if ($external_link) : ?>
                            <a class="btn" href="<?php echo $external_link; ?>" target="_blank">
                                <span class="me-3"><strong><?php echo __('Read more', 'unl'); ?></strong></span>
                                <svg width="26" height="26" viewBox="0 0 26 26" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M9 5L17.027 12.7" stroke="white" stroke-width="2.5" stroke-linecap="round" />
                                    <path d="M17.0273 12.7002L9.00032 21.5002" stroke="white" stroke-width="2.5" stroke-linecap="round" />
                                </svg>
                            </a>
                        <?php endif; ?>
                    </div>
                <?php $count++;
                } ?>
            </div>
        <?php } ?>


    </div>
</div>

<style>
    .relationship-articles .inner-article-col>img {

        max-height: 250px;
        object-fit: cover;
        object-position: top;
    }

    .cookie-consent-video-notice {
        margin-top: 1rem;
        padding: 1rem 1.25rem;
        border: 1px solid var(--blue);
        border-radius: 1rem;
        background: var(--soft-blue);
        color: var(--blue);
    }

    .cookie-consent-video-notice__btn {
        margin-top: 0.5rem;
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function() {


        // Bio popup functionality
        const smallBios = document.querySelectorAll('.plus');
        smallBios.forEach(bio => {
            bio.addEventListener('click', function(event) {
                const profile = bio.closest('.content-col-inner');
                const popup = profile.querySelector('.popup--team');
                popup.classList.add('show-popup');
                const closeBtn = popup.querySelector('.close__profile');
                closeBtn.addEventListener('click', function() {
                    popup.classList.remove('show-popup');
                });
            });
        });

        // If Cookiebot blocks the iframe, show a helpful notice with settings access.
        const videoContents = document.querySelectorAll('.col__column .content');
        const isBlockedIframe = (iframe) => {
            if (!iframe) return false;
            const classBlocked = iframe.classList.contains('cookieconsent-optin-marketing');
            const styleAttr = (iframe.getAttribute('style') || '').toLowerCase();
            const styleBlocked = styleAttr.includes('display: none');
            const hasBlockedSrc = iframe.hasAttribute('data-cookieblock-src');
            return hasBlockedSrc || (classBlocked && styleBlocked);
        };

        const loadBlockedIframe = (iframe) => {
            if (!iframe || !iframe.dataset.cookieblockSrc) return false;

            iframe.setAttribute('src', iframe.dataset.cookieblockSrc);
            iframe.removeAttribute('data-cookieblock-src');
            iframe.removeAttribute('data-cookieconsent');
            iframe.classList.remove('cookieconsent-optin-marketing');

            const currentStyle = iframe.getAttribute('style') || '';
            const cleanStyle = currentStyle.replace(/display\s*:\s*none\s*;?/gi, '').trim();
            iframe.setAttribute('style', cleanStyle ? cleanStyle + '; display: block;' : 'display: block;');

            return true;
        };

        const updateBlockedNotices = () => {
            videoContents.forEach((contentEl) => {
                const notice = contentEl.querySelector('[data-cookie-consent-video-notice]');
                const iframe = contentEl.querySelector('iframe');
                if (!notice || !iframe) return;

                if (isBlockedIframe(iframe) && loadBlockedIframe(iframe)) {
                    notice.classList.add('d-none');
                    return;
                }

                notice.classList.toggle('d-none', !isBlockedIframe(iframe));
            });
        };

        updateBlockedNotices();
        window.setTimeout(updateBlockedNotices, 1200);

        document.querySelectorAll('[data-open-cookie-settings]').forEach((button) => {
            button.addEventListener('click', function() {
                if (window.Cookiebot && typeof window.Cookiebot.renew === 'function') {
                    window.Cookiebot.renew();
                }
            });
        });

        document.querySelectorAll('[data-load-blocked-video]').forEach((button) => {
            button.addEventListener('click', function() {
                const contentEl = button.closest('.content');
                if (!contentEl) return;

                const iframe = contentEl.querySelector('iframe[data-cookieblock-src], iframe.cookieconsent-optin-marketing');
                if (loadBlockedIframe(iframe)) {
                    const notice = contentEl.querySelector('[data-cookie-consent-video-notice]');
                    if (notice) {
                        notice.classList.add('d-none');
                    }
                }
            });
        });
    });
</script>