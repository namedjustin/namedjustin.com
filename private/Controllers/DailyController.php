<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\ViewRenderer;
use App\Models\DailyModel;

class DailyController extends BaseController
{
    public function __construct(
        public ViewRenderer $viewRenderer,
        private readonly DailyModel $model,
    ) {}

    public function handleRequest(): void
    {
        $this->renderView('daily/index');
    }
}
