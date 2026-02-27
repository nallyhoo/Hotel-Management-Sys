@extends('layouts.app')

@section('title', 'Guest Profile')

@section('content')
<div class="max-w-7xl mx-auto flex flex-col gap-8" x-data="{ tab: 'history' }">
    <!-- Header -->
    <div class="flex justify-between items-start">
        <div class="flex items-center gap-4">
            <a href="{{ route('guests.index') }}" class="p-2 rounded-full bg-surface-light dark:bg-surface-dark border border-stone-200 dark:border-stone-700 hover:bg-stone-100 dark:hover:bg-stone-800 transition-colors">
                <span class="material-symbols-outlined">arrow_back</span>
            </a>
            <div class="flex items-center gap-4">
                <div class="size-16 rounded-full bg-primary/10 flex items-center justify-center text-primary font-bold text-2xl shrink-0">
                    AJ
                </div>
                <div>
                    <h1 class="text-3xl font-bold text-text-main dark:text-text-light">Alice Johnson</h1>
                    <p class="text-text-sub flex items-center gap-2">Gold Tier Member <span class="text-primary material-symbols-outlined">military_tech</span></p>
                </div>
            </div>
        </div>
        <div class="flex items-center gap-2">
            <x-button variant="secondary">
                <span class="material-symbols-outlined">edit</span>
                Edit Guest
            </x-button>
            <x-button>
                <span class="material-symbols-outlined">book</span>
                New Booking
            </x-button>
        </div>
    </div>

    <!-- Guest Metrics -->
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
        <x-card class="p-5">
            <span class="text-sm font-medium text-text-sub">Total Stays</span>
            <p class="text-3xl font-bold text-text-main dark:text-text-light mt-2">12</p>
        </x-card>
        <x-card class="p-5">
            <span class="text-sm font-medium text-text-sub">Total Nights</span>
            <p class="text-3xl font-bold text-text-main dark:text-text-light mt-2">42</p>
        </x-card>
        <x-card class="p-5">
            <span class="text-sm font-medium text-text-sub">Total Spent</span>
            <p class="text-3xl font-bold text-text-main dark:text-text-light mt-2">$8,450</p>
        </x-card>
        <x-card class="p-5">
            <span class="text-sm font-medium text-text-sub">Avg. Rating</span>
            <p class="text-3xl font-bold text-text-main dark:text-text-light mt-2 flex items-center gap-1">4.8 <span class="text-primary material-symbols-outlined">star</span></p>
        </x-card>
    </div>

    <!-- Details & History -->
    <x-card class="flex-1 flex flex-col">
        <div class="px-6 py-4 border-b border-stone-200 dark:border-stone-700 flex justify-between items-center">
            <h2 class="text-lg font-bold">Guest Details</h2>
        </div>
        <div class="p-6 grid grid-cols-1 md:grid-cols-3 gap-6">
            <div>
                <label class="text-xs text-text-sub font-semibold uppercase">Contact Info</label>
                <p class="text-sm text-text-main dark:text-text-light font-medium mt-1">alice.j@example.com</p>
                <p class="text-sm text-text-main dark:text-text-light font-medium">+1 (555) 012-3456</p>
            </div>
            <div>
                <label class="text-xs text-text-sub font-semibold uppercase">Address</label>
                <p class="text-sm text-text-main dark:text-text-light font-medium mt-1">123 Sunshine Blvd, Anytown, USA 12345</p>
            </div>
            <div>
                <label class="text-xs text-text-sub font-semibold uppercase">Member Since</label>
                <p class="text-sm text-text-main dark:text-text-light font-medium mt-1">October 15, 2021</p>
            </div>
        </div>
    </x-card>

    <x-card>
        <div class="border-b border-stone-200 dark:border-stone-700">
            <nav class="-mb-px flex gap-6 px-6">
                <button @click="tab = 'history'" :class="{'border-primary text-primary': tab === 'history', 'border-transparent text-text-sub hover:text-text-main dark:hover:text-text-light': tab !== 'history'}" class="whitespace-nowrap py-4 px-1 border-b-2 font-semibold text-sm transition-colors">
                    Booking History
                </button>
                <button @click="tab = 'notes'" :class="{'border-primary text-primary': tab === 'notes', 'border-transparent text-text-sub hover:text-text-main dark:hover:text-text-light': tab !== 'notes'}" class="whitespace-nowrap py-4 px-1 border-b-2 font-semibold text-sm transition-colors">
                    Preferences & Notes
                </button>
            </nav>
        </div>

        <div x-show="tab === 'history'" class="p-2">
            <table class="min-w-full">
                <thead class="text-left text-xs text-text-sub uppercase">
                    <tr>
                        <th class="px-4 py-2">Booking ID</th>
                        <th class="px-4 py-2">Dates</th>
                        <th class="px-4 py-2">Room</th>
                        <th class="px-4 py-2 text-right">Amount</th>
                        <th class="px-4 py-2 text-center">Status</th>
                    </tr>
                </thead>
                <tbody>
                    <tr class="border-b border-stone-100 dark:border-stone-800">
                        <td class="px-4 py-4 text-sm font-semibold text-text-main dark:text-text-light">#8492</td>
                        <td class="px-4 py-4 text-sm text-text-sub">Oct 24 - Oct 28, 2023</td>
                        <td class="px-4 py-4 text-sm text-text-sub">Deluxe Suite</td>
                        <td class="px-4 py-4 text-sm text-text-sub text-right">$1,194.00</td>
                        <td class="px-4 py-4 text-center">
                            <span class="px-2 py-1 text-xs font-semibold rounded-full bg-blue-100 text-blue-800">Checked-in</span>
                        </td>
                    </tr>
                    <tr class="border-b border-stone-100 dark:border-stone-800">
                        <td class="px-4 py-4 text-sm font-semibold text-text-main dark:text-text-light">#8123</td>
                        <td class="px-4 py-4 text-sm text-text-sub">Aug 15 - Aug 18, 2023</td>
                        <td class="px-4 py-4 text-sm text-text-sub">Standard King</td>
                        <td class="px-4 py-4 text-sm text-text-sub text-right">$780.00</td>
                        <td class="px-4 py-4 text-center">
                            <span class="px-2 py-1 text-xs font-semibold rounded-full bg-stone-200 text-text-sub">Completed</span>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
        <div x-show="tab === 'notes'" class="p-6">
            <div class="prose dark:prose-invert max-w-none">
                <p class="text-text-sub">Prefers a room on a high floor, away from the elevator. Allergic to peanuts. Enjoys a glass of Sauvignon Blanc in the evenings.</p>
                <p class="text-text-sub">Requested extra pillows and a foam mattress topper during their last stay.</p>
            </div>
        </div>
    </x-card>
</div>
@endsection
