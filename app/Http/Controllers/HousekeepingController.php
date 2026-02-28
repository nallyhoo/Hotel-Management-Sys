<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HousekeepingController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('housekeeping.index');
    }

    /**
     * Display the assign staff screen.
     */
    public function assignStaff()
    {
        return view('housekeeping.assign-staff');
    }
}
