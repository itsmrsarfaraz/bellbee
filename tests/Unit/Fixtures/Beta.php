<?php

declare(strict_types=1);

namespace BellBee\Tests\Unit\Fixtures;

final class Beta
{
    public function __construct(public readonly Alpha $alpha)
    {
    }
}
