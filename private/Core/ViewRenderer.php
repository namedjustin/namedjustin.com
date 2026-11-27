<?php

declare(strict_types=1);

namespace App\Core;

use App\Core\ViewContext;
use App\Core\Paths;
use App\DTO\ViewModelInterface;
use RuntimeException;

final readonly class ViewRenderer
{
    public function __construct(
        protected readonly ViewContext $viewContext,
    ) {}

    public function render(
        string $template,
        ?ViewModelInterface $viewModel,
    ): void {
        $viewFile = Paths::view($template);
        $renderView = self::loadRenderer($viewFile);

        ob_start();
        try {
            $renderView($viewModel);
        } finally {
            $content = ob_get_clean() ?: '';
        }

        $renderMaster = self::loadRenderer(Paths::MASTER);
        $renderMaster($this->viewContext, $content);
    }

    private static function loadRenderer(string $file): callable
    {
        if (!is_file($file)) {
            throw new RuntimeException("Template file not found: {$file}");
        }

        $renderer = require $file;
        if (!is_callable($renderer)) {
            throw new RuntimeException("Template file must return a callable: {$file}");
        }

        return $renderer;
    }
}
