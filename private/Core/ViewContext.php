<?php

declare(strict_types=1);

namespace App\Core;

use App\DTO\Route;

final readonly class ViewContext
{
    /** @var array<string, Route> */
    public array $navItems;

    /**
     * @param array<string, Route> $routes
     */
    public function __construct(
        array $routes,
        public string $currentRoute,
    ) {
        $this->navItems = array_filter(
            $routes,
            fn(Route $route) => $route->showInNav,
        );
    }
}
