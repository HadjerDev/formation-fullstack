<?php 

namespace PhotoStudio\Payments;
use PhotoStudio\Contracts\PaymentMethod;

class BankTransferPayment implements PaymentMethod
{
    public function pay(float $amount): void
    {
        
         echo
        "Bank transfer payment of " 
        . $amount 
        . " CAD completed" 
        . PHP_EOL;
    }
}