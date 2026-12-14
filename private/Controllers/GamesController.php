<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\ViewRenderer;
use App\DTO\GamesViewModel;
use App\Models\SiteContentModel;
use Override;

readonly class GamesController extends BaseController
{
    public function __construct(
        public ViewRenderer $viewRenderer,
        private readonly SiteContentModel $siteContentModel,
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
            $content = $this->siteContentModel->fetchGamesPageContent();
            $this->viewRenderer->render('games/index', new GamesViewModel($content));
        }
    }
}
