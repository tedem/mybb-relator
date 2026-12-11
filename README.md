# Relator for MyBB

![Relator for MyBB: outbound links in forum posts get rel="nofollow ugc noopener external", links to the forum stay unchanged](.github/assets/banner.jpg)

Another nofollow plugin. It adds `rel="nofollow ugc noopener external"` to outbound links in posts, signatures, private messages, announcements and the portal, so bots know the links are user-generated and your forum does not give backlinks to third-party sites.

## Details

- **Version:** 3.0.0
- **MyBB Version:** 1.8 and 1.9
- **PHP Version:** 8.2 or newer, with the `dom` extension
- **Languages:** English and Turkish.

## Features

- Works on every parsed message (`parse_message_end`), not only on posts.
- Only real outbound links are changed: relative links, anchors, `mailto:` and links to your forum's domain and its subdomains are left alone.
- Keeps the `rel` values a link already has and adds the missing ones.
- Settings in ACP -> Configuration -> Settings -> Relator: switch it on and off, choose the `rel` values, list trusted domains, open outbound links in a new tab.
- Messages without links skip the HTML parser, and untouched messages are returned byte for byte.

## Compatibility

| Plugin Version  | Supported MyBB Versions | PHP Version Required |
|-----------------|-------------------------|----------------------|
| 1.0.1           | 1.8.x                   | >= 7.4               |
| 2.0.0           | 1.8.x and 1.9.x         | >= 8.2               |
| 3.0.0 and later | 1.8.x and 1.9.x         | >= 8.2               |

## Installation

In short: upload the contents of `upload/` to the forum root, then install and activate Relator in ACP -> Configuration -> Plugins.

The full guide, with updating and uninstalling, is in `docs/` in English (`en.txt`) and Turkish (`tr.txt`).

## Development

```bash
composer install
composer check   # rector and php-cs-fixer, dry run
composer lint    # fix the code style
```

The plugin's code lives in `upload/inc/plugins/relator/`:

```
relator.php                  entry point: plugin info, requirements, install hooks
relator/bootstrap.php        autoloader for the tedem\Relator namespace
relator/config/hooks.php     the MyBB hooks the plugin listens to
relator/config/settings.php  the settings, read while installing or activating
relator/src/                 classes (Hook, Installer, Support)
```

## Versioning

I use [SemVer](https://semver.org/) for versioning.

## Authors

- **Medet Erdal** - _Initial work_ - [tedem](https://github.com/tedem)

## License

[MIT](LICENSE)
