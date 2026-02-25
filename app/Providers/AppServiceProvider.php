<?php

namespace App\Providers;

use App\Contracts\Repositories\WalletRepositoryInterface;
use App\Contracts\Services\FeeCalculateInterface;
use App\Contracts\Services\WalletServiceInterface;
use App\Repositories\WalletRepository;
use App\Services\FeeCalculate;
use App\Services\WalletService;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(
            WalletRepositoryInterface::class,
            WalletRepository::class
        );
        $this->app->bind(
            WalletServiceInterface::class,
            WalletService::class
        );
        $this->app->bind(
            FeeCalculateInterface::class,
            FeeCalculate::class
        );
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
