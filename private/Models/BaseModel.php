<?php

declare(strict_types=1);

namespace App\Models;

use PDO;
use PDOStatement;
use RuntimeException;

abstract readonly class BaseModel
{
    public function __construct(protected PDO $pdo) {}

    protected function prepare(string $sql): PDOStatement
    {
        $stmt = $this->pdo->prepare($sql);
        if ($stmt === false) {
            throw new RuntimeException('Failed to prepare SQL statement.');
        }

        return $stmt;
    }

    protected function query(string $sql): PDOStatement
    {
        $stmt = $this->pdo->query($sql);
        if ($stmt === false) {
            throw new RuntimeException('Failed to execute SQL query.');
        }

        return $stmt;
    }

    protected function requireString(mixed $value, string $column): string
    {
        if (!is_string($value)) {
            throw new RuntimeException("Expected string for column '{$column}'");
        }

        return $value;
    }

    protected function requireInt(mixed $value, string $column): int
    {
        if (!is_numeric($value)) {
            throw new RuntimeException("Expected int for column '{$column}'");
        }

        return (int) $value;
    }
}
