<?php

namespace App\Support;

final class Toman
{
    public static function fromRials(int $rials): int|float
    {
        return $rials / 10;
    }

    public static function format(int|float|string $amount): string
    {
        return number_format($amount, $amount == (int) $amount ? 0 : 1);
    }
}
