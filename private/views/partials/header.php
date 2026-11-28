<?php

declare(strict_types=1);

use App\Core\ViewContext;

return static function (ViewContext $viewContext): void {
    ?>
    <!doctype html>
    <html lang="en">
    <head>
        <meta charset="UTF-8" />
        <meta name="description" content="Justin's site" />
        <meta name="viewport" content="width=device-width, initial-scale=1.0" />
        <link rel="icon" type="image/x-icon" href="/favicon.ico" />
        <link
            rel="stylesheet"
            href="/styles/style.css?v=<?= filemtime($_SERVER['DOCUMENT_ROOT'] . '/styles/style.css') ?>"
        />
        <title>NamedJustin</title>
    </head>
    <body>
        <header class="hero">
            <h1>NamedJustin.com</h1>
                <nav>
                    <?php foreach ($viewContext->navItems as $url => $route): ?>
                        <a
                            class="button <?= $viewContext->currentRoute === $route->label ? 'active' : '' ?>"
                            href="<?= htmlspecialchars($url) ?>"
                        >
                            <?= htmlspecialchars($route->label) ?>
                        </a>
                    <?php endforeach; ?>
                </nav>
        </header>
    <?php
};
