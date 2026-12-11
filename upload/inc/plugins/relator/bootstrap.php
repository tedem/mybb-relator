<?php

declare(strict_types=1);

/*
 * Autoloader for the "tedem\Relator\" namespace: tedem\Relator\Support\Config
 * lives in src/Support/Config.php.
 */
spl_autoload_register(static function (string $class): void {
    $prefix = 'tedem\\Relator\\';

    if (! str_starts_with($class, $prefix)) {
        return;
    }

    $file = TEDEM_RELATOR_DIR . TEDEM_RELATOR_SEP . 'src' . TEDEM_RELATOR_SEP
        . str_replace('\\', TEDEM_RELATOR_SEP, substr($class, \strlen($prefix))) . '.php';

    if (is_file($file)) {
        require_once $file;
    }
});

// Hooks are registered on every request. The settings definitions
// (config/settings.php) are only read while installing or activating.
require_once TEDEM_RELATOR_DIR . TEDEM_RELATOR_SEP . 'config' . TEDEM_RELATOR_SEP . 'hooks.php';
