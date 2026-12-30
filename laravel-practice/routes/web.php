<?php

use App\Http\Controllers\BookingController;
use Illuminate\Support\Facades\Route;

Route::inertia('/', 'welcome')->name('home');
Route::get('/bookings', [BookingController::class, 'index']);
Route::get('/bookings/create', [BookingController::class, 'create']);
Route::get('/bookings/{id}', [BookingController::class, 'show']);
Route::patch('/bookings/{id}', [BookingController::class, 'update']);
Route::get('/bookings/{id}/edit', [BookingController::class, 'edit']);
Route::delete('/bookings/{id}', [BookingController::class, 'destroy']);
Route::post('/bookings', [BookingController::class, 'store']);
Route::get('/booking-test', function () {
    return view('booking-test');
});
