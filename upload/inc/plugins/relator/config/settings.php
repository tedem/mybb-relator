<?php

declare(strict_types=1);

// Read only while installing or activating the plugin (see SettingsInstaller::sync()).

global $lang;

$lang->load(TEDEM_RELATOR_ID);

return [
    'title' => $lang->relator_group_title,
    'description' => $lang->relator_group_description,
    'list' => [
        'status' => [
            'title' => $lang->relator_setting_status_title,
            'description' => $lang->relator_setting_status_description,
            'optionscode' => 'yesno',
            'value' => 1,
        ],
        'rel' => [
            'title' => $lang->relator_setting_rel_title,
            'description' => $lang->relator_setting_rel_description,
            'optionscode' => 'text',
            'value' => 'nofollow ugc noopener external',
        ],
        'trusted_domains' => [
            'title' => $lang->relator_setting_trusted_domains_title,
            'description' => $lang->relator_setting_trusted_domains_description,
            'optionscode' => 'textarea',
            'value' => '',
        ],
        'new_tab' => [
            'title' => $lang->relator_setting_new_tab_title,
            'description' => $lang->relator_setting_new_tab_description,
            'optionscode' => 'yesno',
            'value' => 0,
        ],
    ],
];
