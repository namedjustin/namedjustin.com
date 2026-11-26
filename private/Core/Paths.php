<?php

declare(strict_types=1);

namespace App\Core;

final class Paths
{
    private function __construct() {}

    public const ROOT = __DIR__ . '/..';

    //config
    public const CONFIG = self::ROOT . '/config';
    public const DB_CONFIG = self::CONFIG . '/database.php';
    public const ROUTES = self::CONFIG . '/routes.php';

    //views
    public const VIEWS = self::ROOT . '/views';
    public const HEADER = self::VIEWS . '/partials/header.php';
    public const MASTER = self::VIEWS . '/layouts/master.php';
    public const FOOTER = self::VIEWS . '/partials/footer.php';

    public static function view(string $viewName): string
    {
        return self::VIEWS . '/' . ltrim($viewName, '/') . '.php';
    }
}
