# Contributing

The [shared contributing rules](https://github.com/tedem/.github/blob/main/CONTRIBUTING.md) hold here: signing, commit messages, writing style, types, branches, pull requests, and releases. This file adds only what this plugin needs.

## Setup

You need PHP 8.2 or newer with [Composer](https://getcomposer.org), [Node.js](https://nodejs.org) 22.22.1 or newer, and Git.

```bash
composer install
npm install
npm run prepare
```

`.npmrc` turns off the install scripts of npm, so `npm run prepare` sets up the Git hooks. They run [Solo](https://github.com/tedem/solo) with the settings in `solo.config.js`:

- **pre-commit:** looks for secrets, conflict markers, debug leftovers, whitespace errors, clashing file names, large files, a lock file that doesn't fit, a made-up author's address, and a branch name of another form. It also checks the writing style of the lines a commit adds to Markdown and text files. Then it runs Rector and PHP CS Fixer on the staged PHP files.
- **commit-msg:** checks the message.
- **pre-push:** stops a push that rewrites `main`, looks for merges, unfinished or unsigned commits, and refused messages, checks a version tag, then runs `composer check`.

`npm run prepare` also writes `AGENTS.md`, `CLAUDE.md`, and `GEMINI.md` for AI agents. None of them is in the repository.

There is no CI: These checks run on your computer only.

- `composer check`: says what Rector and PHP CS Fixer would change, and changes nothing.
- `composer rector`: applies the Rector rules.
- `composer lint`: corrects the code style.

## Project structure

```text
.github/assets/             The logo and the social preview
docs/                       Installation guides, in English and Turkish
solo.config.js              The checks of commits and pushes
upload/                     Files uploaded to the forum root, in the same layout
  inc/plugins/relator.php   Entry point: plugin info, requirements, and install hooks
  inc/plugins/relator/      Autoloader, hooks, settings, and classes (src/)
  inc/languages/            Language files of the Admin CP
```

`upload/` mirrors the forum root, so paths inside it never change: MyBB finds the plugin in `inc/plugins/` and its phrases in `inc/languages/<language>/admin/`.

## Code

- **PHP 8.2:** The plugin supports PHP 8.2 and newer. Rector and PHP CS Fixer are set up so that they never use newer syntax.
- **An entry point that old servers can read:** `upload/inc/plugins/relator.php` must stay parseable on older PHP versions, so that an unsupported server shows a message in the Admin CP instead of a parse error. Keep PHP 8 syntax in the classes it loads.
- **Both languages:** A phrase in `upload/inc/languages/` has an English and a Turkish text, and so does each step in `docs/`.

## Commit messages

Solo checks them with its `strict` style. `solo.config.js` tells `type-fits-files` where this project keeps its files. To check a message before committing, name the files of the commit:

```bash
echo "fix: keep relative links unchanged" | COMMIT_FILES="upload/inc/plugins/relator/src/Support/LinkRewriter.php" npx --no solo commit-msg
```

A verb or a name the rules don't know is added in `solo.config.js` (`subject-starts-with-verb` or `names-spelled-by-makers`, `add`) in the commit that first needs it.

### Choosing the type

The shared rules decide. Here, "whoever uses the project" is a board that runs the plugin, its administrators and visitors included:

- **The plugin's code** is `upload/`. A commit that changes it is never a `chore`.
- **Settings and language files** take the type of their effect: A new setting or a default changed on purpose is `feat`, and a wrong default or phrase is `fix`.
- **What is breaking:** a change a board has to act on beyond uploading the files, such as a removed or renamed setting, or having to activate the plugin again.
- **What goes into the download** (`.gitattributes`) is `build`.
- **The logo, the social preview, and tools that only check the code** (`rector.php`, `.php-cs-fixer.php`, `solo.config.js`) are `chore`.

`upload/inc/plugins/relator.php` holds the version, so `solo.config.js` counts it as a file of the release. A `feat` or `fix` there also needs a change in `upload/inc/plugins/relator/` or `upload/inc/languages/`, as almost every change has.

## Releases

The release commit changes only these files:

- `upload/inc/plugins/relator.php`: `TEDEM_RELATOR_VERSION`
- `package.json` and `package-lock.json`: `version`
- `README.md`: the version under "Details"
- `CHANGELOG.md`: the notes of the version with its date

`npx solo release` shows the next version, the tag message, and the notes. Read the notes over before using them: A subject is written for whoever reads the code.

After the push, the owner makes the download from the tag, so that it holds only what `.gitattributes` doesn't leave out, and publishes the release with it. Its notes end with an "Installation" section:

```bash
git archive --format=zip --prefix=relator-3.1.0/ -o dist/relator-3.1.0.zip v3.1.0
gh release create v3.1.0 dist/relator-3.1.0.zip --verify-tag --title "v3.1.0" --notes-file dist/release-notes-3.1.0.md
```
