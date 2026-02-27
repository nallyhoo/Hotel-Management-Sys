@extends('layouts.app')

@section('content')
<main class="flex-1 flex flex-col min-w-0 bg-background-light dark:bg-background-dark overflow-y-auto">
    <div class="flex-1 flex flex-col gap-8">
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
<div class="flex flex-col gap-2 rounded-xl p-6 bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 shadow-sm">
<div class="flex items-center justify-between mb-2">
<span class="text-slate-500 text-sm font-medium">Total Items</span>
<span class="material-symbols-outlined text-primary">category</span>
</div>
<p class="text-slate-900 dark:text-white text-3xl font-extrabold leading-tight">1,248</p>
<div class="flex items-center gap-1 mt-1 text-emerald-600 text-xs font-bold">
<span class="material-symbols-outlined text-xs">trending_up</span>
<span>4% vs last week</span>
</div>
</div>
<div class="flex flex-col gap-2 rounded-xl p-6 bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 shadow-sm border-l-4 border-l-amber-500">
<div class="flex items-center justify-between mb-2">
<span class="text-slate-500 text-sm font-medium">Low Stock Items</span>
<span class="material-symbols-outlined text-amber-500">warning</span>
</div>
<p class="text-slate-900 dark:text-white text-3xl font-extrabold leading-tight">12</p>
<div class="flex items-center gap-1 mt-1 text-amber-600 text-xs font-bold">
<span>3 items need reorder</span>
</div>
</div>
<div class="flex flex-col gap-2 rounded-xl p-6 bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 shadow-sm border-l-4 border-l-rose-500">
<div class="flex items-center justify-between mb-2">
<span class="text-slate-500 text-sm font-medium">Out of Stock</span>
<span class="material-symbols-outlined text-rose-500">error</span>
</div>
<p class="text-slate-900 dark:text-white text-3xl font-extrabold leading-tight">3</p>
<div class="flex items-center gap-1 mt-1 text-rose-600 text-xs font-bold">
<span>Immediate attention</span>
</div>
</div>
<div class="flex flex-col gap-2 rounded-xl p-6 bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 shadow-sm">
<div class="flex items-center justify-between mb-2">
<span class="text-slate-500 text-sm font-medium">Monthly Usage</span>
<span class="material-symbols-outlined text-slate-400">equalizer</span>
</div>
<p class="text-slate-900 dark:text-white text-3xl font-extrabold leading-tight">+15%</p>
<div class="flex items-center gap-1 mt-1 text-slate-400 text-xs font-bold">
<span>From previous month</span>
</div>
</div>
</div>
<div class="bg-white dark:bg-slate-900 rounded-xl p-6 shadow-sm border border-slate-200 dark:border-slate-800">
<div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-8">
<div>
<h2 class="text-slate-900 dark:text-white text-xl font-bold leading-tight">Stock by Category</h2>
<p class="text-slate-500 text-sm">Real-time capacity and fill levels</p>
</div>
<div class="flex gap-2">
<button class="px-4 py-2 rounded-lg bg-slate-100 dark:bg-slate-800 text-slate-700 dark:text-slate-200 text-sm font-bold flex items-center gap-2">
<span class="material-symbols-outlined text-sm">filter_list</span>
                                    Filter
                                </button>
<button class="px-4 py-2 rounded-lg bg-primary text-white text-sm font-bold flex items-center gap-2">
<span class="material-symbols-outlined text-sm">add</span>
                                    Add Stock
                                </button>
</div>
</div>
<div class="space-y-8">
<div class="space-y-2">
<div class="flex justify-between items-center text-sm font-bold">
<div class="flex items-center gap-2 text-slate-800 dark:text-slate-100">
<span class="material-symbols-outlined text-lg text-primary">clean_hands</span>
                                        Toiletries
                                    </div>
<span class="text-primary">30% Fill</span>
</div>
<div class="w-full bg-slate-100 dark:bg-slate-800 rounded-full h-3 overflow-hidden">
<div class="bg-primary h-full rounded-full transition-all" style="width: 30%;"></div>
</div>
<div class="flex justify-between text-[10px] uppercase tracking-widest font-bold text-slate-400">
<span>240 Items</span>
<span class="text-amber-500 flex items-center gap-1"><span class="material-symbols-outlined text-[12px]">trending_down</span>Low Level</span>
</div>
</div>
<div class="space-y-2">
<div class="flex justify-between items-center text-sm font-bold">
<div class="flex items-center gap-2 text-slate-800 dark:text-slate-100">
<span class="material-symbols-outlined text-lg text-primary">bed</span>
                                        Linens &amp; Bedding
                                    </div>
<span class="text-primary">85% Fill</span>
</div>
<div class="w-full bg-slate-100 dark:bg-slate-800 rounded-full h-3 overflow-hidden">
<div class="bg-primary h-full rounded-full transition-all" style="width: 85%;"></div>
</div>
<div class="flex justify-between text-[10px] uppercase tracking-widest font-bold text-slate-400">
<span>680 Items</span>
<span class="text-emerald-500">Optimum Level</span>
</div>
</div>
<div class="space-y-2">
<div class="flex justify-between items-center text-sm font-bold">
<div class="flex items-center gap-2 text-slate-800 dark:text-slate-100">
<span class="material-symbols-outlined text-lg text-primary">restaurant_menu</span>
                                        F&amp;B Supplies
                                    </div>
<span class="text-primary">20% Fill</span>
</div>
<div class="w-full bg-slate-100 dark:bg-slate-800 rounded-full h-3 overflow-hidden">
<div class="bg-rose-500 h-full rounded-full transition-all" style="width: 20%;"></div>
</div>
<div class="flex justify-between text-[10px] uppercase tracking-widest font-bold text-slate-400">
<span>156 Items</span>
<span class="text-rose-500 flex items-center gap-1"><span class="material-symbols-outlined text-[12px]">priority_high</span>Critical Level</span>
</div>
</div>
<div class="space-y-2">
<div class="flex justify-between items-center text-sm font-bold">
<div class="flex items-center gap-2 text-slate-800 dark:text-slate-100">
<span class="material-symbols-outlined text-lg text-primary">sanitizer</span>
                                        Cleaning Supplies
                                    </div>
<span class="text-primary">60% Fill</span>
</div>
<div class="w-full bg-slate-100 dark:bg-slate-800 rounded-full h-3 overflow-hidden">
<div class="bg-primary h-full rounded-full transition-all" style="width: 60%;"></div>
</div>
<div class="flex justify-between text-[10px] uppercase tracking-widest font-bold text-slate-400">
<span>412 Items</span>
<span class="text-slate-400">Stable Level</span>
</div>
</div>
</div>
</div>
<div class="flex flex-col gap-4">
<h3 class="text-lg font-bold">Recent Low Stock Alerts</h3>
<div class="grid grid-cols-1 md:grid-cols-2 gap-4">
<div class="flex items-center gap-4 p-4 rounded-xl bg-amber-50 dark:bg-amber-900/10 border border-amber-100 dark:border-amber-900/20">
<div class="size-10 rounded-lg bg-amber-500 flex items-center justify-center text-white shrink-0">
<span class="material-symbols-outlined">soap</span>
</div>
<div class="flex-1 min-w-0">
<p class="text-sm font-bold text-slate-900 dark:text-white truncate">Hand Sanitizer 500ml</p>
<p class="text-xs text-amber-700 dark:text-amber-500 font-medium">Only 12 units remaining</p>
</div>
<button class="text-xs font-bold text-primary px-3 py-1 bg-white dark:bg-slate-800 rounded-lg border border-amber-200 dark:border-amber-800">Order</button>
</div>
<div class="flex items-center gap-4 p-4 rounded-xl bg-rose-50 dark:bg-rose-900/10 border border-rose-100 dark:border-rose-900/20">
<div class="size-10 rounded-lg bg-rose-500 flex items-center justify-center text-white shrink-0">
<span class="material-symbols-outlined">local_cafe</span>
</div>
<div class="flex-1 min-w-0">
<p class="text-sm font-bold text-slate-900 dark:text-white truncate">Coffee Pods (Arabica)</p>
<p class="text-xs text-rose-700 dark:text-rose-500 font-medium">Stock exhausted</p>
</div>
<button class="text-xs font-bold text-primary px-3 py-1 bg-white dark:bg-slate-800 rounded-lg border border-rose-200 dark:border-rose-800">Order</button>
</div>
</div>
</div>
</div>
</main>
@endsection