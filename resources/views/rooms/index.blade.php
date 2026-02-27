@extends('layouts.app')

@section('title', 'Room Status Grid')

@section('content')
<div class="max-w-7xl mx-auto flex flex-col gap-8" x-data="{ view: 'grid', filter: 'all' }">
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
        <div>
            <h1 class="text-3xl font-bold text-text-main dark:text-text-light">Room Overview</h1>
            <p class="text-text-sub">Grand Hotel • <span x-text="filter === 'all' ? '16' : (filter === 'occupied' ? '3' : '5')">16</span> Rooms Filtered</p>
        </div>
        <div class="flex items-center gap-3">
            <div class="flex bg-stone-100 dark:bg-stone-800 rounded-xl p-1 border border-stone-200 dark:border-stone-700 shadow-sm">
                <button
                    @click="view = 'grid'"
                    :class="view === 'grid' ? 'bg-white dark:bg-surface-dark shadow-md text-primary' : 'text-text-sub hover:text-text-main'"
                    class="size-10 flex items-center justify-center rounded-lg transition-all">
                    <span class="material-symbols-outlined text-xl">grid_view</span>
                </button>
                <button
                    @click="view = 'list'"
                    :class="view === 'list' ? 'bg-white dark:bg-surface-dark shadow-md text-primary' : 'text-text-sub hover:text-text-main'"
                    class="size-10 flex items-center justify-center rounded-lg transition-all">
                    <span class="material-symbols-outlined text-xl">list</span>
                </button>
            </div>
            <x-button class="h-12 px-6">
                <span class="material-symbols-outlined text-lg">add</span>
                New Booking
            </x-button>
        </div>
    </div>

    <!-- Filters Bar -->
    <div class="flex flex-wrap items-center gap-3 py-2">
        <button @click="filter = 'all'" :class="filter === 'all' ? 'bg-primary text-white' : 'bg-white dark:bg-surface-dark text-text-sub border border-stone-200 dark:border-stone-700'" class="px-5 py-2 rounded-full text-sm font-bold transition-all shadow-sm">All Rooms</button>
        <button @click="filter = 'available'" :class="filter === 'available' ? 'bg-emerald-500 text-white' : 'bg-white dark:bg-surface-dark text-text-sub border border-stone-200 dark:border-stone-700'" class="px-5 py-2 rounded-full text-sm font-bold transition-all shadow-sm">Available</button>
        <button @click="filter = 'occupied'" :class="filter === 'occupied' ? 'bg-primary text-white' : 'bg-white dark:bg-surface-dark text-text-sub border border-stone-200 dark:border-stone-700'" class="px-5 py-2 rounded-full text-sm font-bold transition-all shadow-sm">Occupied</button>
        <button @click="filter = 'cleaning'" :class="filter === 'cleaning' ? 'bg-blue-500 text-white' : 'bg-white dark:bg-surface-dark text-text-sub border border-stone-200 dark:border-stone-700'" class="px-5 py-2 rounded-full text-sm font-bold transition-all shadow-sm">Cleaning</button>
        <button @click="filter = 'maintenance'" :class="filter === 'maintenance' ? 'bg-rose-500 text-white' : 'bg-white dark:bg-surface-dark text-text-sub border border-stone-200 dark:border-stone-700'" class="px-5 py-2 rounded-full text-sm font-bold transition-all shadow-sm">Maintenance</button>
    </div>

    <!-- Grid View -->
    <div x-show="view === 'grid'" x-transition class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
        <x-card x-show="filter === 'all' || filter === 'occupied'" class="group p-5 relative overflow-hidden border-primary/20 dark:border-primary/10 hover:shadow-xl hover:-translate-y-1 transition-all duration-300">
            <div class="absolute top-0 left-0 w-2 h-full bg-primary"></div>
            <div class="flex justify-between items-start mb-4">
                <div>
                    <span class="text-3xl font-black text-text-main dark:text-text-light">101</span>
                    <p class="text-[10px] font-black text-text-sub uppercase tracking-[0.2em]">Deluxe King</p>
                </div>
                <span class="inline-flex items-center gap-1.5 bg-primary/10 text-primary text-[10px] font-black px-3 py-1 rounded-full uppercase tracking-wider">
                    <span class="size-1.5 rounded-full bg-primary animate-pulse"></span>
                    Occupied
                </span>
            </div>
            <div class="flex items-center gap-3 mb-6 p-3 bg-stone-50 dark:bg-stone-800/40 rounded-xl">
                <div class="size-10 rounded-full bg-white dark:bg-surface-dark shadow-sm flex items-center justify-center text-primary">
                    <span class="material-symbols-outlined text-xl">person</span>
                </div>
                <div class="flex flex-col">
                    <span class="text-sm font-bold text-text-main dark:text-text-light">Mr. John Smith</span>
                    <span class="text-[11px] text-text-sub font-medium">Checkout: Tomorrow, 11:00 AM</span>
                </div>
            </div>
            <div class="flex items-center justify-between pt-4 border-t border-stone-100 dark:border-stone-800">
                <div class="flex gap-3 text-text-sub">
                    <span class="material-symbols-outlined text-xl" title="High Speed Wifi">wifi</span>
                    <span class="material-symbols-outlined text-xl" title="Climate Control">ac_unit</span>
                    <span class="material-symbols-outlined text-xl" title="Smart TV">tv</span>
                </div>
                <button class="size-8 rounded-lg hover:bg-stone-100 dark:hover:bg-stone-800 transition-colors flex items-center justify-center text-text-sub">
                    <span class="material-symbols-outlined">more_horiz</span>
                </button>
            </div>
        </x-card>

        <x-card x-show="filter === 'all' || filter === 'available'" class="group p-5 relative overflow-hidden hover:shadow-xl hover:-translate-y-1 transition-all duration-300">
            <div class="absolute top-0 left-0 w-2 h-full bg-emerald-500"></div>
            <div class="flex justify-between items-start mb-4">
                <div>
                    <span class="text-3xl font-black text-text-main dark:text-text-light">102</span>
                    <p class="text-[10px] font-black text-text-sub uppercase tracking-[0.2em]">Standard Twin</p>
                </div>
                <span class="inline-flex items-center gap-1.5 bg-emerald-500/10 text-emerald-600 dark:text-emerald-400 text-[10px] font-black px-3 py-1 rounded-full uppercase tracking-wider">
                    Available
                </span>
            </div>
            <div class="flex flex-col items-center justify-center h-10 mb-6 italic text-text-sub text-sm">
                Ready for check-in
            </div>
            <div class="flex items-center justify-between pt-4 border-t border-stone-100 dark:border-stone-800">
                <div class="flex gap-3 text-text-sub">
                    <span class="material-symbols-outlined text-xl">wifi</span>
                </div>
                <button class="size-8 rounded-lg hover:bg-stone-100 dark:hover:bg-stone-800 transition-colors flex items-center justify-center text-text-sub">
                    <span class="material-symbols-outlined">more_horiz</span>
                </button>
            </div>
            <div class="absolute inset-0 bg-white/95 dark:bg-slate-900/95 flex items-center justify-center gap-2 opacity-0 group-hover:opacity-100 transition-all duration-300">
                <a href="{{ route('bookings.create') }}" class="transform translate-y-4 group-hover:translate-y-0 transition-all">
                    <x-button class="h-12 px-6 shadow-xl shadow-primary/30">
                        <span class="material-symbols-outlined mr-2">login</span>
                        Check In Now
                    </x-button>
                </a>
            </div>
        </x-card>

        <x-card x-show="filter === 'all' || filter === 'cleaning'" class="p-5 relative overflow-hidden border-blue-200 dark:border-blue-900/30 hover:shadow-lg transition-all">
            <div class="absolute top-0 left-0 w-2 h-full bg-blue-500"></div>
            <div class="flex justify-between items-start mb-4">
                <div>
                    <span class="text-3xl font-black text-text-main dark:text-text-light">103</span>
                    <p class="text-[10px] font-black text-text-sub uppercase tracking-[0.2em]">Executive Suite</p>
                </div>
                <span class="inline-flex items-center gap-1.5 bg-blue-500/10 text-blue-600 dark:text-blue-400 text-[10px] font-black px-3 py-1 rounded-full uppercase tracking-wider">
                    Cleaning
                </span>
            </div>
            <div class="flex items-center gap-3 mb-6 p-3 bg-blue-50/50 dark:bg-blue-900/10 rounded-xl">
                <div class="size-10 rounded-full bg-white dark:bg-surface-dark shadow-sm flex items-center justify-center text-blue-500">
                    <span class="material-symbols-outlined text-xl">cleaning_services</span>
                </div>
                <div class="flex flex-col">
                    <span class="text-sm font-bold text-text-main dark:text-text-light">Maria Garcia</span>
                    <span class="text-[11px] text-text-sub font-medium">Cleaning in progress (60%)</span>
                </div>
            </div>
            <div class="pt-4 border-t border-stone-100 dark:border-stone-800">
                <div class="w-full bg-stone-100 dark:bg-stone-800 rounded-full h-1.5 mb-2">
                    <div class="bg-blue-500 h-1.5 rounded-full transition-all duration-1000" style="width: 60%"></div>
                </div>
            </div>
        </x-card>

        <x-card x-show="filter === 'all' || filter === 'maintenance'" class="p-5 relative overflow-hidden border-rose-200 dark:border-rose-900/30 hover:shadow-lg transition-all">
            <div class="absolute top-0 left-0 w-2 h-full bg-rose-500"></div>
            <div class="flex justify-between items-start mb-4">
                <div>
                    <span class="text-3xl font-black text-text-main dark:text-text-light">104</span>
                    <p class="text-[10px] font-black text-text-sub uppercase tracking-[0.2em]">Standard King</p>
                </div>
                <span class="inline-flex items-center gap-1.5 bg-rose-500/10 text-rose-600 dark:text-rose-400 text-[10px] font-black px-3 py-1 rounded-full uppercase tracking-wider">
                    Out of Order
                </span>
            </div>
            <div class="flex items-center gap-3 mb-6 p-3 bg-rose-50/50 dark:bg-rose-900/10 rounded-xl">
                <div class="size-10 rounded-full bg-white dark:bg-surface-dark shadow-sm flex items-center justify-center text-rose-500">
                    <span class="material-symbols-outlined text-xl">build</span>
                </div>
                <div class="flex flex-col">
                    <span class="text-sm font-bold text-text-main dark:text-text-light">AC System Repair</span>
                    <span class="text-[11px] text-text-sub font-medium">ETA: 2:00 PM Today</span>
                </div>
            </div>
            <div class="flex items-center justify-between pt-4 border-t border-stone-100 dark:border-stone-800 uppercase text-[10px] font-black tracking-widest text-rose-500">
                Urgent Priority
            </div>
        </x-card>
    </div>

    <!-- List View -->
    <div x-show="view === 'list'" x-transition class="bg-white dark:bg-surface-dark rounded-2xl shadow-xl overflow-hidden border border-stone-100 dark:border-stone-800">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-stone-50/50 dark:bg-stone-800/40 text-[11px] font-black text-text-sub uppercase tracking-widest">
                    <th class="p-5 border-b border-stone-100 dark:border-stone-800">Room</th>
                    <th class="p-5 border-b border-stone-100 dark:border-stone-800">Type</th>
                    <th class="p-5 border-b border-stone-100 dark:border-stone-800">Status</th>
                    <th class="p-5 border-b border-stone-100 dark:border-stone-800">Guest / Task</th>
                    <th class="p-5 border-b border-stone-100 dark:border-stone-800 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-stone-50 dark:divide-stone-800/50 text-sm">
                <tr x-show="filter === 'all' || filter === 'occupied'" class="hover:bg-stone-50/50 dark:hover:bg-stone-800/20 transition-colors">
                    <td class="p-5 font-black text-text-main dark:text-text-light text-xl">101</td>
                    <td class="p-5 text-text-sub font-bold">Deluxe King</td>
                    <td class="p-5">
                        <span class="px-3 py-1 rounded-full bg-primary/10 text-primary text-[10px] font-black uppercase">Occupied</span>
                    </td>
                    <td class="p-5">
                        <p class="font-bold text-text-main dark:text-text-light">John Smith</p>
                        <p class="text-xs text-text-sub">Checkout: Tomorrow</p>
                    </td>
                    <td class="p-5 text-right">
                        <x-button variant="icon">
                            <span class="material-symbols-outlined text-lg">more_horiz</span>
                        </x-button>
                    </td>
                </tr>
                <tr x-show="filter === 'all' || filter === 'available'" class="hover:bg-stone-50/50 dark:hover:bg-stone-800/20 transition-colors">
                    <td class="p-5 font-black text-text-main dark:text-text-light text-xl">102</td>
                    <td class="p-5 text-text-sub font-bold">Standard Twin</td>
                    <td class="p-5">
                        <span class="px-3 py-1 rounded-full bg-emerald-500/10 text-emerald-600 text-[10px] font-black uppercase">Available</span>
                    </td>
                    <td class="p-5 text-text-sub italic">Ready for guest</td>
                    <td class="p-5 text-right">
                        <x-button variant="primary" size="sm" class="rounded-full">Check In</x-button>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    <div class="flex items-center justify-between py-6 mt-8 border-t border-stone-100 dark:border-stone-800">
        <div class="text-sm font-medium text-text-sub">
            Displaying <span class="font-bold text-text-main dark:text-text-light">1-8</span> of <span class="font-bold text-text-main dark:text-text-light">32</span> Rooms
        </div>
        <div class="flex gap-2">
            <button class="size-10 rounded-xl bg-white dark:bg-surface-dark border border-stone-200 dark:border-stone-700 flex items-center justify-center text-text-sub hover:text-primary transition-all disabled:opacity-30" disabled>
                <span class="material-symbols-outlined">chevron_left</span>
            </button>
            <button class="size-10 rounded-xl bg-primary text-white flex items-center justify-center font-bold">1</button>
            <button class="size-10 rounded-xl bg-white dark:bg-surface-dark border border-stone-200 dark:border-stone-700 font-bold hover:text-primary transition-all">2</button>
            <button class="size-10 rounded-xl bg-white dark:bg-surface-dark border border-stone-200 dark:border-stone-700 flex items-center justify-center text-text-sub hover:text-primary transition-all">
                <span class="material-symbols-outlined">chevron_right</span>
            </button>
        </div>
    </div>
</div>
@endsection