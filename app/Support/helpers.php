<?php

declare(strict_types=1);

use BellBee\Foundation\Application;

/**
 * Global helper functions.
 *
 * Kept deliberately small. Only add a global function here when it
 * is used across template files where importing a class would be
 * impractical (templates are plain PHP, not namespaced classes).
 */

if (!function_exists('bellbee')) {
    /**
     * Access the application container, or a config value from it.
     *
     * @example bellbee() // Application instance
     * @example bellbee('app.name') // 'BellBee'
     */
    function bellbee(?string $configKey = null): Application|string|int|float|bool|array|null
    {
        $app = Application::instance();

        return $configKey === null ? $app : $app->config()->get($configKey);
    }
}
