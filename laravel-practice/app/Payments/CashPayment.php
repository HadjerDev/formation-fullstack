<?php

namespace App\Payments;

use App\Contracts\PaymentMethod;

class CashPayment implements PaymentMethod
{
    public function pay(float $amount): void
    {
        echo "Payment of {$amount} CAD in cash."
        .PHP_EOL;
    }
}
