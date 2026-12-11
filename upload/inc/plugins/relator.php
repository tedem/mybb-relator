<?php

declare(strict_types=1);

/**
 * Relator for MyBB.
 *
 * Adds `rel="nofollow ugc noopener external"` to outbound links in parsed
 * messages, so the forum does not pass ranking to third-party sites.
 *
 * This file must stay parseable on old PHP versions, so that an unsupported
 * server shows a message in the Admin CP instead of a parse error: keep the
 * PHP 8 syntax in the classes it loads.
 *
 * @author Medet "tedem" Erdal
 * @license MIT, see LICENSE
 *
 * @see https://github.com/tedem/mybb-relator
 */

if (! \defined('IN_MYBB')) {
    exit('(-_*) This file cannot be accessed directly.');
}

\define('TEDEM_RELATOR_AUTHOR', 'tedem');
\define('TEDEM_RELATOR_ID', 'relator');
\define('TEDEM_RELATOR_NAME', 'Relator');
\define('TEDEM_RELATOR_VERSION', '3.0.0');
\define('TEDEM_RELATOR_SEP', DIRECTORY_SEPARATOR);
\define('TEDEM_RELATOR_DIR', __DIR__ . TEDEM_RELATOR_SEP . TEDEM_RELATOR_ID);
\define('TEDEM_RELATOR_PHP_MIN_VERSION', '8.2');

// The plugin is only loaded when the server can run it. A failed check never
// stops the forum: links stay as they are and the Admin CP says why.
if (relator_requirements_error() === null) {
    require_once TEDEM_RELATOR_DIR . TEDEM_RELATOR_SEP . 'bootstrap.php';
}

/**
 * Why the plugin cannot run on this server, or null when it can.
 */
function relator_requirements_error(): ?string
{
    static $error = false;

    if ($error !== false) {
        return $error;
    }

    $error = null;

    if (version_compare(PHP_VERSION, TEDEM_RELATOR_PHP_MIN_VERSION, '<')) {
        $error = relator_lang('relator_php_version_invalid', PHP_VERSION, TEDEM_RELATOR_PHP_MIN_VERSION);
    } elseif (! class_exists('DOMDocument')) {
        $error = relator_lang('relator_dom_missing');
    } elseif (! is_file(TEDEM_RELATOR_DIR . TEDEM_RELATOR_SEP . 'bootstrap.php')) {
        $error = relator_lang('relator_directory_not_found', TEDEM_RELATOR_NAME, htmlspecialchars_uni(TEDEM_RELATOR_DIR));
    }

    return $error;
}

/**
 * A phrase from the plugin's language file.
 *
 * @param mixed ...$args
 */
function relator_lang(string $key, ...$args): string
{
    global $lang;

    if (! isset($lang->{$key})) {
        // The phrases live in the Admin CP language folder; outside it the
        // file is missing, so a failed load must not stop the page.
        $lang->load(TEDEM_RELATOR_ID, false, true);
    }

    if (! isset($lang->{$key})) {
        return $key;
    }

    return $args === [] ? (string) $lang->{$key} : (string) $lang->sprintf($lang->{$key}, ...$args);
}

function relator_info(): array
{
    $description = '<div style="margin-block-start: 1em;">' . relator_lang('relator_description') . '</div>';

    $error = relator_requirements_error();

    if ($error !== null) {
        $description .= '<div style="margin-block-start: 1em; color: #b91c1c; font-weight: bold;">' . $error . '</div>';
    } elseif (relator_is_installed()) {
        $description .= tedem\Relator\Hook\Admin\Donation::notice();
    }

    return [
        'name' => TEDEM_RELATOR_NAME,
        'description' => $description,
        'website' => 'https://github.com/tedem/mybb-relator',
        'author' => TEDEM_RELATOR_AUTHOR,
        'authorsite' => 'https://tedem.dev',
        'version' => TEDEM_RELATOR_VERSION,
        'codename' => TEDEM_RELATOR_AUTHOR . '_' . TEDEM_RELATOR_ID,
        'compatibility' => '18*,19*',
    ];
}

/**
 * Stop an install or activation that cannot work, with the reason.
 */
function relator_require_support(): void
{
    $error = relator_requirements_error();

    if ($error === null) {
        return;
    }

    if (\function_exists('flash_message') && \function_exists('admin_redirect')) {
        flash_message($error, 'error');
        admin_redirect('index.php?module=config-plugins');
    }

    exit($error);
}

function relator_install(): void
{
    relator_require_support();

    tedem\Relator\Installer\Installer::install();
}

function relator_is_installed(): bool
{
    global $cache;

    $plugins = $cache->read(TEDEM_RELATOR_AUTHOR);

    return \is_array($plugins) && isset($plugins[TEDEM_RELATOR_ID]);
}

function relator_uninstall(): void
{
    relator_require_support();

    tedem\Relator\Installer\Installer::uninstall();
}

function relator_activate(): void
{
    relator_require_support();

    tedem\Relator\Installer\Installer::activate();
}

function relator_deactivate(): void
{
}
