<?php

declare(strict_types=1);

namespace App\Core;

final class Paths
{
    private function __construct() {}

    public const ROOT = __DIR__ . '/..';

    // File system paths
    private const CONFIG = self::ROOT . '/config';
    public const DB_CONFIG = self::CONFIG . '/database.php';
    public const ROUTES = self::CONFIG . '/routes.php';

    public const VIEWS = self::ROOT . '/views';
    public const HEADER = self::VIEWS . '/partials/header.php';
    public const MASTER = self::VIEWS . '/layouts/master.php';
    public const FOOTER = self::VIEWS . '/partials/footer.php';

    // Routes
    public const ROUTE_HOME = '/';
    public const ROUTE_GAMES = '/games';
    public const ROUTE_BLOG = '/blog';
    public const ROUTE_DAILY = '/daily';

    public const ROUTE_BLOG_POST = self::ROUTE_BLOG . '/post';

    public const ROUTE_ADMIN = '/admin';
    public const ROUTE_EDIT_PAGES = self::ROUTE_ADMIN . '/pages';
    public const ROUTE_EDIT_POST = self::ROUTE_ADMIN . '/composer/edit';
    public const ROUTE_NEW_POST = self::ROUTE_ADMIN . '/composer/new';
    public const ROUTE_DELETE_POST = self::ROUTE_ADMIN . '/delete';
    public const ROUTE_LOGIN = self::ROUTE_ADMIN . '/login';

    public static function view(string $viewName): string
    {
        return self::VIEWS . '/' . ltrim($viewName, '/') . '.php';
    }
}
