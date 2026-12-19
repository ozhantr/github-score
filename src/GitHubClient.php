<?php

declare(strict_types=1);

namespace Score;

final class GitHubClient
{
    /** @return array{total_count:int, items:array<mixed>} */
    private function search(string $query, int $page = 1, bool $commits = false): array
    {
        $endpoint = $commits ? 'commits' : 'issues';
        $url = 'search/' . $endpoint . '?q=' . rawurlencode($query) . "&per_page=100&page=$page";
        exec('gh api ' . escapeshellarg($url), $lines, $status);
        if ($status !== 0) {
            throw new \RuntimeException('Search failed. Check Actions permissions or retry after rate limits reset.');
        }
        $data = json_decode(implode("\n", $lines), true, 512, JSON_THROW_ON_ERROR);
        if (!is_array($data) || ($data['incomplete_results'] ?? true) !== false
            || !is_int($data['total_count'] ?? null) || !is_array($data['items'] ?? null)) {
            throw new \RuntimeException('Incomplete search. No score was generated.');
        }
        return ['total_count' => $data['total_count'], 'items' => $data['items']];
    }

    /** @return array<string,int> */
    public function collect(string $user, string $range): array
    {
        if (!preg_match('/^[a-zA-Z0-9-]+$/D', $user)) {
            throw new \InvalidArgumentException('Invalid GitHub login');
        }
        $external = "is:public -user:$user";
        $query = "$external author:$user is:pr is:merged created:$range sort:created-asc";
        $seen = $repos = $months = [];
        $total = null;
        for ($page = 1; $page <= 10; ++$page) {
            $data = $this->search($query, $page);
            $total ??= $data['total_count'];
            if ($total > 1000 || $total !== $data['total_count']) {
                throw new \RuntimeException('PR search exceeded 1,000 results or changed during pagination.');
            }
            foreach ($data['items'] as $item) {
                if (!is_array($item)) {
                    throw new \RuntimeException('Expected a pull request object.');
                }
                $repo = $item['repository_url'] ?? null;
                $date = $item['created_at'] ?? null;
                $id = $item['id'] ?? null;
                if (!is_string($repo) || !is_string($date) || !is_int($id) || isset($seen[$id])) {
                    throw new \RuntimeException('Unexpected or duplicate pull request.');
                }
                $seen[$id] = true;
                $repos[$repo] = ($repos[$repo] ?? 0) + 1;
                $months[substr($date, 0, 7)] = true;
            }
            if (count($seen) === $total) {
                break;
            }
        }
        if (count($seen) !== $total) {
            throw new \RuntimeException('Missing PRs. Try again later.');
        }
        return [
            'External merged PRs' => count($seen),
            'External repositories' => count($repos),
            'Active months' => count($months),
            'Repeat repositories' => count(array_filter($repos, static fn (int $n): bool => $n >= 2)),
            'Commits' => $this->search("is:public author:$user author-date:$range", commits: true)['total_count'],
            'Reviewed PRs' => $this->search("$external is:pr reviewed-by:$user -author:$user created:$range")['total_count'],
            'Issues' => $this->search("$external is:issue author:$user created:$range")['total_count'],
        ];
    }
}
