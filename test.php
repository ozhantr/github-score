<?php

declare(strict_types=1);

require_once __DIR__ . '/src/GitHubClient.php';
require_once __DIR__ . '/src/Score.php';

$dir = sys_get_temp_dir() . '/score-' . bin2hex(random_bytes(8));
mkdir($dir, 0700);
file_put_contents($dir . '/gh', <<<'MOCK'
#!/usr/bin/env php
<?php
parse_str(parse_url($argv[2], PHP_URL_QUERY), $params);
$items = [];
$mode = getenv('MODE');
$total = 4;
if (str_contains($params['q'], 'is:merged')) {
    $total = $mode === 'overflow' ? 1001 : 101;
    $start = $params['page'] === '1' ? 1 : 101;
    for ($i = $start; $i <= min(101, $start + 99); ++$i) {
        $items[] = ['id' => $mode === 'duplicate' ? 1 : $i,
            'repository_url' => $i === 101 ? 'b' : 'a',
            'created_at' => $i === 101 ? '2026-02-01' : '2026-01-01'];
    }
}
if ($mode === 'malformed') {
    $items[0] = 'invalid';
}
echo json_encode(['items' => $items, 'total_count' => $total, 'incomplete_results' => $mode === 'partial']);
MOCK);
chmod($dir . '/gh', 0700);
putenv('PATH=' . $dir . ':' . dirname(PHP_BINARY) . ':' . getenv('PATH'));
try {
    $client = new Score\GitHubClient();
    foreach (['malformed', 'partial', 'duplicate', 'overflow', 'normal'] as $mode) {
        putenv("MODE=$mode");
        try {
            $counts = $client->collect('demo', '2026-01-01..2026-02-15');
        } catch (RuntimeException $error) {
            if ($mode === 'normal') {
                throw $error;
            }
            continue;
        }
        if ($mode !== 'normal' || array_values($counts) !== [101, 2, 2, 1, 4, 4, 4]) {
            throw new LogicException("Unexpected result for $mode");
        }
        echo Score\Score::render('demo', 'fixture', $counts);
    }
} finally {
    unlink($dir . '/gh');
    rmdir($dir);
}
