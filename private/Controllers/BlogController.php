<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\ViewRenderer;
use App\DTO\BlogIndexViewModel;
use App\DTO\BlogPostViewModel;
use App\Models\BlogPostModel;
use DateTimeImmutable;
use Override;

final readonly class BlogController extends BaseController
{
    public function __construct(
        private ViewRenderer $viewRenderer,
        private BlogPostModel $blogPostModel,
    ) {}

    #[Override]
    protected function actions(): array
    {
        return [
            'index' => [
                'GET' => $this->displayIndex(...),
            ],
            'show' => [
                'GET' => $this->showBlogPost(...),
            ],
        ];
    }

    private function displayIndex(bool $sendBody): void
    {
        $rawPage = filter_input(INPUT_GET, 'page', FILTER_VALIDATE_INT);
        $currentPage = is_int($rawPage) && $rawPage > 0 ? $rawPage : 1;

        $totalPosts = $this->blogPostModel->fetchPostCount();
        $totalPages = max(1, (int) ceil($totalPosts / BlogPostModel::POSTS_PER_PAGE));
        $currentPage = (int) min($currentPage, $totalPages);

        $posts = $this->blogPostModel->fetchBlogPostSummaries($currentPage);

        if ($sendBody) {
            $this->viewRenderer->render(
                'blog/index',
                new BlogIndexViewModel(
                    blogPostSummaries: $posts,
                    currentPage: $currentPage,
                    hasPreviousPage: $currentPage > 1,
                    hasNextPage: $currentPage < $totalPages,
                ),
            );
        }
    }

    private function showBlogPost(bool $sendBody): void
    {
        $rawId = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
        $rawId = $this->validateRawId($rawId);

        $post = $this->blogPostModel->fetchBlogPostById($rawId);
        if ($post === null) {
            http_response_code(404);
            exit;
        }

        $rawPage = filter_input(INPUT_GET, 'page', FILTER_VALIDATE_INT);
        $returnPage = is_int($rawPage) && $rawPage > 0 ? $rawPage : 1;

        if ($sendBody) {
            $this->viewRenderer->render(
                'blog/post',
                new BlogPostViewModel(
                    $post->title,
                    $post->postedAt,
                    $post->content,
                    $returnPage,
                ),
            );
        }
    }

    private function validateRawId(mixed $rawId): int
    {
        if (!is_int($rawId) || $rawId <= 0) {
            http_response_code(400);
            // Should add a header here to redirect to an error page.
            exit;
        }
        return $rawId;
    }
}
