<?php

declare(strict_types=1);

namespace BellBee\Foundation;

use BellBee\Config\Repository;
use BellBee\Hooks\HookLoader;
use BellBee\Providers\ServiceProvider;

/**
 * The central application object.
 *
 * `Application` is the single entry point through which the rest of
 * the theme accesses configuration, the service container, and the
 * service provider lifecycle. It owns a {@see Container} instance
 * rather than being one itself — `bind()`/`make()`/`has()` below are
 * thin, backwards-compatible delegating methods kept from Milestone
 * 1 so existing call sites do not need to change.
 *
 * Boot order, once {@see self::boot()} is called:
 *
 * 1. Every provider listed in `config('providers')` is instantiated
 *    and its `register()` method is called (bindings only, no
 *    side effects).
 * 2. Once every provider has registered, `boot()` is called on each
 *    in the same order (side effects, e.g. attaching hook
 *    registrars to the {@see HookLoader}).
 * 3. The `HookLoader` bound in the container is loaded, attaching
 *    every collected registrar to WordPress.
 *
 * @final
 */
final class Application
{
    private static ?self $instance = null;

    private readonly string $basePath;

    private readonly Repository $config;

    private readonly Container $container;

    private bool $booted = false;

    private function __construct(string $basePath)
    {
        $this->basePath  = rtrim($basePath, '/\\');
        $this->config    = Repository::fromDirectory($this->basePath . '/config');
        $this->container = new Container();

        $this->container->instance(self::class, $this);
        $this->container->instance(Container::class, $this->container);
        $this->container->instance(Repository::class, $this->config);
        $this->container->singleton(HookLoader::class);
    }

    /**
     * Boot (or retrieve) the single application instance.
     *
     * The base path defaults to the theme root — two directories up
     * from this file (`app/Foundation/Application.php`).
     */
    public static function instance(?string $basePath = null): self
    {
        if (self::$instance === null) {
            self::$instance = new self($basePath ?? \dirname(__DIR__, 2));
        }

        return self::$instance;
    }

    /**
     * Reset the singleton. Intended for use in tests only.
     *
     * @internal
     */
    public static function flush(): void
    {
        self::$instance = null;
    }

    public function basePath(string $path = ''): string
    {
        return $path === ''
            ? $this->basePath
            : $this->basePath . '/' . ltrim($path, '/\\');
    }

    public function config(): Repository
    {
        return $this->config;
    }

    public function container(): Container
    {
        return $this->container;
    }

    public function isBooted(): bool
    {
        return $this->booted;
    }

    /**
     * Register and boot every configured service provider, then
     * flush the collected hooks into WordPress.
     *
     * Safe to call more than once — every call after the first is a
     * no-op, since providers must never register or boot twice.
     */
    public function boot(): self
    {
        if ($this->booted) {
            return $this;
        }

        $providers = $this->resolveProviders();

        foreach ($providers as $provider) {
            $provider->register();
        }

        foreach ($providers as $provider) {
            $provider->boot();
        }

        $this->container->make(HookLoader::class)->load();

        $this->booted = true;

        return $this;
    }

    /**
     * Bind a resolved singleton instance into the container.
     *
     * @template T of object
     * @param class-string<T> $abstract
     * @param T                $concrete
     *
     * @deprecated Use {@see self::container()}'s `instance()` directly. Kept for
     *             Milestone 1 backwards compatibility.
     */
    public function bind(string $abstract, object $concrete): void
    {
        $this->container->instance($abstract, $concrete);
    }

    /**
     * Resolve a binding, autowiring it if nothing was explicitly bound.
     *
     * @template T of object
     * @param class-string<T> $abstract
     * @return T
     */
    public function make(string $abstract): object
    {
        return $this->container->make($abstract);
    }

    public function has(string $abstract): bool
    {
        return $this->container->has($abstract);
    }

    /**
     * Instantiate every provider class-string listed in
     * `config('providers')`, injecting them via the container so
     * their own constructor dependencies (if any) are resolved too.
     *
     * @return list<ServiceProvider>
     */
    private function resolveProviders(): array
    {
        /** @var list<class-string<ServiceProvider>> $providerClasses */
        $providerClasses = $this->config->get('providers', []);

        return array_map(
            fn (string $providerClass): ServiceProvider => new $providerClass($this),
            $providerClasses
        );
    }
}
