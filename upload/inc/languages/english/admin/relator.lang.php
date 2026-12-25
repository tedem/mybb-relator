<?php

declare(strict_types=1);

// Plugin
$l['relator_title'] = 'Relator';
$l['relator_description'] = 'Adds <code>rel="nofollow ugc noopener external"</code> to outbound links in posts, signatures, private messages, and announcements, so your forum doesn\'t pass ranking to third-party sites.';

// Messages
$l['relator_php_version_invalid'] = 'Relator needs PHP {2} or newer; this server runs PHP {1}. Links stay unchanged until PHP is updated.';
$l['relator_dom_missing'] = 'Relator needs the PHP <code>dom</code> extension, which isn\'t enabled on this server.';
$l['relator_directory_not_found'] = '{1} plugin files directory (<code>{2}</code>) wasn\'t found. Upload every file in the "upload" folder.';

// Donation
$l['relator_donation'] = '<b>Donation:</b> Support new plugins and themes via {1} or {2}';
$l['relator_donation_close'] = 'Close donation';
$l['relator_donation_closed'] = 'The donation message has been closed.';

// Settings
$l['relator_group_title'] = 'Relator';
$l['relator_group_description'] = 'The rel attributes added to outbound links and the domains that aren\'t treated as outbound.';

$l['relator_setting_status_title'] = 'Enabled';
$l['relator_setting_status_description'] = 'Add the rel attributes below to outbound links in parsed messages.';

$l['relator_setting_rel_title'] = 'Rel attributes';
$l['relator_setting_rel_description'] = 'Separated by spaces. Values a link already has are kept. Default: <code>nofollow ugc noopener external</code>.';

$l['relator_setting_trusted_domains_title'] = 'Trusted domains';
$l['relator_setting_trusted_domains_description'] = 'One domain per line, such as <code>example.com</code>. Links to these domains and their subdomains are left unchanged. Your forum\'s own domain (Board URL and Homepage URL) is always trusted.';

$l['relator_setting_new_tab_title'] = 'Open in a new tab';
$l['relator_setting_new_tab_description'] = 'Open outbound links in a new tab (<code>target="_blank"</code>).';
