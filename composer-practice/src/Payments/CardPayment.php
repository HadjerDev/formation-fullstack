<?php 

namespace PhotoStudio\Payments;
use PhotoStudio\Contracts\PaymentMethod;


class CardPayment implements PaymentMethod
{
    public function pay(float $amount): void
    {
        
         echo
        "Card payment of " 
        . $amount 
        . " CAD completed" 
        . PHP_EOL;
    }
}