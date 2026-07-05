<?php

declare(strict_types=1);

namespace BellBee\Foundation;

use BellBee\Config\Repository;

/**
 * The central application container.
 *
 * `Application` is the single entry point through which the rest of
 * the theme accesses configuration and (in later milestones) service
 * providers. It intentionally does nothing WordPress-specific yet —
 * Milestone 1 only establishes the bootstrap pipeline itself.
 *
 * @final
 */
final class Application
{
    private static ?self $instance = null;

    private readonly string $basePath;

    private readonly Repository $config;

    /**
     * @var array<class-string, object> Resolved singleton bindings.
     */
    private array $bindings = [];

    private function __construct(string $basePath)
    {
        $this->basePath = rtrim($basePath, '/\\');
        $this->config   = Repository::fromDirectory($this->basePath . '/config');
    }

    /**
     * Boot (or retrieve) the single application instance.
     *
     * The base path defaults to the theme root — two directories up
     * from this file (`app/Foundation/Application.php`).
     */
    public static function instance(?string $basePath = null): self
    {
        if (self::$instance === null) {
            self::$instance = new self($basePath ?? \dirname(__DIR__, 2));
        }

        return self::$instance;
    }

    /**
     * Reset the singleton. Intended for use in tests only.
     *
     * @internal
     */
    public static function flush(): void
    {
        self::$instance = null;
    }

    public function basePath(string $path = ''): string
    {
        return $path === ''
            ? $this->basePath
            : $this->basePath . '/' . ltrim($path, '/\\');
    }

    public function config(): Repository
    {
        return $this->config;
    }

    /**
     * Bind a resolved singleton instance into the container.
     *
     * @template T of object
     * @param class-string<T> $abstract
     * @param T                $concrete
     */
    public function bind(string $abstract, object $concrete): void
    {
        $this->bindings[$abstract] = $concrete;
    }

    /**
     * Resolve a previously bound singleton.
     *
     * @template T of object
     * @param class-string<T> $abstract
     * @return T
     */
    public function make(string $abstract): object
    {
        if (!isset($this->bindings[$abstract])) {
            throw new \RuntimeException(
                \sprintf('Nothing is bound to "%s" in the application container.', $abstract)
            );
        }

        /** @var T */
        return $this->bindings[$abstract];
    }

    public function has(string $abstract): bool
    {
        return isset($this->bindings[$abstract]);
    }
}
