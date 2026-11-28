<?php

declare(strict_types=1);

namespace App\DTO;

use App\Core\Session;
use Closure;
use PDO;

final readonly class BootstrapData
{
    /**
     * @param Closure(): PDO $db
     * @param array<string, Route> $routes
     */
    public function __construct(
        public Closure $db,
        public Session $session,
        public array $routes,
    ) {}
}
