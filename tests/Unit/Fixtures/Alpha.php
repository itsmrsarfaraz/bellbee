<?php

declare(strict_types=1);

namespace BellBee\Tests\Unit\Fixtures;

final class Alpha
{
    public function __construct(public readonly Beta $beta)
    {
    }
}
