<?php

declare(strict_types=1);

namespace tedem\Relator\Hook\Admin;

use tedem\Relator\Support\PluginState;

use function is_string;

/**
 * The donation note under the plugin's description in Configuration -> Plugins.
 */
final class Donation
{
    private const ACTION = 'relator_donation';

    /**
     * The note, or an empty string once it was closed.
     */
    public static function notice(): string
    {
        global $mybb;

        if ((int) ((PluginState::get() ?? [])['donation'] ?? 1) !== 1) {
            return '';
        }

        $close = 'index.php?module=config-plugins&amp;' . self::ACTION . '=close&amp;my_post_key=' . rawurlencode((string) $mybb->post_code);

        return '<div style="margin-block-start: 1em;">'
            . relator_lang(
                'relator_donation',
                '<a href="https://www.buymeacoffee.com/tedem" target="_blank" rel="noopener"><b>Buy me a coffee</b></a>',
                '<a href="https://ko-fi.com/tedem" target="_blank" rel="noopener"><b>Ko-fi</b></a>',
            )
            . ' &mdash; <a href="' . $close . '"><b>' . relator_lang('relator_donation_close') . '</b></a>'
            . '</div>';
    }

    /**
     * Close the note (admin_config_plugins_begin).
     */
    public static function dismiss(): void
    {
        global $mybb;

        if ($mybb->get_input(self::ACTION) !== 'close') {
            return;
        }

        $key = $mybb->get_input('my_post_key');

        if (! is_string($mybb->post_code) || ! hash_equals($mybb->post_code, $key) || ! PluginState::exists()) {
            return;
        }

        PluginState::update(static function (array $state): array {
            $state['donation'] = 0;

            return $state;
        });

        flash_message(relator_lang('relator_donation_closed'), 'success');
        admin_redirect('index.php?module=config-plugins');
    }
}
