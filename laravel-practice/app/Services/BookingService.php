<?php

namespace App\Services;

use App\Contracts\PaymentMethod;

class BookingService
{
    private PaymentMethod $payment;

    public function __construct(PaymentMethod $payment)
    {
        $this->payment = $payment;
    }

    public function book(float $amount): void
    {
        echo 'Booking confirmed. '
        .PHP_EOL;
        $this->payment->pay($amount);
    }
}
