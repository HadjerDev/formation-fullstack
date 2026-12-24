<?php

namespace App\Providers;

use App\Contracts\PaymentMethod;
use App\Payments\BankTransferPayment;
use Illuminate\Support\ServiceProvider;

class PaymentServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        $this->app->bind(
            PaymentMethod::class,
            BankTransferPayment::class
        );
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        //
    }
}
