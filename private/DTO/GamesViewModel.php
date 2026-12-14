<?php

declare(strict_types=1);

namespace App\DTO;

final readonly class GamesViewModel implements ViewModelInterface
{
    public function __construct(
        public GamesPageContent $content,
    ) {}
}
