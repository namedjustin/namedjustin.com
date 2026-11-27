<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\ViewRenderer;
use App\DTO\DailyViewModel;
use App\Models\DailyModel;
use Override;

readonly class DailyController extends BaseController
{
    public function __construct(
        public ViewRenderer $viewRenderer,
        private readonly DailyModel $dailyModel,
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
            $this->viewRenderer->render('daily/index', new DailyViewModel());
        }
    }
}
