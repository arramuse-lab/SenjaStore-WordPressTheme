# DESIGN.md — Senja Store

## 1. Aesthetic Point of View
- **Reference World**: Architectural Swiss gallery & modern flagship retail vitrine — flat `0px` sharp square geometry with luminous bright-white to subtle 3%-opacity violet Liquid Glass panels (`rgba(109, 40, 217, 0.03)`), hairline `1px` structural dividers, and zero rounded pill corners or puffy drop shadows.
- **Surface Polarity**: Bright Luminous White default (`#ffffff` canvas gliding into `3%` violet liquid-glass wash `rgba(109, 40, 217, 0.03)` / `#faf8ff`), crisp `#ffffff` flat glass cards with `inset 0 1px 0 rgba(255, 255, 255, 0.96)` top specular sheen, and frosted sticky navigation chrome.
- **Density**: Balanced Editorial & Storefront — generous gallery breathing room on hero and journal sections paired with sharp, compact `0px` square SKU bars, specification tables, and photo thumbnail rails.

## 2. Color Tokens (95% Luminous White & 3% Violet Tint / 5% Accent)
- `--senja-bg`: `#ffffff` — Primary pure luminous white background
- `--senja-surface`: `#ffffff` — Flat liquid glass panels & specification sheets
- `--senja-glass-tint-3`: `rgba(109, 40, 217, 0.03)` — Bright white-to-purple 3% opacity liquid glass tint
- `--senja-mesh-base-end`: `#faf8ff` — Ultra-light bright violet-white floor (~3% violet over white)
- `--senja-ink`: `#18181b` — Primary ink (`17.72:1` AAA on `#ffffff`, `17.06:1` AAA on `#fbfaff`)
- `--senja-muted`: `#52525b` — Secondary copy & metadata (`7.73:1` AAA on `#ffffff`)
- `--senja-border`: `rgba(109, 40, 217, 0.14)` — Crisp `1px` architectural hairline dividers
- `--senja-primary`: `#5b21b6` — Refined deep violet primary action (`8.98:1` AAA with `#ffffff`)
- `--senja-primary-dark`: `#4c1d95` — Hover & active plum-violet (`10.95:1` AAA with `#ffffff`)
- `--senja-accent`: `#6d28d9` — Subtle highlight & active tab rule (`7.10:1` AAA with `#ffffff`)

## 3. Typography & Optical Rules
- **Display Font**: `Fraunces` (self-hosted WOFF2), weight `700`, optical tracking `-0.03em` on hero H1, tight leading `1.06`–`1.2`, `text-wrap: balance`.
- **Body / UI Font**: `Plus Jakarta Sans` (self-hosted WOFF2), weights `400/600/700`, prose measure capped at `64ch`, leading `1.6`, `text-wrap: pretty`.
- **Monospace Font**: `ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace` for SKU codes, photo slide counters, and keyboard caps; `font-variant-numeric: tabular-nums` enforced on all prices, ratings, stock counts, cart counters, and timers.

## 4. Spatial Grid & Geometry
- **Max Container**: `1280px` (`80rem`) storefront shell and `1200px` single-page content container with `20px` responsive gutters.
- **Primary Layout Motif**: Flat `0px` sharp square containers, asymmetric `1.1fr / 0.9fr` hero split, 4-column product catalog grid, `1fr / 1.05fr` single-product gallery + summary split, and `1px` hairlined specification tables inside accessible `Description / Details / Reviews` tabs.
- **Corner Radius Scale**: Strictly `0px` (`--senja-radius: 0px`, `--senja-radius-lg: 0px`) across all cards, buttons, inputs, chips, badges, photos, thumbnails, tabs, and overlays.

## 5. Motion & Affordances
- **Curve & Timing**: `cubic-bezier(0.22, 1, 0.36, 1)` — `160ms` micro controls, `220ms` card border/surface shift; compositor-safe explicit properties only (zero `transition: all`).
- **Interactive States**: Crisp flat border darkening & `3%` violet tint shift on hover, `:active` tactile press (`translateY(1px)`), `3px` high-contrast `:focus-visible` outline (`2px` offset), `>= 44x44px` touch targets, and full `@media (prefers-reduced-motion: reduce)` guard.

## 6. Anti-Patterns Specific to This Brand
- Never reintroduce rounded pill corners (`border-radius > 0`), circular avatars/buttons, or heavy blurred drop shadows.
- Never use loud saturated AI neon purple-pink gradients (`#6366f1`, `#8b5cf6`, `#a855f7`, `#ec4899`); keep the violet ambient wash strictly luminous and ultra-subtle at `3%` opacity (`rgba(109, 40, 217, 0.03)`).
- Never stack `backdrop-filter: blur(...)` across content cards or product panels; reserve backdrop blur exclusively for the sticky navigation bar `.site-header`.
