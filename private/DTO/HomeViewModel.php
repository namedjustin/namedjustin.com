<?php

declare(strict_types=1);

namespace App\DTO;

final readonly class HomeViewModel implements ViewModelInterface
{
    public function __construct(
        public HomePageContent $content,
    ) {}
}
