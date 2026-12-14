<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Database;
use App\DTO\BlogPost;
use App\DTO\BlogPostSummary;
use PDO;
use PDOException;

final readonly class BlogPostModel extends BaseModel
{
    public const int POSTS_PER_PAGE = 5;

    private const string FETCH_POST_COUNT = <<<'SQL'
        SELECT COUNT(*) AS post_count
        FROM blog_posts
        SQL;

    private const string FETCH_BLOG_POST_BY_ID = <<<'SQL'
        SELECT title, content, posted_at
        FROM blog_posts
        WHERE id = :id
        SQL;

    private const string FETCH_BLOG_POST_SUMMARIES = <<<'SQL'
        SELECT id, title, posted_at
        FROM blog_posts
        ORDER BY posted_at DESC
        LIMIT :limit OFFSET :offset
        SQL;

    private const string INSERT_BLOG_POST = <<<'SQL'
        INSERT INTO blog_posts (title, content, posted_at)
        VALUES (:title, :content, :posted_at)
        SQL;

    private const string UPDATE_BLOG_POST = <<<'SQL'
        UPDATE blog_posts
        SET title = :title,
            content = :content,
            posted_at = :posted_at
        WHERE id = :id
        SQL;

    private const string DELETE_BLOG_POST = <<<'SQL'
        DELETE FROM blog_posts
        WHERE id = :id
        SQL;

    public function fetchPostCount(): int
    {
        $stmt = $this->query(self::FETCH_POST_COUNT);
        return $this->requireInt($stmt->fetchColumn(), 'post_count');
    }

    public function fetchBlogPostById(int $id): ?BlogPost
    {
        $stmt = $this->prepare(self::FETCH_BLOG_POST_BY_ID);
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        $stmt->execute();

        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        if (!is_array($row)) {
            return null;
        }

        return new BlogPost(
            id: $id,
            title: $this->requireString($row['title'], 'title'),
            postedAt: $this->requireString($row['posted_at'], 'posted_at'),
            content: $this->requireString($row['content'], 'content'),
        );
    }


    /**
     * @return list<BlogPostSummary>
     */
    public function fetchBlogPostSummaries(int $page): array
    {
        $offset = ((int) max(1, $page) - 1) * self::POSTS_PER_PAGE;

        $stmt = $this->prepare(self::FETCH_BLOG_POST_SUMMARIES);
        $stmt->bindValue(':limit', self::POSTS_PER_PAGE, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();

        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $summaries = [];

        foreach ($rows as $row) {
            if (!is_array($row)) {
                continue;
            }

            $summaries[] = new BlogPostSummary(
                id: $this->requireInt($row['id'], 'id'),
                title: $this->requireString($row['title'], 'title'),
                postedAt: $this->requireString($row['posted_at'], 'posted_at'),
            );
        }

        return $summaries;
    }

    public function insertBlogPost(
        string $title,
        string $postedAt,
        string $content,
    ): int {
        $stmt = $this->prepare(self::INSERT_BLOG_POST);

        $stmt->bindValue(':title', $title);
        $stmt->bindValue(':posted_at', $postedAt);
        $stmt->bindValue(':content', $content);

        try {
            $stmt->execute();
            return Database::SUCCESS;
        } catch (PDOException $ex) {
            if (Database::isDuplicateEntry($ex)) {
                return Database::ERROR_DUPLICATE_ENTRY;
            }
            throw $ex;
        }
    }

    public function updateBlogPost(
        int $id,
        string $title,
        string $postedAt,
        string $content,
    ): int {
        $stmt = $this->prepare(self::UPDATE_BLOG_POST);

        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        $stmt->bindValue(':title', $title);
        $stmt->bindValue(':posted_at', $postedAt);
        $stmt->bindValue(':content', $content);

        try {
            $stmt->execute();
            return Database::SUCCESS;
        } catch (PDOException $ex) {
            if (Database::isDuplicateEntry($ex)) {
                return Database::ERROR_DUPLICATE_ENTRY;
            }
            throw $ex;
        }
    }

    public function deleteBlogPost(int $id): void
    {
        $stmt = $this->prepare(self::DELETE_BLOG_POST);

        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
    }
}
