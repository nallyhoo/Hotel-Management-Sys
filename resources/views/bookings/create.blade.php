@extends('layouts.app')

@section('title', 'New Booking')

@section('content')
    <form action="{{ route('bookings.store') }}" method="POST">
        @csrf
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

            <!-- Left Column: Booking Details -->
            <div class="lg:col-span-2">
                <x-card>
                    <h2 class="text-xl font-bold mb-6">Booking Details</h2>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="check_in_date" class="block text-sm font-medium text-text-sub mb-2">Check-in Date</label>
                            <x-input type="text" id="check_in_date" name="check_in_date" placeholder="Select date" class="w-full flatpickr"/>
                        </div>
                        <div>
                            <label for="check_out_date" class="block text-sm font-medium text-text-sub mb-2">Check-out Date</label>
                            <x-input type="text" id="check_out_date" name="check_out_date" placeholder="Select date" class="w-full flatpickr"/>
                        </div>
                        <div>
                            <label for="adults" class="block text-sm font-medium text-text-sub mb-2">Adults</label>
                            <x-input type="number" id="adults" name="adults" value="1" min="1" class="w-full"/>
                        </div>
                        <div>
                            <label for="children" class="block text-sm font-medium text-text-sub mb-2">Children</label>
                            <x-input type="number" id="children" name="children" value="0" min="0" class="w-full"/>
                        </div>
                        <div class="md:col-span-2">
                            <label for="room_type" class="block text-sm font-medium text-text-sub mb-2">Room Type</label>
                            <select id="room_type" name="room_type" class="w-full bg-surface-light dark:bg-surface-dark border border-stone-200 dark:border-stone-700 rounded-lg px-4 py-2 text-sm text-text-main dark:text-text-light focus:outline-none focus:ring-2 focus:ring-primary/50">
                                <option>Standard Room</option>
                                <option>Deluxe Room</option>
                                <option>Suite</option>
                            </select>
                        </div>
                    </div>
                </x-card>

                <x-card class="mt-8">
                    <h2 class="text-xl font-bold mb-6">Guest Information</h2>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="first_name" class="block text-sm font-medium text-text-sub mb-2">First Name</label>
                            <x-input type="text" id="first_name" name="first_name" placeholder="Enter first name" class="w-full"/>
                        </div>
                        <div>
                            <label for="last_name" class="block text-sm font-medium text-text-sub mb-2">Last Name</label>
                            <x-input type="text" id="last_name" name="last_name" placeholder="Enter last name" class="w-full"/>
                        </div>
                        <div>
                            <label for="email" class="block text-sm font-medium text-text-sub mb-2">Email</label>
                            <x-input type="email" id="email" name="email" placeholder="Enter email" class="w-full"/>
                        </div>
                        <div>
                            <label for="phone" class="block text-sm font-medium text-text-sub mb-2">Phone</label>
                            <x-input type="tel" id="phone" name="phone" placeholder="Enter phone number" class="w-full"/>
                        </div>
                        <div class="md:col-span-2">
                            <label for="address" class="block text-sm font-medium text-text-sub mb-2">Address</label>
                            <x-input type="text" id="address" name="address" placeholder="Enter address" class="w-full"/>
                        </div>
                    </div>
                </x-card>
            </div>

            <!-- Right Column: Booking Summary -->
            <div class="lg:col-span-1">
                <x-card>
                    <h2 class="text-xl font-bold mb-6">Booking Summary</h2>
                    <div class="space-y-4">
                        <div class="flex justify-between">
                            <span class="text-text-sub">Room Type</span>
                            <span class="font-semibold">Standard Room</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-text-sub">Duration</span>
                            <span class="font-semibold">3 Nights</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-text-sub">Price per night</span>
                            <span class="font-semibold">$120.00</span>
                        </div>
                        <div class="border-t border-stone-200 dark:border-stone-700 my-4"></div>
                        <div class="flex justify-between text-lg font-bold">
                            <span class="text-text-main dark:text-text-light">Total</span>
                            <span class="text-primary">$360.00</span>
                        </div>
                    </div>
                    <div class="mt-6">
                        <x-button type="submit" class="w-full">Confirm & Book</x-button>
                    </div>
                </x-card>
            </div>
        </div>
    </form>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            flatpickr(".flatpickr", {
                enableTime: false,
                dateFormat: "Y-m-d",
            });
        });
    </script>
@endsection
