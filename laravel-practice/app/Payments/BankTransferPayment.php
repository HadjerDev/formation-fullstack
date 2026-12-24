<?php

namespace App\Payments;

use App\Contracts\PaymentMethod;

class BankTransferPayment implements PaymentMethod
{
    public function pay(float $amount): void
    {
        echo "Payment of {$amount} CAD by bank transfer."
        .PHP_EOL;
    }
}
