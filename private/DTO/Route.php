<?php

declare(strict_types=1);

namespace App\DTO;

use App\Controllers\BaseController;
use App\Core\ViewRenderer;
use Closure;

final readonly class Route
{
    /**
     * @param Closure(BootstrapData, ViewRenderer): BaseController $factory
     */
    public function __construct(
        public string $label,
        public bool $showInNav,
        public Closure $factory,
        public string $action,
    ) {}

    /**
     * @param Closure(BootstrapData, ViewRenderer): BaseController $factory
     */
    public static function nav(string $label, Closure $factory, string $action = 'index'): self
    {
        return new self($label, true, $factory, $action);
    }

    /**
     * @param Closure(BootstrapData, ViewRenderer): BaseController $factory
     */
    public static function hidden(string $label, Closure $factory, string $action): self
    {
        return new self($label, false, $factory, $action);
    }
}
