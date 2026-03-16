<?php

use App\Models\Setting;

if (!function_exists('currency')) {
    function currency(float $amount, int $decimals = 2): string
    {
        $symbol = Setting::get('currency', '$');
        return $symbol . number_format($amount, $decimals);
    }
}

if (!function_exists('currency_symbol')) {
    function currency_symbol(): string
    {
        return Setting::get('currency', '$');
    }
}
