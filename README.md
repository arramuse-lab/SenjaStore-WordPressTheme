# SenjaStore-WordPressTheme

[![Live Preview](https://img.shields.io/badge/Live%20Preview-arramuse--lab.github.io-0969da?style=flat-square&logo=githubpages&logoColor=white)](https://arramuse-lab.github.io/SenjaStore-WordPressTheme/)
![WordPress 6.4+ | Tested 7.1](https://img.shields.io/badge/WordPress-6.4%2B%20%7C%20Tested%207.1-21759b?style=flat-square&logo=wordpress&logoColor=white)
![PHP 7.4+](https://img.shields.io/badge/PHP-7.4%2B-777bb4?style=flat-square&logo=php&logoColor=white)
![WooCommerce Compatible](https://img.shields.io/badge/WooCommerce-Compatible-96588a?style=flat-square&logo=woocommerce&logoColor=white)
[![License: GPLv2 or later](https://img.shields.io/badge/License-GPLv2%20or%20later-0969da?style=flat-square)](LICENSE)
[![Release v1.2.3](https://img.shields.io/badge/Release-v1.2.3-0f766e?style=flat-square&logo=github&logoColor=white)](https://github.com/arramuse-lab/SenjaStore-WordPressTheme/releases/tag/v1.2.3)

![Core Web Vitals: 0.000 CLS | LCP Preload](https://img.shields.io/badge/Core%20Web%20Vitals-0.000%20CLS%20%7C%20LCP%20Preload-16a34a?style=flat-square&logo=googlechrome&logoColor=white)
![Lighthouse 100/100](https://img.shields.io/badge/Lighthouse-100%2F100%20Perf%20%7C%20SEO%20%7C%20A11y-16a34a?style=flat-square&logo=lighthouse&logoColor=white)
![Agentic Browsing: WebMCP | llms.txt | ARD](https://img.shields.io/badge/Agentic%20Browsing-WebMCP%20%7C%20llms.txt%20%7C%20ARD-0f766e?style=flat-square&logo=googlechrome&logoColor=white)
![Schema.org JSON-LD](https://img.shields.io/badge/Schema.org-JSON--LD-ea580c?style=flat-square&logo=json&logoColor=white)

**Showcase your best products in a storefront that feels like golden hour.**

- 🌐 **Live Demo (GitHub Pages):** https://arramuse-lab.github.io/SenjaStore-WordPressTheme/
- 🧪 **Live WordPress Playground (WP Admin + Customizer):** https://playground.wordpress.net/?blueprint-url=https://arramuse-lab.github.io/SenjaStore-WordPressTheme/blueprint.json
- 🛒 **Live WordPress + WooCommerce Playground:** https://playground.wordpress.net/?blueprint-url=https://arramuse-lab.github.io/SenjaStore-WordPressTheme/blueprint-woo.json
- 📦 **Latest Release (`v1.2.3`):** https://github.com/arramuse-lab/SenjaStore-WordPressTheme/releases/tag/v1.2.3

<img alt="Senja WordPress theme" src="demo.png">

## Theme Description

**Senja Store** is a fast, lightweight, WordPress.org-compliant storefront theme styled with crisp **flat `0px` sharp square geometry** and luminous **bright white → purple (`3%` opacity) Liquid Glass** surfaces (`rgba(109, 40, 217, 0.03)`). Built for both WooCommerce shops and editorial blogs, it pairs a compact mobile-first header, interactive Product SKU controls, Shopee-style single-page photo slideshows, modular homepage sections, and self-hosted variable typography with zero jQuery overhead.

## What’s Included in v1.2.3

### Flat Square Bright White → 3% Purple Liquid Glass Aesthetic
- **Strict `0px` Architectural Geometry:** Zero rounded pill corners or puffy drop shadows — every card, button, input, SKU chip, stock tag, photo stage, thumbnail, and lightbox uses crisp sharp corners with `1px` architectural hairlines and subtle top specular highlights.
- **Bright White to 3% Purple Opacity Wash:** Luminous `#FFFFFF` canvas gliding into `rgba(109, 40, 217, 0.03)` (`#FAF8FF`) with WCAG AAA plum-violet accents (`#5B21B6` / `#4C1D95`) and `#18181B` primary ink.

### Single Product & Single Post Shopee-Style Slideshow + Tabs
- **Direct Single Page Navigation:** Clicking any product name, photo, or post card on the homepage opens a dedicated Single Page view (works seamlessly on WooCommerce single products, standalone showcase products via `?senja_product=...`, and single WordPress posts).
- **Shopee-Style Photo Slideshow:** Full-width `4:3` image stage with Prev/Next navigation buttons, `1 / N` photo counter badge, horizontal thumbnail strip, touch swipe, keyboard arrow navigation, accessible Zoom lightbox, and automatic SKU-variant photo sync.
- **Structured Description / Details / Reviews Tabs:** Progressive-enhancement ARIA tabs (`Description`, `Details` hairline specification table with live SKU, and `Reviews` integrated with WooCommerce reviews or native WordPress comments).

### Interactive Product SKU Experience
- **Live SKU Badges & 1-Click Copy:** Displays monospace SKU codes with accessible 1-click **Copy SKU** and **Copy SKU Link (`?sku=...`)** buttons plus live stock status badges (`In stock`, `Only X left`, `Out of stock`) on WooCommerce product cards, single product pages, and standalone showcase cards.
- **Interactive Variant SKU Chips:** Switch product finishes/sizes right on the card or single product spec panel to dynamically update SKU, price, stock status, active gallery photo, copy button, and WooCommerce variation dropdowns — powered by deferred vanilla JavaScript (zero jQuery).
- **Customizer Control:** Toggle interactive Product SKU badges anytime under **Appearance → Customize → Home Sections → Show or hide sections**.

### Liquid Glass & Customizer Controls
Customize the entire storefront palette live under **Appearance → Customize → Home Sections → Colours & Liquid Glass**:
- **6 Curated Flat Liquid Glass Presets (Bright White → 3% Tint):**
  - **Bright Violet Mist** (White `#FFFFFF` → Purple `#6D28D9` at `3%` opacity — default)
  - **Ocean Mist** (White `#FFFFFF` → Cobalt `#0284C7` at `3%` opacity)
  - **Blossom Glass** (White `#FFFFFF` → Rose `#BE185D` at `3%` opacity)
  - **Warm Sand** (White `#FFFFFF` → Amber `#B45309` at `3%` opacity)
  - **Forest Dew** (White `#FFFFFF` → Teal `#0F766E` at `3%` opacity)
  - **Custom Liquid Glass** (full colour control)
- **Fine-Grained Glass Tuning:** Frosted surface tint colour, ambient tint 1 & 2 colours, surface opacity slider (`45%–95%`), and sticky header backdrop blur slider (`0–28px`).
- **Brand & Storefront Controls:** Primary accent colour (with auto-derived darker hover shade), top announcement bar text, editable Hero copy/CTA, and individual visibility toggles for Categories, Featured Products, Interactive Product SKUs, Promo Cards, Trust Bar, and Latest Posts.

### Mobile-First Compact Navigation & Accessibility
- **Single-Row Sticky Mobile Header:** Compact bar featuring brand logo + icon triggers for Search dropdown, Account, Cart (with live AJAX count badge), and Menu toggle.
- **Keyboard Focus Management:** `tabindex="-1"` on `<main>` landmarks, mobile navigation `Tab`/`Shift+Tab` focus trap, `Escape` focus restore, and outside-click dismissal.
- **Separated Category Tabs:** Category navigation sits cleanly below the sticky header for distraction-free scrolling.

### Storefront, WooCommerce & WordPress Block Readiness
- **Standalone or WooCommerce:** Works cleanly out of the box with or without WooCommerce (includes product gallery zoom, lightbox, slider, AJAX cart fragments, and semantic CSS Grid storefront wrappers).
- **Reading Settings & Theme Unit Test Ready:** `front-page.php` honors **Settings → Reading** with full main-query pagination, `(Untitled)` fallback titles, clickable localized dates, sticky post badges, `.entry-content` float clearing (`display: flow-root`), and `languages/senja-store.pot`.
- **Native WordPress Support:** Built-in `starter-content`, `custom-header`, `wp-block-styles`, `editor-styles` (`assets/css/editor-style.css`), `theme.json`, semantic presentational breadcrumbs (`inc/breadcrumbs.php`), flat Liquid Glass block styles (`core/group`, `core/button`), and 3 bundled block patterns (`Hero`, `Promo Cards`, `Trust Bar`).

### Performance, Core Web Vitals & Accessibility
- **Self-Hosted Variable Fonts:** Local `Fraunces` and `Plus Jakarta Sans` WOFF2 fonts (SIL OFL 1.1) with `font-display: optional` and preload — zero third-party font requests, 0 CLS, GDPR-ready.
- **Optimized Delivery:** LCP hero/featured image preloading with `fetchpriority="high"`, WebP `<picture>` with JPEG fallback, minified CSS/JS loaded with native `defer`, `content-visibility: auto` for offscreen sections, GPU-composited ambient wash, and zero jQuery.

## Optional Companion Plugin (`companion-for-senja-store` v1.2.3)

To keep the theme lightweight and 100% compliant with **WordPress.org Theme Directory** guidelines (0 REQUIRED, 0 WARNING, 0 RECOMMENDED in `Theme Check`), site-functionality SEO features live in the standalone **Companion for Senja Store** plugin (source on the [`companion-plugin`](https://github.com/arramuse-lab/SenjaStore-WordPressTheme/tree/companion-plugin) branch):

- **Connected Technical SEO & Schema.org `@graph` JSON-LD:** Meta descriptions, non-singular canonicals, `wp_robots` (`noindex, follow` on search & 404), Open Graph / Twitter Cards, Schema.org `@graph` (`Organization`/`OnlineStore`, `WebSite`, `BreadcrumbList`, `BlogPosting`, `WebPage`, `CollectionPage`), and **5-Plugin Auto-Yield** (Yoast SEO, Rank Math, AIOSEO, SEOPress, The SEO Framework).
- **WooCommerce Product SKU Search & Variant Schema (`includes/sku-search.php`):** Enables searching WooCommerce products and variations directly by SKU (`?s=SNJ-CND-200`) using native WooCommerce data stores, and enriches WooCommerce JSON-LD with `sku`, `mpn`, `hasVariant` variation offers, `itemCondition`, and `MerchantReturnPolicy` for Google Rich Results.
- **Module Switches & Example Content Importer (`Appearance → Senja Store Importer`):** Turn individual modules (SEO, Product SKU Search, Agentic Browsing, Head Cleanup) on/off and upload/import `.json` content examples (including product SKUs) with duplicate protection.
- **Agentic Browsing & Head Cleanup:** Dynamic `/llms.txt` (including product SKUs, yielding to physical files), `/.well-known/ard.json`, Declarative & Imperative WebMCP, and WordPress 6.4+ aware head/emoji cleanup.

## Installation

### 1. Install the Theme (`senja-store.zip`)
1. Download [`senja-store.zip`](https://github.com/arramuse-lab/SenjaStore-WordPressTheme/raw/releases/v1.2.3/senja-store.zip) from the [v1.2.3 Release](https://github.com/arramuse-lab/SenjaStore-WordPressTheme/releases/tag/v1.2.3).
2. In WordPress Admin, go to **Appearance → Themes → Add New → Upload Theme**, select `senja-store.zip`, and click **Install Now → Activate**.
3. Open **Appearance → Customize → Home Sections** to configure your Liquid Glass palette, hero banner, and interactive Product SKU display.

### 2. Install the Companion Plugin (Optional)
1. Download [`companion-for-senja-store.zip`](https://github.com/arramuse-lab/SenjaStore-WordPressTheme/raw/releases/v1.2.3/companion-for-senja-store.zip).
2. In WordPress Admin, go to **Plugins → Add New → Upload Plugin**, upload `companion-for-senja-store.zip`, and activate it.
3. Visit **Appearance → Senja Store Importer** to import starter content and toggle SEO, Product SKU Search, Agentic Browsing, or head cleanup modules.

## Repository Branches

| Branch | Contents |
| --- | --- |
| [`main`](https://github.com/arramuse-lab/SenjaStore-WordPressTheme/tree/main) | WordPress.org-compliant `senja-store` theme (`v1.2.3`) |
| [`companion-plugin`](https://github.com/arramuse-lab/SenjaStore-WordPressTheme/tree/companion-plugin) | Standalone `companion-for-senja-store` plugin (`v1.2.3`) |
| [`releases`](https://github.com/arramuse-lab/SenjaStore-WordPressTheme/tree/releases) | Pre-packaged `.zip` downloads and `SHA256SUMS.txt` |
| [`gh-pages`](https://github.com/arramuse-lab/SenjaStore-WordPressTheme/tree/gh-pages) | Live static storefront demo and WordPress Playground blueprints |

## Compatibility & Standards

- **WordPress:** 6.4 – 7.1+ (WordPress.org Theme Directory compliant)
- **PHP:** 7.4 – 8.3+
- **WooCommerce:** Optional (full storefront & product schema compatibility)
- **License:** [GNU General Public License v2 or later](LICENSE) (`GPLv2 or later`)

## Short Description

**Senja Store** is a flat square architectural WordPress storefront theme with bright white-to-3%-purple Liquid Glass styling, Shopee-style photo slideshows, interactive Product SKUs, and full WooCommerce support.

