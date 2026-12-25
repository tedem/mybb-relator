<?php

declare(strict_types=1);

use tedem\Relator\Hook\Admin\Donation;
use tedem\Relator\Hook\Parser\OutboundLinks;

// MyBB's add_hook() keys hooks by their callback, so it needs the [Class::class, 'method'] form.

if (\defined('IN_ADMINCP')) {
    // Configuration -> Plugins: the "Close donation" link.
    $plugins->add_hook('admin_config_plugins_begin', [Donation::class, 'dismiss']);

    return;
}

// Every parsed message: posts, previews, signatures, private messages,
// announcements, the portal, and syndication.
$plugins->add_hook('parse_message_end', [OutboundLinks::class, 'rewrite']);
