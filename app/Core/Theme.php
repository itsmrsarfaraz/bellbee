<?php

declare(strict_types=1);

namespace BellBee\Core;

use BellBee\Config\Repository;

/**
 * Immutable value object describing the running theme.
 *
 * This is deliberately just metadata (name, version, text domain) —
 * it is the seed of what will grow into theme-support registration,
 * navigation, and customizer wiring in later milestones. Keeping it
 * as a small, framework-only value object now means those future
 * additions have a natural, already-tested home instead of being
 * bolted onto `Application` itself.
 */
final readonly class Theme
{
    public function __construct(
        private string $name,
        private string $version,
        private string $textDomain,
    ) {
    }

    /**
     * Build a `Theme` from the `app.*` configuration namespace.
     */
    public static function fromConfig(Repository $config): self
    {
        return new self(
            name: (string) $config->get('app.name', 'BellBee'),
            version: (string) $config->get('app.version', '0.0.0'),
            textDomain: (string) $config->get('app.text_domain', 'bellbee'),
        );
    }

    public function name(): string
    {
        return $this->name;
    }

    public function version(): string
    {
        return $this->version;
    }

    public function textDomain(): string
    {
        return $this->textDomain;
    }
}
