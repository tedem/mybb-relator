<?php

declare(strict_types=1);

namespace tedem\Relator\Support;

use function is_array;

/**
 * The plugin's entry in MyBB's datacache.
 *
 * Plugins by the same author share one entry ("tedem"), keyed by plugin id:
 * ['relator' => ['name', 'author', 'version', 'donation']].
 */
final class PluginState
{
    /**
     * Relator's entry, or null when the plugin is not installed.
     *
     * @return array<string, mixed>|null
     */
    public static function get(): ?array
    {
        $state = self::all()[TEDEM_RELATOR_ID] ?? null;

        return is_array($state) ? $state : null;
    }

    public static function exists(): bool
    {
        return self::get() !== null;
    }

    /**
     * Change Relator's entry.
     *
     * @param callable(array<string, mixed>): array<string, mixed> $change
     */
    public static function update(callable $change): void
    {
        global $cache;

        $entries = self::all();
        $entries[TEDEM_RELATOR_ID] = $change($entries[TEDEM_RELATOR_ID] ?? []);

        $cache->update(TEDEM_RELATOR_AUTHOR, $entries);
    }

    /**
     * Remove Relator's entry, and the shared entry when it was the last plugin in it.
     */
    public static function forget(): void
    {
        global $cache;

        $entries = self::all();

        unset($entries[TEDEM_RELATOR_ID]);

        if ($entries === []) {
            $cache->delete(TEDEM_RELATOR_AUTHOR);
        } else {
            $cache->update(TEDEM_RELATOR_AUTHOR, $entries);
        }
    }

    /**
     * @return array<string, mixed>
     */
    private static function all(): array
    {
        global $cache;

        $entries = $cache->read(TEDEM_RELATOR_AUTHOR);

        return is_array($entries) ? $entries : [];
    }
}
