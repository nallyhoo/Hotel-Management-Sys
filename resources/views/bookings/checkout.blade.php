@extends('layouts.billing')

@section('title', 'Billing & Checkout')

@section('content')
<div x-data="{ paymentMethod: 'credit-card' }">
    <!-- Page Header -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-6 mb-8">
        <div class="flex items-center gap-4">
            <a href="{{ route('bookings.show', $booking) }}" class="p-2 rounded-full bg-surface-light dark:bg-surface-dark border border-stone-200 dark:border-stone-700 hover:bg-background-light dark:hover:bg-background-dark/50 transition-colors">
                <span class="material-symbols-outlined">arrow_back</span>
            </a>
            <div>
                <h1 class="text-2xl md:text-3xl font-bold tracking-tight text-text-main dark:text-text-light">Billing & Checkout</h1>
                <div class="flex items-center gap-2 text-sm text-text-sub">
                    <span class="px-2 py-0.5 rounded-full bg-green-100 dark:bg-green-900/30 text-green-700 dark:text-green-300 font-semibold">{{ ucfirst($booking->status) }}</span>
                    <span>Guest: <span class="font-semibold text-text-main dark:text-text-light">{{ $booking->first_name }} {{ $booking->last_name }}</span></span>
                    <span>&bull;</span>
                    <span>Room {{ $booking->room_id }}</span>
                    <span>&bull;</span>
                    <span>Booking #{{ $booking->id }}</span>
                </div>
            </div>
        </div>
        <div class="flex items-center gap-3">
            <x-button variant="secondary">
                <span class="material-symbols-outlined">print</span>
                Print Invoice
            </x-button>
            <x-button variant="secondary">
                <span class="material-symbols-outlined">mail</span>
                Email Invoice
            </x-button>
        </div>
    </div>

    <!-- Main Content -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Left Column: Invoice Details -->
        <x-card class="lg:col-span-2">
            <div class="px-6 py-4 border-b border-stone-200 dark:border-stone-700 flex justify-between items-center">
                <h2 class="text-lg font-bold">Invoice Details</h2>
                <x-button variant="link">Edit Items</x-button>
            </div>
            <div class="p-2">
                <table class="w-full">
                    <thead>
                        <tr class="text-left text-xs text-text-sub uppercase">
                            <th class="px-4 py-2">Description</th>
                            <th class="px-4 py-2">Date</th>
                            <th class="px-4 py-2 text-center">Qty</th>
                            <th class="px-4 py-2 text-right">Unit Price</th>
                            <th class="px-4 py-2 text-right">Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php
                            $checkInDate = \Carbon\Carbon::parse($booking->check_in_date);
                            $checkOutDate = \Carbon\Carbon::parse($booking->check_out_date);
                            $nights = $checkInDate->diffInDays($checkOutDate);
                        @endphp
                        @for ($i = 0; $i < $nights; $i++)
                            <tr class="border-b border-stone-200 dark:border-stone-700">
                                <td class="px-4 py-4 font-semibold text-sm">{{ $booking->room_type }} - Night {{ $i + 1 }}</td>
                                <td class="px-4 py-4 text-sm text-text-sub">{{ $checkInDate->copy()->addDays($i)->format('M d, Y') }}</td>
                                <td class="px-4 py-4 text-sm text-text-sub text-center">1</td>
                                <td class="px-4 py-4 text-sm text-text-sub text-right">${{ number_format($booking->total_cost / $nights, 2) }}</td>
                                <td class="px-4 py-4 text-sm font-semibold text-right">${{ number_format($booking->total_cost / $nights, 2) }}</td>
                            </tr>
                        @endfor
                    </tbody>
                </table>
            </div>
            <div class="p-6 border-t border-stone-200 dark:border-stone-700 flex justify-end gap-4">
                <x-button variant="link">+ Add Charge</x-button>
                <x-button variant="link">% Apply Discount</x-button>
            </div>
        </x-card>

        <!-- Right Column: Payment Summary -->
        <div class="lg:col-span-1 flex flex-col gap-8">
            <x-card>
                <div class="px-6 py-4 border-b border-stone-200 dark:border-stone-700">
                    <h2 class="text-lg font-bold">Payment Summary</h2>
                </div>
                <div class="p-6 space-y-4">
                    <div class="bg-primary/10 rounded-lg p-4 flex justify-between items-center">
                        <span class="text-base font-bold text-primary">Balance Remaining</span>
                        <span class="text-2xl font-extrabold text-primary">${{ number_format($booking->total_cost, 2) }}</span>
                    </div>
                </div>
            </x-card>

            <x-card>
                <div class="px-6 py-4 border-b border-stone-200 dark:border-stone-700">
                    <h2 class="text-lg font-bold">Select Payment Method</h2>
                </div>
                <div class="p-6 space-y-4">
                    <div class="grid grid-cols-2 gap-4">
                        <div @click="paymentMethod = 'credit-card'" :class="{ 'border-primary bg-primary/5 dark:bg-primary/10 text-primary': paymentMethod === 'credit-card', 'border-stone-200 dark:border-stone-700 bg-background-light dark:bg-background-dark/50': paymentMethod !== 'credit-card' }" class="rounded-lg border-2 p-4 flex flex-col items-center justify-center gap-2 cursor-pointer transition-colors">
                            <span class="material-symbols-outlined">credit_card</span>
                            <span class="text-sm font-semibold">Credit Card</span>
                        </div>
                        <div @click="paymentMethod = 'cash'" :class="{ 'border-primary bg-primary/5 dark:bg-primary/10 text-primary': paymentMethod === 'cash', 'border-stone-200 dark:border-stone-700 bg-background-light dark:bg-background-dark/50': paymentMethod !== 'cash' }" class="rounded-lg border-2 p-4 flex flex-col items-center justify-center gap-2 cursor-pointer transition-colors">
                            <span class="material-symbols-outlined">payments</span>
                            <span class="text-sm font-semibold">Cash</span>
                        </div>
                        <div @click="paymentMethod = 'corporate'" :class="{ 'border-primary bg-primary/5 dark:bg-primary/10 text-primary': paymentMethod === 'corporate', 'border-stone-200 dark:border-stone-700 bg-background-light dark:bg-background-dark/50': paymentMethod !== 'corporate' }" class="rounded-lg border-2 p-4 flex flex-col items-center justify-center gap-2 cursor-pointer transition-colors">
                            <span class="material-symbols-outlined">business_center</span>
                            <span class="text-sm font-semibold">Corporate</span>
                        </div>
                        <div @click="paymentMethod = 'split'" :class="{ 'border-primary bg-primary/5 dark:bg-primary/10 text-primary': paymentMethod === 'split', 'border-stone-200 dark:border-stone-700 bg-background-light dark:bg-background-dark/50': paymentMethod !== 'split' }" class="rounded-lg border-2 p-4 flex flex-col items-center justify-center gap-2 cursor-pointer transition-colors">
                            <span class="material-symbols-outlined">call_split</span>
                            <span class="text-sm font-semibold">Split Bill</span>
                        </div>
                    </div>
                    <div class="flex items-center gap-2 pt-4">
                        <input id="send-receipt" type="checkbox" checked class="h-4 w-4 rounded border-gray-300 text-primary focus:ring-primary">
                        <label for="send-receipt" class="text-sm text-text-main dark:text-text-light">Send receipt to <span class="font-semibold">{{ $booking->email }}</span></label>
                    </div>
                    <x-button class="w-full">
                        Process Payment (${{ number_format($booking->total_cost, 2) }})
                    </x-button>
                </div>
            </x-card>
        </div>
    </div>
</div>
@endsection
