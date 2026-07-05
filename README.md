# BellBee

BellBee is not simply a WordPress theme — it's a lightweight,
modular, and highly extensible **theme ecosystem** built for
professional, long-term development on a modern PHP 8.4 codebase.

> **Status:** Core framework stage (Milestone 2). Theme functionality
> has not been implemented yet — see [Roadmap](docs/roadmap.md).

---

## Vision

Most WordPress themes trade long-term maintainability for short-term
convenience: business logic scattered across `functions.php`,
untyped globals, and tight coupling to whichever page builder is
popular this year. BellBee takes the opposite approach:

- **The theme core stays small.** Optional functionality (forms,
  SEO, analytics, mega menus, etc.) belongs in companion plugins,
  not the theme.
- **The architecture is the product.** Object-oriented, PSR-4,
  dependency-injected, and testable from day one.
- **Performance and security are default behaviors**, not
  afterthoughts bolted on later.
- **It never breaks under a page builder.** Elementor, Bricks,
  Beaver Builder, Divi, Oxygen, and Visual Composer are all
  first-class citizens.

## Goals

| Goal            | Approach                                                       |
|-----------------|-----------------------------------------------------------------|
| Lightweight      | No functionality is loaded unless it's actually used            |
| Modular          | Small, focused classes behind clear interfaces                  |
| Scalable         | Service-provider architecture; add features without touching core |
| Secure           | Input sanitized, output escaped, nonces verified — always        |
| Accessible       | WCAG AA minimum across every template                            |
| Modern           | PHP 8.4 (typed properties, readonly, enums, match, attributes)   |
| Developer-friendly | Composer, PSR-4, PHPStan, PHPUnit, clear conventions            |

## Development Philosophy

1. **No spaghetti code, no monolithic files.** If a class is doing
   too much, it gets split.
2. **No business logic in templates.** Templates render; classes
   decide.
3. **No duplicated logic.** Shared behavior lives in one place and
   is reused, not copy-pasted.
4. **No magic.** Every hook, filter, and binding is traceable to the
   class that registers it.
5. **Backwards compatibility matters.** Refactors preserve existing
   public APIs whenever possible.

## Folder Overview

```text
app/                  PSR-4 application code (namespace: BellBee\)
├── Core/             Core value objects (Theme) that later theme wiring builds on
├── Config/           Configuration repository/loading
├── Providers/        Service provider base classes and concrete providers
├── Hooks/            WordPress hook registrar contracts/implementations
├── Assets/           Script/style enqueueing (Vite manifest integration)
├── Security/         Sanitization, escaping, and hardening utilities
├── Performance/      Caching, query, and asset performance utilities
├── Helpers/          Small, focused helper classes (not global functions)
├── Theme/            Theme support, customizer, navigation, etc.
├── Integrations/     WooCommerce and page-builder compatibility layers
├── Support/          Cross-cutting utilities, including global helpers.php
└── Foundation/        The Application container and bootstrap primitives

bootstrap/            The bootstrap pipeline (app.php)
config/                Configuration files, one per concern (app.php, ...)
resources/             Uncompiled frontend source (css/js/images/icons/fonts)
templates/             Block templates (Full Site Editing)
template-parts/        Reusable template partials
patterns/              Block patterns
public/                Compiled build output (Vite) — do not edit by hand
storage/                Runtime-generated files (cache, logs) — gitignored
tests/                  PHPUnit test suite
docs/                   Architecture, coding standards, contributing, roadmap
```

## Local Setup

### Requirements

- PHP 8.4+
- Composer 2.x
- Node.js 18+ and npm
- A local WordPress install (e.g. via `wp-env`, Local, or Valet)

### Install dependencies

```bash
composer install
npm install
```

### Development

```bash
npm run dev        # Vite build in watch mode
composer test       # Run the PHPUnit suite
composer analyse     # Run PHPStan static analysis
composer cs-check    # Check coding standards
```

### Production build

```bash
npm run build
```

Compiled assets are written to `public/build/`, including a
`manifest.json` that the theme's asset manager (introduced in a
later milestone) will read to enqueue the correct hashed filenames.

## Documentation

Further reading lives in [`docs/`](docs/):

- [Architecture](docs/architecture.md)
- [Coding Standards](docs/coding-standards.md)
- [Contributing](docs/contributing.md)
- [Roadmap](docs/roadmap.md)

## License

GPL-2.0-or-later. See [LICENSE](LICENSE).
