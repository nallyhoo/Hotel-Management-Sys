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
                <h2 class="text-xl font-bold">{{ $user->name ?? 'Alex Rivera' }}</h2>
                <p class="text-text-sub">{{ $user->job_title ?? 'Senior Operations Manager' }}</p>
                <p class="text-text-sub text-sm">ID: {{ $user->employee_id ?? 'ST-9421' }} • {{ $user->department ?? 'Operations' }}</p>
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
        <div class="md:col-span-2" x-data="{ activeTab: 'details' }">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
                <!-- ... (stats remain same) ... -->
                <x-card class="p-6">
                    <h3 class="text-text-sub text-sm uppercase font-bold tracking-wider mb-2">Service Rating</h3>
                    <p class="text-3xl font-black text-text-main dark:text-text-light">4.8/5</p>
                    <p class="text-green-500 text-sm font-bold">+0.2 this month</p>
                </x-card>
                <x-card class="p-6">
                    <h3 class="text-text-sub text-sm uppercase font-bold tracking-wider mb-2">Attendance</h3>
                    <p class="text-3xl font-black text-text-main dark:text-text-light">100%</p>
                    <p class="text-text-sub text-sm font-medium">No absences recorded</p>
                </x-card>
                <x-card class="p-6">
                    <h3 class="text-text-sub text-sm uppercase font-bold tracking-wider mb-2">Shifts Completed</h3>
                    <p class="text-3xl font-black text-text-main dark:text-text-light">24</p>
                    <p class="text-green-500 text-sm font-bold">+2 extra shifts</p>
                </x-card>
            </div>
            <x-card class="p-6">
                <div class="border-b border-stone-200 dark:border-stone-700 mb-6">
                    <nav class="-mb-px flex space-x-8" aria-label="Tabs">
                        <button
                            @click="activeTab = 'details'"
                            :class="activeTab === 'details' ? 'border-primary text-primary' : 'border-transparent text-text-sub hover:text-text-main dark:hover:text-text-light hover:border-stone-300 dark:hover:border-stone-600'"
                            class="whitespace-nowrap py-4 px-1 border-b-2 font-bold text-sm transition-all">
                            Details
                        </button>
                        <button
                            @click="activeTab = 'shifts'"
                            :class="activeTab === 'shifts' ? 'border-primary text-primary' : 'border-transparent text-text-sub hover:text-text-main dark:hover:text-text-light hover:border-stone-300 dark:hover:border-stone-600'"
                            class="whitespace-nowrap py-4 px-1 border-b-2 font-bold text-sm transition-all">
                            Upcoming Shifts
                        </button>
                        <button
                            @click="activeTab = 'timeline'"
                            :class="activeTab === 'timeline' ? 'border-primary text-primary' : 'border-transparent text-text-sub hover:text-text-main dark:hover:text-text-light hover:border-stone-300 dark:hover:border-stone-600'"
                            class="whitespace-nowrap py-4 px-1 border-b-2 font-bold text-sm transition-all">
                            Timeline
                        </button>
                    </nav>
                </div>

                <div x-show="activeTab === 'details'" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4" x-transition:enter-end="opacity-100 translate-y-0">
                    <h3 class="text-lg font-bold text-text-main dark:text-text-light mb-4">Personal Information</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 bg-stone-50/50 dark:bg-stone-800/20 p-6 rounded-xl border border-stone-100 dark:border-stone-800">
                        <div>
                            <p class="text-text-sub text-xs uppercase font-bold tracking-widest mb-1">Full Name</p>
                            <p class="font-bold text-text-main dark:text-text-light">{{ $user->name }}</p>
                        </div>
                        <div>
                            <p class="text-text-sub text-xs uppercase font-bold tracking-widest mb-1">Email Address</p>
                            <p class="font-bold text-text-main dark:text-text-light">{{ $user->professional_email }}</p>
                        </div>
                        <div>
                            <p class="text-text-sub text-xs uppercase font-bold tracking-widest mb-1">Phone</p>
                            <p class="font-bold text-text-main dark:text-text-light">{{ $user->phone }}</p>
                        </div>
                        <div>
                            <p class="text-text-sub text-xs uppercase font-bold tracking-widest mb-1">Address</p>
                            <p class="font-bold text-text-main dark:text-text-light">{{ $user->address }}</p>
                        </div>
                        <div>
                            <p class="text-text-sub text-xs uppercase font-bold tracking-widest mb-1">Employment Status</p>
                            <p class="font-bold text-text-main dark:text-text-light">{{ $user->contract_type }}</p>
                        </div>
                        <div>
                            <p class="text-text-sub text-xs uppercase font-bold tracking-widest mb-1">Date of Joining</p>
                            <p class="font-bold text-text-main dark:text-text-light">{{ $user->joining_date }}</p>
                        </div>
                    </div>
                </div>

                <div x-show="activeTab === 'shifts'" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4" x-transition:enter-end="opacity-100 translate-y-0">
                    <div class="flex justify-between items-center mb-4">
                        <h3 class="text-lg font-bold text-text-main dark:text-text-light">Active Shifts (This Week)</h3>
                        <a href="{{ route('staff.roster') }}" class="text-primary font-bold text-sm flex items-center gap-1">
                            View Full Roster
                            <span class="material-symbols-outlined text-sm">arrow_forward</span>
                        </a>
                    </div>
                    <div class="space-y-3">
                        <div class="p-4 bg-white dark:bg-surface-dark border border-stone-200 dark:border-stone-700 rounded-xl flex justify-between items-center shadow-sm hover:border-primary/50 transition-colors">
                            <div class="flex items-center gap-4">
                                <div class="size-10 bg-primary/10 rounded-lg flex items-center justify-center text-primary font-black">M</div>
                                <div>
                                    <p class="font-bold text-text-main dark:text-text-light">Morning Operations Shift</p>
                                    <p class="text-text-sub text-sm">08:00 AM - 04:00 PM • Main Lobby</p>
                                </div>
                            </div>
                            <span class="bg-primary/10 text-primary text-[10px] font-black tracking-widest uppercase px-2 py-0.5 rounded-full">PRIMARY</span>
                        </div>
                        <div class="p-4 bg-white dark:bg-surface-dark border border-stone-200 dark:border-stone-700 rounded-xl flex justify-between items-center shadow-sm hover:border-primary/50 transition-colors">
                            <div class="flex items-center gap-4">
                                <div class="size-10 bg-slate-100 dark:bg-stone-800 rounded-lg flex items-center justify-center text-text-sub font-black">E</div>
                                <div>
                                    <p class="font-bold text-text-main dark:text-text-light">Evening Handover</p>
                                    <p class="text-text-sub text-sm">03:30 PM - 05:00 PM • Front Office</p>
                                </div>
                            </div>
                            <span class="bg-stone-100 dark:bg-stone-800 text-text-sub text-[10px] font-black tracking-widest uppercase px-2 py-0.5 rounded-full">OVERLAP</span>
                        </div>
                    </div>
                </div>

                <div x-show="activeTab === 'timeline'" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4" x-transition:enter-end="opacity-100 translate-y-0">
                    <h3 class="text-lg font-bold text-text-main dark:text-text-light mb-4">Activity Timeline</h3>
                    <div class="relative pl-6 border-l-2 border-stone-100 dark:border-stone-800 ml-3">
                        <div class="mb-8 relative">
                            <div class="absolute -left-[33px] top-0 size-4 rounded-full bg-primary ring-4 ring-primary/20 ring-offset-4 ring-offset-white dark:ring-offset-surface-dark"></div>
                            <p class="font-bold text-text-main dark:text-text-light">Check-in: RM 304 Assisted</p>
                            <p class="text-text-sub text-sm font-medium">2 hours ago • Front Office Operations</p>
                            <p class="text-xs text-text-sub mt-2 leading-relaxed">Assisted high-profile guest with express check-in and luggage coordination. Handled special pillow request.</p>
                        </div>
                        <div class="mb-8 relative">
                            <div class="absolute -left-[33px] top-0 size-4 rounded-full bg-stone-300 dark:bg-stone-700 ring-4 ring-stone-100 dark:ring-stone-800 ring-offset-4 ring-offset-white dark:ring-offset-surface-dark"></div>
                            <p class="font-bold text-text-main dark:text-text-light">Shift Start: Morning Operations</p>
                            <p class="text-text-sub text-sm font-medium">Today, 07:58 AM • Main Lobby</p>
                        </div>
                        <div class="relative">
                            <div class="absolute -left-[33px] top-0 size-4 rounded-full bg-stone-300 dark:bg-stone-700 ring-4 ring-stone-100 dark:ring-stone-800 ring-offset-4 ring-offset-white dark:ring-offset-surface-dark"></div>
                            <p class="font-bold text-text-main dark:text-text-light">Updated Room Inventory</p>
                            <p class="text-text-sub text-sm font-medium">Yesterday, 04:30 PM • Admin Panel</p>
                        </div>
                    </div>
                </div>
            </x-card>
        </div>
    </div>
</div>
@endsection