<?php

declare(strict_types=1);
require_once __DIR__ .'/PaymentService.php';
require_once __DIR__ .'/CashPayment.php';
require_once __DIR__ .'/InteracPayment.php';


$cash = new CashPayment();

$payment = new PaymentService($cash);
$payment->processPayment(160);

$interac = new InteracPayment();
$payment2 = new PaymentService($interac);

$payment2->processPayment(275);
