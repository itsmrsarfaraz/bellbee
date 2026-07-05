<?php

/**
 * BellBee bootstrap pipeline.
 *
 * The only file allowed to do procedural work before the framework
 * exists: load the Composer autoloader, guard the minimum PHP
 * version, and hand off to `BellBee\Foundation\Bootstrap::start()`
 * for everything else (container, config, providers, hooks). No
 * WordPress hooks are registered directly in this file.
 *
 * Flow: functions.php -> bootstrap/bootstrap.php -> Bootstrap::start()
 *       -> Application -> Container -> Configuration -> Service
 *       Providers -> Hook Registration -> ready for WordPress.
 */

declare(strict_types=1);

use BellBee\Foundation\Bootstrap;

const BELLBEE_THEME_DIR = __DIR__ . '/..';

// Composer's autoloader also loads app/Support/helpers.php.
require BELLBEE_THEME_DIR . '/vendor/autoload.php';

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

    // The framework itself requires 8.4 language features (readonly,
    // enums, etc.), so it cannot be booted on an older runtime.
    return null;
}

return Bootstrap::start(BELLBEE_THEME_DIR);
