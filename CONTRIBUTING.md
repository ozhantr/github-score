# Contributing to GitHub Score

Open an issue for a proposed formula change. Include example counts, expected points and how the change affects existing badges. Use fictional data and omit tokens and private links.

## Before opening a pull request

Fork the project, enable Actions and push a topic branch to your fork. Wait for **PHP checks** to pass on that commit. Open a focused pull request against main and explain the result you verified. Keep reporting read-only and runnable without a personal token.

Use Conventional Commits for commits and PR titles. For example, `fix(score): handle an empty search` or `feat(report): show the next rank`. The title check accepts feat, fix, perf, docs, test, refactor, style, build, ci, chore and revert. Use a short description without a trailing period. Keep the title when squash merging.

## Local checks

With PHP 8.5, PHPUnit 12, PHPStan 2, PHP-CS-Fixer 3 and Rector 2 on your PATH, run the following from the project root.

~~~sh
php test.php
phpunit tests
phpstan analyse --level=10 --no-progress src bin
php-cs-fixer fix --dry-run --diff --using-cache=no --rules=@PSR12,no_unused_imports .
rector process --config=.github/rector.php --dry-run --no-progress-bar
~~~

## Maintenance

Dependabot groups GitHub Actions updates weekly. Verify the pinned commit and review changes before merging.
Release Please runs only on ozhantr/github-score main. It prepares a version and changelog PR for releasable commits. Review that PR before merging to publish the tag and release. Run PHP checks manually on the release branch if automatic checks are absent.
