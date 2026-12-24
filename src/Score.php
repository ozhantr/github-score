<?php

declare(strict_types=1);

namespace Score;

final class Score
{
    /** @param array<string,int> $metrics */
    public static function render(string $user, string $range, array $metrics): string
    {
        $rules = [
            'External merged PRs' => [350, 50, 'Get another change merged outside your own account'],
            'External repositories' => [150, 15, 'Contribute a fix to a new project'],
            'Active months' => [150, 12, 'Return in a new month with another contribution'],
            'Repeat repositories' => [100, 10, 'Follow up in a project where you already contributed'],
            'Commits' => [100, 200, 'Keep making focused commits'],
            'Reviewed PRs' => [100, 30, 'Review a pull request by another developer'],
            'Issues' => [50, 20, 'Report a reproducible issue'],
        ];
        $rows = $tips = [];
        $score = 0;
        foreach ($rules as $name => [$cap, $target, $tip]) {
            $count = $metrics[$name] ?? throw new \RuntimeException("Missing $name");
            if ($count < 0) {
                throw new \RuntimeException('Negative count');
            }
            $points = (int) floor($cap * sqrt(min(1, $count / $target)));
            $score += $points;
            $rows[] = "| $name | $count | $points / $cap |";
            if ($points < $cap) {
                $next = (int) ceil($target * (($points + 1) / $cap) ** 2);
                $tips[] = "- $tip (next increase at $next).";
            }
        }
        $levels = [
            0 => ['Starter', '64748B'],
            200 => ['Bronze', 'B87333'],
            400 => ['Silver', 'C0C0C0'],
            600 => ['Gold', 'F5B301'],
            800 => ['Diamond', '7C3AED'],
            950 => ['Legend', 'DB2777'],
        ];
        $next = 'Max';
        $nextColor = 'DB2777';
        $message = 'Highest rank reached';
        [$rank, $color] = $levels[0];
        foreach ($levels as $threshold => [$name, $hex]) {
            if ($score < $threshold) {
                $next = $name;
                $nextColor = $hex;
                $gap = $threshold - $score;
                $unit = $gap === 1 ? 'point' : 'points';
                $message = "$gap $unit away from $next";
                break;
            }
            [$rank, $color] = [$name, $hex];
        }
        $percent = intdiv($score, 10);
        $base = 'https://img.shields.io/badge';
        $style = 'style=for-the-badge&logo=github&logoColor=white';
        $header = "# GitHub Score\n\n### @$user · Last 365 days\n\n"
            . "![$score / 1000 · $rank]($base/GitHub_Score-$score%2F1000-167865?$style) "
            . "![Rank: $rank]($base/Rank-$rank-$color?$style) "
            . "![Next: $next]($base/Next-$next-$nextColor?style=for-the-badge)\n\n"
            . "### 🏆 $rank\n\n"
            . "![$percent%](https://progress-bar.xyz/$percent/?width=600&color=E5A94F&suffix=%25)\n\n"
            . "**$message**\n\n";
        $badge = "[![GitHub Score for @$user](https://img.shields.io/badge/GitHub_Score-$score%2F1000-167865)](https://github.com/ozhantr/github-score)";
        $suggestions = implode("\n", array_slice($tips, 0, 3)) ?: 'All categories are capped.';
        return $header
            . "| Contribution | Count | Points |\n|:--|--:|--:|\n" . implode("\n", $rows)
            . "\n\n## Next steps\n\n$suggestions\n\n## Profile badge · snapshot\n\n$badge\n\nCopy this Markdown into your profile README.\n\n```md\n$badge\n```\n";
    }
}
