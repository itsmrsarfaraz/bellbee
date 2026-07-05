<?php

declare(strict_types=1);

namespace BellBee\Tests\Unit;

use BellBee\Hooks\HookLoader;
use BellBee\Tests\Unit\Fixtures\RecordingRegistrar;
use PHPUnit\Framework\TestCase;

final class HookLoaderTest extends TestCase
{
    public function test_load_registers_every_collected_registrar_exactly_once(): void
    {
        $loader     = new HookLoader();
        $registrar1 = new RecordingRegistrar();
        $registrar2 = new RecordingRegistrar();

        $loader->add($registrar1)->add($registrar2);
        $loader->load();
        $loader->load(); // idempotent — must not re-register

        $this->assertSame(1, $registrar1->timesRegistered);
        $this->assertSame(1, $registrar2->timesRegistered);
        $this->assertTrue($loader->isLoaded());
    }

    public function test_cannot_add_a_registrar_after_loading(): void
    {
        $loader = new HookLoader();
        $loader->load();

        $this->expectException(\LogicException::class);

        $loader->add(new RecordingRegistrar());
    }
}
