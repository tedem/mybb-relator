// Runs on staged files before every commit.

export default {
  // Only files inside the Rector and PHP CS Fixer paths are touched.
  '*.php': ['vendor/bin/rector process', 'vendor/bin/php-cs-fixer fix --config=.php-cs-fixer.php --path-mode=intersection'],
};
