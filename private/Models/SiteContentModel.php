<?php

declare(strict_types=1);

namespace App\Models;

use App\DTO\GameItem;
use App\DTO\GamesPageContent;
use App\DTO\HomePageContent;
use App\DTO\HomeProject;
use JsonException;
use RuntimeException;

final readonly class SiteContentModel extends BaseModel
{
    private const string FETCH_PAGE_CONTENT = <<<'SQL'
        SELECT content_json
        FROM site_pages
        WHERE page_key = :page_key
        SQL;

    private const string SAVE_PAGE_CONTENT = <<<'SQL'
        INSERT INTO site_pages (page_key, content_json)
        VALUES (:page_key, :content_json)
        ON DUPLICATE KEY UPDATE content_json = :updated_content_json
        SQL;

    public function fetchHomePageContent(): HomePageContent
    {
        $content = $this->fetchPageContent('home');
        $projects = [];

        foreach ($this->requireList($content['projects'] ?? null, 'home.projects') as $project) {
            if (!is_array($project)) {
                throw new RuntimeException('Invalid home project content.');
            }

            $projects[] = new HomeProject(
                title: $this->requireString($project['title'] ?? null, 'title'),
                url: $this->requireString($project['url'] ?? null, 'url'),
                description: $this->requireString($project['description'] ?? null, 'description'),
                sourceUrl: $this->requireString($project['source_url'] ?? null, 'source_url'),
            );
        }

        return new HomePageContent(
            intro: $this->requireString($content['intro'] ?? null, 'intro'),
            projects: $projects,
        );
    }

    public function fetchGamesPageContent(): GamesPageContent
    {
        $content = $this->fetchPageContent('games');
        $games = [];

        foreach ($this->requireList($content['games'] ?? null, 'games.games') as $game) {
            if (!is_array($game)) {
                throw new RuntimeException('Invalid game content.');
            }

            $games[] = new GameItem(
                url: $this->requireString($game['url'] ?? null, 'url'),
                image: $this->requireString($game['image'] ?? null, 'image'),
                description: $this->requireString($game['description'] ?? null, 'description'),
            );
        }

        return new GamesPageContent($games);
    }

    public function savePageContent(HomePageContent $home, GamesPageContent $games): void
    {
        $homeJson = $this->encodePageContent([
            'intro' => $home->intro,
            'projects' => array_map(
                static fn(HomeProject $project): array => [
                    'title' => $project->title,
                    'url' => $project->url,
                    'description' => $project->description,
                    'source_url' => $project->sourceUrl,
                ],
                $home->projects,
            ),
        ]);
        $gamesJson = $this->encodePageContent([
            'games' => array_map(
                static fn(GameItem $game): array => [
                    'url' => $game->url,
                    'image' => $game->image,
                    'description' => $game->description,
                ],
                $games->games,
            ),
        ]);

        $stmt = $this->prepare(self::SAVE_PAGE_CONTENT);

        $this->pdo->beginTransaction();
        try {
            $stmt->bindValue(':page_key', 'home');
            $stmt->bindValue(':content_json', $homeJson);
            $stmt->bindValue(':updated_content_json', $homeJson);
            $stmt->execute();

            $stmt->bindValue(':page_key', 'games');
            $stmt->bindValue(':content_json', $gamesJson);
            $stmt->bindValue(':updated_content_json', $gamesJson);
            $stmt->execute();

            $this->pdo->commit();
        } finally {
            if ($this->pdo->inTransaction()) {
                $this->pdo->rollBack();
            }
        }
    }

    /**
     * @return array<string, mixed>
     */
    private function fetchPageContent(string $pageKey): array
    {
        $stmt = $this->prepare(self::FETCH_PAGE_CONTENT);
        $stmt->bindValue(':page_key', $pageKey);
        $stmt->execute();

        $contentJson = $stmt->fetchColumn();
        if (!is_string($contentJson)) {
            throw new RuntimeException("Content for the '{$pageKey}' page is missing. Run the initialize script.");
        }

        try {
            $content = json_decode($contentJson, true, 512, JSON_THROW_ON_ERROR);
        } catch (JsonException $exception) {
            throw new RuntimeException("Content for the '{$pageKey}' page is invalid JSON.", previous: $exception);
        }

        if (!is_array($content)) {
            throw new RuntimeException("Content for the '{$pageKey}' page must be an object.");
        }

        return $content;
    }

    /**
     * @param array<string, mixed> $content
     */
    private function encodePageContent(array $content): string
    {
        try {
            /** @var string $encodedContent */
            $encodedContent = json_encode($content, JSON_THROW_ON_ERROR);
            return $encodedContent;
        } catch (JsonException $exception) {
            throw new RuntimeException('Failed to encode site page content.', previous: $exception);
        }
    }

    /**
     * @return list<mixed>
     */
    private function requireList(mixed $value, string $column): array
    {
        if (!is_array($value) || !array_is_list($value)) {
            throw new RuntimeException("Expected list for column '{$column}'.");
        }

        return $value;
    }
}
