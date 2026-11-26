<?php

use NamedJustin\Core\Paths;
use NamedJustin\Core\ViewContext;

return function (
    ViewContext $context,
    string $viewFile
): void {
    $renderHeader = require Paths::HEADER;
    $renderHeader($context);

    require $viewFile;

    require Paths::FOOTER;
}
