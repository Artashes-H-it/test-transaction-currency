<?php

namespace App\Services;

use App\Contracts\Repositories\WalletRepositoryInterface;
use App\Contracts\Services\FeeCalculateInterface;
use App\Contracts\Services\WalletServiceInterface;
use Exception;
use Illuminate\Support\Facades\DB;

class WalletService implements WalletServiceInterface
{
    public function __construct(
        private WalletRepositoryInterface $repository,
        private FeeCalculateInterface $feeCalculate
    ) {}

    /**
     * @param int $userId
     * @param string $currency
     * @param string $amount
     * @param string $txHash
     * @return void
     */
    public function deposit(int $userId, string $currency, string $amount, string $txHash): void
    {
        DB::transaction(function () use ($userId, $currency, $amount, $txHash) {

            if ($this->repository->transactionExists($txHash)) {
                return;
            }

            $wallet = $this->repository->findOrCreateWithLock($userId, $currency);
            $this->repository->updateBalance($wallet, $amount);
            $this->repository->logTransaction($wallet->id, 'deposit', $amount, $txHash);
        });
    }

    /**
     * @param int $userId
     * @param string $currency
     * @param string $amount
     * @return void
     */
    public function withdraw(int $userId, string $currency, string $amount): void
    {
        DB::transaction(function () use ($userId, $currency, $amount) {
            $wallet = $this->repository->findOrCreateWithLock($userId, $currency);

            $fee = $this->feeCalculate->calculate($amount, $currency);

            $totalDebit = bcadd($amount, $fee, 6);

            if (bccomp($wallet->balance, $totalDebit, 6) === -1) {
                throw new Exception("Insufficient funds.");
            }

            $this->repository->updateBalance($wallet, "-$amount");
            $this->repository->logTransaction($wallet->id, 'withdraw', $amount, null);

            if (bccomp($fee, '0', 6) === 1) {
                $this->repository->updateBalance($wallet, "-$fee");
                $this->repository->logTransaction($wallet->id, 'fee', $fee, null);
            }
        });
    }
}
