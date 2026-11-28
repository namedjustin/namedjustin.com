<?php

declare(strict_types=1);

namespace App\DTO;

final readonly class ComposerViewModel implements ViewModelInterface
{
    public function __construct(
        public string $csrfToken,
        public ?BlogPost $blogPost,
        public ?string $error = null,
    ) {}
}
