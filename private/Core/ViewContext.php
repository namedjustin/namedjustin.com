<?php

declare(strict_types=1);

namespace App\Core;

final readonly class ViewContext
{
    public array $navItems;

    public function __construct(
        array $routes,
        public string $currentRoute,
    ) {
        $this->navItems = array_filter(
            $routes,
            fn(array $route) => $route['show_in_nav'] ?? false,
        );
    }
}
