# Contributing

## Commit messages

Commits follow [Conventional Commits](https://www.conventionalcommits.org/). `commitlint.config.js` checks most of the rules below on every commit, with [`@tedem/commitlint-plugin-copyedit`](https://github.com/tedem/commitlint-plugin-copyedit): the form of the message, and these:

- **The type fits the files:** a `docs` commit changes only Markdown or comments, a `chore` neither the plugin's code nor its tests, and so on, as [Choosing the type](#choosing-the-type) says. A commit that fails this is either the wrong type or two changes to split.
- **The subject starts with a verb:** from the plugin's list. A verb missing there is added in `commitlint.config.js` (`subject-starts-with-verb`, `add`) in the same commit.
- **Names keep their spelling,** from the plugin's list and the project's own names in `commitlint.config.js`.
- **Code is in backticks:** file names, commands, calls, static members, variables and flags.
- **No commit hashes or "sync with", "upstream", "cherry-pick".**
- **No articles** and **American English**, as below.

Some rules stay with whoever writes the message: which of `feat`, `fix`, `refactor` and `perf` fits, whether `style` is formatting only, whether code the plugin does not spot (hooks, classes, settings, values) is in backticks, whether a body says something the diff cannot, and whether the rest of the subject reads well.

It reads the staged files. To check a message before staging, name the files of the commit:

```bash
echo "fix: keep relative links unchanged" | COMMIT_FILES="upload/inc/plugins/relator/src/Support/LinkRewriter.php" npx commitlint
```

To check a commit already made, such as a message rewritten in history, name the commit; its own files and diffs are read:

```bash
git log -1 --format=%B 1545596 | COMMIT_REF=1545596 npx commitlint
```

```text
type: subject

Optional body: why the change was made, wrapped at 72 characters.

Optional-Footer: value
```

- **Header:** at most 50 characters. Most commits are the header alone.
- **Subject:** imperative mood ("add", not "added"), lowercase, no trailing period.
- **Names keep their spelling:** products and tools are written the way their makers write them, even mid-subject (MyBB, PHP, Composer, but npm).
- **Say what changed, not where it came from:** a change taken from upstream (MyBB's own code, another project) is described as this project's own change, without commit hashes or "sync with …" (`fix: keep links in quoted posts`).
- **No articles:** leave out _a_, _an_ and _the_ ("fix: skip anchors in posts").
- **American English:** _color_, _center_, _behavior_, _gray_, _license_, _organize_, _canceled_, never _colour_, _centre_, _behaviour_, _grey_, _licence_, _organise_ or _cancelled_ ("fix: keep link behavior in signatures"). The same goes for the body.
- **Code in backticks:** anything written exactly as it is typed or read in code (``fix: read `homeurl` as trusted domain``):
  - file names, extensions, folders and paths: `relator.php`, `.php`, `config/hooks.php`
  - hooks: `parse_message_end`, `admin_config_plugins_begin`
  - package names: `@commitlint/cli`, `rector/rector`
  - commands and scripts: `composer check`, `npm run prepare`
  - functions, methods, classes and static members: `rebuild_settings()`, `LinkRewriter`, `Config::get`
  - variables, constants and settings: `$mybb`, `TEDEM_RELATOR_VERSION`, `relator_trusted_domains`
  - flags and options: `--no-verify`
  - literal values, HTTP methods and status codes: `true`, `null`, `POST`, `404`
  - HTML elements, attributes and their values: `<a>`, `rel`, `nofollow`
  - database tables and columns: `mybb_settings`, `gid`
  - error messages copied from a log or the terminal
- **Not in backticks:** names of products, services and companies (MyBB, PHP, Composer, and npm as a tool, but `npm install` as a command), version numbers (v3) and URLs.
- **No scope:** `feat: …`, never `feat(parser): …`; the type and subject say enough for a project this size.
- **Breaking changes:** `!` after the type (`feat!: …`), a `BREAKING CHANGE:` footer, or both.

### Body and footer

Only when they add something the header and the diff cannot say; never to repeat the subject or list the changed files.

- **Body**, after a blank line, when the reason is not obvious: why this way and not another, a trade-off, a step someone has to take after pulling (run a command), or a side effect worth knowing. Plain prose, wrapped at 72 characters.
- **Footer**, after a blank line, as `Token: value` lines (`BREAKING CHANGE` keeps its space):
  - `BREAKING CHANGE: …` says what breaks and how to move on.
  - `Refs: #12`, `Closes: #12` link an issue.
  - `Co-authored-by: Name <email>` credits someone who wrote part of the change.

### Types

The [Conventional Commits](https://www.conventionalcommits.org/en/v1.0.0/) specification defines only `feat` and `fix`; the other types come from [`@commitlint/config-conventional`](https://github.com/conventional-changelog/commitlint/tree/master/%40commitlint/config-conventional), which this project extends, and before it from the [Angular commit guidelines](https://github.com/angular/angular/blob/main/contributing-docs/commit-message-guidelines.md). The table keeps their meaning; the notes under it say how it applies here.

| Type       | Use for                                                                                    |
| ---------- | ------------------------------------------------------------------------------------------ |
| `feat`     | New functionality, or a deliberate change to how the plugin behaves                        |
| `fix`      | A bug fix: the plugin did something wrong, or a value was wrong                            |
| `refactor` | A change to the plugin's code or tests that neither fixes a bug nor adds a feature         |
| `perf`     | A change to the plugin's code made for speed or lower resource use                         |
| `docs`     | Documentation only: `README.md`, `CONTRIBUTING.md`, `docs/`, comments                      |
| `test`     | Tests only: new tests, or tests corrected, while the plugin's code stays as it is          |
| `style`    | Formatting only (whitespace, ordering, quotes), what `composer lint` would change          |
| `build`    | Releases, dependencies and how the download is made (Composer, npm, `.gitattributes`)      |
| `ci`       | Automation scripts (`.github/workflows/`)                                                  |
| `chore`    | Anything else that touches neither the plugin's code nor its tests: tooling and its config |

### Choosing the type

The type follows what the change does, not which file it touches. Ask, in this order, and take the first answer that fits:

1. Does a board get something new, or something different on purpose? `feat`
2. Did the plugin do something wrong before, and not now? `fix`
3. Is it the same behavior, only faster or lighter? `perf`
4. Is it the same behavior, in different code: renamed, moved, merged, split or removed? `refactor`
5. Is it only documentation, only tests, only formatting? `docs`, `test`, `style`
6. Is it a release, a dependency, or how the download is made? `build`, `ci`
7. Nothing above, and neither the plugin's code (`upload/`) nor its tests change? `chore`

`upload/inc/plugins/relator.php` holds the version, so `commitlint.config.js` counts it as a release file ([Releases](#releases)): a `build` commit may change it. A `feat` or `fix` there also changes a file in `upload/inc/plugins/relator/` or `upload/inc/languages/`, as almost every change does.

#### `refactor` or `chore`

`@commitlint/config-conventional` describes `chore` as changes "that don't modify src or test files". So a commit that changes the plugin's code or tests is never a `chore`, however routine it feels:

- removing code nobody runs any more (an old hook, a one-off upgrade step): `refactor`
- renaming classes, methods or files without changing what the plugin does: `refactor`
- updating the settings of a tool that only checks the code (`rector.php`, `.php-cs-fixer.php`, `commitlint.config.js`, `.editorconfig`): `chore`
- `.gitignore`, editor settings and local scripts used only while working on the project: `chore`

Removing something boards still use (a setting, a feature, a language string their translations rely on) changes behavior: that is `feat`, marked as a breaking change when a board has to act on it.

#### Settings and language files

`config/settings.php` and the language files change what a board sees, so they take the type of their effect:

- a new setting, or a deliberate change to a default or its wording: `feat`
- a default or a phrase that was wrong: `fix`
- a renamed setting: `feat` marked as a breaking change, since a board has to deactivate and activate the plugin to get it

#### One commit, one change

- When a change does two things (a fix and a refactor), split it into two commits. If it cannot be split, the type follows the main intent, and the body names the other part.
- Each commit stands on its own: `composer check` passes and the plugin runs at every commit, not only at the last one.
- `git mv` and `git rm` stage their change at once. Before committing part of the work, check `git diff --cached --stat` for renames and deletions that belong to the next commit, and move them out with `git restore --staged <path>`.

#### Pushed history stays

- The rules apply from the day they change. A commit that kept the rules of its day stays as it is when a rule is added or tightened later.
- A type or message found wrong after the push stays too; the next commit of that kind gets it right.
- Pushed history is rewritten only to take out what must not be there: a secret, personal data, or a file committed by mistake (a build, a dump). Rotate a leaked secret first, since a rewrite does not unpublish it.

### Examples

```text
feat: add trusted domains setting
fix: keep relative links unchanged
feat: support MyBB 1.9
perf: skip parser for messages without links
build: release 3.1.0
build: update npm dependencies
build: update Composer dependencies
chore: enable more Rector rules
docs: update installation guide
refactor: move link checks into `LinkRewriter`
```

With a body or a footer:

```text
fix: keep `www.` forum links internal

Boards whose Board URL starts with www. treated links to the bare
domain as outbound, so both forms are now compared without it.
```

```text
feat: move settings into own group

BREAKING CHANGE: deactivate and activate the plugin once to move
the settings.
```

## Project structure

```text
.github/     Logo, banner and their sources
docs/        Installation guides
upload/      Files uploaded to the forum root, in the same layout
  inc/plugins/relator.php   Entry point: plugin info, requirements, install hooks
  inc/plugins/relator/      Autoloader, hooks, settings and classes (`src/`)
  inc/languages/            Admin CP language files
```

`upload/` mirrors the forum root, so paths inside it never change: MyBB finds the plugin in `inc/plugins/` and its phrases in `inc/languages/<language>/admin/`.

## Setup

```bash
composer install
npm install
npm run prepare  # installs the Git hooks
```

`.npmrc` turns off npm install scripts, so the hooks are installed by `npm run prepare`, not by `npm install`.

## Git hooks

- **commit-msg:** checks the message with commitlint.
- **pre-commit:** runs Rector and PHP CS Fixer on staged PHP files.
- **pre-push:** runs `composer check`. Skip once with `git push --no-verify`.

## PHP code

The plugin supports PHP 8.2 and newer: Rector and PHP CS Fixer are set up so they never use newer syntax. `upload/inc/plugins/relator.php` must stay parseable on older PHP versions, so that an unsupported server shows a message in the Admin CP instead of a parse error: keep PHP 8 syntax in the classes it loads.

```bash
composer lint          # fix code style
composer rector        # apply Rector refactorings
composer check         # both, without changing files
```

## Releases

Each release is a signed tag named after the version (`v3.0.0`) on the commit `build: release 3.0.0`. The tag message says what kind of changes the release holds, not what each one is: that is in `CHANGELOG.md` and the GitHub release notes.

The release commit changes only these files:

- `upload/inc/plugins/relator.php`: `TEDEM_RELATOR_VERSION`
- `package.json` and `package-lock.json`: `version`
- `CHANGELOG.md`: the version and the date of its heading

`commitlint.config.js` counts these as release files, so `build` fits them.

### Version

| Version | When                              | Example           |
| ------- | --------------------------------- | ----------------- |
| major   | A breaking change                 | `3.4.2` → `4.0.0` |
| minor   | A feature, and no breaking change | `3.0.0` → `3.1.0` |
| patch   | Only changes and fixes            | `3.0.0` → `3.0.1` |

A breaking change is one a board has to act on beyond uploading the files: a removed or renamed setting, a removed feature, or a step such as activating the plugin again.

### Tag message

The message names the kinds of change in the release, always in this order:

| Kind     | Commits            | In the message |
| -------- | ------------------ | -------------- |
| Features | `feat`             | features       |
| Changes  | `perf`, `refactor` | changes        |
| Fixes    | `fix`              | fixes          |

A breaking change is not named: the version says there is one, and `CHANGELOG.md` says what breaks. It counts as the kind of its commit (`feat!` as a feature).

`docs`, `test`, `style`, `build`, `ci` and `chore` commits do not count: they leave the plugin as it works.

- A capital letter first, and no trailing period.
- The first release: `Initial release`
- One kind: `Features only`, `Changes only`, `Fixes only`
- Two kinds: `Features and fixes`, `Changes and fixes`
- Three kinds: `Features, changes, and fixes`

```bash
git tag -s v3.1.0 -m "Features and fixes"
git push origin v3.1.0
```

The download for the GitHub release is made from the tag, so it holds only what `.gitattributes` does not leave out:

```bash
git archive --format=zip --prefix=relator-3.1.0/ -o dist/relator-3.1.0.zip v3.1.0
```

### GitHub release

The release is named after its tag (`v3.1.0`), with nothing before or after it. Its notes are the version's section of `CHANGELOG.md` without the heading, followed by an "Installation" section, and the zip above is its only download:

```bash
gh release create v3.1.0 --verify-tag --title "v3.1.0" --notes-file dist/release-notes-3.1.0.md dist/relator-3.1.0.zip
```
