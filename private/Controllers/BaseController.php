<?php

declare(strict_types=1);

namespace App\Controllers;

use Closure;

abstract readonly class BaseController
{
    /**
     * @return array<string, array{GET?: Closure(bool): void, POST?: Closure(): void}>
     */
    abstract protected function actions(): array;

    final public function handleRequest(string $action = 'index'): void
    {
        $handlers = $this->actions()[$action] ?? [];
        $method = $_SERVER['REQUEST_METHOD'] ?? '';

        if (($method === 'GET' || $method === 'HEAD') && isset($handlers['GET'])) {
            ($handlers['GET'])($method === 'GET');
            return;
        }

        if ($method === 'POST' && isset($handlers['POST'])) {
            ($handlers['POST'])();
            return;
        }

        http_response_code(405);
        $allowed = [];
        if (isset($handlers['GET'])) {
            $allowed[] = 'GET';
            $allowed[] = 'HEAD';
        }
        if (isset($handlers['POST'])) {
            $allowed[] = 'POST';
        }
        header('Allow: ' . implode(', ', $allowed));
        exit;
    }
}
