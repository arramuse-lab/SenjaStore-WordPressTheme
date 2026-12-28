=== Senja Store ===
Contributors: arramuse
Requires at least: 6.4
Tested up to: 7.2
Requires PHP: 7.4
Stable tag: 1.3.2
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html
Tags: blog, e-commerce, grid-layout, one-column, two-columns, right-sidebar, footer-widgets, custom-background, custom-colors, custom-header, custom-logo, custom-menu, featured-images, threaded-comments, translation-ready, sticky-post

Senja Store is a fast, SEO-ready WooCommerce storefront theme with colour pickers, corner radius presets, and optional Liquid Glass surfaces.

== Description ==

Senja Store is a fast, SEO-ready WooCommerce storefront theme with curated colour palettes, primary/accent/canvas colour pickers, global rounded corner presets, optional Liquid Glass frosted surfaces (toggleable to solid editorial mode for maximum Core Web Vitals speed), product specification and FAQ block patterns, and a local store info pattern. It works seamlessly with or without WooCommerce.

The homepage has a left-aligned hero, a category pill row, featured products, two promo cards in an asymmetric layout, a monochrome-icon trust bar, and the latest posts. Colours, corner roundness, Liquid Glass toggle, hero text, hero image, and each home section can be previewed live in the Customizer. The theme is fully translatable, keyboard accessible, and responsive from mobile to desktop.

AI assistance disclosure:  The draft was reviewed and edited by a human before submission.

== Installation ==

1. In your admin panel, go to Appearance > Themes and click the Add New button.
2. Click Upload Theme and Choose File, then select the theme's .zip file. Click Install Now.
3. Click Activate to use your new theme right away.
4. Go to Appearance > Customize > Home Sections to configure colours, corner roundness, Liquid Glass mode, hero content, and sections.

== Frequently Asked Questions ==

= Does Senja Store work without WooCommerce? =

Yes. Without WooCommerce, visitors see a clean blog and editorial layout with real post categories and a neutral search bar, while site administrators see an optional storefront preview. Install WooCommerce from WordPress.org to show real products.

= How do I change the homepage sections, colours, rounded corners, or Liquid Glass? =

Go to Appearance > Customize > Home Sections. Under Colours, Corners & Liquid Glass you can pick a colour palette or custom primary/accent/canvas colours, choose corner roundness (Sharp, Subtle, Balanced, Soft, or Pill), and toggle Liquid Glass surfaces ON or OFF with instant live preview.

== Changelog ==

= 1.3.2 =
* Compressed `screenshot.png` (`1200x900`, 4:3) from 809.7 KB down to ~286 KB to eliminate the WordPress.org Theme Check image file-size warning (> 500 KB) while keeping crisp visual quality.
* Updated `Tested up to` compatibility header to WordPress `7.2`.

= 1.3.1 =
* Set the default storefront style to **Ocean Blue & Amber** (`#0B79DF` primary, `#0963B7` dark, `#063F74` header & footer, `#B45309` CTA accent, `#F8FAFC` canvas), **Subtle (`8px`)** retail corner roundness, and **Ocean Mist** Liquid Glass (while keeping *Senja Teal & Amber* and all other palettes available in the Customizer).
* Synced `theme.json`, `assets/css/editor-style.css`, starter content, and Customizer live preview defaults with the Ocean Blue palette.
* Refreshed `screenshot.png` (`1200x900`, 4:3) to reflect the default Ocean Blue storefront layout.

= 1.3.0 =
* Added **Colour Palette Presets** (Ocean Cobalt, Senja Teal & Amber, Terracotta Sunset, Olive Moss, Espresso Clay, Custom Colours) plus dedicated **Accent colour** and **Canvas background colour** pickers under `Appearance > Customize > Home Sections > Colours, Corners & Liquid Glass`.
* Added **Rounded Theme Picker** (`Corner roundness`: Sharp `0px`, Subtle `8px`, Balanced `14px`, Soft `20px`, Pill `28px`) controlling cards, hero panels, buttons, inputs, pills, and thumbnails globally.
* Added master **Enable Liquid Glass surfaces** toggle (`senja_glass_enabled`) so stores can switch cleanly between translucent Liquid Glass and crisp solid editorial surfaces (`body.senja-solid-surface`) with zero `backdrop-filter` overhead.
* Added vanilla JavaScript Customizer live preview (`assets/js/customizer-preview.min.js`) with zero jQuery for instant colour, corner radius, and Liquid Glass previews.
* Replaced header and trust-bar emoji/Unicode characters with crisp monochrome inline SVG icons (`senja_store_icon()`) and tightened trust-bar microcopy.
* Added 3 presentational e-commerce SEO block patterns: **Product Specifications** (`senja-store/product-specs`), **Product & Shipping FAQ** (`senja-store/product-faq`), and **Local Store & Pickup Info** (`senja-store/local-store-info`), plus WooCommerce single-product stock badge, variation table, specification table, and FAQ disclosure styles.
* Added `senja_store_after_hero` and `senja_store_before_product_grid` hooks in `front-page.php`.

= 1.2.4 =
* Added a Customizer **Hero image** media control (`Appearance > Customize > Home Sections > Hero`) with automatic fallback to the static front page featured image, and replaced the bundled placeholder artwork with a neutral Liquid Glass illustration without theme-name text.
* Hidden the announcement bar automatically whenever **Announcement bar text** is empty (no forced default shipping text).
* Restricted WooCommerce sample product/storefront placeholders and installation notice to users with the `install_plugins` capability, replaced non-WooCommerce category pills with real post categories (hidden when empty), removed dead homepage links, and switched the search field to a neutral `Search…` placeholder when WooCommerce is inactive.
* Updated `search.php` to render all post types (including pages) as summary cards (`<h2>` linked title + excerpt) so search result pages keep a single `<h1>`.
* Bundled the SIL Open Font License 1.1 text files (`assets/fonts/fraunces-OFL.txt` and `assets/fonts/plus-jakarta-sans-OFL.txt`) alongside the self-hosted fonts.
* Removed unused `.senja-slider-wrap` / `.senja-slider-btn` CSS and JS and updated descriptions to reference product grids.
* Updated `Theme URI` to `https://www.digitaluna.co.id/senja-store/`.

= 1.2.3 =
* Fixed mobile menu and mobile search keyboard navigation by trapping Tab and Shift+Tab focus between menu items and the close toggle button, and auto-closing on outside focus.
* Fixed skip-to-content link visibility on keyboard focus and improved footer keyboard focus outline contrast.
* Updated `Author URI` and footer credit link ("WordPress Theme by Komara") to `https://www.digitaluna.co.id/`, with an optional Customizer visibility toggle (`Show footer theme credit`).
* Added required `Stable tag` header to `readme.txt`.
* Fixed long unbroken title overflow across post/page headings, cards, grids, hero, promos, desktop submenus, breadcrumbs, widgets, comments, post navigation, and `<pre>` blocks.
* Fixed Liquid Glass block-style CSS variables and `backdrop-filter`.

= 1.2.2 =
* Added "Developer by : Komara" author link (`https://github.com/arramuse-lab`) in the footer alongside the site copyright.

= 1.2.1 =
* Added distinct Theme URI and Author URI headers in `style.css`.
* Added `custom-header` theme support with optional header image rendering.
* Added Liquid Glass block styles via `register_block_style()` for `core/group` (Liquid Glass Card) and `core/button` (Liquid Glass Outline).

= 1.2.0 =
* WordPress.org Theme Directory compliance release: separated non-presentational SEO/Schema, Agentic endpoints, head cleanup, and JSON demo importer into the optional `senja-store-companion` plugin.
* Added native WordPress `starter-content`, `wp-block-styles`, and block editor styles (`assets/css/editor-style.css`), plus pure presentational breadcrumbs (`inc/breadcrumbs.php`).
* Updated `front-page.php` to honor WordPress Reading Settings with full main-query pagination when set to display latest posts.

= 1.1.1 =
* Liquid Glass Colour Options (`Appearance > Customize > Home Sections > Colours & Liquid Glass`): curated Liquid Glass presets (Senja, Ocean Mist, Blossom Glass, Twilight Glass, Forest Dew, Custom) plus frosted surface tint, ambient glow 1 & 2 colour pickers, opacity slider, and blur strength slider.
* Mobile header redesign: single-row sticky mobile bar with collapsible search icon dropdown, hamburger icon menu toggle, Escape/outside-click dismissal, and category pills separated below the sticky header.
* Fixed static front page Latest Posts cards rendering as full singular posts with duplicate H1s, CSS `.post`/`.page` scoping, `#primary-content` two-column flex sidebar layout, `.senja-section:not(:first-of-type)` minification, WooCommerce layout wrappers & CSS Grid overrides, child theme stylesheet loading, and Customizer primary-dark colour derivation.

= 1.1.0 =
* PageSpeed & Core Web Vitals: self-hosted variable WOFF2 fonts (SIL OFL 1.1) with font-display: optional & preload, LCP hero/featured image preloading with fetchpriority="high", WebP placeholder picture delivery, minified CSS/JS with native defer strategy, content-visibility for offscreen sections, and GPU-composited background mesh.
* WCAG AA accessibility and colour contrast refinements.

= 1.0.1 =
* Tested compatibility with WordPress 7.1 and 7.2 RC.
* Fixed WooCommerce shop, product and cart pages missing header/footer by removing conflicting block template file.
* Fixed 404 hero and sample product placeholder image path.
* Fixed duplicated posts on front page when set to display latest posts.
* Fixed "View all posts" link when no dedicated posts page is configured.
* Fixed hero outline button contrast on light glass background.
* Added WooCommerce AJAX cart count fragments and wired up the "Show categories" Customizer toggle.
* Added WordPress core alignment, caption and author comment CSS classes.

= 1.0.0 =
* Initial release.

== Copyright & License ==

Senja Store WordPress Theme, Copyright 2026 Komara
Senja Store is distributed under the terms of the GNU General Public License v2 or later.

This program is free software: you can redistribute it and/or modify
it under the terms of the GNU General Public License as published by
the Free Software Foundation, either version 2 of the License, or
(at your option) any later version.

This program is distributed in the hope that it will be useful,
but WITHOUT ANY WARRANTY; without even the implied warranty of
MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE. See the
GNU General Public License for more details.

Senja Store is an original work by Komara, inspired by general storefront patterns. It does not copy any other theme's code or design.

== Resources ==

* Fraunces font (assets/fonts/fraunces-latin.woff2, license text in assets/fonts/fraunces-OFL.txt): Copyright 2018 The Fraunces Project Authors (Undercase Type), SIL Open Font License 1.1, https://github.com/undercasetype/Fraunces
* Plus Jakarta Sans font (assets/fonts/plus-jakarta-sans-latin.woff2, license text in assets/fonts/plus-jakarta-sans-OFL.txt): Copyright 2020 The Plus Jakarta Sans Project Authors (Tokotype), SIL Open Font License 1.1, https://github.com/tokotype/PlusJakartaSans
* Placeholder images (assets/images/placeholder.jpg, assets/images/placeholder.webp) and theme directory screenshot visuals (screenshot.png): Copyright 2026 Komara, original storefront artwork created for Senja Store, GNU General Public License v2 or later.
