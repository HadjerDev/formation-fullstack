<?php

declare(strict_types=1);

require_once __DIR__ . '/Booking.php';
require_once __DIR__ . '/WeddingSession.php';
require_once __DIR__ . '/BabySession.php';


$client = new Client(2, "Sarah");
$baby = new BabySession("Baby", 240);
$booking = new Booking($client, $baby);

echo 
"Client: " . 
$booking->getClient()->getName()
. PHP_EOL
. "Session: "
. $booking->getSession()->getName()
. PHP_EOL
. "Total price: "
. $booking->getTotalPrice()
//. $booking->getSession()->getPrice()
. " CAD "
. PHP_EOL;