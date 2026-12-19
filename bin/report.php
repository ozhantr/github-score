<?php

declare(strict_types=1);

require_once __DIR__ . '/../src/GitHubClient.php';
require_once __DIR__ . '/../src/Score.php';

$user = getenv('REPORT_USER') ?: '';
$today = new DateTimeImmutable('today', new DateTimeZone('UTC'));
$range = $today->modify('-364 days')->format('Y-m-d') . '..' . $today->format('Y-m-d');
$metrics = (new Score\GitHubClient())->collect($user, $range);
$report = Score\Score::render($user, $range, $metrics);
if (file_put_contents(getenv('GITHUB_STEP_SUMMARY') ?: 'php://stdout', $report, FILE_APPEND) === false) {
    throw new RuntimeException('Cannot write report');
}
