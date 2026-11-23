<?php

namespace NamedJustin\Controllers;

class DailyController extends BaseController
{
    public function handleRequest(): void
    {
        $this->renderView('daily/index');
    }
}
