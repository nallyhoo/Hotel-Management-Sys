@extends('layouts.app')

@section('title', 'All Bookings')

@section('content')
<div x-data="{ isModalOpen: false }" class="max-w-7xl mx-auto flex flex-col gap-8">
    <div class="flex justify-between items-center">
        <div>
            <h1 class="text-3xl font-bold text-text-main dark:text-text-light">All Bookings</h1>
            <p class="text-text-sub">Manage and view all reservation details across your property.</p>
        </div>
        <div class="flex items-center gap-4">
            <button @click="isModalOpen = true" class="h-12 px-6 bg-primary hover:bg-primary/90 text-white font-bold rounded-lg shadow-lg shadow-primary/20 transition-all flex items-center justify-center gap-2">
                <span class="material-symbols-outlined">add</span>
                Add New Booking
            </button>
        </div>
    </div>

    <div class="bg-surface-light dark:bg-surface-dark rounded-xl border border-stone-200 dark:border-stone-800 shadow-sm p-5">
        <div class="flex justify-between items-center mb-4">
            <div class="flex items-center gap-4">
                <div class="relative w-96">
                    <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-text-sub">search</span>
                    <input class="pl-10 pr-4 py-2 w-full rounded-lg bg-white dark:bg-surface-dark border border-stone-200 dark:border-stone-700 focus:outline-none focus:ring-2 focus:ring-primary/50 text-sm text-text-main dark:text-text-light placeholder-text-sub" placeholder="Search by guest, booking ID, or room..." type="text" />
                </div>
                <div class="flex items-center gap-2">
                    <button class="px-4 py-2 text-sm font-medium text-primary bg-primary/10 rounded-lg">All</button>
                    <button class="px-4 py-2 text-sm font-medium text-text-sub hover:bg-stone-100 dark:hover:bg-stone-800 rounded-lg">Confirmed</button>
                    <button class="px-4 py-2 text-sm font-medium text-text-sub hover:bg-stone-100 dark:hover:bg-stone-800 rounded-lg">Pending</button>
                    <button class="px-4 py-2 text-sm font-medium text-text-sub hover:bg-stone-100 dark:hover:bg-stone-800 rounded-lg">Cancelled</button>
                </div>
            </div>
            <div class="flex items-center gap-4">
                <button class="flex items-center gap-2 px-4 py-2 text-sm font-medium text-text-sub hover:bg-stone-100 dark:hover:bg-stone-800 rounded-lg">
                    <span class="material-symbols-outlined">filter_list</span>
                    Filters
                </button>
                <button class="flex items-center gap-2 px-4 py-2 text-sm font-medium text-text-sub hover:bg-stone-100 dark:hover:bg-stone-800 rounded-lg">
                    <span class="material-symbols-outlined">download</span>
                    Export
                </button>
            </div>
        </div>

        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="text-xs text-text-sub border-b border-stone-100 dark:border-stone-800/50">
                    <th class="p-4 font-medium uppercase tracking-wider"><input type="checkbox" class="rounded border-stone-300 text-primary focus:ring-primary/50" /></th>
                    <th class="p-4 font-medium uppercase tracking-wider">Booking ID</th>
                    <th class="p-4 font-medium uppercase tracking-wider">Guest</th>
                    <th class="p-4 font-medium uppercase tracking-wider">Room</th>
                    <th class="p-4 font-medium uppercase tracking-wider">Date</th>
                    <th class="p-4 font-medium uppercase tracking-wider">Amount</th>
                    <th class="p-4 font-medium uppercase tracking-wider">Status</th>
                    <th class="p-4 font-medium uppercase tracking-wider">Actions</th>
                </tr>
            </thead>
            <tbody class="text-sm text-text-main dark:text-text-light">
                <tr class="hover:bg-stone-50 dark:hover:bg-stone-800/50 transition-colors cursor-pointer" onclick="window.location='{{ route('bookings.show', ['booking' => 1]) }}'">
                    <td class="p-4"><input type="checkbox" class="rounded border-stone-300 text-primary focus:ring-primary/50" /></td>
                    <td class="p-4 font-medium">#BK-7829</td>
                    <td class="p-4 font-medium">
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 rounded-full bg-cover bg-center" style="background-image: url('https://lh3.googleusercontent.com/aida-public/AB6AXuBrr7W03ETkNHuPQ1JeoEsACOWWuZbmCz9qxsopS0ujEvT78vzxw2DQ9Jv0g81MBs3_1Uf4UOmnoAnKGX2KBgp10N2snG1deBahszmFZcm_7Pa71tEFyupVPWRzTcIMezt9OkGaiwE3zbhafwymJI-JIvMM-W9nvofVmCP3Xl6IVQarqEzCMRUw_8TH6DOPa-KAPQqbPxvXWcfW6lE2ffyLh1W_TzPFAR0-8LxE8nrwuc0UeTUUdl5ugeZAK6Dgmzz7hEQcnPvcxCI');"></div>
                            <div>
                                <div>James Wilson</div>
                                <div class="text-xs text-text-sub">2 guests</div>
                            </div>
                        </div>
                    </td>
                    <td class="p-4 text-text-sub">Deluxe King - 402</td>
                    <td class="p-4 text-text-sub">Oct 24, 2023 to Oct 28, 2023</td>
                    <td class="p-4 font-medium">$450.00</td>
                    <td class="p-4"><span class="px-2 py-1 rounded-full bg-green-100 dark:bg-green-900/30 text-green-600 dark:text-green-400 text-xs font-semibold">Confirmed</span></td>
                    <td class="p-4 text-text-sub"><span class="material-symbols-outlined">more_horiz</span></td>
                </tr>
                <tr class="hover:bg-stone-50 dark:hover:bg-stone-800/50 transition-colors cursor-pointer" onclick="window.location='{{ route('bookings.show', ['booking' => 1]) }}'">
                    <td class="p-4"><input type="checkbox" class="rounded border-stone-300 text-primary focus:ring-primary/50" /></td>
                    <td class="p-4 font-medium">#BK-7830</td>
                    <td class="p-4 font-medium">
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 rounded-full bg-orange-100 flex items-center justify-center text-orange-500 text-xs font-bold">ES</div>
                            <div>
                                <div>Elena Smith</div>
                                <div class="text-xs text-text-sub">1 guest</div>
                            </div>
                        </div>
                    </td>
                    <td class="p-4 text-text-sub">Standard Twin - 205</td>
                    <td class="p-4 text-text-sub">Nov 02, 2023 to Nov 05, 2023</td>
                    <d class="p-4 font-medium">$280.00</td>
                    <td class="p-4"><span class="px-2 py-1 rounded-full bg-yellow-100 dark:bg-yellow-900/30 text-yellow-600 dark:text-yellow-400 text-xs font-semibold">Pending</span></td>
                    <td class="p-4 text-text-sub"><span class="material-symbols-outlined">more_horiz</span></td>
                </tr>
                <tr class="hover:bg-stone-50 dark:hover:bg-stone-800/50 transition-colors cursor-pointer" onclick="window.location='{{ route('bookings.show', ['booking' => 1]) }}'">
                    <td class="p-4"><input type="checkbox" class="rounded border-stone-300 text-primary focus:ring-primary/50" /></td>
                    <td class="p-4 font-medium">#BK-7831</td>
                    <td class="p-4 font-medium">
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 rounded-full bg-cover bg-center" style="background-image: url('https://lh3.googleusercontent.com/aida-public/AB6AXuCJlvkBDn6S4UKajqDVmKlDaqSNBiPYmgRn_bcjtWtvrgn2no7XJg5thkFqLdxn82IRnNXwa1iAkaLEJp0ZBZwANMaGdB2xIo73vL1q9dz1bPH7JHGoA0ly9_aN77Q4EJmTwqj5rhmVJRFksr4gGZrxZV0RIkBf8ILIRrxLPaYkpICVHePftO7u1h3M9czqck_Q_f1j9dPZ6AhkByFXoFiPNjB04gDTbYNu5PCeeNRmiiAqYeknNj-qKbbGYu7H_3XWGnGgzk9oVfc');"></div>
                            <div>
                                <div>Sarah Jenkins</div>
                                <div class="text-xs text-text-sub">4 guests</div>
                            </div>
                        </div>
                    </td>
                    <td class="p-4 text-text-sub">Family Suite - 501</td>
                    <td class="p-4 text-text-sub">Dec 10, 2023 to Dec 15, 2023</td>
                    <td class="p-4 font-medium">$1,200.00</td>
                    <td class="p-4"><span class="px-2 py-1 rounded-full bg-red-100 dark:bg-red-900/30 text-red-600 dark:text-red-400 text-xs font-semibold">Cancelled</span></td>
                    <td class="p-4 text-text-sub"><span class="material-symbols-outlined">more_horiz</span></td>
                </tr>
                <tr class="hover:bg-stone-50 dark:hover:bg-stone-800/50 transition-colors cursor-pointer" onclick="window.location='{{ route('bookings.show', ['booking' => 1]) }}'">
                    <td class="p-4"><input type="checkbox" class="rounded border-stone-300 text-primary focus:ring-primary/50" /></td>
                    <td class="p-4 font-medium">#BK-7832</td>
                    <td class="p-4 font-medium">
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 rounded-full bg-blue-100 flex items-center justify-center text-blue-500 text-xs font-bold">MK</div>
                            <div>
                                <div>Michael Kim</div>
                                <div class="text-xs text-text-sub">1 guest</div>
                            </div>
                        </div>
                    </td>
                    <td class="p-4 text-text-sub">Single Room - 104</td>
                    <td class="p-4 text-text-sub">Jan 05, 2024 to Jan 06, 2024</td>
                    <td class="p-4 font-medium">$120.00</td>
                    <td class="p-4"><span class="px-2 py-1 rounded-full bg-green-100 dark:bg-green-900/30 text-green-600 dark:text-green-400 text-xs font-semibold">Confirmed</span></td>
                    <td class="p-4 text-text-sub"><span class="material-symbols-outlined">more_horiz</span></td>
                </tr>
                <tr class="hover:bg-stone-50 dark:hover:bg-stone-800/50 transition-colors cursor-pointer" onclick="window.location='{{ route('bookings.show', ['booking' => 1]) }}'">
                    <td class="p-4"><input type="checkbox" class="rounded border-stone-300 text-primary focus:ring-primary/50" /></td>
                    <td class="p-4 font-medium">#BK-7833</td>
                    <td class="p-4 font-medium">
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 rounded-full bg-cover bg-center" style="background-image: url('https://lh3.googleusercontent.com/aida-public/AB6AXuBwq3gP0CeLMbrIxPRnTqZvHkJkVHlCK-IGVUAWoqnfBKrjoUeeu7C-c_hqW3luKpz4fT2JlxpE90UwctM4M2L3HlZGSHtvIxasEWdOl_8VcbWPX3X5O0lJjrZC_Wdj48vKbD-JNtTjWuTeiA7M3a6ff3SQxe3Q9SHZbraTND58lMVO9ccOPIPnl-ktAwTmMVUzN5V5Rr_H9ieYxRj29KmaghoTxLYZKKTu_cLv-Zsh_7iUE42DM5HdwHDWiZL8dNNma2SPh8UzudM');"></div>
                            <div>
                                <div>Robert Chen</div>
                                <div class="text-xs text-text-sub">2 guests</div>
                            </div>
                        </div>
                    </td>
                    <td class="p-4 text-text-sub">Ocean View - 308</td>
                    <td class="p-4 text-text-sub">Feb 14, 2024 to Feb 18, 2024</td>
                    <td class="p-4 font-medium">$890.00</td>
                    <td class="p-4"><span class="px-2 py-1 rounded-full bg-green-100 dark:bg-green-900/30 text-green-600 dark:text-green-400 text-xs font-semibold">Confirmed</span></td>
                    <td class="p-4 text-text-sub"><span class="material-symbols-outlined">more_horiz</span></td>
                </tr>
            </tbody>
        </table>
        <div class="flex justify-between items-center mt-4">
            <div class="text-sm text-text-sub">Showing 1 to 5 of 48 results</div>
            <d class="flex items-center gap-2">
                <button class="px-3 py-1 text-sm font-medium text-text-sub hover:bg-stone-100 dark:hover:bg-stone-800 rounded-lg"><span class="material-symbols-outlined">chevron_left</span></button>
                <button class="px-3 py-1 text-sm font-medium text-white bg-primary rounded-lg">1</button>
                <button class="px-3 py-1 text-sm font-medium text-text-sub hover:bg-stone-100 dark:hover:bg-stone-800 rounded-lg">2</button>
                <button class="px-3 py-1 text-sm font-medium text-text-sub hover:bg-stone-100 dark:hover:bg-stone-800 rounded-lg">3</button>
                <button class="px-3 py-1 text-sm font-medium text-text-sub hover:bg-stone-100 dark:hover:bg-stone-800 rounded-lg"><span class="material-symbols-outlined">chevron_right</span></button>
            </div>
        </div>
    </div>
    @include('bookings.partials._add_booking_modal')
</div>
@endsection