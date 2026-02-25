<?php

namespace App\Services;

use App\Contracts\Services\FeeCalculateInterface;

class FeeCalculate implements FeeCalculateInterface
{
    private const FEE_PERCENT = '0.02'; // 2% fee

    /**
     * @param string $amount
     * @param string $currency
     * @return string
     */
    public function calculate(string $amount, string $currency): string {
        return bcmul($amount, self::FEE_PERCENT, 6);
    }

}
