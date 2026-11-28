<?php

declare(strict_types=1);

namespace App\DTO;

final readonly class BlogIndexViewModel implements ViewModelInterface
{
    /**
     * @param list<BlogPostSummary> $blogPostSummaries
     */
    public function __construct(
        public array $blogPostSummaries,
        public int $currentPage,
        public bool $hasPreviousPage,
        public bool $hasNextPage,
    ) {}
}
