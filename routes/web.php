<?php

use App\Http\Controllers\BookingController;
use App\Http\Controllers\GuestController;
use App\Http\Controllers\HousekeepingController;
use App\Http\Controllers\InventoryController;
use App\Http\Controllers\PayrollController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\RoomController;
use App\Http\Controllers\StaffController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/login', function () {
    return view('auth.login');
})->name('login')->middleware('guest');

Route::post('/login', [\App\Http\Controllers\AuthController::class, 'login']);
Route::post('/logout', [\App\Http\Controllers\AuthController::class, 'logout'])->name('logout');

Route::get('/dashboard', function () {
    return view('dashboard');
})->name('dashboard')->middleware('auth');

Route::controller(BookingController::class)->group(function () {
    Route::get('/bookings', 'index')->name('bookings.index');
    Route::get('/bookings/create', 'create')->name('bookings.create');
    Route::post('/bookings', 'store')->name('bookings.store');
    Route::get('/bookings/{booking}', 'show')->name('bookings.show');
    Route::get('/bookings/{booking}/confirmation', 'confirmation')->name('bookings.confirmation');
    Route::get('/bookings/{booking}/check-in', 'checkin')->name('bookings.checkin');
    Route::get('/bookings/{booking}/checkout', 'checkout')->name('bookings.checkout');
});

Route::controller(RoomController::class)->group(function () {
    Route::get('/rooms', 'index')->name('rooms.index');
});

Route::controller(GuestController::class)->group(function () {
    Route::get('/guests', 'index')->name('guests.index');
    Route::get('/guests/create', 'create')->name('guests.create');
    Route::post('/guests', 'store')->name('guests.store');
    Route::get('/guests/{guest}', 'show')->name('guests.show');
    Route::get('/guests/{guest}/edit', 'edit')->name('guests.edit');
    Route::put('/guests/{guest}', 'update')->name('guests.update');
});

Route::controller(HousekeepingController::class)->group(function () {
    Route::get('/housekeeping', 'index')->name('housekeeping.index');
    Route::get('/housekeeping/assign-staff', 'assignStaff')->name('housekeeping.assign-staff');
});

Route::controller(ReportController::class)->group(function () {
    Route::get('/reports', 'index')->name('reports.index');
});

Route::controller(StaffController::class)->group(function () {
    Route::get('/staff', 'index')->name('staff.index');
    Route::get('/staff/create', 'create')->name('staff.create');
    Route::post('/staff', 'store')->name('staff.store');
    Route::get('/staff/roster', 'roster')->name('staff.roster');
    Route::get('/staff/{user}', 'show')->name('staff.show');
});

Route::controller(PayrollController::class)->group(function () {
    Route::get('/payroll', 'index')->name('payroll.index');
});

Route::controller(InventoryController::class)->group(function () {
    Route::get('/inventory', 'index')->name('inventory.index');
    Route::get('/inventory/purchase-order/create', 'createPurchaseOrder')->name('inventory.purchase-order.create');
    Route::get('/inventory/vendors', 'vendors')->name('inventory.vendors');
    Route::get('/inventory/linen-tracking', 'linenTracking')->name('inventory.linen-tracking');
    Route::get('/inventory/asset-registry', 'assetRegistry')->name('inventory.asset-registry');
});
