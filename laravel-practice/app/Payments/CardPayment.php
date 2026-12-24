<?php

namespace App\Payments;

use App\Contracts\PaymentMethod;

class CardPayment implements PaymentMethod
{
    public function pay(float $amount): void
    {
        echo "Payment of {$amount} CAD by card."
        .PHP_EOL;
    }
}
