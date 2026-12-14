<?php

declare(strict_types=1);

use App\Controllers\AdminController;
use App\Controllers\BlogController;
use App\Controllers\DailyController;
use App\Controllers\GamesController;
use App\Controllers\HomeController;
use App\Core\Paths;
use App\Core\ViewRenderer;
use App\DTO\BootstrapData;
use App\DTO\Route;
use App\Models\BlogPostModel;
use App\Models\DailyModel;
use App\Models\LoginModel;
use App\Models\SiteContentModel;

$makeAdminController = fn(BootstrapData $app, ViewRenderer $vr): AdminController => new AdminController(
    $vr,
    new BlogPostModel(($app->db)()),
    new SiteContentModel(($app->db)()),
    new LoginModel(($app->db)()),
    $app->session,
);

$makeBlogController = fn(BootstrapData $app, ViewRenderer $vr): BlogController => new BlogController(
    $vr,
    new BlogPostModel(($app->db)()),
);

return [
    // Navigation bar
    Paths::ROUTE_HOME => Route::nav('Home', fn(BootstrapData $app, ViewRenderer $vr) => new HomeController($vr, new SiteContentModel(($app->db)())), 'index'),
    Paths::ROUTE_GAMES => Route::nav('Games', fn(BootstrapData $app, ViewRenderer $vr) => new GamesController($vr, new SiteContentModel(($app->db)())), 'index'),
    Paths::ROUTE_BLOG => Route::nav('Blog', $makeBlogController, 'index'),
    //Paths::ROUTE_DAILY => Route::nav('Daily', fn(BootstrapData $app, ViewRenderer $vr) => new DailyController($vr, new DailyModel(($app->db)())), 'index'),

    // Blog
    Paths::ROUTE_BLOG_POST => Route::hidden('Blog', $makeBlogController, 'show'),

    // Admin
    Paths::ROUTE_ADMIN => Route::hidden('Admin', $makeAdminController, 'dashboard'),
    Paths::ROUTE_EDIT_PAGES => Route::hidden('Edit Pages', $makeAdminController, 'pages'),
    Paths::ROUTE_EDIT_POST => Route::hidden('Edit Post', $makeAdminController, 'editPost'),
    Paths::ROUTE_NEW_POST => Route::hidden('New Post', $makeAdminController, 'newPost'),
    Paths::ROUTE_DELETE_POST => Route::hidden('Delete Post', $makeAdminController, 'deletePost'),
    Paths::ROUTE_LOGIN => Route::hidden('Login', $makeAdminController, 'login'),
];
