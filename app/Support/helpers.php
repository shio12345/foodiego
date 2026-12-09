<?php

if (! function_exists('peso')) {
    /**
     * Format a numeric amount as Philippine Peso.
     */
    function peso(float|int|string|null $amount): string
    {
        return config('foodiego.currency_symbol', '₱').number_format((float) $amount, 2);
    }
}
