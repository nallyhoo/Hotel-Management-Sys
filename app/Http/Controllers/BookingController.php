<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class BookingController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('bookings.index');
    }

    /**
     * Display the specified resource.
     */
    public function show($booking)
    {
        // For now, we are not fetching real data, so we can just return the view.
        // Later, we will use the $booking parameter to fetch the correct booking from the database.
        return view('bookings.show');
    }

    /**
     * Show the form for checking in a booking.
     */
    public function checkin($booking)
    {
        // For now, we are not fetching real data, so we can just return the view.
        // Later, we will use the $booking parameter to fetch the correct booking from the database.
        return view('bookings.checkin');
    }

    /**
     * Show the form for checking out a booking.
     */
    public function checkout($booking)
    {
        // For now, we are not fetching real data, so we can just return the view.
        // Later, we will use the $booking parameter to fetch the correct booking from the database.
        return view('bookings.checkout');
    }
}
