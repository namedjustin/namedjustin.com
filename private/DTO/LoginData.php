<?php

declare(strict_types=1);

namespace App\DTO;

final readonly class LoginData
{
    public function __construct(
        public int $failedAttempts,
        public int $lastLoginAttempt,
    ) {}
}
