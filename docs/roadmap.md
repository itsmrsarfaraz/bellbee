# Roadmap

This roadmap is intentionally coarse-grained and will be refined as
each milestone completes. It exists to communicate sequencing, not
exact dates.

## Milestone 1 — Project Foundation ✅ (current)

- Repository structure.
- Composer (PSR-4, PHP 8.4, dev tooling).
- Node/Vite/Tailwind/Alpine build pipeline.
- Dev tooling: PHPStan, PHP-CS-Fixer, ESLint, Prettier, Stylelint,
  EditorConfig.
- Bootstrap pipeline (`bootstrap/app.php` → `Application` singleton).
- Valid WordPress theme metadata (`style.css`, `index.php`,
  minimal `functions.php`).
- Baseline documentation (this set of docs).

No theme functionality (menus, widgets, customizer, block editor
support, enqueueing, WooCommerce, page builders, starter templates)
is implemented yet — by design.

## Milestone 2 — Theme Support & Bootstrapping (planned)

- `Theme` service provider: `add_theme_support()` calls (title-tag,
  post-thumbnails, html5, custom-logo, editor-styles, wide/full
  alignment, etc.).
- Navigation menu registration.
- `theme.json` for block-editor color/typography/spacing presets.
- Widget area registration.

## Milestone 3 — Assets & Performance (planned)

- `Assets` service provider reading Vite's `manifest.json` to
  enqueue hashed CSS/JS with correct dependency graphs.
- Conditional/lazy asset loading.
- Baseline performance toolkit (query count budgets, transient
  caching helpers).

## Milestone 4 — Security Toolkit (planned)

- Centralized sanitization/escaping helpers.
- Hardening defaults (disable file editing, XML-RPC posture, etc.,
  each documented and toggleable).

## Milestone 5 — Builder Compatibility Layer (planned)

- Integration classes ensuring the theme never breaks under
  Elementor, Bricks, Beaver Builder, Divi, Oxygen, or Visual
  Composer.

## Milestone 6 — WooCommerce Integration (planned)

- Template overrides, hook adjustments, and styling for a
  first-class WooCommerce storefront experience.

## Milestone 7 — Starter Site System (planned)

- Demo content and starter templates for common site types.

## Milestone 8 — Official Plugin Ecosystem (planned)

- Companion plugins (Forms, SEO, Analytics, AI Assistant, Portfolio,
  Pricing Tables, Mega Menu, Popup Builder, Testimonials, Advanced
  Search, Performance Toolkit, Image Optimization, Header/Footer
  Builder, Starter Templates, LMS, Membership, Events, Custom Post
  Utilities, Developer Tools) as separate repositories/packages that
  depend on, but never live inside, the core theme.

## Recommendations Before Starting Milestone 2

1. Decide on the exact set of `add_theme_support()` features for
   v1 (full-site-editing posture in particular — block theme vs.
   hybrid theme affects the `templates/` structure significantly).
2. Confirm the minimum WordPress version target (`style.css`
   currently states 6.5) against the block-editor features actually
   needed.
3. Decide whether `theme.json` should be authored by hand or
   generated from `config/` at build time — this affects the
   `Config` architecture introduced in Milestone 1.
