# Architecture

## Bootstrap Flow

```text
functions.php
    └── require bootstrap/app.php
            ├── require vendor/autoload.php   (Composer: PSR-4 + helpers.php)
            ├── Application::instance()       (builds the container, loads config/*)
            └── (later milestones) register + boot service providers
```

`functions.php` and `index.php` are intentionally minimal. They exist
only because WordPress requires them; all real logic lives under
`app/`, autoloaded via Composer under the `BellBee\` namespace.

## The Application Container

`BellBee\Foundation\Application` is a singleton that:

- Knows the theme's base path (`basePath()`).
- Owns a `Config\Repository` built from every file in `config/`.
- Provides a minimal `bind()`/`make()`/`has()` API so later
  milestones can register and resolve services without reaching for
  a full DI container dependency.

It deliberately does **not** know anything about WordPress hooks,
templates, or assets — those concerns are layered on top via service
providers.

## Service Providers

`BellBee\Providers\ServiceProvider` is the base class every feature
module extends. A provider has two phases:

1. `register()` — bind services into the `Application` container.
   No side effects, no WordPress calls.
2. `boot()` — now that every provider has registered, do the actual
   work (typically: instantiate one or more `Hooks\Registrar`
   implementations and call `register()` on them).

This two-phase split means a provider can safely depend on bindings
made by another provider, regardless of load order.

## Hook Registrars

`BellBee\Hooks\Registrar` is a one-method interface
(`register(): void`) that wraps `add_action`/`add_filter` calls.
Keeping WordPress's global hook API behind this interface means:

- Hook registration is discoverable (grep for `implements Registrar`).
- Registrars are easy to unit test in isolation.
- A provider can register multiple small registrars instead of one
  large class that does everything.

## Configuration

`BellBee\Config\Repository::fromDirectory()` loads every `*.php` file
in `config/` (each must `return` an array) and namespaces it by
filename. `config/app.php`'s `name` key is read as `app.name`. Access
it via the container:

```php
BellBee\Foundation\Application::instance()->config()->get('app.name');

// or, using the global helper:
bellbee('app.name');
```

## Why No Theme Functionality Yet?

Milestone 1 exists purely to prove the bootstrap pipeline, autoload
configuration, and build tooling work end-to-end before any theme
functionality (menus, widgets, the customizer, block editor support,
WooCommerce, page-builder compatibility, starter templates) is
layered on top in later milestones. Each of those will get its own
`Providers/*Provider.php` + `Hooks/*Registrar.php` pair, following
the pattern established here.
