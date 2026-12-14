<?php

declare(strict_types=1);

namespace App\DTO;

final readonly class HomePageContent
{
    /**
     * @param list<HomeProject> $projects
     */
    public function __construct(
        public string $intro,
        public array $projects,
    ) {}
}
