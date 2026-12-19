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

    public function testMissingMetricsAreNotZeros(): void
    {
        $this->expectException(RuntimeException::class);
        Score::render('demo', 'range', []);
    }
}
