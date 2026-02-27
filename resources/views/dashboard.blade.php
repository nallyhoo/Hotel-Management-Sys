@extends('layouts.app')

@section('title', 'Overview')

@section('content')
<div class="max-w-[1200px] mx-auto flex flex-col gap-8">
    <!-- Welcome Section -->
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
        <div>
            <h1 class="text-3xl md:text-4xl font-extrabold text-text-main dark:text-text-light tracking-tight mb-2">Welcome back, Alex!</h1>
            <p class="text-text-sub">Here's what's happening at the Grand Hotel today.</p>
        </div>
        <div x-data="{ 
            time: new Date().toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' }),
            date: new Date().toLocaleDateString([], { weekday: 'long', month: 'short', day: 'numeric' })
        }" x-init="setInterval(() => time = new Date().toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' }), 1000)" class="text-right">
            <p class="text-3xl font-black text-primary tracking-tighter" x-text="time"></p>
            <p class="text-xs font-bold text-text-sub uppercase tracking-widest" x-text="date"></p>
        </div>
    </div>
    <!-- Metrics Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <!-- ... (metrics metrics remain same but with enhanced hover) ... -->
        <x-card class="p-6 hover:shadow-xl hover:-translate-y-1 transition-all duration-300 group cursor-pointer">
            <div class="flex items-center justify-between mb-3">
                <span class="text-xs font-black uppercase tracking-widest text-text-sub">Today's Check-ins</span>
                <span class="size-10 bg-green-100 dark:bg-green-900/30 text-green-600 dark:text-green-400 rounded-xl flex items-center justify-center material-symbols-outlined text-xl group-hover:scale-110 transition-transform">login</span>
            </div>
            <div class="flex items-baseline gap-2">
                <span class="text-4xl font-black text-text-main dark:text-text-light tracking-tighter">12</span>
                <span class="text-xs font-black text-green-600 dark:text-green-400 flex items-center bg-green-50 dark:bg-green-950/30 px-2 py-0.5 rounded-full">
                    <span class="material-symbols-outlined text-xs">arrow_upward</span> 20%
                </span>
            </div>
        </x-card>
        <x-card class="p-6 hover:shadow-xl hover:-translate-y-1 transition-all duration-300 group cursor-pointer">
            <div class="flex items-center justify-between mb-3">
                <span class="text-xs font-black uppercase tracking-widest text-text-sub">Today's Check-outs</span>
                <span class="size-10 bg-blue-100 dark:bg-blue-900/30 text-blue-600 dark:text-blue-400 rounded-xl flex items-center justify-center material-symbols-outlined text-xl group-hover:scale-110 transition-transform">logout</span>
            </div>
            <div class="flex items-baseline gap-2">
                <span class="text-4xl font-black text-text-main dark:text-text-light tracking-tighter">8</span>
                <span class="text-xs font-black text-green-600 dark:text-green-400 flex items-center bg-green-50 dark:bg-green-950/30 px-2 py-0.5 rounded-full">
                    <span class="material-symbols-outlined text-xs">arrow_upward</span> 5%
                </span>
            </div>
        </x-card>
        <x-card class="p-6 border-l-4 border-primary hover:shadow-xl hover:-translate-y-1 transition-all duration-300 group cursor-pointer">
            <div class="flex items-center justify-between mb-3">
                <span class="text-xs font-black uppercase tracking-widest text-text-sub">Occupancy</span>
                <span class="size-10 bg-primary/10 text-primary rounded-xl flex items-center justify-center material-symbols-outlined text-xl group-hover:scale-110 transition-transform">apartment</span>
            </div>
            <div class="flex items-baseline gap-2">
                <span class="text-4xl font-black text-text-main dark:text-text-light tracking-tighter">85%</span>
                <span class="text-xs font-black text-red-500 flex items-center bg-red-50 dark:bg-red-950/30 px-2 py-0.5 rounded-full">
                    <span class="material-symbols-outlined text-xs">arrow_downward</span> 2%
                </span>
            </div>
        </x-card>
        <x-card class="p-6 hover:shadow-xl hover:-translate-y-1 transition-all duration-300 group cursor-pointer">
            <div class="flex items-center justify-between mb-3">
                <span class="text-xs font-black uppercase tracking-widest text-text-sub">Revenue</span>
                <span class="size-10 bg-purple-100 dark:bg-purple-900/30 text-purple-600 dark:text-purple-400 rounded-xl flex items-center justify-center material-symbols-outlined text-xl group-hover:scale-110 transition-transform">payments</span>
            </div>
            <div class="flex items-baseline gap-2">
                <span class="text-4xl font-black text-text-main dark:text-text-light tracking-tighter">$4.2k</span>
                <span class="text-xs font-black text-green-600 dark:text-green-400 flex items-center bg-green-50 dark:bg-green-950/30 px-2 py-0.5 rounded-full">
                    <span class="material-symbols-outlined text-xs">arrow_upward</span> 15%
                </span>
            </div>
        </x-card>
    </div>
    <!-- Recent Activity & Status Section -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6" x-data="{ activityFilter: 'all' }">
        <!-- Activity Table -->
        <x-card class="lg:col-span-2 flex flex-col">
            <div class="p-5 border-b border-stone-100 dark:border-stone-800 flex flex-wrap justify-between items-center gap-4">
                <div>
                    <h3 class="font-bold text-lg text-text-main dark:text-text-light">Live Activity</h3>
                    <p class="text-[10px] font-black text-text-sub uppercase tracking-[0.2em]">Real-time operations log</p>
                </div>
                <div class="flex gap-1.5 p-1 bg-stone-100 dark:bg-stone-800 rounded-xl">
                    <button @click="activityFilter = 'all'" :class="activityFilter === 'all' ? 'bg-white dark:bg-surface-dark shadow text-primary font-bold' : 'text-text-sub hover:text-text-main'" class="px-4 py-2 rounded-lg text-xs transition-all">All</button>
                    <button @click="activityFilter = 'check-in'" :class="activityFilter === 'check-in' ? 'bg-white dark:bg-surface-dark shadow text-primary font-bold' : 'text-text-sub hover:text-text-main'" class="px-4 py-2 rounded-lg text-xs transition-all">Check-ins</button>
                    <button @click="activityFilter = 'request'" :class="activityFilter === 'request' ? 'bg-white dark:bg-surface-dark shadow text-primary font-bold' : 'text-text-sub hover:text-text-main'" class="px-4 py-2 rounded-lg text-xs transition-all">Requests</button>
                </div>
            </div>
            <div class="p-0 overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="text-[10px] uppercase font-black tracking-widest text-text-sub border-b border-stone-50 dark:border-stone-800/50">
                            <th class="px-6 py-4">Guest</th>
                            <th class="px-6 py-4">Action</th>
                            <th class="px-6 py-4">Room</th>
                            <th class="px-6 py-4 text-right">Timestamp</th>
                        </tr>
                    </thead>
                    <tbody class="text-sm">
                        <tr x-show="activityFilter === 'all' || activityFilter === 'check-in'" class="hover:bg-stone-50/50 dark:hover:bg-stone-800/20 transition-all border-b border-stone-50/50 dark:border-stone-800/50">
                            <td class="px-6 py-4 font-bold flex items-center gap-4">
                                <div class="size-10 rounded-xl bg-cover bg-center shadow-sm" style="background-image: url('https://i.pravatar.cc/150?u=james');"></div>
                                <span class="text-text-main dark:text-text-light">James Carter</span>
                            </td>
                            <td class="px-6 py-4">
                                <span class="px-2 py-0.5 bg-green-100 dark:bg-green-900/30 text-green-600 dark:text-green-400 text-[10px] font-black uppercase rounded-full">Checked In</span>
                            </td>
                            <td class="px-6 py-4">
                                <span class="font-black text-text-sub">304</span>
                            </td>
                            <td class="px-6 py-4 text-right text-xs font-bold text-text-sub">2 min</td>
                        </tr>
                        <tr x-show="activityFilter === 'all' || activityFilter === 'request'" class="hover:bg-stone-50/50 dark:hover:bg-stone-800/20 transition-all border-b border-stone-50/50 dark:border-stone-800/50">
                            <td class="px-6 py-4 font-bold flex items-center gap-4">
                                <div class="size-10 rounded-xl bg-cover bg-center shadow-sm" style="background-image: url('https://i.pravatar.cc/150?u=sarah');"></div>
                                <span class="text-text-main dark:text-text-light">Sarah Jenkins</span>
                            </td>
                            <td class="px-6 py-4">
                                <span class="px-2 py-0.5 bg-amber-100 dark:bg-amber-900/30 text-amber-600 dark:text-amber-400 text-[10px] font-black uppercase rounded-full">Room Request</span>
                            </td>
                            <td class="px-6 py-4">
                                <span class="font-black text-text-sub">201</span>
                            </td>
                            <td class="px-6 py-4 text-right text-xs font-bold text-text-sub">15 min</td>
                        </tr>
                        <tr x-show="activityFilter === 'all' || activityFilter === 'check-out'" class="hover:bg-stone-50/50 dark:hover:bg-stone-800/20 transition-all border-b border-stone-50/50 dark:border-stone-800/50">
                            <td class="px-6 py-4 font-bold flex items-center gap-4">
                                <div class="size-10 rounded-xl bg-stone-100 dark:bg-stone-800 flex items-center justify-center text-text-sub font-black">MK</div>
                                <span class="text-text-main dark:text-text-light">Michael Kim</span>
                            </td>
                            <td class="px-6 py-4">
                                <span class="px-2 py-0.5 bg-stone-100 dark:bg-stone-800 text-text-sub text-[10px] font-black uppercase rounded-full">Checked Out</span>
                            </td>
                            <td class="px-6 py-4">
                                <span class="font-black text-text-sub">105</span>
                            </td>
                            <td class="px-6 py-4 text-right text-xs font-bold text-text-sub">45 min</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </x-card>
        <!-- Room Status Summary -->
        <x-card class="flex flex-col">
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
        </x-card>
    </div>
</div>
@endsection