<?php

declare(strict_types=1);

namespace App\DTO;

use App\DTO\ViewModelInterface;

final readonly class LoginViewModel implements ViewModelInterface
{
    public function __construct(
        public string $csrfToken,
        public ?string $error = null,
    ) {}
}
