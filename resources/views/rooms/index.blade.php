@extends('layouts.app')

@section('title', 'Room Status Grid')

@section('content')
<div class="max-w-7xl mx-auto flex flex-col gap-8">
    <div class="flex justify-between items-center">
        <div>
            <h1 class="text-3xl font-bold text-text-main dark:text-text-light">Room Overview</h1>
            <p class="text-text-sub">Ground Floor • 16 Rooms</p>
        </div>
        <div class="flex items-center gap-3">
            <div class="flex bg-surface-light dark:bg-surface-dark rounded-lg p-1 border border-stone-200 dark:border-stone-700 shadow-sm">
                <button class="p-1.5 rounded bg-primary/10 text-primary">
                    <span class="material-symbols-outlined text-xl">grid_view</span>
                </button>
                <button class="p-1.5 rounded text-text-sub hover:text-text-main dark:hover:text-text-light">
                    <span class="material-symbols-outlined text-xl">list</span>
                </button>
            </div>
            <button class="flex items-center gap-2 bg-primary hover:bg-primary/90 text-white px-4 py-2 rounded-lg text-sm font-bold transition-colors shadow-lg shadow-primary/30">
                <span class="material-symbols-outlined text-lg">add</span>
                New Booking
            </button>
        </div>
    </div>
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-4">
        <div class="group bg-surface-light dark:bg-surface-dark rounded-xl border border-primary/20 dark:border-primary/10 shadow-sm hover:shadow-md transition-all p-4 relative overflow-hidden">
            <div class="absolute top-0 left-0 w-1.5 h-full bg-primary"></div>
            <div class="flex justify-between items-start mb-3">
                <div>
                    <span class="text-2xl font-bold text-text-main dark:text-text-light">101</span>
                    <p class="text-xs text-text-sub font-medium uppercase tracking-wider">Deluxe King</p>
                </div>
                <span class="inline-flex items-center gap-1 bg-primary/10 text-primary text-xs font-bold px-2 py-1 rounded-md">
                    Occupied
                </span>
            </div>
            <div class="flex items-center gap-3 mb-4">
                <div class="size-8 rounded-full bg-stone-100 dark:bg-stone-700 flex items-center justify-center text-text-sub">
                    <span class="material-symbols-outlined text-lg">person</span>
                </div>
                <div class="flex flex-col">
                    <span class="text-sm font-bold text-text-main dark:text-text-light">Mr. John Smith</span>
                    <span class="text-xs text-text-sub">Checkout: Oct 24</span>
                </div>
            </div>
            <div class="flex items-center justify-between pt-3 border-t border-stone-100 dark:border-stone-700">
                <div class="flex gap-2">
                    <span class="material-symbols-outlined text-text-sub text-lg" title="Wifi">wifi</span>
                    <span class="material-symbols-outlined text-text-sub text-lg" title="AC">ac_unit</span>
                </div>
                <button class="text-primary hover:bg-primary/5 p-1.5 rounded-full transition-colors">
                    <span class="material-symbols-outlined text-xl">more_vert</span>
                </button>
            </div>
        </div>
        <div class="group bg-surface-light dark:bg-surface-dark rounded-xl border border-stone-200 dark:border-stone-700 shadow-sm hover:shadow-md transition-all p-4 relative overflow-hidden">
            <div class="absolute top-0 left-0 w-1.5 h-full bg-emerald-500"></div>
            <div class="flex justify-between items-start mb-3">
                <div>
                    <span class="text-2xl font-bold text-text-main dark:text-text-light">102</span>
                    <p class="text-xs text-text-sub font-medium uppercase tracking-wider">Standard Twin</p>
                </div>
                <span class="inline-flex items-center gap-1 bg-emerald-100 dark:bg-emerald-500/10 text-emerald-600 dark:text-emerald-400 text-xs font-bold px-2 py-1 rounded-md">
                    Available
                </span>
            </div>
            <div class="flex items-center gap-3 mb-4 h-8">
                <span class="text-sm text-text-sub italic">Ready for check-in</span>
            </div>
            <div class="flex items-center justify-between pt-3 border-t border-stone-100 dark:border-stone-700">
                <div class="flex gap-2">
                    <span class="material-symbols-outlined text-text-sub text-lg">wifi</span>
                </div>
                <button class="text-text-sub hover:text-text-main dark:hover:text-text-light p-1.5 rounded-full transition-colors">
                    <span class="material-symbols-outlined text-xl">more_vert</span>
                </button>
            </div>
            <div class="absolute inset-0 bg-white/90 dark:bg-slate-800/90 flex items-center justify-center gap-2 opacity-0 group-hover:opacity-100 transition-opacity">
                <button class="bg-primary text-white text-sm font-bold py-2 px-4 rounded shadow-lg hover:bg-primary/90">Check In</button>
            </div>
        </div>
        <div class="group bg-surface-light dark:bg-surface-dark rounded-xl border border-blue-200 dark:border-blue-900/30 shadow-sm hover:shadow-md transition-all p-4 relative overflow-hidden">
            <div class="absolute top-0 left-0 w-1.5 h-full bg-blue-500"></div>
            <div class="flex justify-between items-start mb-3">
                <div>
                    <span class="text-2xl font-bold text-text-main dark:text-text-light">103</span>
                    <p class="text-xs text-text-sub font-medium uppercase tracking-wider">Suite</p>
                </div>
                <span class="inline-flex items-center gap-1 bg-blue-100 dark:bg-blue-500/10 text-blue-600 dark:text-blue-400 text-xs font-bold px-2 py-1 rounded-md">
                    Cleaning
                </span>
            </div>
            <div class="flex items-center gap-3 mb-4">
                <div class="size-8 rounded-full bg-blue-50 dark:bg-blue-900/20 flex items-center justify-center text-blue-500">
                    <span class="material-symbols-outlined text-lg">cleaning_services</span>
                </div>
                <div class="flex flex-col">
                    <span class="text-sm font-bold text-text-main dark:text-text-light">Maria G.</span>
                    <span class="text-xs text-text-sub">Started: 15m ago</span>
                </div>
            </div>
            <div class="flex items-center justify-between pt-3 border-t border-stone-100 dark:border-stone-700">
                <div class="w-full mr-4 bg-stone-100 dark:bg-stone-700 rounded-full h-1.5">
                    <div class="bg-blue-500 h-1.5 rounded-full" style="width: 60%"></div>
                </div>
                <span class="text-xs font-bold text-blue-600 dark:text-blue-400">60%</span>
            </div>
        </div>
        <div class="group bg-surface-light dark:bg-surface-dark rounded-xl border border-rose-200 dark:border-rose-900/30 shadow-sm hover:shadow-md transition-all p-4 relative overflow-hidden">
            <div class="absolute top-0 left-0 w-1.5 h-full bg-rose-500"></div>
            <div class="flex justify-between items-start mb-3">
                <div>
                    <span class="text-2xl font-bold text-text-main dark:text-text-light">104</span>
                    <p class="text-xs text-text-sub font-medium uppercase tracking-wider">Standard</p>
                </div>
                <span class="inline-flex items-center gap-1 bg-rose-100 dark:bg-rose-500/10 text-rose-600 dark:text-rose-400 text-xs font-bold px-2 py-1 rounded-md">
                    Maintenance
                </span>
            </div>
            <div class="flex items-center gap-3 mb-4">
                <div class="size-8 rounded-full bg-rose-50 dark:bg-rose-900/20 flex items-center justify-center text-rose-500">
                    <span class="material-symbols-outlined text-lg">build</span>
                </div>
                <div class="flex flex-col">
                    <span class="text-sm font-bold text-text-main dark:text-text-light">AC Repair</span>
                    <span class="text-xs text-text-sub">ETA: 2 hours</span>
                </div>
            </div>
            <div class="flex items-center justify-between pt-3 border-t border-stone-100 dark:border-stone-700">
                <div class="flex gap-2">
                    <span class="text-xs text-rose-500 font-medium bg-rose-50 dark:bg-rose-900/20 px-2 py-0.5 rounded">Urgent</span>
                </div>
                <button class="text-text-sub hover:text-text-main dark:hover:text-text-light p-1.5 rounded-full transition-colors">
                    <span class="material-symbols-outlined text-xl">more_vert</span>
                </button>
            </div>
        </div>
        <div class="group bg-surface-light dark:bg-surface-dark rounded-xl border border-stone-200 dark:border-stone-700 shadow-sm hover:shadow-md transition-all p-4 relative overflow-hidden">
            <div class="absolute top-0 left-0 w-1.5 h-full bg-emerald-500"></div>
            <div class="flex justify-between items-start mb-3">
                <div>
                    <span class="text-2xl font-bold text-text-main dark:text-text-light">105</span>
                    <p class="text-xs text-text-sub font-medium uppercase tracking-wider">Deluxe King</p>
                </div>
                <span class="inline-flex items-center gap-1 bg-emerald-100 dark:bg-emerald-500/10 text-emerald-600 dark:text-emerald-400 text-xs font-bold px-2 py-1 rounded-md">
                    Available
                </span>
            </div>
            <div class="flex items-center gap-3 mb-4 h-8">
                <span class="text-sm text-text-sub italic">Ready for check-in</span>
            </div>
            <div class="flex items-center justify-between pt-3 border-t border-stone-100 dark:border-stone-700">
                <div class="flex gap-2">
                    <span class="material-symbols-outlined text-text-sub text-lg">wifi</span>
                    <span class="material-symbols-outlined text-text-sub text-lg">tv</span>
                </div>
                <button class="text-text-sub hover:text-text-main dark:hover:text-text-light p-1.5 rounded-full transition-colors">
                    <span class="material-symbols-outlined text-xl">more_vert</span>
                </button>
            </div>
            <div class="absolute inset-0 bg-white/90 dark:bg-slate-800/90 flex items-center justify-center gap-2 opacity-0 group-hover:opacity-100 transition-opacity">
                <button class="bg-primary text-white text-sm font-bold py-2 px-4 rounded shadow-lg hover:bg-primary/90">Check In</button>
            </div>
        </div>
        <div class="group bg-surface-light dark:bg-surface-dark rounded-xl border border-primary/20 dark:border-primary/10 shadow-sm hover:shadow-md transition-all p-4 relative overflow-hidden">
            <div class="absolute top-0 left-0 w-1.5 h-full bg-primary"></div>
            <div class="flex justify-between items-start mb-3">
                <div>
                    <span class="text-2xl font-bold text-text-main dark:text-text-light">106</span>
                    <p class="text-xs text-text-sub font-medium uppercase tracking-wider">Family Suite</p>
                </div>
                <span class="inline-flex items-center gap-1 bg-primary/10 text-primary text-xs font-bold px-2 py-1 rounded-md">
                    Occupied
                </span>
            </div>
            <div class="flex items-center gap-3 mb-4">
                <div class="size-8 rounded-full bg-stone-100 dark:bg-stone-700 flex items-center justify-center text-text-sub">
                    <span class="material-symbols-outlined text-lg">group</span>
                </div>
                <div class="flex flex-col">
                    <span class="text-sm font-bold text-text-main dark:text-text-light">The Wilsons</span>
                    <span class="text-xs text-text-sub">Checkout: Oct 25</span>
                </div>
            </div>
            <div class="flex items-center justify-between pt-3 border-t border-stone-100 dark:border-stone-700">
                <div class_="flex gap-2">
                    <span class="material-symbols-outlined text-text-sub text-lg">wifi</span>
                    <span class="material-symbols-outlined text-text-sub text-lg">hot_tub</span>
                </div>
                <button class="text-primary hover:bg-primary/5 p-1.5 rounded-full transition-colors">
                    <span class="material-symbols-outlined text-xl">more_vert</span>
                </button>
            </div>
        </div>
        <div class="group bg-surface-light dark:bg-surface-dark rounded-xl border border-blue-200 dark:border-blue-900/30 shadow-sm hover:shadow-md transition-all p-4 relative overflow-hidden">
            <div class="absolute top-0 left-0 w-1.5 h-full bg-blue-500"></div>
            <div class="flex justify-between items-start mb-3">
                <div>
                    <span class="text-2xl font-bold text-text-main dark:text-text-light">107</span>
                    <p class="text-xs text-text-sub font-medium uppercase tracking-wider">Standard</p>
                </div>
                <span class="inline-flex items-center gap-1 bg-blue-100 dark:bg-blue-500/10 text-blue-600 dark:text-blue-400 text-xs font-bold px-2 py-1 rounded-md">
                    Cleaning
                </span>
            </div>
            <div class="flex items-center gap-3 mb-4">
                <div class="size-8 rounded-full bg-blue-50 dark:bg-blue-900/20 flex items-center justify-center text-blue-500">
                    <span class="material-symbols-outlined text-lg">cleaning_services</span>
                </div>
                <div class="flex flex-col">
                    <span class="text-sm font-bold text-text-main dark:text-text-light">Sarah J.</span>
                    <span class="text-xs text-text-sub">Just Started</span>
                </div>
            </div>
            <div class="flex items-center justify-between pt-3 border-t border-stone-100 dark:border-stone-700">
                <div class="w-full mr-4 bg-stone-100 dark:bg-stone-700 rounded-full h-1.5">
                    <div class="bg-blue-500 h-1.5 rounded-full" style="width: 10%"></div>
                </div>
                <span class="text-xs font-bold text-blue-600 dark:text-blue-400">10%</span>
            </div>
        </div>
        <div class="group bg-surface-light dark:bg-surface-dark rounded-xl border border-stone-200 dark:border-stone-700 shadow-sm hover:shadow-md transition-all p-4 relative overflow-hidden">
            <div class="absolute top-0 left-0 w-1.5 h-full bg-emerald-500"></div>
            <div class="flex justify-between items-start mb-3">
                <div>
                    <span class="text-2xl font-bold text-text-main dark:text-text-light">108</span>
                    <p class="text-xs text-text-sub font-medium uppercase tracking-wider">Standard</p>
                </div>
                <span class="inline-flex items-center gap-1 bg-emerald-100 dark:bg-emerald-500/10 text-emerald-600 dark:text-emerald-400 text-xs font-bold px-2 py-1 rounded-md">
                    Available
                </span>
            </div>
            <div class="flex items-center gap-3 mb-4 h-8">
                <span class="text-sm text-text-sub italic">Ready for check-in</span>
            </div>
            <div class="flex items-center justify-between pt-3 border-t border-stone-100 dark:border-stone-700">
                <div class="flex gap-2">
                    <span class="material-symbols-outlined text-text-sub text-lg">wifi</span>
                </div>
                <button class="text-text-sub hover:text-text-main dark:hover:text-text-light p-1.5 rounded-full transition-colors">
                    <span class="material-symbols-outlined text-xl">more_vert</span>
                </button>
            </div>
            <div class="absolute inset-0 bg-white/90 dark:bg-slate-800/90 flex items-center justify-center gap-2 opacity-0 group-hover:opacity-100 transition-opacity">
                <button class="bg-primary text-white text-sm font-bold py-2 px-4 rounded shadow-lg hover:bg-primary/90">Check In</button>
            </div>
        </div>
    </div>
    <div class="flex items-center justify-between py-4 mt-auto border-t border-stone-200 dark:border-stone-800">
        <div class="text-sm text-text-sub">
            Showing <span class="font-bold text-text-main dark:text-text-light">1-8</span> of <span class="font-bold text-text-main dark:text-text-light">32</span> rooms
        </div>
        <div class="flex gap-2">
            <button class="p-2 rounded-lg border border-stone-200 dark:border-stone-700 text-text-sub hover:bg-stone-50 dark:hover:bg-stone-800 disabled:opacity-50">
                <span class="material-symbols-outlined text-sm">arrow_back_ios</span>
            </button>
            <button class="p-2 rounded-lg border border-stone-200 dark:border-stone-700 text-text-sub hover:bg-stone-50 dark:hover:bg-stone-800">
                <span class="material-symbols-outlined text-sm">arrow_forward_ios</span>
            </button>
        </div>
    </div>
</div>
@endsection