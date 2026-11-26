<?php

declare(strict_types=1);

namespace App\DTO;

final readonly class DatabaseConfig
{
    public function __construct(
        public string $host,
        public string $name,
        public string $user,
        public string $password,
    ) {}
}
