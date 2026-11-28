<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\ViewRenderer;
use App\DTO\HomeViewModel;
use App\Models\HomeModel;
use Override;

readonly class HomeController extends BaseController
{
    public function __construct(
        public ViewRenderer $viewRenderer,
        private readonly HomeModel $homeModel,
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
            $this->viewRenderer->render('home/index', new HomeViewModel());
        }
    }
}
