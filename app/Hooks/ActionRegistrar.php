<?php

declare(strict_types=1);

namespace BellBee\Hooks;

/**
 * A single `add_action()` call, expressed as a value object.
 *
 * Wrapping the hook name, callback, priority, and accepted-argument
 * count in an object (rather than calling `add_action()` inline
 * throughout the codebase) means every registered action is
 * discoverable, unit-testable without WordPress loaded, and
 * guaranteed to flow through the same {@see HookLoader} pipeline.
 *
 * @see FilterRegistrar for the `add_filter()` equivalent.
 */
final readonly class ActionRegistrar implements Registrar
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
        add_action($this->hook, $this->callback, $this->priority, $this->acceptedArgs);
    }

    public function hook(): string
    {
        return $this->hook;
    }
}
