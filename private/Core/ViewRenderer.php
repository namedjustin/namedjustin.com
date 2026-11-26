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
        if (!is_file($viewFile)) {
            throw new RuntimeException("View template not found: {$template}");
        }

        ob_start();
        try {
            self::requireTemplate($viewFile, $this->viewContext, $viewModel);
        } finally {
            $content = ob_get_clean() ?: '';
        }
        self::requireTemplate(Paths::MASTER, $this->viewContext, $viewModel, $content);
    }

    private static function requireTemplate(
        string $file,
        ViewContext $viewContext,
        ?ViewModelInterface $viewModel,
        string $content = '',
    ): void {
        require $file;
    }
}
