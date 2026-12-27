<?php

namespace App\Http\Controllers;

use App\Services\BookingService;
use Illuminate\Http\Request;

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

    public function store(Request $request): string
    {
        // $amount = $request->input('amount');
        $validated = $request->validate(['amount' => 'required|numeric|min:1']);
        $amount = $validated['amount'];
        $this->booking->book($amount);

        return 'Booking processed successfully';
    }
}
