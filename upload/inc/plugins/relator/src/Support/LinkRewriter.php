<?php

declare(strict_types=1);

namespace tedem\Relator\Support;

use DOMDocument;
use DOMElement;

use function in_array;
use function is_string;

use const LIBXML_COMPACT;
use const LIBXML_HTML_NODEFDTD;
use const LIBXML_HTML_NOIMPLIED;
use const LIBXML_NONET;
use const PHP_URL_HOST;
use const PREG_SPLIT_NO_EMPTY;

/**
 * Adds `rel` (and optionally `target`) attributes to the outbound links in a piece of HTML.
 *
 * A link is outbound when it points to an http(s) host that is neither the
 * forum's host nor one of the trusted hosts (their subdomains included).
 * Relative links, anchors, `mailto:` and the like are left alone.
 */
final readonly class LinkRewriter
{
    private const ROOT_ID = 'tedem-relator-root';

    /** @var list<string> */
    private array $trustedHosts;

    /**
     * @param list<string> $rel          the rel tokens to add, such as "nofollow"
     * @param list<string> $trustedHosts hosts whose links are not outbound
     */
    public function __construct(
        private array $rel,
        array $trustedHosts,
        private bool $newTab = false,
    ) {
        $hosts = [];

        foreach ($trustedHosts as $host) {
            $host = self::normalizeHost($host);

            if ($host !== '') {
                $hosts[] = $host;
            }
        }

        $this->trustedHosts = array_values(array_unique($hosts));
    }

    public function rewrite(string $html): string
    {
        // Most messages have no links: skip the parser for them.
        if (($this->rel === [] && ! $this->newTab) || stripos($html, '<a') === false) {
            return $html;
        }

        $dom = new DOMDocument('1.0', 'UTF-8');

        $previous = libxml_use_internal_errors(true);

        try {
            // The XML declaration makes libxml read the message as UTF-8; the
            // wrapper keeps several top-level nodes together.
            $loaded = $dom->loadHTML(
                '<?xml encoding="UTF-8"?><div id="' . self::ROOT_ID . '">' . $html . '</div>',
                LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD | LIBXML_NONET | LIBXML_COMPACT,
            );
        } finally {
            libxml_clear_errors();
            libxml_use_internal_errors($previous);
        }

        if (! $loaded) {
            return $html;
        }

        $changed = false;

        foreach ($dom->getElementsByTagName('a') as $link) {
            if ($this->isOutbound($link->getAttribute('href'))) {
                $changed = $this->decorate($link) || $changed;
            }
        }

        // Untouched messages are returned exactly as they came in.
        if (! $changed) {
            return $html;
        }

        $root = $dom->getElementById(self::ROOT_ID) ?? $dom->getElementsByTagName('div')->item(0);

        if (! $root instanceof DOMElement) {
            return $html;
        }

        $output = '';

        foreach ($root->childNodes as $node) {
            $output .= $dom->saveHTML($node);
        }

        return $output;
    }

    public function isOutbound(string $href): bool
    {
        $href = trim($href);

        if ($href === '' || $href[0] === '#' || ($href[0] === '/' && ! str_starts_with($href, '//'))) {
            return false;
        }

        $parts = parse_url($href);

        if ($parts === false || ! isset($parts['host'])) {
            return false;
        }

        $scheme = mb_strtolower($parts['scheme'] ?? '');

        if (! in_array($scheme, ['', 'http', 'https'], true)) {
            return false;
        }

        $host = self::normalizeHost($parts['host']);

        foreach ($this->trustedHosts as $trusted) {
            if ($host === $trusted || str_ends_with($host, '.' . $trusted)) {
                return false;
            }
        }

        return $host !== '';
    }

    /**
     * The host of a URL or a bare domain, lower-cased and without "www.".
     */
    public static function normalizeHost(string $value): string
    {
        $value = mb_strtolower(trim($value));

        if ($value === '') {
            return '';
        }

        if (str_contains($value, '/')) {
            $host = parse_url(str_contains($value, '//') ? $value : '//' . $value, PHP_URL_HOST);
            $value = is_string($host) ? $host : '';
        }

        $value = rtrim($value, '.');

        return str_starts_with($value, 'www.') ? substr($value, 4) : $value;
    }

    /**
     * Merge the rel tokens (and target) into the link. Returns whether it changed.
     */
    private function decorate(DOMElement $link): bool
    {
        $current = preg_split('/\s+/', mb_strtolower(trim($link->getAttribute('rel'))), -1, PREG_SPLIT_NO_EMPTY) ?: [];
        $tokens = $current;

        foreach ($this->rel as $token) {
            if (! in_array($token, $tokens, true)) {
                $tokens[] = $token;
            }
        }

        $changed = false;

        if ($this->newTab && $link->getAttribute('target') !== '_blank') {
            $link->setAttribute('target', '_blank');
            $changed = true;
        }

        // A new tab must not get access to the forum's window.
        if ($link->getAttribute('target') === '_blank' && ! in_array('noopener', $tokens, true)) {
            $tokens[] = 'noopener';
        }

        if ($tokens !== $current) {
            $link->setAttribute('rel', implode(' ', $tokens));
            $changed = true;
        }

        return $changed;
    }
}
