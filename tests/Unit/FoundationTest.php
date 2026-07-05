<?php

declare(strict_types=1);

namespace BellBee\Tests\Unit;

use BellBee\Foundation\Application;
use PHPUnit\Framework\TestCase;

/**
 * Smoke test verifying the foundation bootstrap boots correctly
 * and behaves as a singleton container.
 */
final class FoundationTest extends TestCase
{
    public function test_application_resolves_as_singleton(): void
    {
        $first  = Application::instance();
        $second = Application::instance();

        $this->assertSame($first, $second);
    }

    public function test_application_reports_base_path(): void
    {
        $app = Application::instance();

        $this->assertDirectoryExists($app->basePath());
    }
}
