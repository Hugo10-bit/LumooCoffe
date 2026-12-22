# Lumoo Coffee Design System (`DESIGN.md`)

## Brand Identity & Direction
- **Brand:** Lumoo Coffee ("By Light and Warmth")
- **Mode:** Storefront uses **Persuade / Experience** (warm, inviting, appetizing coffee-shop atmosphere); Admin Dashboard uses **Operate** (clean scanability, restrained hierarchy).
- **Anti-Slop Dials:** `ENERGY 2` (warm, expressive display headings paired with calm cream surfaces) / `RHYTHM 2` (editorial split sections alternating with focused menu grids) / `MOTION 1` (subtle, GPU-composited fade transitions and gentle hover elevation; zero wheel hijacking).

## Color Palette (3 Core Colors + 1 Accent)
- **Espresso Dark (Primary Dark):** `#4d3228` / `#382814` (headings on light, dark feature bands, primary buttons)
- **Roasted Mocha (Primary Brand):** `#6D4C41` (active navigation, accents, focus rings)
- **Warm Cream / Parchment (Surface):** `#F5EDD8` / `#FAF9F6` / `#FFFFFF` (page backgrounds and card surfaces)
- **Caramel Amber (Accent):** `#F5C87A` / `#d4a373` (subtle highlight, focus on dark surfaces)
- **Accessible Muted Ink:** `#5c4a3e` on light surfaces (WCAG AA >= 4.5:1), `#f0e4d4` on dark espresso surfaces.

## Typography
- **Display / Section Titles:** `Anton` (bold, compact poster voice matching Lumoo Coffee's physical cafe posters)
- **Body & UI Controls:** `Nunito` (friendly, rounded legibility for coffee descriptions, menus, and forms)
- **Admin UI:** `Outfit` (crisp tabular clarity for catalog tables and stats)
- **Prices & Counters:** `font-variant-numeric: tabular-nums` for aligned price columns.

## Craft & Anti-Slop Principles
- Preserve warm photography and bespoke Lumoo Club illustrations without synthetic overlays or decorative blobs.
- Every interactive element must provide visible `:focus-visible`, `cursor: pointer`, accessible labels, and >= 44px mobile touch targets.
- Keep asset caching fast (`filemtime` versioning), prioritize hero imagery (`fetchpriority="high"`), and lazy-load below-the-fold images (`loading="lazy" decoding="async"`).
