<?php

namespace App\Contracts\Services;

interface FeeCalculateInterface
{
    public function calculate(string $amount, string $currency): string;
}
