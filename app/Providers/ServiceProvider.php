<?php

declare(strict_types=1);

namespace BellBee\Providers;

use BellBee\Foundation\Application;

/**
 * Base contract for all service providers.
 *
 * A service provider is the unit through which a discrete piece of
 * functionality (assets, security, performance, integrations, ...)
 * registers its bindings and, once every provider has registered,
 * boots itself (e.g. attaches WordPress hooks).
 *
 * No concrete providers are registered in Milestone 1 — this class
 * only establishes the pattern that later milestones build on.
 */
abstract class ServiceProvider
{
    public function __construct(protected readonly Application $app)
    {
    }

    /**
     * Bind services into the application container.
     *
     * Called for every provider before any provider is booted.
     */
    public function register(): void
    {
        // Intentionally empty by default — override when needed.
    }

    /**
     * Boot the provider (e.g. attach WordPress hooks via a Registrar).
     *
     * Called once every provider has been registered.
     */
    abstract public function boot(): void;
}
