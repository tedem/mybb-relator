<?php

declare(strict_types=1);

namespace tedem\Relator\Support;

use function is_scalar;

use const PREG_SPLIT_NO_EMPTY;

/**
 * The plugin's settings from the Admin CP ("rel" reads relator_rel).
 */
final class Config
{
    /**
     * The values used until the settings exist, for boards that uploaded the
     * new files but have not activated the plugin again yet.
     */
    private const DEFAULTS = [
        'status' => '1',
        'rel' => 'nofollow ugc noopener external',
        'trusted_domains' => '',
        'new_tab' => '0',
    ];

    public static function get(string $key): string
    {
        global $mybb;

        $value = $mybb->settings[TEDEM_RELATOR_ID . '_' . $key] ?? self::DEFAULTS[$key] ?? '';

        return is_scalar($value) ? (string) $value : '';
    }

    /**
     * Whether a yes/no setting is switched on.
     */
    public static function enabled(string $key): bool
    {
        $value = trim(self::get($key));

        return $value !== '' && $value !== '0';
    }

    /**
     * A setting split into words, lower-cased and without duplicates.
     *
     * @return list<string>
     */
    public static function words(string $key): array
    {
        $words = preg_split('/[\s,]+/', mb_strtolower(self::get($key)), -1, PREG_SPLIT_NO_EMPTY);

        return array_values(array_unique($words === false ? [] : $words));
    }
}
