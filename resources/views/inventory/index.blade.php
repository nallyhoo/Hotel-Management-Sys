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
        <div class="bg-white dark:bg-slate-900 rounded-xl p-6 shadow-sm border border-slate-200 dark:border-slate-800" x-data="{ 
            activeCategory: 'all',
            show(cat) { return this.activeCategory === 'all' || this.activeCategory === cat }
        }">
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-8">
                <div>
                    <h2 class="text-slate-900 dark:text-white text-xl font-bold leading-tight">Stock by Category</h2>
                    <p class="text-slate-500 text-sm">Real-time capacity and fill levels</p>
                </div>
                <div class="flex flex-wrap gap-1.5 p-1 bg-stone-100 dark:bg-stone-800 rounded-xl">
                    <button @click="activeCategory = 'all'" :class="activeCategory === 'all' ? 'bg-white dark:bg-surface-dark shadow text-primary font-bold' : 'text-text-sub'" class="px-4 py-1.5 rounded-lg text-xs transition-all">All</button>
                    <button @click="activeCategory = 'toiletries'" :class="activeCategory === 'toiletries' ? 'bg-white dark:bg-surface-dark shadow text-primary font-bold' : 'text-text-sub'" class="px-4 py-1.5 rounded-lg text-xs transition-all">Toiletries</button>
                    <button @click="activeCategory = 'linens'" :class="activeCategory === 'linens' ? 'bg-white dark:bg-surface-dark shadow text-primary font-bold' : 'text-text-sub'" class="px-4 py-1.5 rounded-lg text-xs transition-all">Linens</button>
                    <button @click="activeCategory = 'fb'" :class="activeCategory === 'fb' ? 'bg-white dark:bg-surface-dark shadow text-primary font-bold' : 'text-text-sub'" class="px-4 py-1.5 rounded-lg text-xs transition-all">F&B</button>
                </div>
            </div>
            <div class="space-y-6">
                <div x-show="show('toiletries')" x-transition.opacity class="space-y-2 group">
                    <div class="flex justify-between items-center text-sm font-bold">
                        <div class="flex items-center gap-2 text-slate-800 dark:text-slate-100 group-hover:text-primary transition-colors">
                            <span class="material-symbols-outlined text-lg">clean_hands</span>
                            Toiletries
                        </div>
                        <span class="text-primary">30% Fill</span>
                    </div>
                    <div class="w-full bg-slate-100 dark:bg-slate-800 rounded-full h-3 overflow-hidden shadow-inner">
                        <div class="bg-primary h-full rounded-full transition-all duration-700" style="width: 30%;"></div>
                    </div>
                    <div class="flex justify-between text-[10px] uppercase font-black tracking-tighter text-slate-400">
                        <span>240 Items</span>
                        <span class="text-amber-500 flex items-center gap-1"><span class="material-symbols-outlined text-[12px]">trending_down</span>Low Level</span>
                    </div>
                </div>
                <div x-show="show('linens')" x-transition.opacity class="space-y-2 group">
                    <div class="flex justify-between items-center text-sm font-bold">
                        <div class="flex items-center gap-2 text-slate-800 dark:text-slate-100 group-hover:text-primary transition-colors">
                            <span class="material-symbols-outlined text-lg">bed</span>
                            Linens & Bedding
                        </div>
                        <span class="text-primary">85% Fill</span>
                    </div>
                    <div class="w-full bg-slate-100 dark:bg-slate-800 rounded-full h-3 overflow-hidden shadow-inner">
                        <div class="bg-primary h-full rounded-full transition-all duration-700" style="width: 85%;"></div>
                    </div>
                    <div class="flex justify-between text-[10px] uppercase font-black tracking-tighter text-slate-400">
                        <span>680 Items</span>
                        <span class="text-emerald-500">Optimum Level</span>
                    </div>
                </div>
                <div x-show="show('fb')" x-transition.opacity class="space-y-2 group">
                    <div class="flex justify-between items-center text-sm font-bold">
                        <div class="flex items-center gap-2 text-slate-800 dark:text-slate-100 group-hover:text-primary transition-colors">
                            <span class="material-symbols-outlined text-lg">restaurant_menu</span>
                            F&B Supplies
                        </div>
                        <span class="text-rose-500">20% Fill</span>
                    </div>
                    <div class="w-full bg-slate-100 dark:bg-slate-800 rounded-full h-3 overflow-hidden shadow-inner">
                        <div class="bg-rose-500 h-full rounded-full transition-all duration-700" style="width: 20%;"></div>
                    </div>
                    <div class="flex justify-between text-[10px] uppercase font-black tracking-tighter text-slate-400">
                        <span>156 Items</span>
                        <span class="text-rose-500 flex items-center gap-1"><span class="material-symbols-outlined text-[12px]">priority_high</span>Critical Level</span>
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
                    <a href="{{ route('inventory.purchase-order.create') }}" class="text-xs font-bold text-primary px-3 py-1 bg-white dark:bg-slate-800 rounded-lg border border-amber-200 dark:border-amber-800">Order</a>
                </div>
                <div class="flex items-center gap-4 p-4 rounded-xl bg-rose-50 dark:bg-rose-900/10 border border-rose-100 dark:border-rose-900/20">
                    <div class="size-10 rounded-lg bg-rose-500 flex items-center justify-center text-white shrink-0">
                        <span class="material-symbols-outlined">local_cafe</span>
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-bold text-slate-900 dark:text-white truncate">Coffee Pods (Arabica)</p>
                        <p class="text-xs text-rose-700 dark:text-rose-500 font-medium">Stock exhausted</p>
                    </div>
                    <a href="{{ route('inventory.purchase-order.create') }}" class="text-xs font-bold text-primary px-3 py-1 bg-white dark:bg-slate-800 rounded-lg border border-rose-200 dark:border-rose-800">Order</a>
                </div>
            </div>
        </div>
    </div>
</main>
@endsection