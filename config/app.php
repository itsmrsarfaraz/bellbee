<?php

/**
 * Core application configuration.
 *
 * Additional config files can be added to this directory — each one
 * is auto-loaded by BellBee\Config\Repository and namespaced by its
 * filename (e.g. `config/assets.php` becomes `$config->get('assets.*')`).
 */

declare(strict_types=1);

return [
    'name'        => 'BellBee',
    'version'     => '0.1.0',
    'text_domain' => 'bellbee',

    /*
     * Minimum PHP version required by the theme. Enforced in
     * bootstrap/app.php before any further code executes.
     */
    'min_php_version' => '8.4',
];
