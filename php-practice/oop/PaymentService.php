<?php

declare(strict_types=1);
require_once __DIR__ .'/PaymentMethod.php';

class PaymentService 
{
    private PaymentMethod $payment;
    public function  __construct(PaymentMethod $paymentM)
    {
        $this->payment = $paymentM;
    }

    public function processPayment(float $amount): void
    {
        $this->payment->pay($amount);
    }

}