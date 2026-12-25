<?php

declare(strict_types=1);

namespace tedem\Relator\Installer;

use function is_array;
use function is_bool;

/**
 * The plugin's setting group and settings in the Admin CP.
 */
final class SettingsInstaller
{
    /**
     * Create or update the setting group and its settings.
     *
     * Settings that already exist keep their value; only their title,
     * description, type, and order are refreshed. Safe to run again on upgrade.
     */
    public static function sync(): void
    {
        $group = require TEDEM_RELATOR_DIR . TEDEM_RELATOR_SEP . 'config' . TEDEM_RELATOR_SEP . 'settings.php';

        if (! is_array($group)) {
            return;
        }

        self::syncSettings(self::saveGroup($group), (array) ($group['list'] ?? []));

        rebuild_settings();
    }

    /**
     * Remove the setting group and its settings.
     */
    public static function remove(): void
    {
        global $db;

        $gid = self::groupId();

        if ($gid !== null) {
            $db->delete_query('settings', 'gid = ' . $gid);
            $db->delete_query('settinggroups', 'gid = ' . $gid);
        }

        rebuild_settings();
    }

    /**
     * Create the group, or update it when it exists. Returns its id.
     *
     * @param array<string, mixed> $group
     */
    private static function saveGroup(array $group): int
    {
        global $db;

        $row = [
            'name' => $db->escape_string(TEDEM_RELATOR_ID),
            'title' => $db->escape_string((string) ($group['title'] ?? '')),
            'description' => $db->escape_string((string) ($group['description'] ?? '')),
            'isdefault' => 0,
        ];

        $gid = self::groupId();

        if ($gid !== null) {
            $db->update_query('settinggroups', $row, 'gid = ' . $gid);

            return $gid;
        }

        $row['disporder'] = (int) $db->fetch_field($db->simple_select('settinggroups', 'MAX(disporder) AS disporder'), 'disporder') + 1;

        return (int) $db->insert_query('settinggroups', $row);
    }

    /**
     * Insert the group's new settings and refresh the existing ones, in one pass.
     *
     * @param array<string, array<string, mixed>> $settings
     */
    private static function syncSettings(int $gid, array $settings): void
    {
        global $db;

        $existing = [];
        $query = $db->simple_select('settings', 'sid, name', 'gid = ' . $gid);

        while ($row = $db->fetch_array($query)) {
            $existing[(string) $row['name']] = (int) $row['sid'];
        }

        $insert = [];
        $order = 0;

        foreach ($settings as $key => $setting) {
            $name = TEDEM_RELATOR_ID . '_' . $key;

            $row = [
                'title' => $db->escape_string((string) ($setting['title'] ?? '')),
                'description' => $db->escape_string((string) ($setting['description'] ?? '')),
                'optionscode' => $db->escape_string((string) ($setting['optionscode'] ?? 'text')),
                'disporder' => ++$order,
                'gid' => $gid,
            ];

            if (isset($existing[$name])) {
                $db->update_query('settings', $row, 'sid = ' . $existing[$name]);

                continue;
            }

            $value = $setting['value'] ?? '';

            $insert[] = $row + [
                'name' => $db->escape_string($name),
                'value' => $db->escape_string(is_bool($value) ? (string) (int) $value : (string) $value),
            ];
        }

        if ($insert !== []) {
            $db->insert_query_multiple('settings', $insert);
        }
    }

    private static function groupId(): ?int
    {
        global $db;

        $query = $db->simple_select('settinggroups', 'gid', "name = '" . $db->escape_string(TEDEM_RELATOR_ID) . "'", ['limit' => 1]);
        $gid = $db->fetch_field($query, 'gid');

        return $gid === null || $gid === false ? null : (int) $gid;
    }
}
