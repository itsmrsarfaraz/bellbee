<?php

/**
 * PHPUnit bootstrap file.
 *
 * Loads the Composer autoloader so the test suite has access to the
 * `BellBee\` namespace without requiring a full WordPress install.
 * A WordPress test harness (e.g. `wp-env` or `wp-phpunit`) can be
 * layered on top of this in a later milestone once theme
 * functionality that depends on WordPress core is introduced.
 */

declare(strict_types=1);

require dirname(__DIR__) . '/vendor/autoload.php';
