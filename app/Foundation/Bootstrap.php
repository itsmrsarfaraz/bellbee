<?php

declare(strict_types=1);

namespace BellBee\Foundation;

/**
 * Turns a base path into a fully booted {@see Application}.
 *
 * This is the object-oriented counterpart to `bootstrap/bootstrap.php`
 * (which only handles the parts that must remain procedural: loading
 * the Composer autoloader and guarding the minimum PHP version before
 * any namespaced class is touched). Keeping the actual boot sequence
 * here — rather than inline in the bootstrap file — makes it
 * trivially testable: a test can call `Bootstrap::start()` against a
 * fixture directory without needing WordPress loaded.
 */
final class Bootstrap
{
    /**
     * Resolve, register/boot every configured provider, and return
     * the ready-to-use application.
     */
    public static function start(string $basePath): Application
    {
        return Application::instance($basePath)->boot();
    }
}
