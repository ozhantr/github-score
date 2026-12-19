<?php

declare(strict_types=1);

use PHPUnit\Framework\TestCase;
use Score\Score;

require_once __DIR__ . '/../src/Score.php';

final class ScoreTest extends TestCase
{
    private const array METRICS = ['External merged PRs', 'External repositories', 'Active months',
        'Repeat repositories', 'Commits', 'Reviewed PRs', 'Issues'];

    public function testCapsAndTiers(): void
    {
        foreach ([0 => '0 / 1000 · Starter', 10000 => '1000 / 1000 · Legend'] as $value => $expected) {
            self::assertStringContainsString($expected, Score::render('demo', 'range', array_fill_keys(self::METRICS, $value)));
        }
    }

    public function testOnlyCommitsCannotDominate(): void
    {
        $counts = array_fill_keys(self::METRICS, 0);
        $counts['Commits'] = 99999;
        self::assertStringContainsString('100 / 1000', Score::render('demo', 'range', $counts));
    }

    public function testBadgePreviewMatchesTheCopyableMarkdown(): void
    {
        $summary = Score::render('demo', 'range', array_fill_keys(self::METRICS, 0));
        $badge = '[![GitHub Score for @demo](https://img.shields.io/badge/GitHub_Score-0%2F1000-167865)](https://github.com/ozhantr/github-score)';
        self::assertStringContainsString("\n\n$badge\n\n", $summary);
        self::assertStringContainsString("```md\n$badge\n```", $summary);
    }

    public function testMissingMetricsAreNotZeros(): void
    {
        $this->expectException(RuntimeException::class);
        Score::render('demo', 'range', []);
    }
}
