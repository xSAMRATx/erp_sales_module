<?php

namespace App\Support;

class Money
{
    public static function format(float|string $amount): string
    {
        return config('erp.currency').' '.number_format((float) $amount, 2);
    }
}
