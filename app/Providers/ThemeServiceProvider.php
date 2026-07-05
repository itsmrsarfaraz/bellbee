<?php

declare(strict_types=1);

namespace BellBee\Providers;

use BellBee\Core\Theme;

/**
 * Registers the {@see Theme} value object as a shared binding.
 *
 * This is Milestone 2's reference provider: it exists to prove the
 * register/boot lifecycle and the container work end-to-end, not to
 * add theme functionality. `boot()` deliberately does not attach any
 * `Registrar` to the hook loader yet — there is nothing to hook into
 * until Milestone 3+ introduces actual theme features (assets,
 * theme-support, etc.). Those providers will follow this exact
 * shape: bind in `register()`, push registrars onto `$this->hooks()`
 * in `boot()`.
 */
final class ThemeServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->container()->singleton(
            Theme::class,
            fn (): Theme => Theme::fromConfig($this->app->config())
        );
    }

    public function boot(): void
    {
        // Resolve eagerly so a misconfigured `config/app.php` fails
        // fast during boot rather than on first template use.
        $this->container()->make(Theme::class);

        // Later milestones push Registrar instances here, e.g.:
        //     $this->hooks()->add(new ActionRegistrar('after_setup_theme', ...));
    }
}
