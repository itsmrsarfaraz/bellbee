# Coding Standards

## PHP

- **PSR-12**, enforced by PHP-CS-Fixer (`.php-cs-fixer.dist.php`).
- **`declare(strict_types=1);`** at the top of every PHP file.
- **PSR-4 autoloading** under the `BellBee\` namespace, mapped to `app/`.
- **Target PHP 8.4.** Use modern language features where they
  improve clarity:
  - Typed properties and `readonly` for immutable state.
  - Constructor property promotion for simple value objects/services.
  - `enum`s instead of class constants for closed sets of values.
  - `match` instead of multi-branch `switch`.
  - Attributes instead of docblock-only annotations where tooling
    supports it.
  - Nullable types (`?Type`) and union types instead of loose typing.
- **No global functions** except where WordPress requires them
  (template tags used inside `templates/`/`template-parts/`) or the
  small set defined in `app/Support/helpers.php`.
- **Small, focused classes.** If a class needs a "Helpers" or
  "Utils" suffix and keeps growing, split it.
- **No business logic in template files.** Templates call into
  classes/helpers; they don't contain conditionals about business
  rules.
- **Security is not optional:**
  - Sanitize all input (`sanitize_text_field()`, etc.).
  - Escape all output (`esc_html()`, `esc_attr()`, `esc_url()`, ...).
  - Verify nonces for any state-changing request.
  - Never trust `$_GET`/`$_POST`/`$_REQUEST` directly.

## Static Analysis & Testing

- **PHPStan** at level 6 (see `phpstan.neon`), using
  `szepeviktor/phpstan-wordpress` for WordPress core awareness.
  Run: `composer analyse`.
- **PHPUnit** for unit tests under `tests/Unit`. Run: `composer test`.
- New classes in `app/` should be accompanied by a test where
  practical, especially anything without a direct WordPress
  dependency (config loading, value objects, pure logic).

## JavaScript / CSS

- **ESLint** (flat config, `eslint.config.js`) + **Prettier**
  (`.prettierrc.json`) for JavaScript in `resources/js/`.
- **Stylelint** (`.stylelintrc.json`) for CSS in `resources/css/`,
  configured to tolerate Tailwind v4's at-rules (`@import`, `@theme`,
  `@plugin`, `@custom-variant`, `@utility`, etc.).
- Prefer Tailwind utility classes over new custom CSS. Tailwind v4
  is CSS-first: design tokens live in `resources/css/app.css` under
  `@theme`, not in a `tailwind.config.js` (removed in Milestone 2).
  When custom CSS is unavoidable, use the same `@theme` custom
  properties rather than hardcoded values.
- No jQuery unless a specific WordPress/plugin integration requires
  it — Alpine.js covers interactivity needs.

## Naming Conventions

- Classes: `PascalCase`, one class per file, filename matches class
  name (PSR-4).
- Interfaces: `PascalCase`, no `Interface` suffix unless needed for
  disambiguation (e.g. `Registrar`, not `RegistrarInterface`).
- Methods/properties: `camelCase`.
- Config keys: `snake_case`.
- Text domain: always `bellbee` for `__()`/`_e()`/etc.

## Dependency Injection

- Prefer constructor injection with type hints; the container
  autowires anything with no explicit binding, so most classes need
  no `register()` entry at all.
- Bind an interface only when more than one implementation is
  plausible (test doubles count). Don't bind a concrete class to
  itself "just in case" — `bind()`/`singleton()` are for cases where
  the container needs help (interfaces, factory closures), not a
  ceremony every class must go through.
- Prefer `singleton()` for stateless services and anything
  expensive to build; `bind()` (transient) for anything that must
  not be shared across call sites.

## Hook Registration

- Never call `add_action()`/`add_filter()` outside an `ActionRegistrar`/
  `FilterRegistrar`. Push registrars onto `$this->hooks()` from a
  provider's `boot()` method only — never from `register()`.
- One `Registrar` per hook callback. Don't build a single registrar
  that internally calls multiple `add_action()`s — the point is that
  every hook is independently discoverable and testable.

## Internationalization

- No hardcoded user-facing strings — everything goes through
  `__()`, `_e()`, `esc_html__()`, etc. with the `bellbee` text
  domain.
- Strings are extracted into `languages/` once translatable UI
  exists (Milestone 1 has none yet).
