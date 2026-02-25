<?php

namespace App\Repositories;

use App\Contracts\Repositories\WalletRepositoryInterface;
use App\Models\Transaction;
use App\Models\Wallet;

class WalletRepository implements WalletRepositoryInterface
{
    /**
     * @param int $userId
     * @param string $currency
     * @return Wallet
     */
    public function findOrCreateWithLock(int $userId, string $currency): Wallet
    {
        return Wallet::where('user_id', $userId)
            ->where('currency_id', $currency)
            ->lockForUpdate()
            ->firstOrCreate(['user_id' => $userId, 'currency_id' => $currency]);
    }

    /**
     * @param Wallet $wallet
     * @param string $amount
     * @return void
     */
    public function updateBalance(Wallet $wallet, string $amount): void
    {
        $wallet->balance = bcadd($wallet->balance, $amount, 18);
        $wallet->save();
    }

    /**
     * @param int $walletId
     * @param string $type
     * @param string $amount
     * @param string|null $txHash
     * @return void
     */
    public function logTransaction(int $walletId, string $type, string $amount, ?string $txHash): void
    {
        Transaction::create([
            'wallet_id' => $walletId,
            'type' => $type,
            'amount' => $amount,
            'tx_hash' => $txHash
        ]);
    }

    /**
     * @param string $txHash
     * @return bool
     */
    public function transactionExists(string $txHash): bool
    {
        return Transaction::where('tx_hash', $txHash)->exists();
    }

}
