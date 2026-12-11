<?php

declare(strict_types=1);

use Rector\Config\RectorConfig;
use Rector\DeadCode\Rector\If_\UnwrapFutureCompatibleIfPhpVersionRector;
use Rector\Php81\Rector\Array_\ArrayToFirstClassCallableRector;

// The plugin supports PHP 8.2 and newer; `withPhpSets()` reads that from `composer.json`.
return RectorConfig::configure()
    ->withPaths([
        __DIR__ . '/upload/inc',
    ])
    ->withRootFiles()
    ->withPhpSets()
    ->withPreparedSets(
        deadCode: true,
        codeQuality: true,
        typeDeclarations: true,
        privatization: true,
    )
    ->withSkip([
        // MyBB's `add_hook()` uses the callback as an array key, so it needs `[Class::class, 'method']`, not `Class::method(...)`.
        ArrayToFirstClassCallableRector::class,
        // The PHP version guard in `relator.php` must stay for users on unsupported PHP versions.
        UnwrapFutureCompatibleIfPhpVersionRector::class,
    ]);
