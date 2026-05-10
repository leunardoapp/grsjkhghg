<?php

use App\Http\Controllers\HotelController;
use App\Http\Controllers\PaymentController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HotelController::class, 'index'])->name('home');
Route::get('/search', [HotelController::class, 'search'])->name('hotels.search');
Route::get('/hotels/{propertyId}/rooms', [HotelController::class, 'showRooms'])->name('hotels.rooms');

Route::middleware('auth')->group(function () {
    Route::post('/booking/reserve', [PaymentController::class, 'reserve'])->name('booking.reserve');
    Route::get('/payment/pay/{bookingId}', [PaymentController::class, 'pay'])->name('payment.pay');
    Route::get('/payment/callback', [PaymentController::class, 'callback'])->name('payment.callback');
});
