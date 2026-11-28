<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\ViewRenderer;
use App\DTO\GamesViewModel;
use App\Models\GamesModel;
use Override;

readonly class GamesController extends BaseController
{
    public function __construct(
        public ViewRenderer $viewRenderer,
        private readonly GamesModel $gamesModel,
    ) {}

    #[Override]
    protected function actions(): array
    {
        return [
            'index' => [
                'GET' => $this->index(...),
            ],
        ];
    }

    private function index(bool $sendBody): void
    {
        if ($sendBody) {
            $this->viewRenderer->render('games/index', new GamesViewModel());
        }
    }
}
