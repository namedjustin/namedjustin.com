<?php

namespace NamedJustin\Controllers;

class GamesController extends BaseController
{
    public function handleRequest(): void
    {
        $this->renderView('games/index');
    }
}
