<?php

declare(strict_types=1);

namespace BellBee\Hooks;

/**
 * Contract for classes that register WordPress actions/filters.
 *
 * Keeping hook registration behind a small, uniform interface stops
 * `add_action`/`add_filter` calls from leaking into arbitrary
 * classes and templates. Concrete registrars are introduced in the
 * milestone that implements the functionality they wire up.
 */
interface Registrar
{
    /**
     * Attach this registrar's actions and filters to WordPress.
     */
    public function register(): void;
}
