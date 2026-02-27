<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class GuestController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('guests.index');
    }

    /**
     * Display the specified resource.
     */
    public function show()
    {
        return view('guests.show');
    }
}
