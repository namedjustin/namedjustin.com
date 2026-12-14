<?php

declare(strict_types=1);

namespace App\DTO;

final readonly class SitePagesViewModel implements ViewModelInterface
{
    public function __construct(
        public string $csrfToken,
        public HomePageContent $home,
        public GamesPageContent $games,
        public ?string $error = null,
        public ?string $success = null,
    ) {}
}
