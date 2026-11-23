<?php

namespace NamedJustin\Controllers;

class BlogController extends BaseController
{
    public function handleRequest(): void
    {
        $this->renderView('blog/index');
    }
}
