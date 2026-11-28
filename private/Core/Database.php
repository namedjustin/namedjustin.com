<?php

declare(strict_types=1);

namespace App\Core;

use App\DTO\DatabaseConfig;
use PDO;
use PDOException;

final class Database
{
    public const int SUCCESS = 0;
    public const int ERROR_DUPLICATE_ENTRY = 1062;

    private ?PDO $pdo = null;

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

    public static function isDuplicateEntry(PDOException $ex): bool
    {
        return ($ex->errorInfo[1] ?? null) === self::ERROR_DUPLICATE_ENTRY;
    }
}
