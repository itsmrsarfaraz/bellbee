<?php

/**
 * BellBee theme functions file.
 *
 * By design, this file does almost nothing. Its only job is to hand
 * control to the bootstrap pipeline in `bootstrap/app.php`. All
 * actual functionality lives in namespaced classes under `app/` and
 * is wired up by service providers introduced in later milestones.
 *
 * @package BellBee
 */

declare(strict_types=1);

if (!defined('ABSPATH')) {
    exit; // Disallow direct access.
}

/** @var \BellBee\Foundation\Application|null $bellbee */
$bellbee = require __DIR__ . '/bootstrap/bootstrap.php';
