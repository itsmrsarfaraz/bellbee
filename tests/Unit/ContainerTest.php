<?php

declare(strict_types=1);

namespace BellBee\Tests\Unit;

use BellBee\Foundation\Container;
use BellBee\Foundation\Exceptions\BindingResolutionException;
use BellBee\Tests\Unit\Fixtures\Alpha;
use BellBee\Tests\Unit\Fixtures\Car;
use BellBee\Tests\Unit\Fixtures\Engine;
use BellBee\Tests\Unit\Fixtures\NeedsScalar;
use BellBee\Tests\Unit\Fixtures\V8Engine;
use PHPUnit\Framework\TestCase;

/**
 * @see \BellBee\Tests\Unit\Fixtures for the fixture classes used below.
 */
final class ContainerTest extends TestCase
{
    public function test_autowires_a_class_with_no_dependencies(): void
    {
        $container = new Container();

        $engine = $container->make(V8Engine::class);

        $this->assertInstanceOf(V8Engine::class, $engine);
    }

    public function test_autowires_recursive_constructor_dependencies(): void
    {
        $container = new Container();
        $container->bind(Engine::class, V8Engine::class);

        $car = $container->make(Car::class);

        $this->assertInstanceOf(Car::class, $car);
        $this->assertSame(400, $car->engine->horsepower());
    }

    public function test_bind_produces_a_new_instance_every_call(): void
    {
        $container = new Container();
        $container->bind(V8Engine::class);

        $this->assertNotSame($container->make(V8Engine::class), $container->make(V8Engine::class));
    }

    public function test_singleton_reuses_the_same_instance(): void
    {
        $container = new Container();
        $container->singleton(V8Engine::class);

        $this->assertSame($container->make(V8Engine::class), $container->make(V8Engine::class));
    }

    public function test_instance_registers_a_pre_built_object(): void
    {
        $container = new Container();
        $engine     = new V8Engine();

        $container->instance(Engine::class, $engine);

        $this->assertSame($engine, $container->make(Engine::class));
    }

    public function test_closure_bindings_receive_the_container(): void
    {
        $container = new Container();
        $container->singleton(Engine::class, fn (Container $c): Engine => $c->make(V8Engine::class));

        $this->assertInstanceOf(V8Engine::class, $container->make(Engine::class));
    }

    public function test_default_parameter_values_are_used_when_not_bound(): void
    {
        $container = new Container();

        $resolved = $container->make(NeedsScalar::class);

        $this->assertSame('default', $resolved->label);
    }

    public function test_has_reflects_bindings_and_instances(): void
    {
        $container = new Container();

        $this->assertFalse($container->has(Engine::class));

        $container->bind(Engine::class, V8Engine::class);

        $this->assertTrue($container->has(Engine::class));
    }

    public function test_unbound_interface_throws_a_clear_exception(): void
    {
        $container = new Container();

        $this->expectException(BindingResolutionException::class);

        $container->make(Engine::class);
    }

    public function test_circular_dependency_is_detected(): void
    {
        $container = new Container();

        $this->expectException(BindingResolutionException::class);
        $this->expectExceptionMessageMatches('/Circular dependency/');

        $container->make(Alpha::class);
    }
}
