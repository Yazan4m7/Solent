<?php

namespace App\View\Presenters;

final class DisplayNumber
{
    public static function format(float $value, int $decimals): string
    {
        $formatted = number_format($value, $decimals);

        return $decimals > 0 && str_ends_with($formatted, '.' . str_repeat('0', $decimals))
            ? substr($formatted, 0, -($decimals + 1))
            : $formatted;
    }
}
