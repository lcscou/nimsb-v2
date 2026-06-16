# UNL WordPress Theme

This project is a custom WordPress theme named **UNL**, built on the **Underscores (`_s`)** starter theme. It employs a modular architecture using **Advanced Custom Fields (ACF)** for flexible content management and modern frontend libraries for a rich user experience.

## Project Overview

- **Base Theme:** [Underscores (_s)](https://underscores.me/)
- **Core Technologies:** PHP, JavaScript, CSS (with SASS support in source), WordPress.
- **Content Management:** Heavy reliance on **ACF PRO**. Field groups are synchronized via the `acf-json/` directory.
- **Architecture:**
  - **Modular Components:** Located in `section-parts/`. These templates are typically called from main page templates to render specific content blocks.
  - **Custom Rewrites:** The theme includes custom rewrite rules for special endpoints (e.g., `/research-groups/{slug}/know-better-our-research`).
  - **Custom Post Types:** Includes `news`, `clipping`, `research-groups`, `technology-platform`, `calls`, and `call_to_action`.

## Frontend Stack

- **Framework:** [Bootstrap 5](https://getbootstrap.com/) (loaded via CDN).
- **Icons:** Bootstrap Icons.
- **Sliders:** [Flickity](https://flickity.metafizzy.co/).
- **Animations:** [GSAP](https://greensock.com/gsap/).
- **Layout:** Masonry for grid-based content.
- **Utilities:** Simple Parallax, OverlayScrollbars.
- **Typography:**
  - **Roboto:** Primary body font (Google Fonts).
  - **Video Light:** Custom brand font (local in `fonts/`).

## Development Workflow

### Requirements
- Node.js
- Composer
- PHP 5.6+ (Project default, though modern environments should use 7.4 or 8.x)

### Commands
- `npm install`: Install frontend dependencies.
- `composer install`: Install PHP development dependencies (PHPCS, etc.).
- `npm run dev`: Start development server with BrowserSync (uses `bs-config.js`).
- `npm run compile:css`: Runs Stylelint on CSS files.
- `npm run bundle`: Packages the theme into a `.zip` for distribution, excluding development files.
- `composer lint:wpcs`: Checks PHP files against WordPress Coding Standards.
- `composer lint:php`: Checks for PHP syntax errors.

## Directory Structure

- `acf-json/`: Sync files for ACF field groups. Always keep these in sync with the database.
- `assets/`: Static SVGs, background shapes, and brand assets.
- `css/` & `js/`: Compiled/minified assets and custom theme logic.
- `fonts/`: Local font files.
- `inc/`: Theme-specific functionality (Customizer, Menu Walkers, Template Tags).
- `section-parts/`: Reusable content components (e.g., `content-hero.php`, `content-slider.php`).
- `template-parts/`: Standard WordPress template segments.

## Development Conventions

- **Coding Standards:** Follow [WordPress Coding Standards](https://developer.wordpress.org/coding-standards/).
- **Asset Enqueuing:** Scripts and styles are centrally managed in `functions.php` within the `unl_scripts()` function.
- **Theme Options:** Some configurations are available via the WordPress Customizer (`inc/customizer.php`).
- **Development Helper:** A custom "Published Pages" popup is rendered in development environments (`WP_ENV=development` or `local`) to facilitate navigation.
