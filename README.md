# Relator for MyBB

![Relator. Marks the outbound links of your MyBB forum. A chain of two links on a teal disc, one white and one faded, with the label rel="nofollow".](.github/assets/social-preview.png)

Another nofollow plugin. It adds `rel="nofollow ugc noopener external"` to outbound links in posts, signatures, private messages, announcements, and the portal, so bots know the links are user-generated and your forum doesn't give backlinks to third-party sites.

## Details

- **Version:** 3.0.1
- **MyBB version:** 1.8 and 1.9
- **PHP version:** 8.2 or newer, with the `dom` extension
- **Languages:** English and Turkish

## Features

- Works on every parsed message (`parse_message_end`), not only on posts.
- Only real outbound links are changed: Relative links, anchors, `mailto:` links, and links to your forum's domain and its subdomains are left alone.
- Keeps the `rel` values a link already has and adds the missing ones.
- Has settings in the Admin CP, under **Configuration -> Settings -> Relator**. There you switch it on and off, choose the `rel` values, list trusted domains, and have outbound links open in a new tab.
- Messages without links skip the HTML parser, and untouched messages are returned byte for byte.

## Compatibility

| Plugin version  | Supported MyBB versions | PHP version required |
|-----------------|-------------------------|----------------------|
| 1.0.1           | 1.8.x                   | >= 7.4               |
| 2.0.0           | 1.8.x and 1.9.x         | >= 8.2               |
| 3.0.0 and later | 1.8.x and 1.9.x         | >= 8.2               |

## Installation

In short: Upload the contents of `upload/` to the forum root, then install and activate Relator in the Admin CP, under **Configuration -> Plugins**.

The full guide, with updating and uninstalling, is in `docs/` in English (`en.txt`) and Turkish (`tr.txt`).

## Development

```bash
composer install
npm install
npm run prepare  # installs the Git hooks
```

The Git hooks, the PHP tools, commit messages, and the release steps are in [CONTRIBUTING.md](CONTRIBUTING.md).

## Versioning

I use [SemVer](https://semver.org/) for versioning.

## Authors

- **Medet Erdal** - _Initial work_ - [tedem](https://github.com/tedem)

## License

[MIT](LICENSE)
