# Changelog

All notable changes to this project will be documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.0.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [3.0.1] - 2026-12-25

### Fixed

- The English texts in the Admin CP now follow one writing style, with a comma before the last item of a list and common contractions. How links are handled is the same as in 3.0.0.

## [3.0.0] - 2026-12-08

### Added

- Adds settings in ACP -> Configuration -> Settings -> Relator: switch the plugin on and off, choose the `rel` values, list trusted domains and open outbound links in a new tab.
- Links in signatures, private messages, announcements, previews, the portal and syndication are handled too: the plugin now runs on every parsed message (`parse_message_end`) instead of only on posts.
- Adds English and Turkish language files.
- Adds installation guides in `docs/`.

### Changed

- The plugin was rebuilt in the structure of Alpine for MyBB: the files are in `upload/`, and the code is split into classes under `inc/plugins/relator/src` with an autoloader, hooks in `config/hooks.php` and settings in `config/settings.php`.
- The `rel` values a link already has are kept; the missing ones are added instead of replacing them.
- A server that cannot run the plugin (old PHP, no `dom` extension, missing files) no longer stops the forum: links stay unchanged and the Admin CP says why.
- The "Close donation" link is handled on the plugins page instead of while building the plugin's description.
- **Upgrading:** upload the contents of `upload/` over the old files, then deactivate and activate the plugin once to add the settings.

### Fixed

- Relative links (such as `showthread.php?tid=1`) and links to the forum's subdomains or to the `www.` variant of its domain were treated as outbound.
- Messages with HTML5 tags or invalid markup raised PHP warnings while being parsed.
- Removed the deprecated `mb_convert_encoding(..., 'HTML-ENTITIES')` call (deprecated in PHP 8.2).
- The forum URL was placed in an XPath query without escaping, so a quote in it broke the query.

## [2.0.0] - 2025-12-16

### Added

- Added MyBB 1.9 compatibility.

### Changed

- Increased the minimum required PHP version from 7.4 to 8.2.
- Optimized the PHP version check for improved clarity and performance.

## [1.0.1] - 2023-02-20

### Changed

- Updated the donation message.

### Fixed

- Fixed an undefined array key warning.

## [1.0.0] - 2023-02-14

First release!
