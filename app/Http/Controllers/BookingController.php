<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $bookings = Booking::latest()->paginate(10);
        return view('bookings.index', compact('bookings'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('bookings.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:255',
            'address' => 'required|string',
            'check_in_date' => 'required|date',
            'check_out_date' => 'required|date|after_or_equal:check_in_date',
            'adults' => 'required|integer|min:1',
            'children' => 'required|integer|min:0',
            'room_type' => 'required|string',
        ]);

        // For now, we are hardcoding some values.
        // Later, we will implement the logic to calculate the total cost and assign a room.
        $validatedData['total_cost'] = 100.00;
        $validatedData['room_id'] = 1;
        $validatedData['user_id'] = auth()->id();
        $validatedData['status'] = 'confirmed'; // Set default status

        $booking = Booking::create($validatedData);

        return redirect()->route('bookings.confirmation', $booking);
    }

    /**
     * Display the specified resource.
     */
    public function show(Booking $booking)
    {
        return view('bookings.show', compact('booking'));
    }

    /**
     * Display a booking confirmation.
     */
    public function confirmation(Booking $booking)
    {
        return view('bookings.confirmation', compact('booking'));
    }

    /**
     * Show the form for checking in a booking.
     */
    public function checkin(Booking $booking)
    {
        return view('bookings.checkin', compact('booking'));
    }

    /**
     * Show the form for checking out a booking.
     */
    public function checkout(Booking $booking)
    {
        return view('bookings.checkout', compact('booking'));
    }
}
