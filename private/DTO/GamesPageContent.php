<?php

declare(strict_types=1);

namespace App\DTO;

final readonly class GamesPageContent
{
    /**
     * @param list<GameItem> $games
     */
    public function __construct(
        public array $games,
    ) {}
}
