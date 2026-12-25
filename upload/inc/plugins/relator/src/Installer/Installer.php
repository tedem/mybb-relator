<?php

declare(strict_types=1);

namespace tedem\Relator\Installer;

use tedem\Relator\Support\PluginState;

/**
 * Install, uninstall, and activate, called from relator.php.
 */
final class Installer
{
    public static function install(): void
    {
        PluginState::update(static fn (array $state): array => [
            'name' => TEDEM_RELATOR_NAME,
            'author' => TEDEM_RELATOR_AUTHOR,
            'version' => TEDEM_RELATOR_VERSION,
        ] + $state + ['donation' => 1]);

        SettingsInstaller::sync();
    }

    public static function uninstall(): void
    {
        PluginState::forget();
        SettingsInstaller::remove();
    }

    public static function activate(): void
    {
        // Upgrades: settings added by a newer version, without touching the
        // values the board already chose.
        SettingsInstaller::sync();

        PluginState::update(static function (array $state): array {
            $state['version'] = TEDEM_RELATOR_VERSION;

            return $state;
        });
    }
}
