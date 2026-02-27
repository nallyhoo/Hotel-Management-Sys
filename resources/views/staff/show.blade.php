@extends('layouts.app')

@section('content')
<div class="p-8">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-text-main dark:text-text-light">Staff Member Profile</h1>
        <div>
            <x-button variant="primary">Edit Profile</x-button>
            <x-button variant="secondary" class="ml-2"><i class="material-symbols-outlined">more_vert</i></x-button>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="md:col-span-1">
            <x-card class="p-6 text-center">
                <img src="https://i.pravatar.cc/150?u=a042581f4e29026704d" alt="Alex Rivera" class="w-32 h-32 rounded-full mx-auto mb-4">
                <h2 class="text-xl font-bold">{{ $user->name }}</h2>
                <p class="text-text-sub">{{ $user->job_title }}</p>
                <p class="text-text-sub text-sm">ID: {{ $user->employee_id }} • {{ $user->department }}</p>
                <x-button class="w-full mt-6">Send Message</x-button>
                <x-button variant="secondary" class="w-full mt-2">Voice Call</x-button>
            </x-card>
            <x-card class="p-6 mt-6">
                <ul>
                    <li class="py-2 border-b border-stone-200 dark:border-stone-700 font-bold text-primary"><a href="#">Personal Info</a></li>
                    <li class="py-2 border-b border-stone-200 dark:border-stone-700"><a href="#" class="text-text-sub hover:text-text-main dark:hover:text-text-light">Shifts & Schedule</a></li>
                    <li class="py-2 border-b border-stone-200 dark:border-stone-700"><a href="#" class="text-text-sub hover:text-text-main dark:hover:text-text-light">Performance History</a></li>
                    <li class="py-2 border-b border-stone-200 dark:border-stone-700"><a href="#" class="text-text-sub hover:text-text-main dark:hover:text-text-light">Recent Activity</a></li>
                    <li class="py-2"><a href="#" class="text-text-sub hover:text-text-main dark:hover:text-text-light">Documents</a></li>
                </ul>
            </x-card>
        </div>
        <div class="md:col-span-2">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
                <x-card class="p-6">
                    <h3 class="text-text-sub">Performance</h3>
                    <p class="text-3xl font-bold">98%</p>
                    <p class="text-green-500 text-sm">+2.5% this month</p>
                </x-card>
                <x-card class="p-6">
                    <h3 class="text-text-sub">Attendance</h3>
                    <p class="text-3xl font-bold">100%</p>
                    <p class="text-text-sub text-sm">No absences recorded</p>
                </x-card>
                <x-card class="p-6">
                    <h3 class="text-text-sub">Active Projects</h3>
                    <p class="text-3xl font-bold">12</p>
                    <p class="text-green-500 text-sm">+2 new this week</p>
                </x-card>
            </div>
            <x-card class="p-6">
                <div class="border-b border-stone-200 dark:border-stone-700 mb-4">
                    <nav class="-mb-px flex space-x-8" aria-label="Tabs">
                        <a href="#" class="border-primary text-primary whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm">Details</a>
                        <a href="#" class="border-transparent text-text-sub hover:text-text-main dark:hover:text-text-light hover:border-stone-300 dark:hover:border-stone-600 whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm">Upcoming Shifts</a>
                        <a href="#" class="border-transparent text-text-sub hover:text-text-main dark:hover:text-text-light hover:border-stone-300 dark:hover:border-stone-600 whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm">Timeline</a>
                    </nav>
                </div>
                <div>
                    <h3 class="text-lg font-bold text-text-main dark:text-text-light mb-4">Personal Information</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <p class="text-text-sub">Full Name</p>
                            <p>{{ $user->name }}</p>
                        </div>
                        <div>
                            <p class="text-text-sub">Email Address</p>
                            <p>{{ $user->professional_email }}</p>
                        </div>
                        <div>
                            <p class="text-text-sub">Phone</p>
                            <p>{{ $user->phone }}</p>
                        </div>
                        <div>
                            <p class="text-text-sub">Address</p>
                            <p>{{ $user->address }}</p>
                        </div>
                        <div>
                            <p class="text-text-sub">Employment Status</p>
                            <p>{{ $user->contract_type }}</p>
                        </div>
                        <div>
                            <p class="text-text-sub">Date of Joining</p>
                            <p>{{ $user->joining_date }}</p>
                        </div>
                    </div>
                </div>
                <div class="mt-6">
                    <div class="flex justify-between items-center mb-4">
                        <h3 class="text-lg font-bold text-text-main dark:text-text-light">Active Shifts (This Week)</h3>
                        <a href="#" class="text-primary">View Calendar</a>
                    </div>
                    <div class="border border-stone-200 dark:border-stone-700 rounded-lg">
                        <div class="p-4 border-b border-stone-200 dark:border-stone-700 flex justify-between items-center">
                            <div>
                                <p class="font-bold">Morning Productivity Shift</p>
                                <p class="text-text-sub text-sm">08:00 AM - 04:00 PM • Main Office</p>
                            </div>
                            <span class="bg-primary/10 text-primary text-xs font-medium mr-2 px-2.5 py-0.5 rounded-full">PRIMARY</span>
                        </div>
                        <div class="p-4 flex justify-between items-center">
                            <div>
                                <p class="font-bold">Remote Collaboration</p>
                                <p class="text-text-sub text-sm">09:00 AM - 05:00 PM • Remote</p>
                            </div>
                            <span class="bg-stone-100 dark:bg-stone-800 text-text-sub text-xs font-medium mr-2 px-2.5 py-0.5 rounded-full">STANDARD</span>
                        </div>
                    </div>
                </div>
                <div class="mt-6">
                    <h3 class="text-lg font-bold text-text-main dark:text-text-light mb-4">Recent Activity</h3>
                    <ul>
                        <li class="mb-4">
                            <p class="font-bold">Completed Project: Mobile App Revamp</p>
                            <p class="text-text-sub text-sm">2 hours ago • Engineering Team</p>
                        </li>
                        <li class="mb-4">
                            <p class="font-bold">Shift Check-in: Standard Morning</p>
                            <p class="text-text-sub text-sm">Today, 07:58 AM • Headquarters</p>
                        </li>
                        <li>
                            <p class="font-bold">Updated Performance Metrics</p>
                            <p class="text-text-sub text-sm">Yesterday, 04:30 PM • Admin Panel</p>
                        </li>
                    </ul>
                </div>
            </x-card>
        </div>
    </div>
</div>
@endsection