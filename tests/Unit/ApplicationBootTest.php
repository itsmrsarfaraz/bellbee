<?php

declare(strict_types=1);

namespace BellBee\Tests\Unit;

use BellBee\Core\Theme;
use BellBee\Foundation\Application;
use BellBee\Hooks\HookLoader;
use PHPUnit\Framework\TestCase;

final class ApplicationBootTest extends TestCase
{
    protected function setUp(): void
    {
        Application::flush();
    }

    protected function tearDown(): void
    {
        Application::flush();
    }

    public function test_boot_registers_and_boots_configured_providers(): void
    {
        $app = Application::instance();

        $this->assertFalse($app->isBooted());

        $app->boot();

        $this->assertTrue($app->isBooted());
        $this->assertTrue($app->has(Theme::class));
        $this->assertInstanceOf(Theme::class, $app->make(Theme::class));
    }

    public function test_theme_is_resolved_from_configuration(): void
    {
        $app = Application::instance()->boot();

        $theme = $app->make(Theme::class);

        $this->assertSame($app->config()->get('app.name'), $theme->name());
        $this->assertSame($app->config()->get('app.text_domain'), $theme->textDomain());
    }

    public function test_boot_is_idempotent(): void
    {
        $app = Application::instance();

        $app->boot();
        $theme = $app->make(Theme::class);

        // A second boot() call must not re-register/re-boot providers
        // (which would rebuild the singleton) or reload the hook loader.
        $app->boot();

        $this->assertSame($theme, $app->make(Theme::class));
    }

    public function test_hook_loader_is_loaded_after_boot(): void
    {
        $app = Application::instance()->boot();

        $this->assertTrue($app->make(HookLoader::class)->isLoaded());
    }
}
