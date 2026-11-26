<?php

declare(strict_types=1);

namespace App\DTO;

use App\DTO\ViewModelInterface;

final readonly class ComposerViewModel implements ViewModelInterface
{
    public function __construct(
        private ?string $title,
        private ?int $date,
        private ?string $content,
    ) {}
}
