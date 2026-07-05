<?php

/**
 * Registered service providers.
 *
 * `Application::boot()` instantiates each of these (in order),
 * calls `register()` on all of them, then calls `boot()` on all of
 * them. Add a provider here once it exists — nothing outside this
 * file needs to change for a new provider to take effect.
 */

declare(strict_types=1);

use BellBee\Providers\ThemeServiceProvider;

return [
    ThemeServiceProvider::class,
];
