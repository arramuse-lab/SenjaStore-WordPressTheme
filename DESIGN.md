# DESIGN.md — Senja Store

## 1. Aesthetic Point of View
- **Reference World**: Tactile ceramic & homeware storefront monograph paired with precision e-commerce catalog cards (warm natural paper neutrals, calm teal navigation chrome, crisp `1px` structural hairlines, and Shopee-inspired product photo slideshow + tabbed specification rails).
- **Surface Polarity**: Tinted Light default (`#f8faf9` mineral-alabaster canvas with warm golden-hour ambient backdrop mesh, elevated `#ffffff` crisp cards, and translucent frosted sticky navigation bar).
- **Density**: Balanced Product — spacious editorial rhythm on the homepage hero and journal, compact scannable density inside product SKU bars, specification tables, and photo thumbnail rails.

## 2. Color Tokens (90% Neutral / 10% Accent)
- `--senja-bg`: `#f8faf9` — Primary mineral-alabaster page background
- `--senja-surface`: `#ffffff` — Elevated panels, product sheets, and specification tables
- `--senja-mesh-base-start`: `#eef6f3` — Soft recessed surface & ambient tint
- `--senja-ink`: `#1f2937` — Primary ink (`14.0:1` AAA on `#f8faf9`, `14.68:1` AAA on `#ffffff`)
- `--senja-muted`: `#4b5563` — Secondary copy & metadata (`7.21:1` AAA on `#f8faf9`)
- `--senja-border`: `#e5e7eb` — Crisp `1px` structural dividers
- `--senja-primary`: `#0f766e` — Primary interactive teal (`5.47:1` AA with `#ffffff`)
- `--senja-primary-dark`: `#115e59` — Hover, active links & primary dark ink (`7.58:1` AAA with `#ffffff`)
- `--senja-accent`: `#b45309` — Warm amber signal & primary CTA accent (`5.02:1` AA with `#ffffff`)
- `--senja-accent-2`: `#c2410c` — Sale badge & warm sunset secondary highlight (`5.18:1` AA with `#ffffff`)

## 3. Typography & Optical Rules
- **Display Font**: `Fraunces` (self-hosted WOFF2), weight `700`, optical tracking `-0.03em` on hero H1, tight leading `1.06`–`1.2`, `text-wrap: balance`.
- **Body / UI Font**: `Plus Jakarta Sans` (self-hosted WOFF2), weights `400/600/700`, prose measure capped at `64ch`, leading `1.6`, `text-wrap: pretty`.
- **Monospace Font**: `ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace` for SKU codes, photo slide counters, and keyboard caps; `font-variant-numeric: tabular-nums` enforced on all prices, ratings, stock counts, cart counters, and timers.

## 4. Spatial Grid & Geometry
- **Max Container**: `1280px` (`80rem`) storefront shell and `1200px` single-page content container with `20px` responsive gutters.
- **Primary Layout Motif**: Asymmetric `1.1fr / 0.9fr` hero split, 4-column product catalog grid, `1fr / 1.05fr` single-product gallery + summary split, and `1px` hairlined specification tables inside accessible `Deskripsi / Detail / Review` tabs.
- **Corner Radius Scale**: `6px` SKU badges, `12px` inner wells/thumbnails, `20px` (`--senja-radius`) product cards & gallery stages, `28px` (`--senja-radius-lg`) hero/promo frames, `999px` interactive pills.

## 5. Motion & Affordances
- **Curve & Timing**: `cubic-bezier(0.22, 1, 0.36, 1)` — `160ms` micro controls, `220ms` card/panel shifts; compositor-safe explicit properties only (zero `transition: all`).
- **Interactive States**: Subtle hover border/elevation shift, `:active` tactile press (`translateY(1px)`), `3px` high-contrast `:focus-visible` outline (`2px` offset), `>= 44x44px` touch targets, and full `@media (prefers-reduced-motion: reduce)` guard.

## 6. Anti-Patterns Specific to This Brand
- Never use default AI indigo/violet/pink gradients (`#6366f1`, `#7c3aed`, `#a855f7`, `#ec4899`) or decorative glow orbs.
- Never stack `backdrop-filter: blur(...)` across content cards or product panels; reserve backdrop blur exclusively for the sticky navigation bar `.site-header`.
- Never ship unclickable product cards, broken homepage loops, placeholder copy, or decorative emoji crutches (`✨`, `🚀`, `⚡`).
