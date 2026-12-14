<?php

declare(strict_types=1);

namespace App\DTO;

final readonly class GameItem
{
    public function __construct(
        public string $url,
        public string $image,
        public string $description,
    ) {}
}
