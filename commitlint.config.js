// Commit message rules. CONTRIBUTING.md explains each one.
// The house style comes from `@tedem/commitlint-plugin-copyedit`; the lists below fit it to a MyBB plugin.

export default {
  extends: ['@tedem/commitlint-plugin-copyedit/config/strict'],
  rules: {
    // What each kind of file is in this project. The plugin is what a board gets; the files a
    // release changes (CONTRIBUTING.md, "Releases") are build files, so the release commit is
    // `build: release x.y.z`.
    'type-fits-files': [
      2,
      'always',
      {
        app: ['upload/**', '!upload/inc/plugins/relator.php'],
        build: ['.gitattributes', 'composer.{json,lock}', 'package.json', 'package-lock.json', 'CHANGELOG.md', 'upload/inc/plugins/relator.php'],
        docs: ['**/*.md', 'docs/**'],
        ci: ['.github/workflows/**'],
        server: [],
      },
    ],
    // A breaking change is marked only by its `BREAKING CHANGE:` footer, never by `!` after the type.
    'breaking-change-both': [0],
    'subject-exclamation-mark': [2, 'never'],
    'names-spelled-by-makers': [
      2,
      'always',
      {
        add: ['MyBB'],
        remove: ['Laravel', 'PHPStan', 'Wayfinder', 'Vite'],
      },
    ],
  },
};
