<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreBookingRequest;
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

    public function store(StoreBookingRequest $request): string
    {

        $validatedVar = $request->validated();
        $amount = $validatedVar['amount'];
        $this->booking->book($amount);

        return 'Booking processed successfully';
    }
}
