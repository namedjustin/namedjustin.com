<?php

declare(strict_types=1);

namespace App\Core;

use DateTimeImmutable;

final class Format
{
    private function __construct() {}

    public static function longDate(string $isoDate): string
    {
        $date = DateTimeImmutable::createFromFormat('Y-m-d', $isoDate);

        return $date instanceof DateTimeImmutable ? $date->format('F j, Y') : $isoDate;
    }
}
