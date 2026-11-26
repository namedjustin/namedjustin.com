<?php

declare(strict_types=1);

namespace App\Core;

final readonly class Session
{
    public function start(): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    public function getString(string $key): ?string
    {
        $value = $_SESSION[$key] ?? null;

        return is_string($value) ? $value : null;
    }

    public function getBool(string $key): bool
    {
        return ($_SESSION[$key] ?? false) === true;
    }

    public function set(string $key, mixed $value): void
    {
        $_SESSION[$key] = $value;
    }

    public function remove(string $key): void
    {
        unset($_SESSION[$key]);
    }

    public function flashString(string $key): ?string
    {
        $value = $this->getString($key);
        $this->remove($key);

        return $value;
    }

    public function regenerateId(): void
    {
        session_regenerate_id(true);
    }

    public function getCsrfToken(): string
    {
        $token = $this->getString('csrf_token');
        if ($token === null) {
            $token = bin2hex(random_bytes(32));
            $this->set('csrf_token', $token);
        }

        return $token;
    }

    public function rotateCsrfToken(): void
    {
        $this->set('csrf_token', bin2hex(random_bytes(32)));
    }

    public function verifyCsrfToken(?string $submittedToken): bool
    {
        $storedToken = $this->getString('csrf_token');

        return $storedToken !== null
            && $submittedToken !== null
            && hash_equals($storedToken, $submittedToken);
    }
}
