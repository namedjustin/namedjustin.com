<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\ViewRenderer;
use App\Models\BlogPostModel;

class BlogController extends BaseController
{
    public function __construct(
        public ViewRenderer $viewRenderer,
        private readonly BlogPostModel $model,
    ) {}

    public function handleRequest(): void
    {
        $this->renderView('blog/index');
    }
}
