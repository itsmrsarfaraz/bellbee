<?php

declare(strict_types=1);

namespace BellBee\Tests\Unit\Fixtures;

final class Car
{
    public function __construct(public readonly Engine $engine)
    {
    }
}
