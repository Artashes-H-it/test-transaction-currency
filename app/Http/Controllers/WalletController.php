<?php

namespace App\Http\Controllers;

use App\Contracts\Services\WalletServiceInterface;
use App\Http\Requests\TransactionRequest;
use Illuminate\Http\JsonResponse;

class WalletController extends Controller
{
    public function __construct(
        protected WalletServiceInterface $walletService
    ) {}

    /**
     * @param TransactionRequest $request
     * @return JsonResponse
     */
    public function deposit(TransactionRequest $request): JsonResponse
    {
        $validated = $request->validated();

        try {
            $this->walletService->deposit(
                $validated['user_id'],
                $validated['currency_id'],
                $validated['amount'],
                $validated['tx_hash']
            );
            return response()->json(['message' => 'Success']);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 400);
        }
    }

    /**
     * @param TransactionRequest $request
     * @return JsonResponse
     */
    public function withdraw(TransactionRequest $request): JsonResponse
    {
        $validated = $request->validated();

        try {
            $this->walletService->withdraw(
                $validated['user_id'],
                $validated['currency_id'],
                $validated['amount'],
                $validated['tx_hash']
            );
            return response()->json(['message' => 'Success']);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 400);
        }
    }
}
