<?php

/**
 * BellBee bootstrap pipeline.
 *
 * This file is the single place responsible for taking the theme
 * from "files on disk" to "a booted Application instance". It is
 * required once from functions.php and must remain framework-only:
 * no WordPress hooks are registered here, only the container is
 * built and returned.
 */

declare(strict_types=1);

use BellBee\Foundation\Application;

const BELLBEE_THEME_DIR = __DIR__ . '/..';

// Composer's autoloader also loads app/Support/helpers.php.
require BELLBEE_THEME_DIR . '/vendor/autoload.php';

$app = Application::instance(BELLBEE_THEME_DIR);

if (\PHP_VERSION_ID < 80400) {
    add_action('admin_notices', static function (): void {
        printf(
            '<div class="notice notice-error"><p>%s</p></div>',
            esc_html__(
                'BellBee requires PHP 8.4 or higher. Please ask your host to upgrade PHP.',
                'bellbee'
            )
        );
    });

    return $app;
}

/*
 * Service provider registration/boot is intentionally not wired up
 * yet — Milestone 1 only establishes this pipeline. Later milestones
 * will populate config/providers.php and loop over it here, e.g.:
 *
 *     foreach ($app->config()->get('providers', []) as $providerClass) {
 *         $provider = new $providerClass($app);
 *         $provider->register();
 *         $provider->boot();
 *     }
 */

return $app;
