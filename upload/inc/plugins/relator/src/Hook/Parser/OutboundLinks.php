<?php

declare(strict_types=1);

namespace tedem\Relator\Hook\Parser;

use tedem\Relator\Support\Config;
use tedem\Relator\Support\LinkRewriter;

use function is_string;

/**
 * Outbound links in parsed messages (parse_message_end).
 */
final class OutboundLinks
{
    private static ?LinkRewriter $rewriter = null;

    /**
     * Add the rel attributes to the outbound links of a parsed message.
     */
    public static function rewrite(mixed $message): mixed
    {
        if (! is_string($message) || $message === '' || ! Config::enabled('status')) {
            return $message;
        }

        return self::rewriter()->rewrite($message);
    }

    /**
     * One rewriter per request: the settings do not change while a page is built.
     */
    private static function rewriter(): LinkRewriter
    {
        if (self::$rewriter instanceof LinkRewriter) {
            return self::$rewriter;
        }

        global $mybb;

        $trusted = Config::words('trusted_domains');

        foreach (['bburl', 'homeurl'] as $setting) {
            $url = $mybb->settings[$setting] ?? '';

            if (is_string($url) && $url !== '') {
                $trusted[] = $url;
            }
        }

        return self::$rewriter = new LinkRewriter(
            Config::words('rel'),
            $trusted,
            Config::enabled('new_tab'),
        );
    }
}
