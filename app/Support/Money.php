<?php

namespace App\Support;

class Money
{
    /**
     * Format an amount the way it is shown across the marketplace.
     */
    public static function format(float|int|string|null $amount, string $currency = 'ج.م'): string
    {
        return number_format((float) $amount, 2).' '.$currency;
    }
}
