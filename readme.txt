=== Senja Store ===
Contributors: komara
Requires at least: 6.4
Tested up to: 7.1
Requires PHP: 7.4
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html
Tags: blog, e-commerce, grid-layout, one-column, two-columns, right-sidebar, footer-widgets, custom-background, custom-colors, custom-logo, custom-menu, featured-images, threaded-comments, translation-ready, sticky-post
Senja Store is a clean, fast WooCommerce storefront theme with a customisable homepage and trust bar.

== Description ==

Senja Store is a clean, fast WooCommerce storefront theme with a customisable homepage, category navigation, product sliders and a trust bar. It works without WooCommerce too.

The homepage has a left-aligned hero, a category pill row, featured products, two promo cards in an asymmetric layout, a trust bar and the latest posts. Colours, hero text and each home section can be changed from the Customizer. The theme is fully translatable, keyboard accessible, and responsive from mobile to desktop.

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

== Changelog ==

= 1.1.1 =
* Dashboard Example Content Uploader (`Appearance > Senja Store`): upload custom `.json` content example files, download a starter template, or one-click import bundled example pages, blog posts, WooCommerce products, and Customizer settings (idempotent duplicate protection).
* Liquid Glass Colour Options (`Appearance > Customize > Home Sections > Colours & Liquid Glass`): curated Liquid Glass presets (Senja, Ocean Mist, Blossom Glass, Twilight Glass, Forest Dew, Custom) plus frosted surface tint, ambient glow 1 & 2 colour pickers, opacity slider, and blur strength slider.
* Mobile header redesign: single-row sticky mobile bar with collapsible search icon dropdown, hamburger icon menu toggle, Escape/outside-click dismissal, and category pills separated below the sticky header for significantly more vertical viewport space.
* Fixed static front page Latest Posts cards rendering as full singular posts with duplicate H1s, and balanced H1/H2 heading hierarchy across all Customizer and Reading Settings combinations.
* Fixed CSS layout bugs: scoped `.post`/`.page` to `article.post`/`article.page` (preventing `<body class="page">` styling bleed), fixed `#primary-content` two-column flex sidebar layout and mobile column reset, fixed `.senja-section:not(:first-of-type)` syntax in `style.min.css`, added WP Admin Bar sticky offsets, `.entry-footer` spacing, footer widget column wrappers, `custom-background` visibility, and mobile touch submenus.
* Fixed WooCommerce layout wrappers (`woocommerce_before_main_content`/`after_main_content`), WooCommerce CSS Grid overrides (`ul.products::before`/card width specificity), product gallery theme supports, and empty featured products fallback.
* Hardened security, SEO, and Agentic Browsing: prevented password-protected posts/pages from leaking into meta descriptions, JSON-LD, preloads, and `/llms.txt`; added `JSON_HEX_TAG` to JSON-LD output; fixed PHP 8+ array `post_type` archive `TypeError`; switched robots hints to `wp_robots` filter; deduplicated WooCommerce `BreadcrumbList` and WebMCP `search_store`; added `applicableCountry` to `MerchantReturnPolicy`; decoded HTML entities in JSON-LD/ARD/`/llms.txt`; fixed subdirectory `/llms.txt` path matching and comment form WebMCP output buffering; fixed child theme stylesheet loading, Customizer primary-dark colour derivation, WP 6.4+ emoji style cleanup, and `theme.json` WCAG AA palette & fallback fonts.

= 1.1.0 =
* PageSpeed & Core Web Vitals (GTmetrix / web.dev): self-hosted variable WOFF2 fonts (SIL OFL 1.1) with font-display: optional & preload for zero CLS and zero external font requests, LCP hero/featured image preloading with fetchpriority="high", WebP placeholder picture delivery, minified CSS/JS with native defer strategy, content-visibility for offscreen sections, GPU-composited background mesh, and WP emoji/head bloat cleanup.
* Technical SEO & Schema Markup (Semrush / Google Structured Data): dynamic meta descriptions, non-singular canonical URLs, Open Graph & Twitter Card tags, semantic breadcrumbs, and conflict-safe JSON-LD graph (Organization/OnlineStore, WebSite SearchAction, BlogPosting, WebPage/AboutPage/ContactPage, CollectionPage, BreadcrumbList, and WooCommerce Product Merchant Listing enrichment).
* Chrome Lighthouse Agentic Browsing readiness: dynamic /llms.txt Markdown summary, ARD v0.91 /.well-known/ard.json manifest with <link rel="ard">, declarative WebMCP attributes on search and comment forms, progressive-enhancement imperative WebMCP page summary tool, and WCAG AA accessibility/contrast refinements.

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

* Fraunces and Plus Jakarta Sans fonts, SIL Open Font License 1.1, https://fonts.google.com
* Placeholder image bundled with the theme is an original work by the theme author, GPLv2 or later.
