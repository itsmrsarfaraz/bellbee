# Architecture

## Bootstrap Flow

```text
functions.php
    └── require bootstrap/bootstrap.php
            ├── require vendor/autoload.php        (Composer: PSR-4 + helpers.php)
            ├── PHP version guard (>= 8.4)
            └── BellBee\Foundation\Bootstrap::start($basePath)
                    └── Application::instance($basePath)->boot()
                            ├── Container is constructed; Application, Container,
                            │   Repository, and a HookLoader singleton are bound.
                            ├── Every class-string in config('providers') is
                            │   instantiated and register()'d (bindings only).
                            ├── Every provider is then boot()'d (side effects —
                            │   typically pushing Registrar instances onto the
                            │   shared HookLoader).
                            └── HookLoader::load() attaches every collected
                                Registrar to WordPress in one pass.
```

`functions.php` and `index.php` are intentionally minimal. They exist
only because WordPress requires them; all real logic lives under
`app/`, autoloaded via Composer under the `BellBee\` namespace.

`bootstrap/bootstrap.php` is the *only* file allowed to run
procedural code before the framework exists — loading the
autoloader and guarding the PHP version. Everything after that is a
method call on `BellBee\Foundation\Bootstrap`, which is why the
whole boot sequence (Container → Config → Providers → Hooks) is
unit-testable without WordPress loaded at all (see
`tests/Unit/ApplicationBootTest.php`).

## The Service Container

`BellBee\Foundation\Container` is a small, dependency-free DI
container. It supports:

- **Transient bindings** (`bind()`) — a new instance every `make()`.
- **Shared/singleton bindings** (`singleton()`) — built once, reused.
- **Pre-built instances** (`instance()`) — register an object you
  already have (used for `Application`, `Container`, and
  `Config\Repository` themselves).
- **Interface binding** — `bind(Engine::class, V8Engine::class)`
  lets constructor-injected code type-hint the interface while the
  container resolves the concrete class.
- **Autowiring** — a class with no explicit binding is instantiated
  via reflection, recursively resolving its constructor's
  type-hinted dependencies. Scalar parameters fall back to their
  default value (or `null` if nullable); anything else throws a
  `BindingResolutionException` with a specific, actionable message.
- **Circular dependency detection** — resolving `A -> B -> A` throws
  immediately with the full chain, instead of a stack overflow.

## The Application Object

`BellBee\Foundation\Application` is a singleton that *owns* a
`Container` rather than being one. It:

- Knows the theme's base path (`basePath()`).
- Owns the `Config\Repository` built from every file in `config/`.
- Owns the `Container` and exposes it via `container()`.
- Drives the provider lifecycle via `boot()`, which is idempotent —
  calling it twice does not re-register or re-boot providers, and
  does not reload the `HookLoader`.
- Keeps `bind()`/`make()`/`has()` as thin, backwards-compatible
  delegates to the container, so Milestone 1 call sites are
  unaffected.

## Service Providers

`BellBee\Providers\ServiceProvider` is the base class every feature
module extends. A provider has two phases, and every provider's
`register()` runs before any provider's `boot()`:

1. `register()` — bind services into the container. No side effects.
2. `boot()` — now that every provider has registered, resolve
   services and (typically) push `Registrar` instances onto
   `$this->hooks()`.

`BellBee\Providers\ThemeServiceProvider` is Milestone 2's reference
implementation: it binds `Core\Theme` as a singleton built from
config, and resolves it eagerly in `boot()` so a misconfigured
`config/app.php` fails fast at boot time rather than on first
template use. It does not push any `Registrar` yet — there is
nothing to hook into until later milestones add actual theme
features.

## Hook Registration

Nothing in the framework calls `add_action()`/`add_filter()`
directly. Instead:

- `BellBee\Hooks\Registrar` is the one-method contract
  (`register(): void`) both of the below implement.
- `BellBee\Hooks\ActionRegistrar` / `FilterRegistrar` are immutable
  value objects wrapping a single `add_action()`/`add_filter()` call
  (hook, callback, priority, accepted-arg count). They're easy to
  construct and assert against in a unit test without WordPress
  loaded.
- `BellBee\Hooks\HookLoader` collects `Registrar` instances (pushed
  by providers during `boot()`) and attaches every one of them to
  WordPress in a single `load()` call, made once by
  `Application::boot()` after every provider has booted. `load()` is
  idempotent and refuses new registrars once it has run, which
  prevents a hook from silently being registered twice.

## Configuration

`BellBee\Config\Repository::fromDirectory()` loads every `*.php` file
in `config/` (each must `return` an array) and namespaces it by
filename:

- `config/app.php` → `$config->get('app.*')` (name, version, text
  domain, minimum PHP version).
- `config/providers.php` → `$config->get('providers')`, the ordered
  list of provider class-strings `Application::boot()` resolves.

```php
BellBee\Foundation\Application::instance()->config()->get('app.name');

// or, using the global helper:
bellbee('app.name');
```

## Core

`BellBee\Core\Theme` is a small immutable value object (name,
version, text domain) built from config via `Theme::fromConfig()`.
It is the seed of what becomes theme-support registration,
navigation, and customizer wiring in later milestones — kept as a
plain value object now so those additions have a tested home to
extend rather than being bolted onto `Application` itself.

## Error Handling

The container throws `BellBee\Foundation\Exceptions\BindingResolutionException`
for every failure mode (unbound + non-autowirable type, missing
constructor argument, circular dependency), each with a message
naming the exact class/parameter involved. `HookLoader::add()`
throws `\LogicException` if called after `load()`. There is no
blanket try/catch swallowing provider failures — a broken provider
should fail loudly during development rather than silently
degrading; centralizing exceptions here means a future logging
layer only needs one place to hook into.

## Logging

Not implemented yet, by design (see Milestone 2 scope). The
`Container`/`HookLoader`/`Application` boundaries above are the
natural seams a `Psr\Log\LoggerInterface` binding would sit behind
once introduced — likely bound as a singleton in a future
`LoggingServiceProvider` and injected wherever a provider's `boot()`
needs to report a non-fatal issue.

## Why Still No Theme Functionality?

Milestone 2 exists to prove the *framework* — container, provider
lifecycle, hook pipeline, configuration — works end-to-end and is
fully unit-testable without WordPress loaded. Menus, widgets, the
customizer, block editor support, asset enqueueing, WooCommerce, and
page-builder compatibility are still out of scope; each will arrive
as a `Provider` + one or more `Registrar`s following the exact
pattern `ThemeServiceProvider` establishes here.
