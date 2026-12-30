<?php

namespace App\Services;

use App\Contracts\PaymentMethod;
use App\Models\Booking;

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
        Booking::create(['amount' => $amount]);
    }

    public function getAllBookings()
    {
        return Booking::all();
    }

    public function updateBooking(int $id, float $amount)
    {
        $bookingU = Booking::findOrFail($id);
        $bookingU->update(['amount' => $amount]);

    }

    public function findBooking(int $id)
    {
        return Booking::findOrFail($id);
    }

    public function deleteBooking(int $id)
    {
        $bookingD = Booking::findOrFail($id);
        $bookingD->delete();
    }
}
