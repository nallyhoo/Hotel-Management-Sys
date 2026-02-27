@extends('layouts.app')

@section('content')
<div class="p-8 bg-gray-100">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-gray-800">Staff Member Profile</h1>
        <div>
            <button class="bg-orange-500 text-white px-4 py-2 rounded-lg shadow-md hover:bg-orange-600">Edit Profile</button>
            <button class="ml-2 text-gray-500"><i class="material-symbols-outlined">more_vert</i></button>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="md:col-span-1">
            <div class="bg-white p-6 rounded-lg shadow-md text-center">
                <img src="https://i.pravatar.cc/150?u=a042581f4e29026704d" alt="Alex Rivera" class="w-32 h-32 rounded-full mx-auto mb-4">
                <h2 class="text-xl font-bold">{{ $user->name }}</h2>
                <p class="text-gray-500">{{ $user->job_title }}</p>
                <p class="text-gray-500 text-sm">ID: {{ $user->employee_id }} • {{ $user->department }}</p>
                <button class="w-full bg-orange-500 text-white mt-6 py-2 rounded-lg shadow-md hover:bg-orange-600">Send Message</button>
                <button class="w-full bg-gray-200 text-gray-800 mt-2 py-2 rounded-lg shadow-md hover:bg-gray-300">Voice Call</button>
            </div>
            <div class="bg-white p-6 rounded-lg shadow-md mt-6">
                <ul>
                    <li class="py-2 border-b border-gray-200 font-bold text-orange-500"><a href="#">Personal Info</a></li>
                    <li class="py-2 border-b border-gray-200"><a href="#" class="text-gray-600 hover:text-gray-800">Shifts & Schedule</a></li>
                    <li class="py-2 border-b border-gray-200"><a href="#" class="text-gray-600 hover:text-gray-800">Performance History</a></li>
                    <li class="py-2 border-b border-gray-200"><a href="#" class="text-gray-600 hover:text-gray-800">Recent Activity</a></li>
                    <li class="py-2"><a href="#" class="text-gray-600 hover:text-gray-800">Documents</a></li>
                </ul>
            </div>
        </div>
        <div class="md:col-span-2">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
                <div class="bg-white p-6 rounded-lg shadow-md">
                    <h3 class="text-gray-500">Performance</h3>
                    <p class="text-3xl font-bold">98%</p>
                    <p class="text-green-500 text-sm">+2.5% this month</p>
                </div>
                <div class="bg-white p-6 rounded-lg shadow-md">
                    <h3 class="text-gray-500">Attendance</h3>
                    <p class="text-3xl font-bold">100%</p>
                    <p class="text-gray-500 text-sm">No absences recorded</p>
                </div>
                <div class="bg-white p-6 rounded-lg shadow-md">
                    <h3 class="text-gray-500">Active Projects</h3>
                    <p class="text-3xl font-bold">12</p>
                    <p class="text-green-500 text-sm">+2 new this week</p>
                </div>
            </div>
            <div class="bg-white p-6 rounded-lg shadow-md">
                <div class="border-b border-gray-200 mb-4">
                    <nav class="-mb-px flex space-x-8" aria-label="Tabs">
                        <a href="#" class="border-orange-500 text-orange-600 whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm">Details</a>
                        <a href="#" class="border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300 whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm">Upcoming Shifts</a>
                        <a href="#" class="border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300 whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm">Timeline</a>
                    </nav>
                </div>
                <div>
                    <h3 class="text-lg font-bold text-gray-800 mb-4">Personal Information</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <p class="text-gray-500">Full Name</p>
                            <p>{{ $user->name }}</p>
                        </div>
                        <div>
                            <p class="text-gray-500">Email Address</p>
                            <p>{{ $user->professional_email }}</p>
                        </div>
                        <div>
                            <p class="text-gray-500">Phone</p>
                            <p>{{ $user->phone }}</p>
                        </div>
                        <div>
                            <p class="text-gray-500">Address</p>
                            <p>{{ $user->address }}</p>
                        </div>
                        <div>
                            <p class="text-gray-500">Employment Status</p>
                            <p>{{ $user->contract_type }}</p>
                        </div>
                        <div>
                            <p class="text-gray-500">Date of Joining</p>
                            <p>{{ $user->joining_date }}</p>
                        </div>
                    </div>
                </div>
                <div class="mt-6">
                    <div class="flex justify-between items-center mb-4">
                        <h3 class="text-lg font-bold text-gray-800">Active Shifts (This Week)</h3>
                        <a href="#" class="text-orange-500">View Calendar</a>
                    </div>
                    <div class="border border-gray-200 rounded-lg">
                        <div class="p-4 border-b border-gray-200 flex justify-between items-center">
                            <div>
                                <p class="font-bold">Morning Productivity Shift</p>
                                <p class="text-gray-500 text-sm">08:00 AM - 04:00 PM • Main Office</p>
                            </div>
                            <span class="bg-orange-100 text-orange-500 text-xs font-medium mr-2 px-2.5 py-0.5 rounded-full">PRIMARY</span>
                        </div>
                        <div class="p-4 flex justify-between items-center">
                            <div>
                                <p class="font-bold">Remote Collaboration</p>
                                <p class="text-gray-500 text-sm">09:00 AM - 05:00 PM • Remote</p>
                            </div>
                            <span class="bg-gray-100 text-gray-800 text-xs font-medium mr-2 px-2.5 py-0.5 rounded-full">STANDARD</span>
                        </div>
                    </div>
                </div>
                <div class="mt-6">
                    <h3 class="text-lg font-bold text-gray-800 mb-4">Recent Activity</h3>
                    <ul>
                        <li class="mb-4">
                            <p class="font-bold">Completed Project: Mobile App Revamp</p>
                            <p class="text-gray-500 text-sm">2 hours ago • Engineering Team</p>
                        </li>
                        <li class="mb-4">
                            <p class="font-bold">Shift Check-in: Standard Morning</p>
                            <p class="text-gray-500 text-sm">Today, 07:58 AM • Headquarters</p>
                        </li>
                        <li>
                            <p class="font-bold">Updated Performance Metrics</p>
                            <p class="text-gray-500 text-sm">Yesterday, 04:30 PM • Admin Panel</p>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
