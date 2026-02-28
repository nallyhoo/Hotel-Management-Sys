<?php

namespace App\Http\Controllers;

use App\Models\Guest;
use Illuminate\Http\Request;

class GuestController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $guests = Guest::latest()->paginate(10);
        return view('guests.index', compact('guests'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('guests.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'full_name' => 'required|string|max:255',
            'email' => 'required|email|unique:guests,email',
            'phone_number' => 'required|string|max:20',
            'date_of_birth' => 'nullable|date',
            'gender' => 'nullable|string',
            'id_number' => 'nullable|string|max:255',
            'dietary_requirements' => 'nullable|string',
            'pillow_preferences' => 'nullable|string',
            'notes' => 'nullable|string',
            'loyalty_member' => 'boolean',
        ]);

        $validatedData['loyalty_member'] = $request->has('loyalty_member');

        Guest::create($validatedData);

        return redirect()->route('guests.index')->with('success', 'Guest successfully added.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Guest $guest)
    {
        return view('guests.show', compact('guest'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Guest $guest)
    {
        return view('guests.edit', compact('guest'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Guest $guest)
    {
        $validatedData = $request->validate([
            'full_name' => 'required|string|max:255',
            'email' => 'required|email|unique:guests,email,' . $guest->id,
            'phone_number' => 'required|string|max:20',
        ]);

        $guest->update($validatedData);

        return redirect()->route('guests.index')->with('success', 'Guest successfully updated.');
    }
}
