<?php

namespace NamedJustin\Controllers;

use NamedJustin\Core\ViewContext;

abstract class BaseController
{
    protected array $manifest;

    public function __construct(
        protected readonly ViewContext $viewContext
    ) {}

    abstract public function handleRequest(): void;

    protected function renderView(
        string $viewName,
        array $data = [],
        array $entryNames = []
    ): void {
        // Every controller will inherit main's layout, style, and controller.
        $entryNames[] = 'main';
        extract($data);

        $navItems = $this->viewContext->navItems;
        $currentRoute = $this->viewContext->currentRoute;

        $viewFile = dirname(__DIR__) . '/views/' . $viewName . '.php';
        $tags = '';

        foreach ($entryNames as $name)
        {
            foreach ($this->viewContext->manifest as $entry) {
                if ($entry['name'] !== $name) {
                    continue;
                }
                $tags .= $this->buildManifestTagsForEntry($entry); 
                break;
            }
        }

        require dirname(__DIR__) . '/views/layouts/master.php';
    }

    protected function buildManifestTagsForEntry(array $entry): string
    {
        $tags = '';

        foreach ($entry['css'] ?? [] as $cssFile) {
            $tags .= '<link rel="stylesheet" href="/dist/' . $cssFile . '">' . "\n";
        }

        // For now, don't add scripts. We refactored and basically stopped using TypeScript.
        #$tags .= '<script type="module" src="/dist/' . $entry['file'] . '"></script>';

        return $tags;
    }
}
