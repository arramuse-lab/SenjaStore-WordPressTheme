# SenjaStore-WordPressTheme

**Showcase your best products in a storefront that feels like golden hour.**

- 🌐 **Theme Homepage:** https://www.digitaluna.co.id/senja-store/
- ✨ **Live Demo (English / USD):** https://arramuse-lab.github.io/SenjaStore-WordPressTheme/
- 🇮🇩 **Live Demo (Bahasa Indonesia / IDR):** https://arramuse-lab.github.io/SenjaStore-WordPressTheme/id/
- 🧪 **Live WordPress Playground (WP Admin + Customizer):** https://playground.wordpress.net/?blueprint-url=https://arramuse-lab.github.io/SenjaStore-WordPressTheme/blueprint.json
- 🛒 **Live WordPress + WooCommerce Playground:** https://playground.wordpress.net/?blueprint-url=https://arramuse-lab.github.io/SenjaStore-WordPressTheme/blueprint-woo.json
- 📦 **Latest Release (`v1.3.2`):** https://github.com/arramuse-lab/SenjaStore-WordPressTheme/releases/tag/v1.3.2

<img alt="Senja WordPress theme" src="demo.png">

## Theme Description

**Senja Store** is a fast, lightweight, WordPress.org-compliant storefront theme crafted with warm editorial typography, live **Color Picker** & **Rounded Corner** theme settings, and an optional **Liquid Glass** surface mode. Built for both WooCommerce shops and editorial blogs, it pairs a compact mobile-first header, monochrome SVG icons, SEO-friendly storefront block patterns, and self-hosted variable typography with zero jQuery overhead.

## What’s Included in v1.3.2

### Color Picker, Rounded Corners & Liquid Glass Theme Settings
Customize the entire storefront live (instant `postMessage` preview, zero jQuery) under **Appearance → Customize → Home Sections → Colours, Corners & Liquid Glass**:
- **Curated Colour Palettes + Full Color Pickers:** Ships with **Ocean Blue & Amber** (`#0B79DF`) as the crisp default palette alongside *Senja Teal & Amber*, *Terracotta Sunset*, *Olive Moss*, *Espresso Clay*, and *Custom Colours*, plus individual **Primary**, **Accent**, and **Canvas Background** colour pickers with auto-derived dark hover & footer shades.
- **Rounded Theme Picker (`Corner roundness`):** Switch global radii across cards, hero panels, buttons, inputs, pills, and thumbnails between **Sharp (`0px`)**, **Subtle (`8px`, default)**, **Balanced (`14px`)**, **Soft (`20px`)**, and **Pill (`28px`)**.
- **Liquid Glass Master Toggle & Presets:** Toggle **Enable Liquid Glass surfaces** ON for frosted glass + ambient gradient mesh (**Ocean Mist** default plus *Senja*, *Blossom Glass*, *Twilight Glass*, *Forest Dew*, and *Custom*, with tint, glow 1 & 2, opacity `45%–95%`, and blur `0–28px`) or OFF for crisp solid editorial surfaces with zero `backdrop-filter` overhead and peak Core Web Vitals.

### E-Commerce SEO Core Pillars & Block Patterns
Designed to pair cleanly with WooCommerce and the companion SEO plugin (`Digitaluna-SEO-Commerce`) while keeping the theme 100% WordPress.org Theme Directory compliant:
- **6 Bundled Block Patterns:** `Hero`, `Promo Cards`, `Trust Bar`, **Product Specifications** (`senja-store/product-specs`), **Product & Shipping FAQ** (`senja-store/product-faq`), and **Local Store & Pickup Info** (`senja-store/local-store-info`).
- **On-Screen Storefront Clarity:** Styled WooCommerce single-product pricing, sale strikethroughs, in-stock/out-of-stock badges, variation tables, specification tables, and accessible `<details>` FAQ accordions that match Merchant Listings / Product Schema output.
- **Monochrome Inline SVGs:** Unified 24×24 SVG icon set (`senja_store_icon()`) replacing mixed emoji/Unicode icons across header and trust bar.

### Performance, Core Web Vitals & Accessibility
- **Self-Hosted Variable Fonts:** Local `Fraunces` and `Plus Jakarta Sans` WOFF2 fonts (SIL OFL 1.1 with bundled `OFL.txt` license files) with `font-display: optional` and preload — zero third-party font requests, 0 CLS, GDPR-ready.
- **Optimized Delivery:** LCP hero/featured image preloading with `fetchpriority="high"`, WebP `<picture>` with JPEG fallback, minified CSS/JS loaded with native `defer`, `content-visibility: auto` for offscreen sections, and zero jQuery.
- **Accessible by Default:** WCAG AA colour contrast, skip-to-content link, semantic landmarks, single `<h1>` per view, mobile menu focus trap, and keyboard focus management.

## Optional Companion Plugin (`Digitaluna-SEO-Commerce` / `senja-store-companion`)

To keep the theme lightweight and 100% compliant with **WordPress.org Theme Directory** guidelines, plugin-territory SEO features live outside the theme:
- **Product Structured Data & Merchant Feeds:** ProductGroup variants, `MerchantReturnPolicy`, `OfferShippingDetails`, GTIN/MPN/Brand, XML sitemaps, and crawl control (`Digitaluna-SEO-Commerce`).
- **Starter Importer & Agentic Endpoints:** Available on the [`companion-plugin`](https://github.com/arramuse-lab/SenjaStore-WordPressTheme/tree/companion-plugin) branch.

## Installation

### 1. Install the Theme (`senja-store.zip`)
1. Download [`senja-store.zip`](https://github.com/arramuse-lab/SenjaStore-WordPressTheme/raw/releases/v1.3.2/senja-store.zip) from the [v1.3.2 Release](https://github.com/arramuse-lab/SenjaStore-WordPressTheme/releases/tag/v1.3.2).
2. In WordPress Admin, go to **Appearance → Themes → Add New → Upload Theme**, select `senja-store.zip`, and click **Install Now → Activate**.
3. Open **Appearance → Customize → Home Sections → Colours, Corners & Liquid Glass** to configure your palette, corner roundness, and Liquid Glass toggle.

## Repository Branches

| Branch | Contents |
| --- | --- |
| [`main`](https://github.com/arramuse-lab/SenjaStore-WordPressTheme/tree/main) | WordPress.org-compliant `senja-store` theme (`v1.3.2`) |
| [`companion-plugin`](https://github.com/arramuse-lab/SenjaStore-WordPressTheme/tree/companion-plugin) | Standalone `senja-store-companion` plugin (`v1.0.0`) |
| [`releases`](https://github.com/arramuse-lab/SenjaStore-WordPressTheme/tree/releases) | Pre-packaged `.zip` downloads and `SHA256SUMS.txt` |
| [`gh-pages`](https://github.com/arramuse-lab/SenjaStore-WordPressTheme/tree/gh-pages) | Live static storefront demo and WordPress Playground blueprints |

## Compatibility & Standards

- **WordPress:** 6.4 – 7.2+ (WordPress.org Theme Directory compliant)
- **PHP:** 7.4 – 8.3+
- **WooCommerce:** Optional (full storefront & product schema compatibility)
- **License:** [GNU General Public License v2 or later](LICENSE) (`GPLv2 or later`)

## Short Description

**Senja Store** is a fast, editorial WordPress & WooCommerce theme with live Color Picker, Rounded Corner presets, optional Liquid Glass surfaces, and SEO-ready storefront patterns.
