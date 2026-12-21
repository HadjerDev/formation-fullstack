<?php 
namespace PhotoStudio\Payments;
use PhotoStudio\Contracts\PaymentMethod;


class CashPayment implements PaymentMethod
{
    public function pay(float $amount): void
    {
        echo
        "Cash payment of " 
        . $amount 
        . " CAD completed" 
        . PHP_EOL;
    }
}