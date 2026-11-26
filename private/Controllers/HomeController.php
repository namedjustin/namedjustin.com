<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\ViewRenderer;
use App\Models\HomeModel;

class HomeController extends BaseController
{
    public function __construct(
        public ViewRenderer $viewRenderer,
        private readonly HomeModel $model,
    ) {}

    public function handleRequest(): void
    {
        $this->renderView('home/index');
    }
}
