<?php

declare(strict_types=1);

namespace BellBee\Tests\Unit\Fixtures;

use BellBee\Hooks\Registrar;

final class RecordingRegistrar implements Registrar
{
    public int $timesRegistered = 0;

    public function register(): void
    {
        $this->timesRegistered++;
    }
}
