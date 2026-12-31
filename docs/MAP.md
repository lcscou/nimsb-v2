# Mapa rapido do projeto (`nimsb` + `nimsb-blocks`)

Indice compacto para evitar leituras repetidas de `acf-json/*.json`,
`theme.json` e `functions.php`. Mantenha sincronizado quando adicionar/alterar
blocos, templates, CPTs, campos SCF ou tokens.

Base do tema: `wordpress/wp-content/themes/nimsb/`  
Base do plugin: `wordpress/wp-content/plugins/nimsb-blocks/`

## 1. Blocos customizados

Todos os blocos do tema `nimsb` pertencem a categoria `nimsb-layout` (`NIMSB Layout`).

| Bloco | Onde | PHP / Src | JS (Editor / Front) | CSS |
| --- | --- | --- | --- | --- |
| `nimsb/hero` | tema | `inc/hero-block.php` | `assets/js/hero-block.js`, `assets/js/hero.js` | `assets/css/blocks/hero.css` |
| `nimsb/page-title` | tema | `inc/page-title-block.php` | `assets/js/page-title-block.js`, `assets/js/page-title-settings.js` | `assets/css/templates/default.css` |
| `nimsb/card` | tema | `inc/card-block.php` | `assets/js/card-block.js` | `inc/card-block.css` (temporario) |
| `nimsb/lottie-icon` | tema | `inc/lottie-icon-block.php` | `assets/js/lottie-icon-block.js`, `assets/js/lottie-icon.js` | `assets/css/blocks/lottie-icon.css` |
| `nimsb/team-members` | tema | `inc/team-members-block.php` | `assets/js/team-members-block.js`, `assets/js/team-members.js` | `assets/css/blocks/team-members.css` |
| `nimsb/accordion-controls` | tema | `inc/accordion-controls-block.php` | `assets/js/accordion-controls-block.js`, `assets/js/accordion-controls.js` | `assets/css/blocks/accordion.css` |
| `nimsb/associate-partners` | tema | `inc/associate-partners-block.php` | `assets/js/associate-partners-block.js` | `assets/css/blocks/associate-partners.css` |
| `nimsb/research-group-card`, `nimsb/research-groups` | tema | `inc/research-groups.php` | `assets/js/research-group-card-block.js`, `assets/js/research-groups-block.js`, `assets/js/research-groups.js` | `assets/css/blocks/research-group-card.css`, `assets/css/templates/archive-research-groups.css` |
| `nimsb/research-group-{header,about,team,publications}` | tema | `inc/research-group-single.php` | `assets/js/research-group-single-blocks.js`, `assets/js/team-members.js` | `assets/css/templates/single-research-groups.css`, `assets/css/blocks/team-members.css` |
| `nimsb/research-group-know-better-{header,details,projects}` | tema | `inc/research-group-know-better.php` | `assets/js/research-group-know-better-blocks.js` | `assets/css/templates/single-research-groups-know-better.css` |
| `nimsb/technology-platform-card`, `nimsb/technology-platforms` | tema | `inc/technology-platforms.php` | `assets/js/technology-platforms-blocks.js` | `assets/css/blocks/technology-platform-card.css`, `assets/css/templates/archive-technology-platform.css` |
| `nimsb/technology-platform-{banner,back-link,team}` | tema | `inc/technology-platform-single.php` | `assets/js/technology-platform-single-blocks.js`, `assets/js/team-members.js` | `assets/css/templates/single-technology-platform.css`, `assets/css/blocks/team-members.css` |
| `nimsb/clipping-card`, `nimsb/clippings` | tema | `inc/clippings.php` | `assets/js/clippings-blocks.js` | `assets/css/blocks/clipping-card.css`, `assets/css/templates/archive-clipping.css` |
| `nimsb/footer-logos`, `nimsb/footer-social`, `nimsb/footer-copyright` | tema | `inc/footer-blocks.php` | `assets/js/footer-blocks.js` | `assets/css/blocks/footer-{logos,social,copyright}.css` |
| `nimsb/news-date` (`inserter: false`) | tema | `inc/news-archive.php` | `assets/js/news-date-block.js` | `assets/css/templates/archive-news.css` |
| `nimsb/news-back-link`, `nimsb/news-related` | tema | `inc/news-single.php` | `assets/js/news-single-blocks.js`, `assets/js/news-related-slider.js` | `assets/css/templates/single-news.css` |
| `nimsb/section` | plugin | `src/section/index.tsx`, `block.json` | build em `build/section/` | `src/section/style.scss` |

**Extensoes de blocos core no tema:**
- `nimsb/page-title` + layout de pagina: `inc/page-title-block.php`, `inc/page-layout.php`, `assets/js/{page-title-block,page-title-settings,page-layout-settings}.js` (controles por pagina para exibir/ocultar Title Banner, altura do banner, largura `container`/`full`/`narrow`, offset do header fixo e padding/margin do conteudo).
- `core/navigation-submenu` & `core/navigation-link`: `inc/navigation-enhancements.php` + `assets/js/navigation-editor.js` (itens sem link, titulos de coluna, estilo por item).
- `core/button`: `assets/js/button-editor.js` + `assets/css/blocks/button.css` + estilo `Hollow` (`is-style-nimsb-hollow`) em `inc/block-styles.php`.
- `core/tabs` & `core/accordion`: estilos default NIMSB (`nimsb-cards`, `nimsb-support`) + variante `Plain` (`is-style-plain`) em `inc/block-styles.php`, `assets/css/blocks/{tabs,accordion}.css`.
- `core/group`: estilos `Bordered Box` (`is-style-nimsb-bordered-box`), `Card` (`is-style-nimsb-card`), `Feature Card` (`is-style-nimsb-feature-card`), `Mesh Box (Light)` (`is-style-nimsb-mesh-light`), `Mesh Box (Blue)` (`is-style-nimsb-mesh-blue`), `Mesh Section (Light)` (`is-style-nimsb-mesh-section-light`), `Mesh Section (Blue)` (`is-style-nimsb-mesh-section-blue`), `Mesh Section (Pink)` (`is-style-nimsb-mesh-section-pink`) e `Staggered Vision Grid` (`is-style-nimsb-vision-grid`) em `inc/block-styles.php` + `assets/css/blocks/group.css` + `assets/images/{blobs/blob{1,4}.svg,backgrounds/bg-{blue,pink,white}-mesh.svg}`.
- `core/heading`: estilo `Pill` (`is-style-nimsb-pill`) em `inc/block-styles.php` + `assets/css/blocks/heading.css`.
- **WPForms (`wpforms/form-selector`):** estilizacao global NIMSB em `assets/css/blocks/wpforms.css`.
- **Patterns do tema (`inc/block-styles.php`, `inc/patterns/`, categoria `nimsb`):** `nimsb/support-units-tabs`, `nimsb/support-unit-tab-standard`, `nimsb/support-unit-tab-with-lead`, `nimsb/vision-mission-values`, `nimsb/data-management-plan`, `nimsb/diversity-equity-inclusion`, `nimsb/sustainable-development`, `nimsb/contacts`, `nimsb/faq`, `nimsb/strategic-research-areas`, `nimsb/clinical-science-initiative`, `nimsb/innovation-goals`, `nimsb/towards-innovation`, `nimsb/job-opportunities`, `nimsb/education-and-training`, `nimsb/life-in-lisbon-oeiras`, `nimsb/oeiras-life-science-campus`, `nimsb/lets-talk-about`, `nimsb/lets-play-and-learn-together`, `nimsb/nimsbinars`.
- `core/video`: suporte a `border.radius` em `functions.php`.
- `core/heading`, `core/post-title`, `core/query-title`: `letterSpacing` e `textTransform` expostos por padrao em `functions.php`.
- `core/post-featured-image` (no archive de `news`): filtro em `inc/news-archive.php` para fallback SCF `list_image` e placeholder.

## 2. CPTs, taxonomia e campos SCF (`nimsb/acf-json/`)

Todos os CPTs tem `show_in_rest: true`.

| Slug | Tipo | Arquivo | Campos SCF principais (grupo associado) |
| --- | --- | --- | --- |
| `teams` | CPT | `post_type_6a196beda10aa.json` | `group_6a196d7783b12.json`: `role` (text), `cienciavitae` (link), `orcid` (text), `email` (email), `linkedin` (url), `avatar` (select), `research_groups` (relationship) |
| `research-groups` | CPT | `post_type_nimsb_research_groups.json` | `group_6a196e06165d8.json`: `order`, `joining_soon`, `hide_know_better_our_research_button`, `lab_about{profile_image,profile_name,profile_role,bio_text,email,linkedin,orcid,research_area_button,lab_about_text,publications_popup_text,awards_popup_text,links_popup_text,publications[]}`, `teams`, `location`, `overview`, `strategy`, `projects`, `main_interests`, `method`, `animal_model` |
| `project` | CPT | `post_type_nimsb_projects.json` | `group_6a1971a267583.json`: `principal_investigator`, `start_date`, `end_date`, `funded_under`, `funding_scheme`, `grant_agreement_id`, `doi`, `short_description`, `research_group` |
| `technology-platform` | CPT | `post_type_nimsb_technology_platforms.json` | `group_6a1994e544c95.json`: `order`, `banner` (image), `category` (select), `is_external` (true_false), `link` (link), `section_team{section_title,section_text,team}`. Archive slug: `technology-platforms`. Taxonomia: `research-areas` |
| `associate-partner` | CPT | `post_type_nimsb_associate_partners.json` | `group_6a71e6aa39842.json`: `member` (relationship). *(Nota: campo `link` ainda nao esta neste JSON)* |
| `news` | CPT | `post_type_nimsb_news.json` | Sem grupo proprio em `nimsb/acf-json/` (blocos de news leem `list_image` com fallback para featured image) |
| `clipping` | CPT | `post_type_nimsb_clippings.json` | `group_nimsb_clippings.json`: `link` (url), `fonte` (text). Archive slug: `clipping` |
| `research-areas` | Taxonomia | `taxonomy_nimsb_research_areas.json` | `object_type: ["technology-platform"]` *(descricao do JSON ainda cita outros tipos)* |
| `research-area` | Taxonomia | `taxonomy_6b354f198d873.json` | `object_type: ["research-groups"]` |
| `global` | Options Page | `ui_options_page_6b1a9e6f4cdfc.json` | `group_6b1a9d17cf250.json`: `footer{logos[], social_medias[]}` |
| `page == 1394` | Pagina | `group_6a54f1bc4153e.json` | Leadership & Organization (`board_of_directors`, `nimsb-nova_coordination_committee`, `supervisory_board`, `scientific_and_impact_advisory_board`, `private_associates`) |

## 3. Templates e parts

- **Parts (`parts/`):** `header.html`, `footer.html`
- **Templates gerais (`templates/`):** `index.html`, `archive.html`, `single.html`, `search.html`, `404.html`, `page.html` (template unificado de paginas com painel `Page layout` por pagina)
- **Templates de CPT:** `archive-news.html`, `single-news.html`, `archive-research-groups.html`, `single-research-groups.html`, `single-research-groups-know-better.html` (sub-rota `/research-groups/{slug}/know-better-our-research/`), `archive-technology-platform.html`, `single-technology-platform.html`, `archive-clipping.html`

## 4. Tokens principais (`theme.json`)

- **Cores (`--wp--preset--color--<slug>`):** `primary` `#0047D4`, `primary-dark` `#0039B4`, `secondary` `#5462E6`, `accent` `#00D1D4`, `accent-bright` `#00FFE8`, `lilac` `#DDB5FA`, `body-text` `#101820`, `text-muted` `#6A7280`, `white` `#FFFFFF`, `surface` `#F4F8FC`, `border` `#C9D0D5` (paletas/gradientes padrao desativados).
- **Fontes (`--wp--preset--font-family--<slug>`):** `body` (`Roboto, Arial, sans-serif`), `display` (`"Video Light", Roboto, Arial, sans-serif` — `assets/fonts/Video-Light.ttf`).
- **Tamanhos de fonte:** `small` `0.875rem`, `medium` `1rem`, `large` `1.5rem`, `x-large` `2rem`, `display` `clamp(2.5rem, 6vw, 5rem)`.
- **Espacamentos (`--wp--preset--spacing--<slug>`):** `20` `0.5rem`, `30` `0.75rem`, `40` `1rem`, `50` `1.5rem`, `60` `2.25rem`, `70` `3.5rem`, `80` `5rem`.
- **Layout & custom:** `contentSize: 760px`, `wideSize: 1320px`, `breakpoint.mobile: 640px`, `breakpoint.tablet: 768px`, `radius.card: 2rem`, `radius.button: 9999px`, `radius.media: 1.5rem`.
- **Defaults de elementos:** body texto `primary` em fundo `white`; headings em `display`, `weight: 400`, `letterSpacing: 2px`, `lineHeight: 1.12`, `uppercase`; buttons pill `primary-dark` com texto `white`, `Video Light`, `uppercase`, `letterSpacing: 0.2rem`.

## 5. Cascata de CSS

- Fonte de verdade: `assets/css/theme.css` (33 `@import`) espelhado exatamente em `add_editor_style()` no `functions.php`. Valide com `node scripts/verify-nimsb.mjs`.
