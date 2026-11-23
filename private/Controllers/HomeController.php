<?php

namespace NamedJustin\Controllers;

class HomeController extends BaseController
{
    public function handleRequest(): void
    {
        $this->renderView('home/index');
    }
}
