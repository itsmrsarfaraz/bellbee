<?php

declare(strict_types=1);

namespace BellBee\Providers;

use BellBee\Foundation\Application;
use BellBee\Foundation\Container;
use BellBee\Hooks\HookLoader;

/**
 * Base contract for all service providers.
 *
 * A service provider is the unit through which a discrete piece of
 * functionality (assets, security, performance, integrations, ...)
 * registers its bindings and, once every provider has registered,
 * boots itself — typically by pushing one or more
 * {@see \BellBee\Hooks\Registrar} instances onto the shared
 * {@see HookLoader} via {@see self::hooks()}.
 *
 * Providers are resolved by `Application::boot()` in the order they
 * appear in `config('providers')`. Every provider's `register()` is
 * called before any provider's `boot()`, so a provider may safely
 * depend in `boot()` on a binding made by another provider's
 * `register()`, regardless of load order.
 */
abstract class ServiceProvider
{
    public function __construct(protected readonly Application $app)
    {
    }

    /**
     * Bind services into the application container.
     *
     * Called for every provider before any provider is booted. Must
     * not have side effects (no WordPress calls) — only bindings.
     */
    public function register(): void
    {
        // Intentionally empty by default — override when needed.
    }

    /**
     * Boot the provider.
     *
     * Called once every provider has registered. This is where a
     * provider typically resolves its own services from the
     * container and pushes {@see \BellBee\Hooks\Registrar} instances
     * onto {@see self::hooks()}.
     */
    abstract public function boot(): void;

    protected function container(): Container
    {
        return $this->app->container();
    }

    /**
     * The shared hook loader every provider pushes registrars onto.
     * Flushed to WordPress once by `Application::boot()` after every
     * provider has booted.
     */
    protected function hooks(): HookLoader
    {
        return $this->container()->make(HookLoader::class);
    }
}
