# Roadmap

This roadmap is intentionally coarse-grained and will be refined as
each milestone completes. It exists to communicate sequencing, not
exact dates.

## Milestone 1 — Project Foundation ✅

- Repository structure.
- Composer (PSR-4, PHP 8.4, dev tooling).
- Node/Vite/Tailwind/Alpine build pipeline.
- Dev tooling: PHPStan, PHP-CS-Fixer, ESLint, Prettier, Stylelint,
  EditorConfig.
- Bootstrap pipeline (`bootstrap/app.php` → `Application` singleton).
- Valid WordPress theme metadata (`style.css`, `index.php`,
  minimal `functions.php`).
- Baseline documentation (this set of docs).

## Milestone 2 — Core Framework & Bootstrap ✅ (current)

- `Foundation\Container` — DI container (transient/singleton
  bindings, instance registration, interface binding, autowiring,
  circular-dependency detection).
- `Foundation\Bootstrap` — testable object-oriented boot sequence;
  `bootstrap/bootstrap.php` now only handles the autoloader + PHP
  version guard before delegating to it.
- `Application::boot()` — two-phase provider lifecycle
  (register-all-then-boot-all), idempotent.
- `Hooks\HookLoader` + `ActionRegistrar`/`FilterRegistrar` —
  centralized, unit-testable hook registration; nothing calls
  `add_action()`/`add_filter()` directly anymore.
- `Providers\ThemeServiceProvider` + `Core\Theme` — reference
  provider proving the full register → boot → hook pipeline, with
  no theme functionality attached yet.
- `config/providers.php` — the ordered provider registry
  `Application::boot()` resolves.
- Migrated the frontend build to **Tailwind CSS v4**: CSS-first
  configuration (`@import "tailwindcss"`, `@theme`, `@plugin`,
  `@custom-variant` in `resources/css/app.css`) via the
  `@tailwindcss/vite` plugin, replacing `tailwind.config.js` and the
  PostCSS/autoprefixer pipeline.
- Unit tests for the container, hook loader, and application boot
  lifecycle — all runnable without WordPress loaded.

Still no theme functionality (menus, widgets, customizer, block
editor support, enqueueing, WooCommerce, page builders, starter
templates) — by design; this milestone is the framework those
features will plug into.

## Milestone 3 — Theme Support & Assets (planned)

- `Theme` provider extended with `add_theme_support()` calls
  (title-tag, post-thumbnails, html5, custom-logo, editor-styles,
  wide/full alignment, etc.), registered via `ActionRegistrar` on
  `after_setup_theme`.
- Navigation menu registration.
- `theme.json` for block-editor color/typography/spacing presets.
- Widget area registration.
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

## Recommendations Before Starting Milestone 3

1. Decide on the exact set of `add_theme_support()` features for
   v1 (full-site-editing posture in particular — block theme vs.
   hybrid theme affects the `templates/` structure significantly).
2. Confirm the minimum WordPress version target (`style.css`
   currently states 6.5) against the block-editor features actually
   needed.
3. Decide whether `theme.json` should be authored by hand or
   generated from `config/` at build time — this affects the
   `Config` architecture introduced in Milestone 1.
4. Decide the first `Registrar` a real provider will push — e.g.
   `ActionRegistrar('after_setup_theme', ...)` in a future
   `ThemeSupportProvider` — since Milestone 2's `HookLoader` is
   proven but has never carried a live WordPress hook yet.
