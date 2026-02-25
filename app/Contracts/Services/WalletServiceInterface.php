<?php

namespace App\Contracts\Services;

interface WalletServiceInterface
{
    public function deposit(int $userId, string $currency, string $amount, string $txHash): void;
    public function withdraw(int $userId, string $currency, string $amount): void;
}
