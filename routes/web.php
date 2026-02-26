<?php

use App\Http\Controllers\BookingController;
use App\Http\Controllers\GuestController;
use App\Http\Controllers\HousekeepingController;
use App\Http\Controllers\RoomController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/login', function () {
    return view('auth.login');
})->name('login');

Route::get('/dashboard', function () {
    return view('dashboard');
})->name('dashboard');

Route::controller(BookingController::class)->group(function () {
    Route::get('/bookings', 'index')->name('bookings.index');
    Route::get('/bookings/{booking}', 'show')->name('bookings.show');
    Route::get('/bookings/{booking}/check-in', 'checkin')->name('bookings.checkin');
});

Route::controller(RoomController::class)->group(function () {
    Route::get('/rooms', 'index')->name('rooms.index');
});

Route::controller(GuestController::class)->group(function () {
    Route::get('/guests', 'index')->name('guests.index');
});

Route::controller(HousekeepingController::class)->group(function () {
    Route::get('/housekeeping', 'index')->name('housekeeping.index');
});
