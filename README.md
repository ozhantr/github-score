# GitHub Score

**What went into your score?** See how a year of public work adds up, find your next milestone and copy a badge for your profile.

[Calculate your score](https://github.com/ozhantr/github-score/fork) · [Explore your pull requests](https://github.com/ozhantr/github-contribution-tracker)

## Run in your own fork

1. Fork this project into your personal account. Enable Actions in the fork if prompted.
2. Open **Actions → GitHub Score → Run workflow** on the default branch.
3. Open the completed run and read the job summary. Copy the Markdown into your profile README. The badge is a snapshot. Replace it after a new run to refresh the number.

No personal access token or installation required. The job uses the temporary Actions token with read-only contents permission. It queries public activity for the person who starts or re-runs the workflow. Anyone who can see the run can read the report. Badge images are served by Shields.io.

## Example · 568 / 1000 · Silver

This synthetic example comes from the offline test. The developer contributed heavily to two repositories. More commits alone cannot compensate for every other category.

| Contribution | Count | Points | Full points at |
|:--|--:|--:|--:|
| External merged PRs | 101 | 350 / 350 | 50 |
| External repositories | 2 | 54 / 150 | 15 |
| Active months | 2 | 61 / 150 | 12 |
| Repeat repositories | 1 | 31 / 100 | 10 |
| Commits | 4 | 14 / 100 | 200 |
| Reviewed PRs | 4 | 36 / 100 | 30 |
| Issues | 4 | 22 / 50 | 20 |

## Formula v1

For each row, calculate `floor(maxPoints × sqrt(min(1, count / target)))` and add the seven integers. The first few contributions earn more per item. Each row has a hard cap.

Starter 0–199 · Bronze 200–399 · Silver 400–599 · Gold 600–799 · Diamond 800–949 · Legend 950–1000.

The window includes today and the previous 364 UTC dates. External means the repository owner differs from your login. Organization repositories can count even if you maintain them.

- The first four rows use external PRs opened during the window and merged by report time. Count distinct repositories, distinct creation months and repositories with at least two such PRs.
- Commits use GitHub commit search by author and author date, including your own public projects. Search indexing and default branch coverage affect totals.
- Reviewed PRs count distinct external PRs opened by others during the window that you reviewed. The date filter applies to PR creation. Issues count external issues opened by you during the window.
- Open or declined PRs incur no penalty. A commit can also contribute to a merged PR. Scores reflect activity and cannot measure code quality, experience or private work. This independent project has no affiliation with GitHub.

Search can lag. The job stops on explicitly incomplete responses, duplicate PRs, missing pages or more than 1,000 qualifying merged PRs. Re-run later for transient errors.

## Development

PHP 8.5 and GitHub CLI. No Composer runtime packages.

~~~sh
php test.php
phpunit tests
phpstan analyse --level=10 src bin
REPORT_USER=your-login php bin/report.php
~~~

The first command is offline and uses a temporary fake gh executable. The last command requires an authenticated gh session. CI uses PHPUnit 12, PHPStan 2 at level 10, PHP-CS-Fixer 3 and Rector 2.

See [Contributing](CONTRIBUTING.md) for all checks, title conventions and the release process.
