<?php 
require_once __DIR__ . '/vendor/autoload.php';
use PhotoStudio\Models\Client;
use PhotoStudio\Payments\CashPayment;
use PhotoStudio\Payments\CardPayment;
use PhotoStudio\Payments\BankTransferPayment;
use PhotoStudio\Services\BookingService;

$client = new Client("Sabrina", "sabrina@gmail.com");
$client->displayInfo();

$cash = new CashPayment();
$cash->pay(150);

$card = new CardPayment();
$card->pay(300);

$booking = new BookingService($cash);
$booking->book(250);

$bookingCard = new BookingService($card);
$bookingCard->book(450);

$bankTransfer = new BankTransferPayment();

$bookingBankTransfer = new BookingService($bankTransfer);
$bookingBankTransfer->book(500);
