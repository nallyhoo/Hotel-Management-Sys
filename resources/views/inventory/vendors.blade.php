@extends('layouts.app')

@section('content')
<header class="bg-white dark:bg-slate-800/50 dark:border-b dark:border-primary/10 shadow-sm sticky top-16 z-30">
    <div class="flex items-center justify-between h-16 px-6 lg:px-20">
        <h1 class="text-2xl font-bold">Vendors</h1>
        <div class="flex items-center">
            <div class="hidden md:flex items-center border border-primary/10 rounded-lg px-3 py-2">
                <span class="text-sm font-semibold mr-4">Last 30 Days</span>
                <span class="material-symbols-outlined text-primary">calendar_today</span>
            </div>
            <div class="h-10 w-px bg-primary/10 mx-2"></div>
            <div class="flex items-center gap-2">
                <button class="flex items-center justify-center rounded-lg h-10 bg-primary text-white px-4 gap-2 text-sm font-bold hover:bg-primary/90 transition-colors">
                    <span class="material-symbols-outlined">add</span>
                    <span>New Vendor</span>
                </button>
                <button class="flex items-center justify-center rounded-lg h-10 bg-primary/10 text-primary px-3 hover:bg-primary/20 transition-colors">
                    <span class="material-symbols-outlined">file_download</span>
                </button>
            </div>
            <div class="h-10 w-px bg-primary/10 mx-2"></div>

        </div>
</header>
<main class="flex-1 px-6 lg:px-20 py-8">
<div class="max-w-7xl mx-auto space-y-6">
<!-- Quick Stats -->
<div class="grid grid-cols-1 md:grid-cols-4 gap-4">
<div class="p-4 bg-white dark:bg-slate-800/50 rounded-xl border border-primary/5 shadow-sm">
<p class="text-xs font-semibold text-primary uppercase tracking-wider">Total Vendors</p>
<p class="text-2xl font-bold">148</p>
</div>
<div class="p-4 bg-white dark:bg-slate-800/50 rounded-xl border border-primary/5 shadow-sm">
<p class="text-xs font-semibold text-green-600 uppercase tracking-wider">Active</p>
<p class="text-2xl font-bold">132</p>
</div>
<div class="p-4 bg-white dark:bg-slate-800/50 rounded-xl border border-primary/5 shadow-sm">
<p class="text-xs font-semibold text-primary uppercase tracking-wider">Avg. Rating</p>
<div class="flex items-center gap-1">
<p class="text-2xl font-bold">4.6</p>
<span class="material-symbols-outlined text-primary text-lg">star</span>
</div>
</div>
<div class="p-4 bg-white dark:bg-slate-800/50 rounded-xl border border-primary/5 shadow-sm">
<p class="text-xs font-semibold text-amber-600 uppercase tracking-wider">Pending Review</p>
<p class="text-2xl font-bold">12</p>
</div>
</div>
<!-- Tabs & Filters -->
<div class="flex flex-col gap-4 bg-white dark:bg-slate-800/50 p-4 rounded-xl border border-primary/5 shadow-sm">
<div class="flex border-b border-primary/10 gap-8 overflow-x-auto">
<a class="flex items-center border-b-2 border-primary text-primary pb-3 px-2 text-sm font-bold" href="#">
                            All Vendors
                        </a>
<a class="flex items-center border-b-2 border-transparent text-slate-500 hover:text-primary pb-3 px-2 text-sm font-medium transition-colors" href="#">
                            Preferred Partners
                        </a>
<a class="flex items-center border-b-2 border-transparent text-slate-500 hover:text-primary pb-3 px-2 text-sm font-medium transition-colors" href="#">
                            Under Review
                        </a>
<a class="flex items-center border-b-2 border-transparent text-slate-500 hover:text-primary pb-3 px-2 text-sm font-medium transition-colors" href="#">
                            Watchlist
                        </a>
</div>
<div class="flex flex-col lg:flex-row gap-3">
<div class="flex-1 relative">
<span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-slate-400">search</span>
<input class="w-full pl-10 pr-4 h-11 rounded-lg border-primary/10 bg-background-light dark:bg-background-dark focus:ring-primary focus:border-primary text-sm" placeholder="Search by vendor name, SKU, or contact person..." type="text"/>
</div>
<div class="flex gap-2 overflow-x-auto">
<button class="flex h-11 items-center gap-2 rounded-lg bg-background-light dark:bg-background-dark px-4 border border-primary/10 text-sm font-medium hover:border-primary/30 transition-colors">
<span class="material-symbols-outlined">category</span>
<span>Category</span>
<span class="material-symbols-outlined">keyboard_arrow_down</span>
</button>
<button class="flex h-11 items-center gap-2 rounded-lg bg-background-light dark:bg-background-dark px-4 border border-primary/10 text-sm font-medium hover:border-primary/30 transition-colors">
<span class="material-symbols-outlined">star</span>
<span>Rating</span>
<span class="material-symbols-outlined">keyboard_arrow_down</span>
</button>
<button class="flex h-11 items-center gap-2 rounded-lg bg-background-light dark:bg-background-dark px-4 border border-primary/10 text-sm font-medium hover:border-primary/30 transition-colors">
<span class="material-symbols-outlined">location_on</span>
<span>Region</span>
<span class="material-symbols-outlined">keyboard_arrow_down</span>
</button>
</div>
</div>
</div>
<!-- Table View -->
<div class="overflow-hidden rounded-xl border border-primary/10 bg-white dark:bg-slate-800/50 shadow-sm">
<div class="overflow-x-auto">
<table class="w-full text-left border-collapse">
<thead>
<tr class="bg-primary/5 dark:bg-primary/10 text-slate-600 dark:text-slate-400 text-xs font-bold uppercase tracking-wider">
<th class="px-6 py-4">Supplier &amp; ID</th>
<th class="px-6 py-4">Primary Category</th>
<th class="px-6 py-4">Contact Details</th>
<th class="px-6 py-4">Performance Rating</th>
<th class="px-6 py-4">Status</th>
<th class="px-6 py-4 text-right">Actions</th>
</tr>
</thead>
<tbody class="divide-y divide-primary/5">
<tr class="hover:bg-primary/5 transition-colors">
<td class="px-6 py-4">
<div class="flex flex-col">
<span class="font-bold text-slate-900 dark:text-slate-100">Global Logistics Solutions</span>
<span class="text-xs text-slate-500">ID: VND-2024-001</span>
</div>
</td>
<td class="px-6 py-4">
<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-primary/10 text-primary">
                                            International Shipping
                                        </span>
</td>
<td class="px-6 py-4">
<div class="flex flex-col text-sm">
<span class="text-slate-700 dark:text-slate-300">Sarah Jenkins</span>
<span class="text-slate-500 text-xs">s.jenkins@global.com</span>
</div>
</td>
<td class="px-6 py-4">
<div class="flex items-center gap-2">
<div class="flex items-center bg-green-500/10 text-green-600 px-2 py-1 rounded text-sm font-bold">
<span>4.8</span>
<span class="material-symbols-outlined !text-[14px] ml-0.5">star</span>
</div>
<div class="w-24 h-1.5 bg-slate-200 dark:bg-slate-700 rounded-full overflow-hidden">
<div class="bg-green-500 h-full w-[96%]"></div>
</div>
</div>
</td>
<td class="px-6 py-4">
<span class="inline-flex items-center gap-1.5 py-1 px-3 rounded-full text-xs font-bold bg-green-100 text-green-700 dark:bg-green-900/30 dark:text-green-400">
<span class="size-1.5 rounded-full bg-green-600"></span>
                                            Active
                                        </span>
</td>
<td class="px-6 py-4 text-right">
<button class="text-slate-400 hover:text-primary transition-colors">
<span class="material-symbols-outlined">more_vert</span>
</button>
</td>
</tr>
<tr class="hover:bg-primary/5 transition-colors">
<td class="px-6 py-4">
<div class="flex flex-col">
<span class="font-bold text-slate-900 dark:text-slate-100">TechParts Manufacturing Inc</span>
<span class="text-xs text-slate-500">ID: VND-2024-042</span>
</div>
</td>
<td class="px-6 py-4">
<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-primary/10 text-primary">
                                            Microelectronics
                                        </span>
</td>
<td class="px-6 py-4">
<div class="flex flex-col text-sm">
<span class="text-slate-700 dark:text-slate-300">David Chen</span>
<span class="text-slate-500 text-xs">d.chen@techparts.io</span>
</div>
</td>
<td class="px-6 py-4">
<div class="flex items-center gap-2">
<div class="flex items-center bg-primary/10 text-primary px-2 py-1 rounded text-sm font-bold">
<span>4.2</span>
<span class="material-symbols-outlined !text-[14px] ml-0.5">star</span>
</div>
<div class="w-24 h-1.5 bg-slate-200 dark:bg-slate-700 rounded-full overflow-hidden">
<div class="bg-primary h-full w-[84%]"></div>
</div>
</div>
</td>
<td class="px-6 py-4">
<span class="inline-flex items-center gap-1.5 py-1 px-3 rounded-full text-xs font-bold bg-green-100 text-green-700 dark:bg-green-900/30 dark:text-green-400">
<span class="size-1.5 rounded-full bg-green-600"></span>
                                            Active
                                        </span>
</td>
<td class="px-6 py-4 text-right">
<button class="text-slate-400 hover:text-primary transition-colors">
<span class="material-symbols-outlined">more_vert</span>
</button>
</td>
</tr>
<tr class="hover:bg-primary/5 transition-colors">
<td class="px-6 py-4">
<div class="flex flex-col">
<span class="font-bold text-slate-900 dark:text-slate-100">Office Express Supplies</span>
<span class="text-xs text-slate-500">ID: VND-2023-118</span>
</div>
</td>
<td class="px-6 py-4">
<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-primary/10 text-primary">
                                            General Supplies
                                        </span>
</td>
<td class="px-6 py-4">
<div class="flex flex-col text-sm">
<span class="text-slate-700 dark:text-slate-300">Marcus Wright</span>
<span class="text-slate-500 text-xs">orders@offex.com</span>
</div>
</td>
<td class="px-6 py-4">
<div class="flex items-center gap-2">
<div class="flex items-center bg-slate-100 text-slate-600 px-2 py-1 rounded text-sm font-bold">
<span>3.9</span>
<span class="material-symbols-outlined !text-[14px] ml-0.5">star</span>
</div>
<div class="w-24 h-1.5 bg-slate-200 dark:bg-slate-700 rounded-full overflow-hidden">
<div class="bg-slate-400 h-full w-[78%]"></div>
</div>
</div>
</td>
<td class="px-6 py-4">
<span class="inline-flex items-center gap-1.5 py-1 px-3 rounded-full text-xs font-bold bg-amber-100 text-amber-700 dark:bg-amber-900/30 dark:text-amber-400">
<span class="size-1.5 rounded-full bg-amber-600"></span>
                                            Pending
                                        </span>
</td>
<td class="px-6 py-4 text-right">
<button class="text-slate-400 hover:text-primary transition-colors">
<span class="material-symbols-outlined">more_vert</span>
</button>
</td>
</tr>
<tr class="hover:bg-primary/5 transition-colors">
<td class="px-6 py-4">
<div class="flex flex-col">
<span class="font-bold text-slate-900 dark:text-slate-100">BioMed Scientific Solutions</span>
<span class="text-xs text-slate-500">ID: VND-2024-009</span>
</div>
</td>
<td class="px-6 py-4">
<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-primary/10 text-primary">
                                            Laboratory Equipment
                                        </span>
</td>
<td class="px-6 py-4">
<div class="flex flex-col text-sm">
<span class="text-slate-700 dark:text-slate-300">Dr. Elena Rossi</span>
<span class="text-slate-500 text-xs">e.rossi@biomed.it</span>
</div>
</td>
<td class="px-6 py-4">
<div class="flex items-center gap-2">
<div class="flex items-center bg-green-500/10 text-green-600 px-2 py-1 rounded text-sm font-bold">
<span>4.5</span>
<span class="material-symbols-outlined !text-[14px] ml-0.5">star</span>
</div>
<div class="w-24 h-1.5 bg-slate-200 dark:bg-slate-700 rounded-full overflow-hidden">
<div class="bg-green-500 h-full w-[90%]"></div>
</div>
</div>
</td>
<td class="px-6 py-4">
<span class="inline-flex items-center gap-1.5 py-1 px-3 rounded-full text-xs font-bold bg-green-100 text-green-700 dark:bg-green-900/30 dark:text-green-400">
<span class="size-1.5 rounded-full bg-green-600"></span>
                                            Active
                                        </span>
</td>
<td class="px-6 py-4 text-right">
<button class="text-slate-400 hover:text-primary transition-colors">
<span class="material-symbols-outlined">more_vert</span>
</button>
</td>
</tr>
<tr class="hover:bg-primary/5 transition-colors">
<td class="px-6 py-4">
<div class="flex flex-col">
<span class="font-bold text-slate-900 dark:text-slate-100">Swift Delivery &amp; Courier</span>
<span class="text-xs text-slate-500">ID: VND-2023-256</span>
</div>
</td>
<td class="px-6 py-4">
<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-primary/10 text-primary">
                                            Local Courier
                                        </span>
</td>
<td class="px-6 py-4">
<div class="flex flex-col text-sm">
<span class="text-slate-700 dark:text-slate-300">James Miller</span>
<span class="text-slate-500 text-xs">ops@swift-delivery.com</span>
</div>
</td>
<td class="px-6 py-4">
<div class="flex items-center gap-2">
<div class="flex items-center bg-red-500/10 text-red-600 px-2 py-1 rounded text-sm font-bold">
<span>3.1</span>
<span class="material-symbols-outlined !text-[14px] ml-0.5">star</span>
</div>
<div class="w-24 h-1.5 bg-slate-200 dark:bg-slate-700 rounded-full overflow-hidden">
<div class="bg-red-500 h-full w-[62%]"></div>
</div>
</div>
</td>
<td class="px-6 py-4">
<span class="inline-flex items-center gap-1.5 py-1 px-3 rounded-full text-xs font-bold bg-red-100 text-red-700 dark:bg-red-900/30 dark:text-red-400">
<span class="size-1.5 rounded-full bg-red-600"></span>
                                            Flagged
                                        </span>
</td>
<td class="px-6 py-4 text-right">
<button class="text-slate-400 hover:text-primary transition-colors">
<span class="material-symbols-outlined">more_vert</span>
</button>
</td>
</tr>
</tbody>
</table>
</div>
<!-- Pagination -->
<div class="px-6 py-4 flex items-center justify-between border-t border-primary/5">
<span class="text-sm text-slate-500">Showing <span class="font-bold text-slate-900 dark:text-slate-100">1-5</span> of <span class="font-bold text-slate-900 dark:text-slate-100">148</span> vendors</span>
<div class="flex gap-2">
<button class="flex items-center justify-center size-9 rounded-lg border border-primary/10 text-slate-400 hover:bg-primary/5 hover:text-primary transition-colors">
<span class="material-symbols-outlined">chevron_left</span>
</button>
<button class="flex items-center justify-center size-9 rounded-lg bg-primary text-white font-bold text-sm">1</button>
<button class="flex items-center justify-center size-9 rounded-lg border border-primary/10 text-slate-600 dark:text-slate-400 hover:bg-primary/5 transition-colors text-sm font-bold">2</button>
<button class="flex items-center justify-center size-9 rounded-lg border border-primary/10 text-slate-600 dark:text-slate-400 hover:bg-primary/5 transition-colors text-sm font-bold">3</button>
<button class="flex items-center justify-center size-9 rounded-lg border border-primary/10 text-slate-400 hover:bg-primary/5 hover:text-primary transition-colors">
<span class="material-symbols-outlined">chevron_right</span>
</button>
</div>
</div>
</div>
<!-- Supplier Diversity Map/Location (Optional Insight) -->
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
<div class="lg:col-span-2 p-6 bg-white dark:bg-slate-800/50 rounded-xl border border-primary/5 shadow-sm">
<div class="flex justify-between items-center mb-4">
<h3 class="font-bold">Global Supplier Distribution</h3>
<button class="text-primary text-sm font-bold flex items-center gap-1 hover:underline">
<span>View Detailed Map</span>
<span class="material-symbols-outlined !text-sm">open_in_new</span>
</button>
</div>
<div class="w-full h-48 rounded-lg bg-slate-100 dark:bg-slate-900 flex items-center justify-center relative overflow-hidden">
<div class="absolute inset-0 bg-primary/5 opacity-40" data-alt="Stylized world map showing supplier locations" data-location="World Map" style=""></div>
<div class="z-10 text-slate-400 flex flex-col items-center">
<span class="material-symbols-outlined text-4xl mb-2">map</span>
<p class="text-xs font-medium">Interactive Map Visualizer</p>
</div>
</div>
</div>
<div class="p-6 bg-white dark:bg-slate-800/50 rounded-xl border border-primary/5 shadow-sm">
<h3 class="font-bold mb-4">Risk Profile</h3>
<div class="space-y-4">
<div class="flex justify-between items-center">
<span class="text-sm text-slate-500">Critical Suppliers</span>
<span class="font-bold text-red-500">2</span>
</div>
<div class="w-full h-2 bg-slate-100 dark:bg-slate-700 rounded-full">
<div class="bg-red-500 h-full w-[8%] rounded-full"></div>
</div>
<div class="flex justify-between items-center">
<span class="text-sm text-slate-500">Compliant Vendors</span>
<span class="font-bold text-green-600">92%</span>
</div>
<div class="w-full h-2 bg-slate-100 dark:bg-slate-700 rounded-full">
<div class="bg-green-600 h-full w-[92%] rounded-full"></div>
</div>
<div class="flex justify-between items-center">
<span class="text-sm text-slate-500">Expiring Contracts (30d)</span>
<span class="font-bold text-amber-600">8</span>
</div>
<div class="w-full h-2 bg-slate-100 dark:bg-slate-700 rounded-full">
<div class="bg-amber-600 h-full w-[25%] rounded-full"></div>
</div>
</div>
</div>
</div>
</div>
</main>
@endsection