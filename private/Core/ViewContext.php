<?php

namespace NamedJustin\Core;

readonly class ViewContext
{
    public array $navItems;

    public function __construct(
        public array $manifest,
        array $routes,
        public string $currentRoute,
    ) {
        $this->navItems = array_filter(
            $routes,
            fn(array $route) => $route['showInNav'] ?? false
        );
    }
}
