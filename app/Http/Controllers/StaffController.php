<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class StaffController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $users = User::all();
        return view('staff.index', compact('users'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('staff.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'full_name' => 'required|string|max:255',
            'dob' => 'required|date',
            'gender' => 'required|string',
            'email' => 'required|email|unique:users,email',
            'phone' => 'required|string',
            'address' => 'required|string',
            'employee_id' => 'required|string|unique:users,employee_id',
            'joining_date' => 'required|date',
            'department' => 'required|string',
            'job_title' => 'required|string',
            'contract_type' => 'required|string',
            'salary' => 'required|numeric',
            'system_role' => 'required|string',
            'workspace_access' => 'required|array',
            'professional_email' => 'required|email|unique:users,professional_email',
            'password' => 'required|string|min:8',
        ]);

        $user = User::create([
            'name' => $validatedData['full_name'],
            'email' => $validatedData['email'],
            'password' => Hash::make($validatedData['password']),
            'gender' => $validatedData['gender'],
            'dob' => $validatedData['dob'],
            'phone' => $validatedData['phone'],
            'address' => $validatedData['address'],
            'employee_id' => $validatedData['employee_id'],
            'joining_date' => $validatedData['joining_date'],
            'department' => $validatedData['department'],
            'job_title' => $validatedData['job_title'],
            'contract_type' => $validatedData['contract_type'],
            'salary' => $validatedData['salary'],
            'system_role' => $validatedData['system_role'],
            'workspace_access' => $validatedData['workspace_access'],
            'professional_email' => $validatedData['professional_email'],
        ]);

        return redirect()->route('staff.index')->with('success', 'Employee created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(User $user)
    {
        return view('staff.show', compact('user'));
    }

    /**
     * Display the staff shift roster.
     */
    public function roster()
    {
        return view('staff.roster');
    }
}
