<?php

declare(strict_types=1);

namespace App\Core;

use App\DTO\DatabaseConfig;
use PDO;

final class Database
{
    private ?PDO $pdo;

    public function __construct(private DatabaseConfig $config) {}

    public function getConnection(): PDO
    {
        if ($this->pdo === null) {
            $this->pdo = new PDO(
                "mysql:host={$this->config->host};dbname={$this->config->name};charset=utf8mb4",
                $this->config->user,
                $this->config->password,
                [
                    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES   => false,
                ],
            );
        }

        return $this->pdo;
    }
}
