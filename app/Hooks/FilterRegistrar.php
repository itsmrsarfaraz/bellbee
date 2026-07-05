<?php

declare(strict_types=1);

namespace BellBee\Hooks;

/**
 * A single `add_filter()` call, expressed as a value object.
 *
 * @see ActionRegistrar for the `add_action()` equivalent, including
 *      the rationale for wrapping hook registration this way.
 */
final readonly class FilterRegistrar implements Registrar
{
    /**
     * @param callable $callback
     */
    public function __construct(
        private string $hook,
        private mixed $callback,
        private int $priority = 10,
        private int $acceptedArgs = 1,
    ) {
    }

    public function register(): void
    {
        add_filter($this->hook, $this->callback, $this->priority, $this->acceptedArgs);
    }

    public function hook(): string
    {
        return $this->hook;
    }
}
