// Git hooks and commit message rules, all run by Solo: https://github.com/tedem/solo#configure.
// CONTRIBUTING.md explains them.
import { defineConfig } from '@tedem/solo';

export default defineConfig({
  commitMessage: {
    style: 'strict',
    rules: {
      // What each kind of file is in this project. The plugin is what a board gets. `relator.php`
      // holds the version, so it also counts as a file of the release.
      'type-fits-files': [
        2,
        'always',
        {
          app: ['upload/**', '!upload/inc/plugins/relator.php'],
          build: [
            '.gitattributes',
            'composer.{json,lock}',
            'package.json',
            'package-lock.json',
            'CHANGELOG.md',
            'upload/inc/plugins/relator.php',
          ],
          docs: ['**/*.md', 'docs/**'],
          ci: ['.github/workflows/**'],
          server: false,
        },
      ],
      'names-spelled-by-makers': [
        2,
        'always',
        { add: ['MyBB', 'Relator', 'Rector', 'PHP CS Fixer'], remove: ['Laravel', 'PHPStan', 'Wayfinder', 'Vite'] },
      ],
    },
  },

  // Before each commit.
  secrets: true,
  conflicts: true,
  debug: true,
  whitespace: true,
  fileNames: true,
  fileSize: '1 MB',
  lockfile: true,
  author: true,
  branch: { words: 5 },
  // One writing style in the lines a commit adds to Markdown and text files.
  text: { style: 'strict' },
  // Only files inside the Rector and PHP CS Fixer paths are touched.
  staged: {
    '*.php': [
      'vendor/bin/rector process',
      'vendor/bin/php-cs-fixer fix --config=.php-cs-fixer.php --path-mode=intersection',
    ],
  },

  // Before each push: Rector and PHP CS Fixer, without changing files.
  prePush: ['composer check'],
  // Straight to main is fine; its history stays.
  protect: { direct: true },
  history: true,
  tags: { name: true, keep: true, commit: true, verify: true },
  release: { verbs: true },

  // Written on this computer only. With `limits`, agents leave pushing to a person.
  agents: { limits: true },
});
