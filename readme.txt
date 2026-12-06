=== Senja Store ===
Contributors: komara
Requires at least: 6.4
Tested up to: 7.1
Requires PHP: 7.4
Stable tag: 1.2.3
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html
Tags: blog, e-commerce, grid-layout, one-column, two-columns, right-sidebar, footer-widgets, custom-background, custom-colors, custom-header, custom-logo, custom-menu, featured-images, threaded-comments, translation-ready, sticky-post

Senja Store is a clean, fast WooCommerce storefront theme with a customisable homepage and trust bar.

== Description ==

Senja Store is a clean, fast WooCommerce storefront theme with a customisable homepage, category navigation, product sliders and a trust bar. It works without WooCommerce too.

The homepage features a dynamic New Collection hero slideshow, category navigation bar, featured products, asymmetric promo cards, a trust bar and latest posts, styled in FlashSEO-inspired crystal-clear Liquid Glass (`#EDF0F5` pastel ambient refraction, translucent white panels, crisp `4px`–`5px` rectangles, and electric azure `#0066DC` accents). Colours, slideshow settings, hero copy and each section can be customized from the Customizer.

AI assistance disclosure:  The draft was reviewed and edited by a human before submission.

== Installation ==

1. In your admin panel, go to Appearance > Themes and click the Add New button.
2. Click Upload Theme and Choose File, then select the theme's .zip file. Click Install Now.
3. Click Activate to use your new theme right away.
4. Go to Appearance > Customize to set the hero text, colours and home sections.

== Frequently Asked Questions ==

= Does Senja Store work without WooCommerce? =

Yes. Without WooCommerce the shop sections show placeholder product cards, and the blog, pages and Customizer still work normally. Install WooCommerce from WordPress.org to show real products.

= How do I change the homepage sections? =

Go to Appearance > Customize > Home Sections. Each section (hero, categories, featured products, promos, trust bar, blog) can be shown or hidden, and the hero title, subtitle and button can be edited.

== Privacy ==

Senja Store does not collect, store, or transmit any personal data, analytics, or telemetry. All typography (Fraunces and Plus Jakarta Sans WOFF2 variable fonts) and assets are bundled locally with zero requests to third-party CDNs or external services.

== Changelog ==

= 1.2.3 =
* Adopted FlashSEO-inspired crystal-clear Liquid Glass palette (`#EDF0F5` cool canvas with 4-quadrant sky-blue, blush-pink, fresh-mint, and cyan ambient refraction, translucent white glass cards, crisp `4px`–`5px` rectangular geometry, `#0F172A` / `#334155` slate typography, electric azure `#0066DC` / `#0056CC` CTAs, and deep azure-navy signature promo cards).
* Added dynamic New Collection hero slideshow (`senja_store_get_hero_slides()` in `inc/template-tags.php`, `front-page.php`, Customizer slideshow toggle & autoplay interval, and deferred vanilla JS carousel controller with clickable slide tabs, prev/next buttons, pause/play toggle, swipe, keyboard arrows, and `prefers-reduced-motion` support).
* Added interactive Product SKU system (`inc/woocommerce.php` & deferred vanilla JS): live SKU badges, 1-click Copy SKU & direct `?sku=` link controls, live stock status tags, and interactive variant SKU switcher chips on WooCommerce shop loops, single product pages, and standalone showcase cards (plus Customizer toggle).
* Added interactive product & post photo slideshow (`senja_store_render_photo_slideshow()`): main `4:3` photo stage, prev/next arrows, `1 / N` counter badge, horizontal thumbnail strip, touch swipe, keyboard navigation, accessible Zoom lightbox, and automatic SKU-variant photo sync.
* Upgraded homepage product links (WooCommerce & standalone `?senja_product=...`) and single blog posts (`single.php`) to open full Single Pages featuring automatic gallery extraction (`senja_store_get_post_gallery_slides()`) and progressive-enhancement Description, Details, and Reviews tabs.
* Added SEO-friendly structural & WCAG 2.2 / Theme Unit Test hardening: `languages/senja-store.pot` localization catalog, `tabindex="-1"` on `<main>` landmarks, mobile navigation keyboard focus trap, `.entry-content` float clearing (`display: flow-root`), `(Untitled)` post title fallback, clickable localized dates, sticky badge, `44x44px` mobile touch targets, Section 6-compliant dismissible SEO companion notice (`inc/admin-notice.php`), and refreshed `screenshot.png`.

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

== Copyright ==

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

* Fraunces font (assets/fonts/fraunces-latin.woff2): Copyright 2020 The Fraunces Project Authors (Undercase Type), SIL Open Font License 1.1, https://github.com/undercasetype/Fraunces
* Plus Jakarta Sans font (assets/fonts/plus-jakarta-sans-latin.woff2): Copyright 2020 The Plus Jakarta Sans Project Authors (Tokotype), SIL Open Font License 1.1, https://github.com/tokotype/PlusJakartaSans
* Placeholder images (assets/images/placeholder.jpg, assets/images/placeholder.webp) and theme screenshot (screenshot.png): Copyright 2026 Komara, original work bundled with the theme, GNU General Public License v2 or later.
