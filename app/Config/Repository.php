<?php

declare(strict_types=1);

namespace BellBee\Config;

/**
 * A minimal, dependency-free configuration repository.
 *
 * Loads every PHP file in a given directory (each file must `return`
 * an array) and exposes its contents via dot notation, e.g.
 * `$config->get('app.name')` reads `config/app.php`'s `name` key.
 */
final class Repository
{
    /**
     * @param array<string, mixed> $items
     */
    private function __construct(private array $items)
    {
    }

    public static function fromDirectory(string $directory): self
    {
        $items = [];

        if (is_dir($directory)) {
            foreach (glob($directory . '/*.php') ?: [] as $file) {
                $key = basename($file, '.php');

                /** @var mixed $value */
                $value = require $file;

                $items[$key] = is_array($value) ? $value : [];
            }
        }

        return new self($items);
    }

    /**
     * Retrieve a value using dot notation (e.g. `app.name`).
     */
    public function get(string $key, mixed $default = null): mixed
    {
        $segments = explode('.', $key);
        $value    = $this->items;

        foreach ($segments as $segment) {
            if (!is_array($value) || !array_key_exists($segment, $value)) {
                return $default;
            }

            $value = $value[$segment];
        }

        return $value;
    }

    public function has(string $key): bool
    {
        $sentinel = new \stdClass();

        return $this->get($key, $sentinel) !== $sentinel;
    }

    /**
     * @return array<string, mixed>
     */
    public function all(): array
    {
        return $this->items;
    }
}
