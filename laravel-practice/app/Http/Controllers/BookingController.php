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
        $bookings = $this->booking->getAllBookings();

        return view('bookings.index', compact('bookings'));
    }

    public function show($id)
    {
        return 'Booking number: '.$id;
    }

    public function store(StoreBookingRequest $request)
    {

        $validatedVar = $request->validated();
        $amount = $validatedVar['amount'];
        $this->booking->book($amount);

        return redirect('/bookings')->with('success', 'Reservation added successfully.');
    }

    public function create()
    {
        return view('booking-test');
    }

    public function edit(int $id)
    {
        $bookingF = $this->booking->findBooking($id);

        return view('bookings.edit', compact('bookingF'));
    }

    public function update(StoreBookingRequest $request, int $id)
    {
        $validatedVar2 = $request->validated();
        $amount = $validatedVar2['amount'];
        $this->booking->updateBooking($id, $amount);

        return redirect('/bookings')->with('success', 'Reservation updated successfully.');
    }

    public function destroy(int $id)
    {
        $this->booking->deleteBooking($id);

        return redirect('/bookings')->with('success', 'Reservation deleted successfully.');
    }
}
