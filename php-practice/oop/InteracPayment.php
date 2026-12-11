<?php

declare(strict_types=1);
require_once __DIR__ .'/PaymentMethod.php';

class InteracPayment implements PaymentMethod
{
    public function pay(float $amount): void
    {
        echo "The Interac payment of "
        . $amount . " CAD " 
        . "was successful. "
        . PHP_EOL;
    }
}
    