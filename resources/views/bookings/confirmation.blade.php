{{-- resources/views/bookings/confirmation.blade.php --}}
@extends('layouts.app')

@section('title', 'Booking Confirmation')

@section('content')
    <!-- Main Content -->
    <main class="flex-1 overflow-y-auto">
        <div class="max-w-3xl mx-auto py-12 px-6">
            <!-- Success State -->
            <div class="flex flex-col items-center text-center mb-10">
                <div class="w-20 h-20 rounded-full bg-primary/10 flex items-center justify-center text-primary mb-6 ring-8 ring-primary/5">
                    <span class="material-symbols-outlined text-5xl font-bold">check_circle</span>
                </div>
                <h2 class="text-3xl font-extrabold text-slate-900 dark:text-white mb-2 tracking-tight">Booking Successfully Created!</h2>
                <p class="text-slate-500 max-w-md">The reservation has been confirmed and added to the system. You can now notify the guest or manage the stay details.</p>
            </div>

            <!-- Booking Summary Card -->
            <div class="bg-white dark:bg-slate-800/50 rounded-xl shadow-xl shadow-primary/5 border border-primary/10 overflow-hidden mb-8">
                <div class="p-6 border-b border-primary/10 flex justify-between items-center bg-primary/5">
                    <h3 class="font-bold text-slate-900 dark:text-white flex items-center gap-2">
                        <span class="material-symbols-outlined text-primary">receipt_long</span>
                        Booking Summary
                    </h3>
                    <span class="px-3 py-1 bg-primary/20 text-primary text-xs font-bold rounded-full uppercase tracking-wider">{{ ucfirst($booking->status) }}</span>
                </div>
                <div class="p-8 grid grid-cols-2 gap-8">
                    <div class="space-y-4">
                        <div>
                            <label class="text-xs font-bold uppercase tracking-widest text-slate-400 block mb-1">Guest Name</label>
                            <p class="text-lg font-semibold text-slate-900 dark:text-white">{{ $booking->first_name }} {{ $booking->last_name }}</p>
                            <p class="text-sm text-slate-500">{{ $booking->email }}</p>
                        </div>
                        <div>
                            <label class="text-xs font-bold uppercase tracking-widest text-slate-400 block mb-1">Booking ID</label>
                            <p class="text-lg font-semibold text-primary">#BK-{{ date('Y') }}-{{ $booking->id }}</p>
                        </div>
                    </div>
                    <div class="space-y-4">
                        <div>
                            <label class="text-xs font-bold uppercase tracking-widest text-slate-400 block mb-1">Room &amp; Category</label>
                            <p class="text-lg font-semibold text-slate-900 dark:text-white">{{ $booking->room_type }}</p>
                        </div>
                        <div>
                            <label class="text-xs font-bold uppercase tracking-widest text-slate-400 block mb-1">Stay Duration</label>
                            <p class="text-lg font-semibold text-slate-900 dark:text-white">{{ \Carbon\Carbon::parse($booking->check_in_date)->format('M d') }} &mdash; {{ \Carbon\Carbon::parse($booking->check_out_date)->format('M d, Y') }}</p>
                            <p class="text-sm text-slate-500">{{ $booking->adults }} Adults</p>
                        </div>
                    </div>
                </div>
                <div class="bg-slate-50 dark:bg-slate-900/30 px-8 py-4 flex items-center justify-between">
                    <span class="text-sm font-medium text-slate-500">Total Booking Value</span>
                    <span class="text-xl font-extrabold text-slate-900 dark:text-white">${{ number_format($booking->total_cost, 2) }}</span>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="space-y-4">
                <a href="{{ route('bookings.show', $booking) }}" class="w-full bg-primary text-white h-14 rounded-xl font-bold text-lg shadow-lg shadow-primary/20 hover:scale-[1.01] active:scale-95 transition-all flex items-center justify-center gap-2">
                    View Booking Details
                    <span class="material-symbols-outlined">arrow_forward</span>
                </a>
                <div class="grid grid-cols-3 gap-4">
                    <button class="flex flex-col items-center justify-center gap-2 p-4 rounded-xl border border-primary/20 bg-white dark:bg-slate-800/50 text-slate-600 dark:text-slate-300 hover:bg-primary/5 transition-colors">
                        <span class="material-symbols-outlined">print</span>
                        <span class="text-xs font-bold">Print Receipt</span>
                    </button>
                    <button class="flex flex-col items-center justify-center gap-2 p-4 rounded-xl border border-primary/20 bg-white dark:bg-slate-800/50 text-slate-600 dark:text-slate-300 hover:bg-primary/5 transition-colors">
                        <span class="material-symbols-outlined">mail</span>
                        <span class="text-xs font-bold">Email Guest</span>
                    </button>
                    <a href="{{ route('bookings.create') }}" class="flex flex-col items-center justify-center gap-2 p-4 rounded-xl border border-primary/20 bg-white dark:bg-slate-800/50 text-slate-600 dark:text-slate-300 hover:bg-primary/5 transition-colors">
                        <span class="material-symbols-outlined">add_circle</span>
                        <span class="text-xs font-bold">New Booking</span>
                    </a>
                </div>
            </div>

            <!-- Footer Info -->
            <div class="mt-12 text-center">
                <p class="text-sm text-slate-400 flex items-center justify-center gap-2">
                    <span class="material-symbols-outlined text-sm">info</span>
                    Auto-confirmation email sent to the guest successfully.
                </p>
            </div>
        </div>
    </main>
@endsection
