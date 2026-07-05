<?php

declare(strict_types=1);

namespace BellBee\Tests\Unit\Fixtures;

final class NeedsScalar
{
    public function __construct(public readonly string $label = 'default')
    {
    }
}
