<?php

declare(strict_types=1);

use App\Core\Paths;
use App\Core\ViewContext;

return static function (
    ViewContext $context,
    string $content,
): void {
    $renderHeader = require Paths::HEADER;
    if (!is_callable($renderHeader)) {
        throw new RuntimeException('Header template must return a callable.');
    }

    $renderHeader($context);

    echo $content;

    require Paths::FOOTER;
};
