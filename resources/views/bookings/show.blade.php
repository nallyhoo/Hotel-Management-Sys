@extends('layouts.app')

@section('title', 'Booking Details')

@section('content')
<div class="max-w-7xl mx-auto flex flex-col gap-8">
    <div class="flex justify-between items-center">
        <div>
            <div class="text-sm text-text-sub flex items-center gap-2">
                <a href="{{ route('dashboard') }}" class="hover:underline">Home</a>
                <span class="material-symbols-outlined text-xs">chevron_right</span>
                <a href="{{ route('bookings.index') }}" class="hover:underline">Bookings</a>
                <span class="material-symbols-outlined text-xs">chevron_right</span>
                <span class="font-medium text-text-main dark:text-text-light">Booking #{{ $booking->id }}</span>
            </div>
            <div class="flex items-center gap-4 mt-4">
                <h1 class="text-3xl font-bold text-text-main dark:text-text-light">Booking #{{ $booking->id }}</h1>
                <span @class([
                    'px-3 py-1 rounded-full text-sm font-semibold',
                    'bg-green-100 dark:bg-green-900/30 text-green-600 dark:text-green-400' => $booking->status === 'confirmed',
                    'bg-yellow-100 dark:bg-yellow-900/30 text-yellow-600 dark:text-yellow-400' => $booking->status === 'pending',
                    'bg-red-100 dark:bg-red-900/30 text-red-600 dark:text-red-400' => $booking->status === 'cancelled',
                ])>
                    {{ ucfirst($booking->status) }}
                </span>
            </div>
            <p class="text-text-sub mt-1">Booked on {{ $booking->created_at->format('M d, Y') }}</p>
        </div>
        <div class="flex items-center gap-4">
            <x-button variant="secondary" size="lg">
                <span class="material-symbols-outlined">print</span>
                Print
            </x-button>
            <x-button variant="secondary" size="lg">
                <span class="material-symbols-outlined">cancel</span>
                Cancel
            </x-button>
            <x-button href="#" variant="secondary" size="lg">
                <span class="material-symbols-outlined">edit</span>
                Edit Booking
            </x-button>
            <x-button href="{{ route('bookings.checkin', $booking) }}" variant="primary" size="lg">
                <span class="material-symbols-outlined">check_circle</span>
                Check-in
            </x-button>
        </div>
    </div>

    <div class="grid grid-cols-3 gap-8">
        <div class="col-span-2 flex flex-col gap-8">
            <x-card>
                <div class="p-8">
                    <div class="flex justify-between items-center mb-6">
                        <h2 class="text-xl font-bold text-text-main dark:text-text-light flex items-center gap-3">
                            <span class="material-symbols-outlined">person</span>
                            Guest Information
                        </h2>
                        <a href="#" class="text-primary font-bold text-sm hover:underline">View Profile</a>
                    </div>
                    <div class="flex items-center gap-6">
                        <div class="w-16 h-16 rounded-full bg-blue-100 flex items-center justify-center text-blue-500 text-2xl font-bold">{{ substr($booking->first_name, 0, 1) }}{{ substr($booking->last_name, 0, 1) }}</div>
                        <div>
                            <div class="font-bold text-lg text-text-main dark:text-text-light">{{ $booking->first_name }} {{ $booking->last_name }}</div>
                            <div class="text-text-sub text-sm">{{ $booking->adults + $booking->children }} guests</div>
                        </div>
                        <div class="ml-auto">
                            <div class="text-text-sub text-sm font-medium">CONTACT DETAILS</div>
                            <div class="flex items-center gap-2 mt-1">
                                <span class="material-symbols-outlined text-lg">email</span>
                                <a href="mailto:{{ $booking->email }}" class="text-text-main dark:text-text-light hover:underline">{{ $booking->email }}</a>
                            </div>
                            <div class="flex items-center gap-2 mt-1">
                                <span class="material-symbols-outlined text-lg">phone</span>
                                <span class="text-text-main dark:text-text-light">{{ $booking->phone }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </x-card>

            <x-card>
                <div class="p-8">
                    <h2 class="text-xl font-bold text-text-main dark:text-text-light flex items-center gap-3 mb-6">
                        <span class="material-symbols-outlined">calendar_month</span>
                        Stay Details
                    </h2>
                    <div class="grid grid-cols-2 gap-8">
                        <div class="bg-stone-50 dark:bg-stone-800/50 rounded-lg p-6">
                            <div class="text-text-sub text-sm font-medium">CHECK-IN</div>
                            <div class="text-2xl font-bold text-text-main dark:text-text-light mt-1">{{ \Carbon\Carbon::parse($booking->check_in_date)->format('M d, Y') }}</div>
                            <div class="text-text-sub text-sm">After 3:00 PM</div>
                        </div>
                        <div class="bg-stone-50 dark:bg-stone-800/50 rounded-lg p-6">
                            <div class="text-text-sub text-sm font-medium">CHECK-OUT</div>
                            <div class="text-2xl font-bold text-text-main dark:text-text-light mt-1">{{ \Carbon\Carbon::parse($booking->check_out_date)->format('M d, Y') }}</div>
                            <div class="text-text-sub text-sm">Before 11:00 AM</div>
                        </div>
                    </div>
                    <div class="mt-6 flex items-center gap-6 bg-stone-50 dark:bg-stone-800/50 rounded-lg p-4">
                        <img src="https://images.unsplash.com/photo-1618773928121-c32242e63f39?q=80&w=2070&auto=format&fit=crop&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D" alt="Room Image" class="w-32 h-20 rounded-lg object-cover">
                        <div>
                            <div class="font-bold text-lg text-text-main dark:text-text-light">{{ $booking->room_type }}</div>
                            <div class="text-text-sub text-sm">Room {{ $booking->room_id }}</div>
                        </div>
                        <x-button class="ml-auto" variant="secondary">Clean</x-button>
                    </div>
                </div>
            </x-card>
        </div>

        <div class="col-span-1 flex flex-col gap-8">
            <x-card>
                <div class="p-8">
                    <h2 class="text-xl font-bold text-text-main dark:text-text-light flex items-center gap-3 mb-6">
                        <span class="material-symbols-outlined">payments</span>
                        Payment
                    </h2>
                    <div class="my-6 border-t border-stone-200 dark:border-stone-700"></div>
                    <div class="flex justify-between items-center">
                        <span class="text-lg font-bold text-text-main dark:text-text-light">Total Amount</span>
                        <span class="text-2xl font-bold text-primary">${{ number_format($booking->total_cost, 2) }}</span>
                    </div>
                </div>
            </x-card>

            <x-card>
                <div class="p-8">
                    <h2 class="text-xl font-bold text-text-main dark:text-text-light flex items-center gap-3 mb-6">
                        <span class="material-symbols-outlined">history</span>
                        History
                    </h2>
                    <div class="relative flex flex-col gap-6">
                        <div class="absolute left-3.5 top-0 h-full w-px bg-stone-200 dark:border-stone-700"></div>
                        <div class="relative flex items-start gap-4">
                            <div class="w-8 h-8 rounded-full bg-stone-100 dark:bg-stone-800 flex items-center justify-center ring-4 ring-background-light dark:ring-background-dark">
                                <div class="w-3 h-3 rounded-full bg-stone-400"></div>
                            </div>
                            <div>
                                <div class="font-bold text-sm">Booking Created</div>
                                <div class="text-xs text-text-sub">{{ $booking->created_at->format('M d, h:i A') }}</div>
                            </div>
                        </div>
                    </div>
                </div>
            </x-card>
        </div>
    </div>
</div>
@endsection
