<?php

declare(strict_types=1);

namespace BellBee\Hooks;

/**
 * Collects {@see Registrar} instances and attaches them to WordPress
 * in a single, predictable pass.
 *
 * Nothing in the framework should call `add_action()`/`add_filter()`
 * directly. Instead, service providers push `Registrar` instances
 * (typically {@see ActionRegistrar} or {@see FilterRegistrar}) onto
 * the loader during their `boot()` phase, and `Application::boot()`
 * calls {@see self::load()} once every provider has booted. This
 * keeps hook registration centralized, discoverable, and easy to
 * unit test — a `HookLoader` can be booted in isolation and its
 * registrars inspected without WordPress being loaded at all.
 */
final class HookLoader
{
    /**
     * @var list<Registrar>
     */
    private array $registrars = [];

    private bool $loaded = false;

    public function add(Registrar $registrar): self
    {
        if ($this->loaded) {
            throw new \LogicException(
                'Cannot add a registrar after the HookLoader has already loaded.'
            );
        }

        $this->registrars[] = $registrar;

        return $this;
    }

    /**
     * Attach every collected registrar to WordPress.
     *
     * Safe to call more than once — subsequent calls are a no-op, so
     * a provider boot order that runs twice never double-registers
     * a hook.
     */
    public function load(): void
    {
        if ($this->loaded) {
            return;
        }

        foreach ($this->registrars as $registrar) {
            $registrar->register();
        }

        $this->loaded = true;
    }

    public function isLoaded(): bool
    {
        return $this->loaded;
    }

    /**
     * @return list<Registrar>
     */
    public function registrars(): array
    {
        return $this->registrars;
    }
}
