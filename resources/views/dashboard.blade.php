@extends('layouts.app')

@section('title', 'Overview')

@section('content')
<div class="max-w-[1200px] mx-auto flex flex-col gap-8">
    <!-- Welcome Section -->
    <div>
        <h1 class="text-3xl md:text-4xl font-extrabold text-text-main dark:text-text-light tracking-tight mb-2">Welcome back, Alex!</h1>
        <p class="text-text-sub">Here's what's happening at the Grand Hotel today.</p>
    </div>
    <!-- Metrics Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <!-- Card 1 -->
        <div class="bg-surface-light dark:bg-surface-dark p-5 rounded-xl border border-stone-200 dark:border-stone-800 shadow-sm flex flex-col gap-1 hover:shadow-md transition-shadow">
            <div class="flex items-center justify-between mb-2">
                <span class="text-sm font-medium text-text-sub">Today's Check-ins</span>
                <span class="p-2 bg-green-100 dark:bg-green-900/30 text-green-600 dark:text-green-400 rounded-full material-symbols-outlined text-[20px]">login</span>
            </div>
            <div class="flex items-baseline gap-2">
                <span class="text-3xl font-bold text-text-main dark:text-text-light">12</span>
                <span class="text-sm font-medium text-green-600 dark:text-green-400 flex items-center">
                    <span class="material-symbols-outlined text-[16px]">arrow_upward</span> 20%
                </span>
            </div>
        </div>
        <!-- Card 2 -->
        <div class="bg-surface-light dark:bg-surface-dark p-5 rounded-xl border border-stone-200 dark:border-stone-800 shadow-sm flex flex-col gap-1 hover:shadow-md transition-shadow">
            <div class="flex items-center justify-between mb-2">
                <span class="text-sm font-medium text-text-sub">Today's Check-outs</span>
                <span class="p-2 bg-blue-100 dark:bg-blue-900/30 text-blue-600 dark:text-blue-400 rounded-full material-symbols-outlined text-[20px]">logout</span>
            </div>
            <div class="flex items-baseline gap-2">
                <span class="text-3xl font-bold text-text-main dark:text-text-light">8</span>
                <span class="text-sm font-medium text-green-600 dark:text-green-400 flex items-center">
                    <span class="material-symbols-outlined text-[16px]">arrow_upward</span> 5%
                </span>
            </div>
        </div>
        <!-- Card 3 -->
        <div class="bg-surface-light dark:bg-surface-dark p-5 rounded-xl border border-stone-200 dark:border-stone-800 shadow-sm flex flex-col gap-1 hover:shadow-md transition-shadow">
            <div class="flex items-center justify-between mb-2">
                <span class="text-sm font-medium text-text-sub">Total Occupancy</span>
                <span class="p-2 bg-primary/10 text-primary rounded-full material-symbols-outlined text-[20px]">apartment</span>
            </div>
            <div class="flex items-baseline gap-2">
                <span class="text-3xl font-bold text-text-main dark:text-text-light">85%</span>
                <span class="text-sm font-medium text-red-500 flex items-center">
                    <span class="material-symbols-outlined text-[16px]">arrow_downward</span> 2%
                </span>
            </div>
        </div>
        <!-- Card 4 -->
        <div class="bg-surface-light dark:bg-surface-dark p-5 rounded-xl border border-stone-200 dark:border-stone-800 shadow-sm flex flex-col gap-1 hover:shadow-md transition-shadow">
            <div class="flex items-center justify-between mb-2">
                <span class="text-sm font-medium text-text-sub">Total Revenue</span>
                <span class="p-2 bg-purple-100 dark:bg-purple-900/30 text-purple-600 dark:text-purple-400 rounded-full material-symbols-outlined text-[20px]">payments</span>
            </div>
            <div class="flex items-baseline gap-2">
                <span class="text-3xl font-bold text-text-main dark:text-text-light">$4,250</span>
                <span class="text-sm font-medium text-green-600 dark:text-green-400 flex items-center">
                    <span class="material-symbols-outlined text-[16px]">arrow_upward</span> 15%
                </span>
            </div>
        </div>
    </div>
    <!-- Recent Activity & Status Section -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Activity Table -->
        <div class="lg:col-span-2 bg-surface-light dark:bg-surface-dark rounded-xl border border-stone-200 dark:border-stone-800 shadow-sm flex flex-col">
            <div class="p-5 border-b border-stone-200 dark:border-stone-800 flex justify-between items-center">
                <h3 class="font-bold text-lg text-text-main dark:text-text-light">Recent Activity</h3>
                <a class="text-sm text-primary font-bold hover:underline" href="#">View All</a>
            </div>
            <div class="p-0 overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="text-xs text-text-sub border-b border-stone-100 dark:border-stone-800/50">
                            <th class="px-5 py-3 font-medium uppercase tracking-wider">Guest</th>
                            <th class="px-5 py-3 font-medium uppercase tracking-wider">Action</th>
                            <th class="px-5 py-3 font-medium uppercase tracking-wider">Room</th>
                            <th class="px-5 py-3 font-medium uppercase tracking-wider text-right">Time</th>
                        </tr>
                    </thead>
                    <tbody class="text-sm text-text-main dark:text-text-light">
                        <tr class="hover:bg-stone-50 dark:hover:bg-stone-800/50 transition-colors">
                            <td class="px-5 py-4 font-medium flex items-center gap-3">
                                <div class="w-8 h-8 rounded-full bg-cover bg-center" style="background-image: url('https://lh3.googleusercontent.com/aida-public/AB6AXuBrr7W03ETkNHuPQ1JeoEsACOWWuZbmCz9qxsopS0ujEvT78vzxw2DQ9Jv0g81MBs3_1Uf4UOmnoAnKGX2KBgp10N2snG1deBahszmFZcm_7Pa71tEFyupVPWRzTcIMezt9OkGaiwE3zbhafwymJI-JIvMM-W9nvofVmCP3Xl6IVQarqEzCMRUw_8TH6DOPa-KAPQqbPxvXWcfW6lE2ffyLh1W_TzPFAR0-8LxE8nrwuc0UeTUUdl5ugeZAK6Dgmzz7hEQcnPvcxCI');"></div>
                                James Carter
                            </td>
                            <td class="px-5 py-4 text-text-sub">Checked In</td>
                            <td class_="px-5 py-4">
                                <span class="px-2 py-1 rounded bg-stone-100 dark:bg-stone-800 text-xs font-semibold">304</span>
                            </td>
                            <td class="px-5 py-4 text-right text-text-sub">2 mins ago</td>
                        </tr>
                        <tr class="hover:bg-stone-50 dark:hover:bg-stone-800/50 transition-colors">
                            <td class="px-5 py-4 font-medium flex items-center gap-3">
                                <div class="w-8 h-8 rounded-full bg-cover bg-center" style="background-image: url('https://lh3.googleusercontent.com/aida-public/AB6AXuCJlvkBDn6S4UKajqDVmKlDaqSNBiPYmgRn_bcjtWtvrgn2no7XJg5thkFqLdxn82IRnNXwa1iAkaLEJp0ZBZwANMaGdB2xIo73vL1q9dz1bPH7JHGoA0ly9_aN77Q4EJmTwqj5rhmVJRFksr4gGZrxZV0RIkBf8ILIRrxLPaYkpICVHePftO7u1h3M9czqck_Q_f1j9dPZ6AhkByFXoFiPNjB04gDTbYNu5PCeeNRmiiAqYeknNj-qKbbGYu7H_3XWGnGgzk9oVfc');"></div>
                                Sarah Jenkins
                            </td>
                            <td class="px-5 py-4 text-text-sub">Room Service Request</td>
                            <td class="px-5 py-4">
                                <span class="px-2 py-1 rounded bg-stone-100 dark:bg-stone-800 text-xs font-semibold">201</span>
                            </td>
                            <td class="px-5 py-4 text-right text-text-sub">15 mins ago</td>
                        </tr>
                        <tr class="hover:bg-stone-50 dark:hover:bg-stone-800/50 transition-colors">
                            <td class="px-5 py-4 font-medium flex items-center gap-3">
                                <div class="w-8 h-8 rounded-full bg-stone-200 flex items-center justify-center text-stone-500 text-xs font-bold">MK</div>
                                Michael Kim
                            </td>
                            <td class="px-5 py-4 text-text-sub">Checked Out</td>
                            <td class="px-5 py-4">
                                <span class="px-2 py-1 rounded bg-stone-100 dark:bg-stone-800 text-xs font-semibold">105</span>
                            </td>
                            <td class="px-5 py-4 text-right text-text-sub">45 mins ago</td>
                        </tr>
                        <tr class="hover:bg-stone-50 dark:hover:bg-stone-800/50 transition-colors">
                            <td class="px-5 py-4 font-medium flex items-center gap-3">
                                <div class="w-8 h-8 rounded-full bg-cover bg-center" style="background-image: url('https://lh3.googleusercontent.com/aida-public/AB6AXuBwq3gP0CeLMbrIxPRnTqZvHkJkVHlCK-IGVUAWoqnfBKrjoUeeu7C-c_hqW3luKpz4fT2JlxpE90UwctM4M2L3HlZGSHtvIxasEWdOl_8VcbWPX3X5O0lJjrZC_Wdj48vKbD-JNtTjWuTeiA7M3a6ff3SQxe3Q9SHZbraTND58lMVO9ccOPIPnl-ktAwTmMVUzN5V5Rr_H9ieYxRj29KmaghoTxLYZKKTu_cLv-Zsh_7iUE42DM5HdwHDWiZL8dNNma2SPh8UzudM');"></div>
                                Emma Watson
                            </td>
                            <td class="px-5 py-4 text-text-sub">Booking Confirmed</td>
                            <td class="px-5 py-4">
                                <span class="px-2 py-1 rounded bg-stone-100 dark:bg-stone-800 text-xs font-semibold">412</span>
                            </td>
                            <td class="px-5 py-4 text-right text-text-sub">1 hr ago</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
        <!-- Room Status Summary -->
        <div class="bg-surface-light dark:bg-surface-dark rounded-xl border border-stone-200 dark:border-stone-800 shadow-sm flex flex-col">
            <div class="p-5 border-b border-stone-200 dark:border-stone-800">
                <h3 class="font-bold text-lg text-text-main dark:text-text-light">Room Status</h3>
            </div>
            <div class="p-6 flex flex-col gap-6 flex-1 justify-center">
                <div class="flex items-center gap-4">
                    <div class="w-12 h-12 rounded-lg bg-green-100 dark:bg-green-900/30 flex items-center justify-center text-green-600 dark:text-green-400 shrink-0">
                        <span class="material-symbols-outlined">check_circle</span>
                    </div>
                    <div class="flex-1">
                        <div class="flex justify-between mb-1">
                            <span class="text-sm font-medium text-text-main dark:text-text-light">Available</span>
                            <span class="text-sm font-bold text-text-main dark:text-text-light">45</span>
                        </div>
                        <div class="w-full bg-stone-100 dark:bg-stone-800 rounded-full h-1.5">
                            <div class="bg-green-500 h-1.5 rounded-full" style="width: 45%"></div>
                        </div>
                    </div>
                </div>
                <div class="flex items-center gap-4">
                    <div class="w-12 h-12 rounded-lg bg-primary/10 flex items-center justify-center text-primary shrink-0">
                        <span class="material-symbols-outlined">bed</span>
                    </div>
                    <div class="flex-1">
                        <div class="flex justify-between mb-1">
                            <span class="text-sm font-medium text-text-main dark:text-text-light">Occupied</span>
                            <span class="text-sm font-bold text-text-main dark:text-text-light">82</span>
                        </div>
                        <div class="w-full bg-stone-100 dark:bg-stone-800 rounded-full h-1.5">
                            <div class="bg-primary h-1.5 rounded-full" style="width: 82%"></div>
                        </div>
                    </div>
                </div>
                <div class="flex items-center gap-4">
                    <div class="w-12 h-12 rounded-lg bg-orange-100 dark:bg-orange-900/30 flex items-center justify-center text-orange-600 dark:text-orange-400 shrink-0">
                        <span class="material-symbols-outlined">cleaning_services</span>
                    </div>
                    <div class="flex-1">
                        <div class="flex justify-between mb-1">
                            <span class="text-sm font-medium text-text-main dark:text-text-light">Cleaning</span>
                            <span class="text-sm font-bold text-text-main dark:text-text-light">12</span>
                        </div>
                        <div class="w-full bg-stone-100 dark:bg-stone-800 rounded-full h-1.5">
                            <div class="bg-orange-400 h-1.5 rounded-full" style="width: 12%"></div>
                        </div>
                    </div>
                </div>
                <div class="flex items-center gap-4">
                    <div class="w-12 h-12 rounded-lg bg-red-100 dark:bg-red-900/30 flex items-center justify-center text-red-600 dark:text-red-400 shrink-0">
                        <span class="material-symbols-outlined">build</span>
                    </div>
                    <div class="flex-1">
                        <div class="flex justify-between mb-1">
                            <span class="text-sm font-medium text-text-main dark:text-text-light">Maintenance</span>
                            <span class="text-sm font-bold text-text-main dark:text-text-light">3</span>
                        </div>
                        <div class="w-full bg-stone-100 dark:bg-stone-800 rounded-full h-1.5">
                            <div class="bg-red-500 h-1.5 rounded-full" style="width: 3%"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
