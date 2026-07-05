<?php

declare(strict_types=1);

namespace BellBee\Foundation\Exceptions;

/**
 * Thrown when the container cannot resolve a requested binding.
 *
 * This covers both "nothing is bound and the type cannot be
 * autowired" and "autowiring failed because a dependency is missing
 * a default value" — the message always explains which of the two
 * occurred and for which class.
 */
final class BindingResolutionException extends \RuntimeException
{
    public static function forUnresolvable(string $abstract): self
    {
        return new self(
            \sprintf(
                'Nothing is bound to "%s" and it cannot be autowired (interface, ' .
                'non-instantiable class, or missing dependency).',
                $abstract
            )
        );
    }

    public static function forUnresolvableParameter(string $parameter, string $class): self
    {
        return new self(
            \sprintf(
                'Cannot resolve constructor parameter "$%s" for "%s": no type hint, ' .
                'no default value, and nothing bound.',
                $parameter,
                $class
            )
        );
    }

    public static function forCircularDependency(string $abstract, array $chain): self
    {
        return new self(
            \sprintf(
                'Circular dependency detected while resolving "%s": %s -> %s',
                $abstract,
                implode(' -> ', $chain),
                $abstract
            )
        );
    }
}
