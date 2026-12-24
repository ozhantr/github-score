# Contributing to GitHub Score

Open an issue for a proposed formula change. Include example counts, expected points and how the change affects existing badges. Use fictional data and omit tokens and private links.

## Before opening a pull request

Fork the project, enable Actions and push a topic branch to your fork. Wait for **PHP checks** to pass on that commit. Open a focused pull request against main and explain the result you verified. Keep reporting read-only and runnable without a personal token.

## Commit Message Guidelines

Use [Conventional Commits](https://www.conventionalcommits.org/en/v1.0.0/) for commits and PR titles. The [PR title check](.github/workflows/pr-title.yml) validates the title only. When squash merging, keep the validated title as the first line of the commit so Release Please can read it on `main`.

### Write a title

Use `type: description` or `type(scope): description`. Choose a lowercase type from the table. An optional scope identifies the area you changed, such as `score` or `report`. Scopes may contain letters, digits, dots, underscores, slashes and hyphens.

Use one space after the colon. Start the description with a verb and omit the final period. If the title check fails, edit the PR title to run it again.

| Rejected title | Reason | Accepted title |
| --- | --- | --- |
| `Fix a rounding error` | Missing type and colon | `fix(score): correct rounding near rank thresholds` |
| `feature: show rank` | Unknown type | `feat(report): show the next rank` |
| `docs:explain badges` | Missing space | `docs: explain profile badges` |
| `test: cover empty results.` | Trailing period | `test: cover empty results` |

### Choose a type and understand releases

The examples assume the last published version is `1.2.3` and the change is the only one since that release. [Release Please](https://github.com/googleapis/release-please) groups changes into a release PR. The largest applicable bump wins.

| Type | When to use it | Next version |
| --- | --- | --- |
| `fix` | Correct a bug in existing behavior | Patch → `1.2.4` |
| `feat` | Add a backward-compatible feature | Minor → `1.3.0` |
| `feat!` or `fix!` | Introduce a breaking change | Major → `2.0.0` |
| `docs`, `test`, `style` | Update documentation, tests or formatting | No release on their own |
| `build`, `ci`, `chore` | Update tooling, automation or maintenance tasks | No release on their own |
| `perf`, `refactor`, `revert` | Improve performance, restructure code or undo a change | Accepted by CI. Check the generated release PR for inclusion. |

### Explain breaking changes

Place `!` immediately before the colon. Explain who needs to act and how to migrate in the PR description. Preserve the migration note in the squash commit body after a blank line.

~~~text
feat(report)!: rename the report user variable

BREAKING CHANGE: Set SCORE_USER instead of REPORT_USER in custom workflows.
~~~

This is a hypothetical example. The current workflow still uses `REPORT_USER`.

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
