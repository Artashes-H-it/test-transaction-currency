<?php

use App\Http\Controllers\WalletController;
use Illuminate\Support\Facades\Route;


//Example parameters

//localhost/deposit?amount=12&currency_id=2&tx_hash="1243"&user_id=1
//localhost/withdraw?amount=300&currency_id=2&tx_hash=221243414&user_id=1

Route::get('/deposit', [WalletController::class, 'deposit']);
Route::get('/withdraw', [WalletController::class, 'withdraw']);

