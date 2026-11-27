<?php

declare(strict_types=1);

namespace App\DTO;

final readonly class BlogPost
{
    public function __construct(
        public int $id,
        public string $title,
        public string $postedAt,
        public string $content,
    ) {}
}
