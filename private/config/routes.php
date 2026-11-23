<?php

use NamedJustin\Core\ViewContext;
#use NamedJustin\Models\BlogModel;

$adminRoute = [
    'label' => 'Admin',
    'showInNav' => false,
    'factory' => fn(array $app, ViewContext $ctx) =>
        new \NamedJustin\Controllers\AdminController($ctx, $app['db']()),
];

return [
    '/' => [
        'label' => 'Home',
        'showInNav' => true,
        'factory' => fn(array $app, ViewContext $ctx) => new \NamedJustin\Controllers\HomeController($ctx),
    ],
    '/games' => [
        'label' => 'Games',
        'showInNav' => true,
        'factory' => fn(array $app, ViewContext $ctx) => new \NamedJustin\Controllers\GamesController($ctx),
    ],
    '/blog' => [
        'label' => 'Blog',
        'showInNav' => true,
        'factory' => fn(array $app, ViewContext $ctx) => new \NamedJustin\Controllers\BlogController($ctx),
    ],
    '/daily' => [
        'label' => 'Daily',
        'showInNav' => true,
        'factory' => fn(array $app, ViewContext $ctx) => new \NamedJustin\Controllers\DailyController($ctx),
    ],
    '/admin' => $adminRoute,
    '/admin/composer' => $adminRoute,
];
