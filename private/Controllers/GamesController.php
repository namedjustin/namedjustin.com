<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\ViewRenderer;
use App\Models\GamesModel;

class GamesController extends BaseController
{
    public function __construct(
        public ViewRenderer $viewRenderer,
        private readonly GamesModel $model,
    ) {}

    public function handleRequest(): void
    {
        $this->renderView('games/index');
    }
}
