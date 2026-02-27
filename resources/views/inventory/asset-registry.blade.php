@extends('layouts.app')

@section('content')
<button class="flex items-center gap-2 bg-primary text-white px-4 py-2 rounded-lg font-bold hover:bg-primary/90 transition-colors">
<span class="material-symbols-outlined text-lg">add</span>
<span>New Asset</span>
</button>
<div class="w-8 h-8 rounded-full bg-slate-300 dark:bg-slate-700" data-alt="User avatar profile picture"></div>
</div>
</header>
<!-- Content -->
<div class="flex-1 overflow-y-auto p-8 space-y-6">
<!-- Breadcrumbs & Title -->
<div class="flex items-end justify-between">
<div>
<h1 class="text-3xl font-extrabold text-slate-900 dark:text-slate-100 tracking-tight">Asset Registry</h1>
<p class="text-slate-500 dark:text-slate-400 mt-1">Manage and track all physical assets across the property</p>
</div>
<div class="flex gap-2">
<button class="flex items-center gap-2 px-3 py-2 border border-slate-200 dark:border-slate-700 rounded-lg bg-white dark:bg-slate-800 text-sm font-medium">
<span class="material-symbols-outlined text-sm text-slate-500">filter_list</span>
                        Filter
                    </button>
<button class="flex items-center gap-2 px-3 py-2 border border-slate-200 dark:border-slate-700 rounded-lg bg-white dark:bg-slate-800 text-sm font-medium">
<span class="material-symbols-outlined text-sm text-slate-500">file_download</span>
                        Export CSV
                    </button>
</div>
</div>
<!-- Stats Overview -->
<div class="grid grid-cols-1 md:grid-cols-4 gap-4">
<div class="bg-white dark:bg-slate-800/50 p-4 rounded-xl border border-slate-200 dark:border-slate-700">
<p class="text-xs font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400">Total Assets</p>
<p class="text-2xl font-bold mt-1">1,248</p>
</div>
<div class="bg-white dark:bg-slate-800/50 p-4 rounded-xl border border-slate-200 dark:border-slate-700">
<p class="text-xs font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400">Needs Maintenance</p>
<p class="text-2xl font-bold mt-1 text-primary">24</p>
</div>
<div class="bg-white dark:bg-slate-800/50 p-4 rounded-xl border border-slate-200 dark:border-slate-700">
<p class="text-xs font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400">Furniture Count</p>
<p class="text-2xl font-bold mt-1">842</p>
</div>
<div class="bg-white dark:bg-slate-800/50 p-4 rounded-xl border border-slate-200 dark:border-slate-700">
<p class="text-xs font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400">Inventory Value</p>
<p class="text-2xl font-bold mt-1">$420k</p>
</div>
</div>
<!-- Tabs -->
<div class="border-b border-slate-200 dark:border-slate-800 flex gap-8">
<button class="pb-4 px-1 border-b-2 border-primary text-primary font-bold text-sm">All Assets</button>
<button class="pb-4 px-1 border-b-2 border-transparent text-slate-500 hover:text-slate-700 dark:hover:text-slate-300 font-medium text-sm transition-colors">Furniture</button>
<button class="pb-4 px-1 border-b-2 border-transparent text-slate-500 hover:text-slate-700 dark:hover:text-slate-300 font-medium text-sm transition-colors">Electronics</button>
<button class="pb-4 px-1 border-b-2 border-transparent text-slate-500 hover:text-slate-700 dark:hover:text-slate-300 font-medium text-sm transition-colors">Kitchen Equipment</button>
<button class="pb-4 px-1 border-b-2 border-transparent text-slate-500 hover:text-slate-700 dark:hover:text-slate-300 font-medium text-sm transition-colors">Linens &amp; Decor</button>
</div>
<!-- Asset Grid/Table Area -->
<div class="bg-white dark:bg-background-dark/40 border border-slate-200 dark:border-slate-800 rounded-xl overflow-hidden shadow-sm">
<table class="w-full text-left">
<thead class="bg-slate-50 dark:bg-slate-800/50 text-slate-500 dark:text-slate-400 text-xs font-bold uppercase">
<tr>
<th class="px-6 py-4">Asset Name</th>
<th class="px-6 py-4">Category</th>
<th class="px-6 py-4">Current Location</th>
<th class="px-6 py-4">Last Maintenance</th>
<th class="px-6 py-4">Status</th>
<th class="px-6 py-4">Action</th>
</tr>
</thead>
<tbody class="divide-y divide-slate-100 dark:divide-slate-800">
<!-- Row 1 -->
<tr class="hover:bg-slate-50 dark:hover:bg-slate-800/30 transition-colors">
<td class="px-6 py-4">
<div class="flex items-center gap-3">
<div class="w-10 h-10 rounded bg-slate-100 dark:bg-slate-800 flex items-center justify-center text-slate-400">
<span class="material-symbols-outlined">chair</span>
</div>
<div>
<div class="font-bold text-slate-900 dark:text-slate-100">Ergonomic Desk Chair</div>
<div class="text-xs text-slate-400">SN: FUR-2024-001</div>
</div>
</div>
</td>
<td class="px-6 py-4 text-sm font-medium">Furniture</td>
<td class="px-6 py-4 text-sm">Room 302 (Executive Suite)</td>
<td class="px-6 py-4 text-sm">Oct 12, 2023</td>
<td class="px-6 py-4">
<span class="px-2.5 py-1 rounded-full text-xs font-bold bg-green-100 text-green-700 dark:bg-green-900/30 dark:text-green-400">Operational</span>
</td>
<td class="px-6 py-4">
<button class="p-1 hover:bg-slate-200 dark:hover:bg-slate-700 rounded transition-colors text-slate-400">
<span class="material-symbols-outlined">more_vert</span>
</button>
</td>
</tr>
<!-- Row 2 -->
<tr class="hover:bg-slate-50 dark:hover:bg-slate-800/30 transition-colors">
<td class="px-6 py-4">
<div class="flex items-center gap-3">
<div class="w-10 h-10 rounded bg-slate-100 dark:bg-slate-800 flex items-center justify-center text-slate-400">
<span class="material-symbols-outlined">tv</span>
</div>
<div>
<div class="font-bold text-slate-900 dark:text-slate-100">Sony Smart TV 55"</div>
<div class="text-xs text-slate-400">SN: ELE-9982-S82</div>
</div>
</div>
</td>
<td class="px-6 py-4 text-sm font-medium">Electronics</td>
<td class="px-6 py-4 text-sm">Lobby (Lounge Area)</td>
<td class="px-6 py-4 text-sm">Jan 05, 2024</td>
<td class="px-6 py-4">
<span class="px-2.5 py-1 rounded-full text-xs font-bold bg-primary/20 text-primary">Due Soon</span>
</td>
<td class="px-6 py-4">
<button class="p-1 hover:bg-slate-200 dark:hover:bg-slate-700 rounded transition-colors text-slate-400">
<span class="material-symbols-outlined">more_vert</span>
</button>
</td>
</tr>
<!-- Row 3 -->
<tr class="hover:bg-slate-50 dark:hover:bg-slate-800/30 transition-colors">
<td class="px-6 py-4">
<div class="flex items-center gap-3">
<div class="w-10 h-10 rounded bg-slate-100 dark:bg-slate-800 flex items-center justify-center text-slate-400">
<span class="material-symbols-outlined">oven_gen</span>
</div>
<div>
<div class="font-bold text-slate-900 dark:text-slate-100">Industrial Oven G-4</div>
<div class="text-xs text-slate-400">SN: KTC-4402-B2</div>
</div>
</div>
</td>
<td class="px-6 py-4 text-sm font-medium">Kitchen</td>
<td class="px-6 py-4 text-sm">Main Kitchen</td>
<td class="px-6 py-4 text-sm">Dec 20, 2023</td>
<td class="px-6 py-4">
<span class="px-2.5 py-1 rounded-full text-xs font-bold bg-red-100 text-red-700 dark:bg-red-900/30 dark:text-red-400">Critical Maint.</span>
</td>
<td class="px-6 py-4">
<button class="p-1 hover:bg-slate-200 dark:hover:bg-slate-700 rounded transition-colors text-slate-400">
<span class="material-symbols-outlined">more_vert</span>
</button>
</td>
</tr>
<!-- Row 4 -->
<tr class="hover:bg-slate-50 dark:hover:bg-slate-800/30 transition-colors">
<td class="px-6 py-4">
<div class="flex items-center gap-3">
<div class="w-10 h-10 rounded bg-slate-100 dark:bg-slate-800 flex items-center justify-center text-slate-400">
<span class="material-symbols-outlined">bed</span>
</div>
<div>
<div class="font-bold text-slate-900 dark:text-slate-100">King Mattress Pro-Support</div>
<div class="text-xs text-slate-400">SN: FUR-2023-902</div>
</div>
</div>
</td>
<td class="px-6 py-4 text-sm font-medium">Furniture</td>
<td class="px-6 py-4 text-sm">Room 105 (Standard)</td>
<td class="px-6 py-4 text-sm">N/A</td>
<td class="px-6 py-4">
<span class="px-2.5 py-1 rounded-full text-xs font-bold bg-green-100 text-green-700 dark:bg-green-900/30 dark:text-green-400">Operational</span>
</td>
<td class="px-6 py-4">
<button class="p-1 hover:bg-slate-200 dark:hover:bg-slate-700 rounded transition-colors text-slate-400">
<span class="material-symbols-outlined">more_vert</span>
</button>
</td>
</tr>
<!-- Row 5 -->
<tr class="hover:bg-slate-50 dark:hover:bg-slate-800/30 transition-colors">
<td class="px-6 py-4">
<div class="flex items-center gap-3">
<div class="w-10 h-10 rounded bg-slate-100 dark:bg-slate-800 flex items-center justify-center text-slate-400">
<span class="material-symbols-outlined">kitchen</span>
</div>
<div>
<div class="font-bold text-slate-900 dark:text-slate-100">Mini-Bar Refrigerator</div>
<div class="text-xs text-slate-400">SN: ELE-4402-K3</div>
</div>
</div>
</td>
<td class="px-6 py-4 text-sm font-medium">Electronics</td>
<td class="px-6 py-4 text-sm">Room 210 (Deluxe)</td>
<td class="px-6 py-4 text-sm">Feb 01, 2024</td>
<td class="px-6 py-4">
<span class="px-2.5 py-1 rounded-full text-xs font-bold bg-slate-100 text-slate-700 dark:bg-slate-700 dark:text-slate-300">Under Repair</span>
</td>
<td class="px-6 py-4">
<button class="p-1 hover:bg-slate-200 dark:hover:bg-slate-700 rounded transition-colors text-slate-400">
<span class="material-symbols-outlined">more_vert</span>
</button>
</td>
</tr>
</tbody>
</table>
<!-- Pagination -->
<div class="bg-slate-50 dark:bg-slate-800/50 px-6 py-4 flex items-center justify-between border-t border-slate-100 dark:border-slate-800">
<div class="text-sm text-slate-500">Showing <span class="font-bold text-slate-900 dark:text-slate-100">1 to 5</span> of <span class="font-bold text-slate-900 dark:text-slate-100">1,248</span> results</div>
<div class="flex gap-2">
<button class="px-4 py-2 text-sm font-medium border border-slate-200 dark:border-slate-700 rounded hover:bg-white dark:hover:bg-slate-700 transition-colors">Previous</button>
<button class="px-4 py-2 text-sm font-medium border border-slate-200 dark:border-slate-700 rounded hover:bg-white dark:hover:bg-slate-700 transition-colors">Next</button>
</div>
</div>
</div>
</div>
</main>
@endsection