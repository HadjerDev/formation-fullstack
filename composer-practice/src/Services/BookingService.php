<?php 
namespace PhotoStudio\Services;

use PhotoStudio\Contracts\PaymentMethod;

class BookingService 
{
    private PaymentMethod $payment;

    public function __construct(PaymentMethod $payment) 
    {
        $this->payment = $payment;
    }

    public function book(float $amount): void
    {
        echo "Booking confirmed." . PHP_EOL;
       // $bookingservice = new BookigService($payment);
        $this->payment->pay($amount);
    }
}