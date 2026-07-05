<?php

declare(strict_types=1);

namespace BellBee\Foundation;

use BellBee\Foundation\Exceptions\BindingResolutionException;
use Closure;
use ReflectionClass;
use ReflectionNamedType;
use ReflectionParameter;

/**
 * A small, dependency-free service container.
 *
 * `Container` is intentionally not a full IoC framework — it exists
 * to remove manual `new` wiring from service providers while staying
 * small enough to read in one sitting. It supports:
 *
 * - Explicit bindings, either transient (`bind()`) or shared/
 *   singleton (`singleton()`), with a class name or a `Closure`
 *   factory as the concrete implementation.
 * - Interface-to-implementation binding (bind the interface's
 *   class-string as the abstract, resolve the concrete class).
 * - Pre-built instance registration (`instance()`).
 * - Automatic constructor-injection resolution for concrete classes
 *   that have no explicit binding, via reflection.
 *
 * Circular dependencies are detected and reported clearly rather
 * than exhausting the call stack.
 */
final class Container
{
    /**
     * @var array<class-string, array{concrete: Closure|class-string, shared: bool}>
     */
    private array $bindings = [];

    /**
     * @var array<class-string, object> Resolved shared instances.
     */
    private array $instances = [];

    /**
     * @var list<class-string> Abstracts currently being resolved, to detect cycles.
     */
    private array $resolving = [];

    /**
     * Register a transient binding: a new instance is built every
     * time it is resolved.
     *
     * @param class-string      $abstract
     * @param Closure|class-string|null $concrete Defaults to `$abstract` itself.
     */
    public function bind(string $abstract, Closure|string|null $concrete = null): void
    {
        $this->register($abstract, $concrete ?? $abstract, shared: false);
    }

    /**
     * Register a shared binding: the first resolution is cached and
     * reused for every subsequent `make()` call.
     *
     * @param class-string      $abstract
     * @param Closure|class-string|null $concrete Defaults to `$abstract` itself.
     */
    public function singleton(string $abstract, Closure|string|null $concrete = null): void
    {
        $this->register($abstract, $concrete ?? $abstract, shared: true);
    }

    /**
     * Register an already-constructed instance as a shared binding.
     *
     * @param class-string $abstract
     */
    public function instance(string $abstract, object $instance): void
    {
        $this->instances[$abstract] = $instance;
    }

    /**
     * Resolve a binding out of the container, autowiring it via
     * reflection if nothing was explicitly bound.
     *
     * @template T of object
     * @param class-string<T> $abstract
     * @return T
     */
    public function make(string $abstract): object
    {
        if (isset($this->instances[$abstract])) {
            /** @var T */
            return $this->instances[$abstract];
        }

        if (in_array($abstract, $this->resolving, true)) {
            throw BindingResolutionException::forCircularDependency($abstract, $this->resolving);
        }

        $this->resolving[] = $abstract;

        try {
            $object = $this->resolve($abstract);
        } finally {
            array_pop($this->resolving);
        }

        if (($this->bindings[$abstract]['shared'] ?? false) === true) {
            $this->instances[$abstract] = $object;
        }

        /** @var T */
        return $object;
    }

    public function has(string $abstract): bool
    {
        return isset($this->bindings[$abstract]) || isset($this->instances[$abstract]);
    }

    /**
     * @param class-string              $abstract
     * @param Closure|class-string      $concrete
     */
    private function register(string $abstract, Closure|string $concrete, bool $shared): void
    {
        $this->bindings[$abstract] = ['concrete' => $concrete, 'shared' => $shared];
        unset($this->instances[$abstract]);
    }

    /**
     * @param class-string $abstract
     */
    private function resolve(string $abstract): object
    {
        $concrete = $this->bindings[$abstract]['concrete'] ?? $abstract;

        if ($concrete instanceof Closure) {
            return $concrete($this);
        }

        return $this->autowire($concrete);
    }

    /**
     * Build a concrete class by recursively resolving its
     * constructor's type-hinted dependencies.
     *
     * @param class-string $class
     */
    private function autowire(string $class): object
    {
        if (!class_exists($class)) {
            throw BindingResolutionException::forUnresolvable($class);
        }

        $reflection = new ReflectionClass($class);

        if (!$reflection->isInstantiable()) {
            throw BindingResolutionException::forUnresolvable($class);
        }

        $constructor = $reflection->getConstructor();

        if ($constructor === null) {
            return new $class();
        }

        $arguments = array_map(
            fn (ReflectionParameter $parameter): mixed => $this->resolveParameter($parameter, $class),
            $constructor->getParameters()
        );

        return $reflection->newInstanceArgs($arguments);
    }

    private function resolveParameter(ReflectionParameter $parameter, string $forClass): mixed
    {
        $type = $parameter->getType();

        if ($type instanceof ReflectionNamedType && !$type->isBuiltin()) {
            /** @var class-string $dependency */
            $dependency = $type->getName();

            return $this->make($dependency);
        }

        if ($parameter->isDefaultValueAvailable()) {
            return $parameter->getDefaultValue();
        }

        if ($type instanceof ReflectionNamedType && $type->allowsNull()) {
            return null;
        }

        throw BindingResolutionException::forUnresolvableParameter($parameter->getName(), $forClass);
    }
}
