<?php

namespace App\Contracts\Repositories;

use App\Models\Wallet;

interface WalletRepositoryInterface
{
    public function findOrCreateWithLock(int $userId, string $currency): Wallet;
    public function updateBalance(Wallet $wallet, string $amount): void;
    public function logTransaction(int $walletId, string $type, string $amount, ?string $txHash): void;
    public function transactionExists(string $txHash): bool;
}
