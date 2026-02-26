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
                <span class="font-medium text-text-main dark:text-text-light">Booking #9382</span>
            </div>
            <div class="flex items-center gap-4 mt-4">
                <h1 class="text-3xl font-bold text-text-main dark:text-text-light">Booking #9382</h1>
                <span class="px-3 py-1 rounded-full bg-green-100 dark:bg-green-900/30 text-green-600 dark:text-green-400 text-sm font-semibold">CONFIRMED</span>
            </div>
            <p class="text-text-sub mt-1">Booked on Oct 12, 2023 via Booking.com</p>
        </div>
        <div class="flex items-center gap-4">
            <button class="h-12 px-6 bg-surface-light dark:bg-surface-dark border border-stone-200 dark:border-stone-700 text-text-main dark:text-text-light font-bold rounded-lg shadow-sm hover:bg-stone-50 dark:hover:bg-stone-800 transition-all flex items-center justify-center gap-2">
                <span class="material-symbols-outlined">print</span>
                Print
            </button>
            <button class="h-12 px-6 bg-surface-light dark:bg-surface-dark border border-stone-200 dark:border-stone-700 text-text-main dark:text-text-light font-bold rounded-lg shadow-sm hover:bg-stone-50 dark:hover:bg-stone-800 transition-all flex items-center justify-center gap-2">
                <span class="material-symbols-outlined">cancel</span>
                Cancel
            </button>
            <a href="#" class="h-12 px-6 bg-surface-light dark:bg-surface-dark border border-stone-200 dark:border-stone-700 text-text-main dark:text-text-light font-bold rounded-lg shadow-sm hover:bg-stone-50 dark:hover:bg-stone-800 transition-all flex items-center justify-center gap-2">
                <span class="material-symbols-outlined">edit</span>
                Edit Booking
            </a>
            <a href="{{ route('bookings.checkin', ['booking' => 1]) }}" class="h-12 px-6 bg-primary hover:bg-primary/90 text-white font-bold rounded-lg shadow-lg shadow-primary/20 transition-all flex items-center justify-center gap-2">
                <span class="material-symbols-outlined">check_circle</span>
                Check-in
            </a>
        </div>
    </div>

    <div class="grid grid-cols-3 gap-8">
        <div class="col-span-2 flex flex-col gap-8">
            <div class="bg-surface-light dark:bg-surface-dark rounded-xl border border-stone-200 dark:border-stone-800 shadow-sm p-8">
                <div class="flex justify-between items-center mb-6">
                    <h2 class="text-xl font-bold text-text-main dark:text-text-light flex items-center gap-3">
                        <span class="material-symbols-outlined">person</span>
                        Guest Information
                    </h2>
                    <a href="#" class="text-primary font-bold text-sm hover:underline">View Profile</a>
                </div>
                <div class="flex items-center gap-6">
                    <div class="w-16 h-16 rounded-full bg-orange-100 flex items-center justify-center text-orange-500 text-2xl font-bold">SJ</div>
                    <div>
                        <div class="font-bold text-lg text-text-main dark:text-text-light">Sarah Jenkins</div>
                        <div class="text-text-sub text-sm">2 Adults, 1 Child</div>
                    </div>
                    <div class="ml-auto">
                        <div class="text-text-sub text-sm font-medium">CONTACT DETAILS</div>
                        <div class="flex items-center gap-2 mt-1">
                            <span class="material-symbols-outlined text-lg">email</span>
                            <a href="mailto:sarah.j@example.com" class="text-text-main dark:text-text-light hover:underline">sarah.j@example.com</a>
                        </div>
                        <div class="flex items-center gap-2 mt-1">
                            <span class="material-symbols-outlined text-lg">phone</span>
                            <span class="text-text-main dark:text-text-light">+1 (555) 123-4567</span>
                        </div>
                    </div>
                </div>
                <div class="mt-6">
                    <div class="text-text-sub text-sm font-medium">SPECIAL REQUESTS</div>
                    <p class="mt-1 text-text-main dark:text-text-light bg-stone-50 dark:bg-stone-800/50 rounded-lg p-4">Guest requested a late check-in (approx. 10 PM) due to flight arrival. Also requested an extra pillow and a crib for the child.</p>
                </div>
            </div>

            <div class="bg-surface-light dark:bg-surface-dark rounded-xl border border-stone-200 dark:border-stone-800 shadow-sm p-8">
                <h2 class="text-xl font-bold text-text-main dark:text-text-light flex items-center gap-3 mb-6">
                    <span class="material-symbols-outlined">calendar_month</span>
                    Stay Details
                </h2>
                <div class="grid grid-cols-2 gap-8">
                    <div class="bg-stone-50 dark:bg-stone-800/50 rounded-lg p-6">
                        <div class="text-text-sub text-sm font-medium">CHECK-IN</div>
                        <div class="text-2xl font-bold text-text-main dark:text-text-light mt-1">Oct 24, 2023</div>
                        <div class="text-text-sub text-sm">After 3:00 PM</div>
                    </div>
                    <div class="bg-stone-50 dark:bg-stone-800/50 rounded-lg p-6">
                        <div class="text-text-sub text-sm font-medium">CHECK-OUT</div>
                        <div class="text-2xl font-bold text-text-main dark:text-text-light mt-1">Oct 28, 2023</div>
                        <div class="text-text-sub text-sm">Before 11:00 AM</div>
                    </div>
                </div>
                <div class="mt-6 flex items-center gap-6 bg-stone-50 dark:bg-stone-800/50 rounded-lg p-4">
                    <img src="https://images.unsplash.com/photo-1618773928121-c32242e63f39?q=80&w=2070&auto=format&fit=crop&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D" alt="Room Image" class="w-32 h-20 rounded-lg object-cover">
                    <div>
                        <div class="font-bold text-lg text-text-main dark:text-text-light">Standard King Room</div>
                        <div class="text-text-sub text-sm">Room 304 • 3rd Floor • Sea View</div>
                        <div class="flex items-center gap-2 mt-2">
                            <span class="px-2 py-1 rounded bg-stone-200 dark:bg-stone-700 text-xs font-semibold">King Bed</span>
                            <span class="px-2 py-1 rounded bg-stone-200 dark:bg-stone-700 text-xs font-semibold">Non-smoking</span>
                            <span class="px-2 py-1 rounded bg-stone-200 dark:bg-stone-700 text-xs font-semibold">Wifi</span>
                        </div>
                    </div>
                    <button class="ml-auto px-4 py-2 text-sm font-medium text-text-main dark:text-text-light bg-white dark:bg-surface-dark border border-stone-200 dark:border-stone-700 rounded-lg shadow-sm hover:bg-stone-50 dark:hover:bg-stone-800">Clean</button>
                </div>
            </div>
        </div>

        <div class="col-span-1 flex flex-col gap-8">
            <div class="bg-surface-light dark:bg-surface-dark rounded-xl border border-stone-200 dark:border-stone-800 shadow-sm p-8">
                <h2 class="text-xl font-bold text-text-main dark:text-text-light flex items-center gap-3 mb-6">
                    <span class="material-symbols-outlined">payments</span>
                    Payment
                </h2>
                <div class="flex flex-col gap-3">
                    <div class="flex justify-between items-center text-sm">
                        <span class="text-text-sub">Room Charge (4 nights)</span>
                        <span class="font-medium text-text-main dark:text-text-light">$1,000.00</span>
                    </div>
                    <div class="flex justify-between items-center text-sm">
                        <span class="text-text-sub">Taxes & Fees (12%)</span>
                        <span class="font-medium text-text-main dark:text-text-light">$120.00</span>
                    </div>
                    <div class="flex justify-between items-center text-sm">
                        <span class="text-text-sub">Cleaning Fee</span>
                        <span class="font-medium text-text-main dark:text-text-light">$50.00</span>
                    </div>
                    <div class="flex justify-between items-center text-sm">
                        <span class="text-text-sub">Breakfast Add-on</span>
                        <span class="font-medium text-text-main dark:text-text-light">$70.00</span>
                    </div>
                </div>
                <div class="my-6 border-t border-stone-200 dark:border-stone-700"></div>
                <div class="flex justify-between items-center">
                    <span class="text-lg font-bold text-text-main dark:text-text-light">Total Amount</span>
                    <span class="text-2xl font-bold text-primary">$1,240.00</span>
                </div>
                <div class="mt-6 p-4 bg-green-50 dark:bg-green-900/20 rounded-lg flex items-center justify-between">
                    <div>
                        <div class="font-bold text-green-600 dark:text-green-400 flex items-center gap-2"><span class="material-symbols-outlined">check_circle</span> Fully Paid</div>
                        <div class="text-sm text-text-sub mt-1">Visa ending 4242</div>
                    </div>
                    <a href="#" class="text-primary font-bold text-sm hover:underline">Receipt</a>
                </div>
                <button class="mt-4 w-full h-12 px-6 bg-surface-light dark:bg-surface-dark border border-stone-200 dark:border-stone-700 text-text-main dark:text-text-light font-bold rounded-lg shadow-sm hover:bg-stone-50 dark:hover:bg-stone-800 transition-all">Update Payment Method</button>
            </div>

            <div class="bg-surface-light dark:bg-surface-dark rounded-xl border border-stone-200 dark:border-stone-800 shadow-sm p-8">
                <h2 class="text-xl font-bold text-text-main dark:text-text-light flex items-center gap-3 mb-6">
                    <span class="material-symbols-outlined">history</span>
                    History
                </h2>
                <div class="relative flex flex-col gap-6">
                    <div class="absolute left-3.5 top-0 h-full w-px bg-stone-200 dark:border-stone-700"></div>
                    <div class="relative flex items-start gap-4">
                        <div class="w-8 h-8 rounded-full bg-primary/10 flex items-center justify-center ring-4 ring-background-light dark:ring-background-dark">
                            <div class="w-3 h-3 rounded-full bg-primary"></div>
                        </div>
                        <div>
                            <div class="font-bold text-sm">System Audit Check</div>
                            <div class="text-xs text-text-sub">Today, 09:15 AM • System</div>
                        </div>
                    </div>
                    <div class="relative flex items-start gap-4">
                        <div class="w-8 h-8 rounded-full bg-stone-100 dark:bg-stone-800 flex items-center justify-center ring-4 ring-background-light dark:ring-background-dark">
                            <div class="w-3 h-3 rounded-full bg-stone-400"></div>
                        </div>
                        <div>
                            <div class="font-bold text-sm">Note added by Jane Doe</div>
                            <div class="text-xs text-text-sub">Yesterday, 4:20 PM</div>
                            <p class="mt-2 text-sm bg-stone-50 dark:bg-stone-800/50 rounded-lg p-3">"Called guest to confirm crib requirement. Confirmed."</p>
                        </div>
                    </div>
                    <div class="relative flex items-start gap-4">
                        <div class="w-8 h-8 rounded-full bg-stone-100 dark:bg-stone-800 flex items-center justify-center ring-4 ring-background-light dark:ring-background-dark">
                            <div class="w-3 h-3 rounded-full bg-stone-400"></div>
                        </div>
                        <div>
                            <div class="font-bold text-sm">Payment Processed</div>
                            <div class="text-xs text-text-sub">Oct 12, 10:35 AM • Stripe</div>
                        </div>
                    </div>
                    <div class="relative flex items-start gap-4">
                        <div class="w-8 h-8 rounded-full bg-stone-100 dark:bg-stone-800 flex items-center justify-center ring-4 ring-background-light dark:ring-background-dark">
                            <div class="w-3 h-3 rounded-full bg-stone-400"></div>
                        </div>
                        <div>
                            <div class="font-bold text-sm">Booking Created</div>
                            <div class="text-xs text-text-sub">Oct 12, 10:30 AM • Booking.com</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
