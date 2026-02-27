@extends('layouts.app')

@section('content')
<!-- Main Content -->
<main class="flex-1 overflow-y-auto p-4 lg:p-8">
<div class="max-w-6xl mx-auto flex flex-col gap-8">
<!-- Stats Overview -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
<div class="bg-white dark:bg-slate-800 p-6 rounded-xl border border-slate-200 dark:border-slate-700 shadow-sm">
<div class="flex justify-between items-start mb-4">
<div class="p-2 bg-blue-50 text-blue-600 rounded-lg">
<span class="material-symbols-outlined">inventory_2</span>
</div>
<span class="text-xs font-bold text-emerald-600 bg-emerald-50 px-2 py-1 rounded-full">+12%</span>
</div>
<h3 class="text-slate-500 text-sm font-medium">Total Stock</h3>
<p class="text-2xl font-bold mt-1">4,280 <span class="text-sm font-normal text-slate-400">pcs</span></p>
</div>
<div class="bg-white dark:bg-slate-800 p-6 rounded-xl border border-slate-200 dark:border-slate-700 shadow-sm">
<div class="flex justify-between items-start mb-4">
<div class="p-2 bg-amber-50 text-amber-600 rounded-lg">
<span class="material-symbols-outlined">dirty_lens</span>
</div>
<span class="text-xs font-bold text-amber-600 bg-amber-50 px-2 py-1 rounded-full">High</span>
</div>
<h3 class="text-slate-500 text-sm font-medium">Dirty/Pending</h3>
<p class="text-2xl font-bold mt-1">842 <span class="text-sm font-normal text-slate-400">pcs</span></p>
</div>
<div class="bg-white dark:bg-slate-800 p-6 rounded-xl border border-slate-200 dark:border-slate-700 shadow-sm">
<div class="flex justify-between items-start mb-4">
<div class="p-2 bg-purple-50 text-purple-600 rounded-lg">
<span class="material-symbols-outlined">cyclone</span>
</div>
<span class="text-xs font-bold text-slate-400 bg-slate-50 px-2 py-1 rounded-full">In Progress</span>
</div>
<h3 class="text-slate-500 text-sm font-medium">In Cleaning</h3>
<p class="text-2xl font-bold mt-1">1,120 <span class="text-sm font-normal text-slate-400">pcs</span></p>
</div>
<div class="bg-white dark:bg-slate-800 p-6 rounded-xl border border-slate-200 dark:border-slate-700 shadow-sm border-l-4 border-l-primary">
<div class="flex justify-between items-start mb-4">
<div class="p-2 bg-primary/10 text-primary rounded-lg">
<span class="material-symbols-outlined">check_circle</span>
</div>
<span class="text-xs font-bold text-emerald-600 bg-emerald-50 px-2 py-1 rounded-full">Ready</span>
</div>
<h3 class="text-slate-500 text-sm font-medium">Ready/Clean</h3>
<p class="text-2xl font-bold mt-1">2,318 <span class="text-sm font-normal text-slate-400">pcs</span></p>
</div>
</div>
<!-- Cycle Tabs & Controls -->
<div class="bg-white dark:bg-slate-800 rounded-xl border border-slate-200 dark:border-slate-700 shadow-sm overflow-hidden">
<div class="flex flex-col md:flex-row md:items-center justify-between p-4 border-b border-slate-200 dark:border-slate-700 gap-4">
<div class="flex bg-slate-100 dark:bg-slate-900 p-1 rounded-lg self-start">
<button class="px-6 py-2 rounded-md text-sm font-bold bg-white dark:bg-slate-800 shadow-sm text-primary">All Items</button>
<button class="px-6 py-2 rounded-md text-sm font-semibold text-slate-500 hover:text-slate-700">Towels</button>
<button class="px-6 py-2 rounded-md text-sm font-semibold text-slate-500 hover:text-slate-700">Bedsheets</button>
<button class="px-6 py-2 rounded-md text-sm font-semibold text-slate-500 hover:text-slate-700">Uniforms</button>
</div>
<div class="flex gap-2">
<button class="flex items-center gap-2 px-4 py-2 border border-slate-200 dark:border-slate-700 rounded-lg text-sm font-bold hover:bg-slate-50 transition-colors">
<span class="material-symbols-outlined text-[18px]">filter_alt</span>
                                    Filters
                                </button>
<button class="flex items-center gap-2 px-4 py-2 bg-primary text-white rounded-lg text-sm font-bold shadow-lg shadow-primary/20 hover:bg-primary/90 transition-colors">
<span class="material-symbols-outlined text-[18px]">add</span>
                                    Log Batch
                                </button>
</div>
</div>
<!-- Tracking Table -->
<div class="overflow-x-auto">
<table class="w-full text-left">
<thead class="bg-slate-50 dark:bg-slate-900/50">
<tr>
<th class="px-6 py-4 text-xs font-bold text-slate-500 uppercase tracking-wider">Linen Type</th>
<th class="px-6 py-4 text-xs font-bold text-slate-500 uppercase tracking-wider">Current Phase</th>
<th class="px-6 py-4 text-xs font-bold text-slate-500 uppercase tracking-wider">Quantity</th>
<th class="px-6 py-4 text-xs font-bold text-slate-500 uppercase tracking-wider">Last Tracked</th>
<th class="px-6 py-4 text-xs font-bold text-slate-500 uppercase tracking-wider">Status</th>
<th class="px-6 py-4 text-xs font-bold text-slate-500 uppercase tracking-wider">Action</th>
</tr>
</thead>
<tbody class="divide-y divide-slate-100 dark:divide-slate-700">
<!-- Row 1 -->
<tr class="hover:bg-slate-50 dark:hover:bg-slate-800/50 transition-colors">
<td class="px-6 py-4">
<div class="flex items-center gap-3">
<div class="size-8 rounded bg-slate-100 flex items-center justify-center text-slate-400">
<span class="material-symbols-outlined">bed</span>
</div>
<div>
<p class="font-bold text-sm">Cotton Bedsheets (King)</p>
<p class="text-xs text-slate-500">SKU: LIN-BS-001</p>
</div>
</div>
</td>
<td class="px-6 py-4">
<span class="inline-flex items-center gap-1.5 py-1 px-3 rounded-full text-xs font-bold bg-amber-100 text-amber-700">
<span class="size-1.5 rounded-full bg-amber-500"></span>
                                                Dirty
                                            </span>
</td>
<td class="px-6 py-4 font-semibold text-sm">120 units</td>
<td class="px-6 py-4 text-xs text-slate-500">2 hours ago</td>
<td class="px-6 py-4">
<div class="flex items-center gap-2">
<div class="w-16 bg-slate-200 rounded-full h-1.5">
<div class="bg-amber-400 h-1.5 rounded-full" style="width: 25%"></div>
</div>
<span class="text-[10px] font-bold text-slate-400">WAITING</span>
</div>
</td>
<td class="px-6 py-4">
<button class="text-primary hover:text-primary/70 font-bold text-xs underline">Move to Wash</button>
</td>
</tr>
<!-- Row 2 -->
<tr class="hover:bg-slate-50 dark:hover:bg-slate-800/50 transition-colors">
<td class="px-6 py-4">
<div class="flex items-center gap-3">
<div class="size-8 rounded bg-slate-100 flex items-center justify-center text-slate-400">
<span class="material-symbols-outlined">curtains</span>
</div>
<div>
<p class="font-bold text-sm">Bath Towels (White)</p>
<p class="text-xs text-slate-500">SKU: LIN-BT-012</p>
</div>
</div>
</td>
<td class="px-6 py-4">
<span class="inline-flex items-center gap-1.5 py-1 px-3 rounded-full text-xs font-bold bg-purple-100 text-purple-700">
<span class="size-1.5 rounded-full bg-purple-500"></span>
                                                In Cleaning
                                            </span>
</td>
<td class="px-6 py-4 font-semibold text-sm">450 units</td>
<td class="px-6 py-4 text-xs text-slate-500">45 mins ago</td>
<td class="px-6 py-4">
<div class="flex items-center gap-2">
<div class="w-16 bg-slate-200 rounded-full h-1.5">
<div class="bg-purple-400 h-1.5 rounded-full" style="width: 65%"></div>
</div>
<span class="text-[10px] font-bold text-slate-400">DRYING</span>
</div>
</td>
<td class="px-6 py-4">
<button class="text-primary hover:text-primary/70 font-bold text-xs underline">Track Status</button>
</td>
</tr>
<!-- Row 3 -->
<tr class="hover:bg-slate-50 dark:hover:bg-slate-800/50 transition-colors">
<td class="px-6 py-4">
<div class="flex items-center gap-3">
<div class="size-8 rounded bg-slate-100 flex items-center justify-center text-slate-400">
<span class="material-symbols-outlined">styler</span>
</div>
<div>
<p class="font-bold text-sm">Staff Uniforms (Set)</p>
<p class="text-xs text-slate-500">SKU: LIN-UN-105</p>
</div>
</div>
</td>
<td class="px-6 py-4">
<span class="inline-flex items-center gap-1.5 py-1 px-3 rounded-full text-xs font-bold bg-emerald-100 text-emerald-700">
<span class="size-1.5 rounded-full bg-emerald-500"></span>
                                                Ready
                                            </span>
</td>
<td class="px-6 py-4 font-semibold text-sm">85 units</td>
<td class="px-6 py-4 text-xs text-slate-500">10 mins ago</td>
<td class="px-6 py-4">
<div class="flex items-center gap-2">
<div class="w-16 bg-slate-200 rounded-full h-1.5">
<div class="bg-emerald-400 h-1.5 rounded-full" style="width: 100%"></div>
</div>
<span class="text-[10px] font-bold text-slate-400">COMPLETED</span>
</div>
</td>
<td class="px-6 py-4">
<button class="text-primary hover:text-primary/70 font-bold text-xs underline">Dispatch</button>
</td>
</tr>
<!-- Row 4 -->
<tr class="hover:bg-slate-50 dark:hover:bg-slate-800/50 transition-colors">
<td class="px-6 py-4">
<div class="flex items-center gap-3">
<div class="size-8 rounded bg-slate-100 flex items-center justify-center text-slate-400">
<span class="material-symbols-outlined">table_restaurant</span>
</div>
<div>
<p class="font-bold text-sm">Table Cloths (Linen)</p>
<p class="text-xs text-slate-500">SKU: LIN-TC-040</p>
</div>
</div>
</td>
<td class="px-6 py-4">
<span class="inline-flex items-center gap-1.5 py-1 px-3 rounded-full text-xs font-bold bg-amber-100 text-amber-700">
<span class="size-1.5 rounded-full bg-amber-500"></span>
                                                Dirty
                                            </span>
</td>
<td class="px-6 py-4 font-semibold text-sm">30 units</td>
<td class="px-6 py-4 text-xs text-slate-500">5 hours ago</td>
<td class="px-6 py-4">
<div class="flex items-center gap-2">
<div class="w-16 bg-slate-200 rounded-full h-1.5">
<div class="bg-amber-400 h-1.5 rounded-full" style="width: 10%"></div>
</div>
<span class="text-[10px] font-bold text-slate-400">QUEUED</span>
</div>
</td>
<td class="px-6 py-4">
<button class="text-primary hover:text-primary/70 font-bold text-xs underline">Move to Wash</button>
</td>
</tr>
</tbody>
</table>
</div>
<div class="p-4 border-t border-slate-200 dark:border-slate-700 flex items-center justify-between">
<p class="text-sm text-slate-500">Showing 4 of 24 item types</p>
<div class="flex gap-2">
<button class="px-3 py-1 border border-slate-200 dark:border-slate-700 rounded text-sm hover:bg-slate-50">Previous</button>
<button class="px-3 py-1 bg-primary text-white rounded text-sm font-bold">1</button>
<button class="px-3 py-1 border border-slate-200 dark:border-slate-700 rounded text-sm hover:bg-slate-50">2</button>
<button class="px-3 py-1 border border-slate-200 dark:border-slate-700 rounded text-sm hover:bg-slate-50">Next</button>
</div>
</div>
</div>
<!-- Lower Section: Inventory Alerts & Recent Activity -->
<div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
<!-- Inventory Alerts -->
<div class="lg:col-span-2 flex flex-col gap-4">
<h3 class="text-lg font-bold">Replenishment Alerts</h3>
<div class="grid grid-cols-1 md:grid-cols-2 gap-4">
<div class="bg-white dark:bg-slate-800 p-4 rounded-xl border border-slate-200 dark:border-slate-700 flex gap-4">
<div class="size-12 rounded-lg bg-red-50 text-red-500 flex items-center justify-center shrink-0">
<span class="material-symbols-outlined">warning</span>
</div>
<div>
<p class="text-sm font-bold">Face Towels Low</p>
<p class="text-xs text-slate-500 mb-2">Inventory below 15% threshold in Wing B.</p>
<button class="text-[10px] font-bold uppercase tracking-wider text-primary">Order Now</button>
</div>
</div>
<div class="bg-white dark:bg-slate-800 p-4 rounded-xl border border-slate-200 dark:border-slate-700 flex gap-4">
<div class="size-12 rounded-lg bg-orange-50 text-orange-500 flex items-center justify-center shrink-0">
<span class="material-symbols-outlined">event_repeat</span>
</div>
<div>
<p class="text-sm font-bold">Uniform Replacement</p>
<p class="text-xs text-slate-500 mb-2">Batch #802 has reached max laundry cycles (50).</p>
<button class="text-[10px] font-bold uppercase tracking-wider text-primary">View Batch</button>
</div>
</div>
</div>
</div>
<!-- Quick Action Side Panel -->
<div class="bg-slate-900 rounded-xl p-6 text-white shadow-xl">
<h3 class="font-bold text-lg mb-4">Quick Batch Transfer</h3>
<div class="space-y-4">
<div>
<label class="block text-xs font-bold text-slate-400 uppercase tracking-widest mb-1.5">Origin</label>
<select class="w-full bg-slate-800 border-none rounded-lg text-sm py-2.5 focus:ring-primary">
<option>Main Laundry Room</option>
<option>Floor 2 Storage</option>
<option>Basement Bin</option>
</select>
</div>
<div>
<label class="block text-xs font-bold text-slate-400 uppercase tracking-widest mb-1.5">Destination Phase</label>
<select class="w-full bg-slate-800 border-none rounded-lg text-sm py-2.5 focus:ring-primary">
<option>Ready (Clean Storage)</option>
<option>In Cleaning (Washer)</option>
<option>In Cleaning (Dryer)</option>
</select>
</div>
<button class="w-full py-3 bg-primary rounded-lg font-bold text-sm shadow-lg shadow-primary/40 mt-2">Update Phase Status</button>
<p class="text-[10px] text-center text-slate-400">This action will be logged in the system audit trail.</p>
</div>
</div>
</div>
</div>
</main>
@endsection