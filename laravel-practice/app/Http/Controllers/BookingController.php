<?php

namespace App\Http\Controllers;

use App\Services\BookingService;

class BookingController extends Controller
{
    private BookingService $booking;

    public function __construct(BookingService $booking)
    {
        $this->booking = $booking;
    }

    public function index()
    {
        return 'List of bookings';
    }

    public function show($id)
    {
        return 'Booking number: '.$id;
    }

    public function store(): string
    {
        $this->booking->book(250);

        return 'Booking processed successfully';
    }
}
