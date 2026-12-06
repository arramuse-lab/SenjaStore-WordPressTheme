# DESIGN.md — Senja Store

## 1. Aesthetic Point of View
- **Reference World**: iOS-inspired crystal-clear Liquid Glass storefront modeled after Flash SEO (`arramuse-lab/FlashSEO-WorpressTheme`) — crisp `4px`–`5px` architectural rectangular geometry, frosted white crystal glass panels floating over a luminous cool `#edf0f5` canvas with soft 4-quadrant sky-blue, blush-pink, fresh-mint, and cyan ambient light refraction, paired with vibrant electric Azure Blue actions.
- **Surface Polarity**: Cool Luminous Crystal Light (`#edf0f5` canvas with pastel ambient refraction, translucent white `linear-gradient(148deg, rgba(255,255,255,0.78) 0%, rgba(255,255,255,0.56) 58%, rgba(255,255,255,0.72) 100%)` Liquid Glass cards, high-contrast `#0f172a` ink, and a deep azure-navy signature accent banner).
- **Density**: Balanced Storefront & Editorial — airy crystal header and dynamic multi-slide New Collection hero paired with structured 4-column product catalog cards, compact SKU bars, and 3-column editorial journal cards.

## 2. Color Tokens (90% Cool Crystal Glass & Canvas / 10% Electric Azure Accent)
- `--senja-bg`: `#edf0f5` — Cool luminous alabaster-blue canvas
- `--senja-surface`: `#ffffff` — Pure crystal glass base
- `--senja-ink`: `#0f172a` — Deep slate headings (`15.63:1` AAA on `#edf0f5`)
- `--senja-body-ink`: `#334155` — Readable slate body copy (`9.06:1` AAA on `#edf0f5`)
- `--senja-muted`: `#475569` — Secondary metadata & captions (`7.00:1` AAA on light glass)
- `--senja-border`: `rgba(15, 23, 42, 0.08)` — Subtle hairline structural dividers
- `--senja-primary`: `#0066dc` — Vibrant FlashSEO electric azure primary (`5.34:1` AA with `#ffffff`)
- `--senja-primary-dark`: `#0056cc` — Active & hover azure (`6.56:1` AA with `#ffffff`, `6.06:1` on light glass)
- `--senja-mesh-1`: `rgba(0, 122, 255, 0.14)` — Top-left sky-blue ambient refraction
- `--senja-mesh-2`: `rgba(236, 72, 153, 0.10)` — Top-right blush-pink ambient refraction
- `--senja-mesh-3`: `rgba(52, 211, 153, 0.10)` — Mid-right mint ambient refraction
- `--senja-mesh-4`: `rgba(56, 189, 248, 0.12)` — Bottom-left cyan ambient refraction

## 3. Typography & Optical Rules
- **Display Font**: `Fraunces` (self-hosted WOFF2), weight `700`, optical tracking `-0.03em` on hero display headlines, leading `1.08`–`1.22`, `text-wrap: balance`.
- **Body / UI Font**: `Plus Jakarta Sans` (self-hosted WOFF2), weights `400/600/700`, prose measure capped at `64ch`, leading `1.6`, `text-wrap: pretty`.
- **Monospace Font**: `ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace` for SKU codes, hero/gallery slide counters, and keyboard caps; `font-variant-numeric: tabular-nums` enforced on all prices, ratings, timers, and counters.

## 4. Spatial Grid & Geometry
- **Max Container**: `1280px` (`80rem`) storefront shell and `1200px` single-page content container with `20px` responsive gutters.
- **Primary Layout Motif**: Dynamic multi-slide `New Collection` hero carousel (`1.1fr / 0.9fr` split with interactive slide tabs, prev/next controls, pause/play toggle, and live autoplay progress), 4-column product catalog grid, asymmetric `1.35fr / 1fr` promo showcase (crystal white + FlashSEO deep-azure banner), 4-column trust bar, 3-column journal grid, and `1fr / 1.05fr` single-product photo slideshow + tabs.
- **Corner Radius Scale**: Crisp FlashSEO architectural rectangles — `--senja-radius: 5px`, `--senja-radius-lg: 5px`, `--senja-radius-control: 4px` (no pill bubbles or large `20px+` radii).

## 5. Motion & Affordances
- **Curve & Timing**: `cubic-bezier(0.22, 1, 0.36, 1)` — `160ms` buttons/chips/tabs, `220ms` card elevation & slide fade, `5000ms` hero slideshow auto-advance (auto-paused on hover, keyboard focus, tab hide, manual toggle, and `prefers-reduced-motion: reduce`).
- **Interactive States**: Crisp azure top-sheen CTA buttons, gentle borderless crystal card hover lift, `:active` tactile press (`translateY(1px)`), `2px` high-contrast `:focus-visible` azure ring (`2px` offset), and `>= 44x44px` touch targets.

## 6. Anti-Patterns Specific to This Brand
- Never reintroduce bubbly `999px` pill buttons or chunky `20px–28px` rounded cards; maintain FlashSEO's sharp `4px`–`5px` rectangular precision.
- Never use AI purple-pink linear gradient slop (`#6366f1`, `#8b5cf6`, `#a855f7`, `#ec4899` linear gradients); keep ambient light refraction soft and radial behind crisp white crystal glass.
- Never stack `backdrop-filter: blur(...)` across every content card; reserve backdrop blur exclusively for the sticky navigation bar `.site-header`.
