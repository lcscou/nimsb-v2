# NIMSB Website Rebuild: Initial Project Audit

**Audit date:** 2026-12-10  
**Reference:** [NOVA IMSB website](https://nimsb.unl.pt/)

This is the discovery baseline for the proposed Block Theme rebuild. Findings combine the current repository and a first-pass review of the live homepage, navigation, and representative institutional, research, careers, news, outreach, and contact pages. Values described as observed come from the live site or its deployed theme; uncertain details are called out rather than treated as brand specifications.

## 1. Existing project and implementation

- The repository contains a complete WordPress installation under `wordpress/`, alongside Docker Compose configuration for local development and deployment.
- The installed site uses the classic `unl` theme, based on Underscores. It is not currently a Full Site Editing Block Theme.
- The theme has PHP page templates and template parts, custom CSS, JavaScript, and ACF field configuration. ACF Pro is present. Existing content and theme structures should be audited and migrated deliberately; the rebuild should not replace them with a blank-site assumption.
- ACF JSON defines content types for `news`, `research-groups`, `technology-platform`, `clipping`, `teams`, `project`, and `associate-partner`. The theme also registers `call_to_action` and `calls`. Existing taxonomy registration and ACF field groups indicate additional structured content and relationships to preserve.
- The current theme includes homepage and archive/single layouts, including news, research groups, and technology platforms. It has reusable PHP sections for items such as heroes, research groups, team content, careers, calls to action, accordions, and news.
- The local environment uses Docker Compose with a WordPress Apache image configured by default as WordPress 6 / PHP 8.5, plus MySQL and Redis. The repository README documents the local and production workflows.
- The existing theme loads Bootstrap, Roboto, Typekit, Flickity, and other third-party front-end assets. The rebuild should inventory which existing behavior and content depend on these before removing or replacing them.

## 2. Existing visual identity

The current site uses a strong blue foundation, cyan/teal highlights, and supporting purple/pink accents. Its supplied logo is an SVG using the same dark blue and bright teal. The visual system combines oversized, widely tracked headings with restrained body copy, image-led cards, and animated/illustrated elements.

### Observed colors

Values below are taken from the existing theme CSS and logo SVG. They are a reliable starting point, but the eventual design tokens should be checked against current live pages and approved brand assets.

| Role | Observed value | Evidence / use |
| --- | --- | --- |
| Primary blue | `#0047D4` | Theme primary blue; links, controls, and visual accents |
| Deep blue | `#0039B4` | Header background and logo |
| Secondary blue | `#5462E6` | Supporting blue |
| Primary teal | `#00D1D4` | Theme accent |
| Bright teal | `#00FFE8` | Logo highlight and active navigation accent |
| Secondary pink | `#DDB5FA` | Highlight accent |
| Light blue surface | `#F4F8FC` | Pale background surface |
| Gray | `#999999` | Muted text and neutral elements |
| Light gray | `#C9D0D5` | Border/neutral token |
| White / black | `#FFFFFF` / `#000000` | Base surfaces and text |

The theme also defines a blue gradient from approximately `#0046E2` to `#066BEF`. Do not treat colors from WordPress core's default palette as NIMSB brand colors.

## 3. Typography

- Body text uses Roboto, loaded from Google Fonts.
- Headings and display text reference `video` / `video light`; a local `Video-Light.ttf` file is present and `Video Light` is used in the theme. The theme also loads an Adobe Typekit stylesheet. The exact licensed family and the role of the `video` face could not be confirmed in this pass because the Typekit stylesheet was unavailable for inspection.
- Existing heading styles are generally light-weight, uppercase in some components, and letter-spaced. The theme defines a page-title size of `2.5rem`; headings commonly use approximately `0.3rem` letter spacing.
- Buttons use a display-family face, low font weight, uppercase-like styling, and about `3px` letter spacing.

**Uncertainty to resolve:** verify the actual font files, family names, licenses, and fallback behavior before carrying a custom font into a new theme. Do not substitute an unrelated display font without comparing it to the live brand.

## 4. Layout and spacing

- The desktop header is fixed and full width. Its CSS height is `100px`; at a tested `390px` viewport the computed height was `88px`.
- Mega-menu content uses a centered layout capped around `1180px`, with full-width dropdown panels. Main content varies by page and section; the reviewed pages use image-led blocks, broad section backgrounds, and multi-column card/list areas.
- The current theme uses Bootstrap layout utilities and a collection of page-specific CSS rather than a single documented spacing or container system.
- The CSS includes responsive breakpoints around `1024px`, `768px`, `640px`, and narrower widths. These are implementation breakpoints, not a confirmed new design-system scale.
- Buttons are pill-shaped by default (`50px` radius). Some card and content components use larger rounded corners; a section template uses `32px` card corners.
- The homepage is composed as a sequence of distinct sections rather than one continuous text column. Its lead news presentation is a carousel, followed by highlights, an institutional introduction with linked feature cards, a recruitment/mission callout, and an animated brand element.

## 5. Buttons and interaction patterns

- Main actions use blue/teal and white-on-blue treatments, with rounded pill geometry and animated hover/transition behavior in existing CSS.
- The header includes nested mega-menu navigation, a search form, and a mobile menu toggle.
- Homepage news uses a three-slide carousel, and other content uses animated illustrations and video embeds. Some embedded videos are gated by marketing-cookie consent.
- Keyboard, focus, reduced-motion, and active states should be checked against WCAG during implementation; their completeness is not established by this initial visual/content audit.

## 6. Navigation and responsive behavior

The live header menu is more specific than the generic menu labels in the supplied rebuild brief. Its observed groups and entries are:

- **Who we are:** Our Institute; Leadership & Organization; Support Units.
- **Our Values:** Vision, mission and values; Open Science & Data Management; Diversity, Equity & Inclusion; Sustainable development.
- **Get in touch:** Contacts; FAQS.
- **Driving Discovery:** Strategic Research Areas; Our Research Groups.
- **Scientific Infrastructure:** Technology platforms; Clinical Science Initiative.
- **Innovation & Tech Transfer:** Innovation; Towards innovation.
- **Network:** NOVA; MDC-BIMSB; FC.
- **Join Us:** Job Opportunities.
- **Academic Programs:** PhD Program.
- **Work & Life:** Life in Lisbon & Oeiras; Oeiras Life Science Campus.
- **News:** All NIMSB News; In the Media.
- **Outreach:** Let's talk about; Let's play and learn together; NIMSBinars.

The desktop navigation is presented as blue mega-menu panels with grouped columns. At `390px` wide, the header's menu toggle is displayed. The CSS contains narrower-layout rules, but a full keyboard and tablet interaction review remains outstanding.

Search is available in the header. The footer includes partner/funder logos, social links, an EU disclaimer, and copyright information.

## 7. Reusable visual components and assets

Observed or present in the repository:

- Homepage lead-news carousel and featured-news cards.
- Research-group and technology-platform listings, including image cards.
- Content sections for heroes, image/text, research, team, careers, accordion, quote, and CTA content.
- Branded logo and background/mesh SVGs; Lottie animation JSON files; video assets; and the local `Video-Light.ttf` font file.
- Current uploads include substantial existing editorial imagery and documents. Reuse should be guided by the live page context and each asset's existing accessibility text and licensing/ownership.

The current implementation uses several presentation patterns, but they are not yet represented as a documented Gutenberg block library. Reuse appropriate native blocks before introducing custom blocks that duplicate core functionality.

## 8. Content types and relationships

The live site has institutional pages, dated news, research-group profiles, technology-platform pages, media clippings, careers/open positions, educational material, outreach/seminar content, and contact/FAQ content.

Repository evidence shows structured content beyond standard Pages and Posts: `news`, `research-groups`, `technology-platform`, `clipping`, `teams`, `project`, `associate-partner`, `call_to_action`, and `calls`. A taxonomy is registered for event content. ACF field groups and JSON definitions are used for at least some custom content and page sections.

The new content model should first map existing identifiers, field values, media, taxonomies, and relationships. In particular, determine whether current calls to action, events, jobs, team members, and programs are represented by dedicated content types, ACF fields, standard posts, or page-builder-style sections before deciding how they map to the proposed plugin.

## 9. Page structures reviewed

Representative pages reviewed included:

- Homepage: lead-news carousel, highlights, What we do, feature links, institutional/recruitment callout, animation, and partner-focused footer.
- Mission and values: institutional introduction followed by vision, mission, and values.
- Strategic Research Areas: introductory overview and long-form descriptions of three research challenges.
- Research Groups: introduction, search/filter controls, and profile cards.
- Technology Platforms: introductory copy and linked platform banners.
- Job Opportunities: careers introduction, current calls, application periods, linked documents, and open/closed position sections.
- Education and Training: program overview, PhD pathway, candidate benefits, training opportunities, and contact CTA.
- News: dated editorial archive with image, title, and excerpt cards.
- In the Media, NIMSBinars, Contacts, and FAQ: media links, seminar/event content, contact information/form, and institutional FAQ copy.

This is a representative first-pass audit, not a complete inventory of all live URLs. The menu above is the observed live navigation structure; URL redirects and stale/deep links should be checked before migration.

## 10. Assets to preserve or recreate

- Preserve the supplied logo at `wordpress/wp-content/themes/unl/assets/logo-nimsb.svg` unless the brand team provides a newer source asset.
- Review current image and video usage in the live homepage and representative content pages before selecting replacements. The source repository contains the existing media library and theme assets.
- Reuse the theme's branded mesh/background SVGs and motion assets only where the corresponding visual treatment is part of the current identity and the asset is appropriate for the new implementation.
- Validate the font asset and Typekit dependency before deciding whether to bundle or replace either.
- Preserve key partner/funder identities and outbound links in the footer.

## Follow-up before implementation

1. Complete a URL/content inventory from the live navigation, including remaining institutional, innovation, career, outreach, event, and FAQ pages.
2. Verify tablet layouts and interactive states, including mobile menu expansion, dropdowns, keyboard/focus behavior, and search.
3. Confirm typography licensing and exact font family names; document any remaining uncertainty.
4. Map existing WordPress content, ACF fields, taxonomies, menus, media, templates, and URLs to the proposed theme/plugin model before changing registrations or migrating content.
5. Confirm the WordPress version available to the deployment target before using `theme.json` version 3.
