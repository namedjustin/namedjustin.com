<?php

declare(strict_types=1);

use App\Controllers\AdminController;
use App\Controllers\BlogController;
use App\Controllers\DailyController;
use App\Controllers\GamesController;
use App\Controllers\HomeController;
use App\Core\ViewRenderer;
use App\DTO\BootstrapData;
use App\DTO\Route;
use App\Models\BlogPostModel;
use App\Models\DailyModel;
use App\Models\GamesModel;
use App\Models\HomeModel;
use App\Models\LoginModel;

$makeAdminController = fn(BootstrapData $app, ViewRenderer $vr): AdminController => new AdminController(
    $vr,
    new BlogPostModel(($app->db)()),
    new LoginModel(($app->db)()),
    $app->session,
);

return [
    // Navigation bar
    '/' => Route::nav('Home', fn(BootstrapData $app, ViewRenderer $vr) => new HomeController($vr, new HomeModel(($app->db)())), 'index'),
    '/games' => Route::nav('Games', fn(BootstrapData $app, ViewRenderer $vr) => new GamesController($vr, new GamesModel(($app->db)())), 'index'),
    '/blog' => Route::nav('Blog', fn(BootstrapData $app, ViewRenderer $vr) => new BlogController($vr, new BlogPostModel(($app->db)())), 'index'),
    '/daily' => Route::nav('Daily', fn(BootstrapData $app, ViewRenderer $vr) => new DailyController($vr, new DailyModel(($app->db)())), 'index'),

    // Admin
    '/admin' => Route::hidden('Admin', $makeAdminController, 'dashboard'),
    '/admin/composer/edit' => Route::hidden('Edit Post', $makeAdminController, 'editPost'),
    '/admin/composer/new' => Route::hidden('New Post', $makeAdminController, 'newPost'),
    '/admin/delete' => Route::hidden('Delete Post', $makeAdminController, 'deletePost'),
    '/admin/login' => Route::hidden('Login', $makeAdminController, 'login'),
];
