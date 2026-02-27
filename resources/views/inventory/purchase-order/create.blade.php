@extends('layouts.app')

@section('content')
<main class="flex-1 flex justify-center py-8 px-4 md:px-10">
<div class="max-w-5xl w-full flex flex-col gap-8">
<!-- Header Section -->
<div class="flex flex-col md:flex-row md:items-end justify-between gap-4">
<div class="flex flex-col gap-1">
<h1 class="text-3xl font-extrabold tracking-tight">Create Purchase Order</h1>
<p class="text-slate-500 dark:text-slate-400">Draft a new stock request and initiate the procurement workflow.</p>
</div>
<div class="flex gap-3">
<button class="px-5 py-2.5 rounded-lg border border-primary/20 text-primary font-semibold hover:bg-primary/5 transition-colors">Save Draft</button>
<button class="px-5 py-2.5 rounded-lg bg-primary text-white font-semibold shadow-lg shadow-primary/20 hover:bg-primary/90 transition-all">Submit Request</button>
</div>
</div>
<div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
<!-- Left Column: Form Details -->
<div class="lg:col-span-2 flex flex-col gap-6">
<!-- Vendor Section -->
<section class="bg-white dark:bg-slate-900/40 p-6 rounded-xl border border-primary/5 shadow-sm">
<div class="flex items-center gap-2 mb-6">
<span class="material-symbols-outlined text-primary">store</span>
<h3 class="text-lg font-bold">Vendor Information</h3>
</div>
<div class="grid grid-cols-1 md:grid-cols-2 gap-6">
<div class="flex flex-col gap-2">
<label class="text-sm font-semibold text-slate-700 dark:text-slate-300">Select Vendor</label>
<select class="form-select w-full rounded-lg border-primary/10 bg-background-light dark:bg-background-dark/50 focus:border-primary focus:ring-primary h-12">
<option>Select a preferred supplier</option>
<option>Global Logistics Corp</option>
<option>Precision Parts Inc</option>
<option>Metro Wholesale Ltd</option>
</select>
</div>
<div class="flex flex-col gap-2">
<label class="text-sm font-semibold text-slate-700 dark:text-slate-300">Expected Delivery Date</label>
<input class="form-input w-full rounded-lg border-primary/10 bg-background-light dark:bg-background-dark/50 focus:border-primary focus:ring-primary h-12" type="date"/>
</div>
</div>
</section>
<!-- Items Table Section -->
<section class="bg-white dark:bg-slate-900/40 p-6 rounded-xl border border-primary/5 shadow-sm">
<div class="flex items-center justify-between mb-6">
<div class="flex items-center gap-2">
<span class="material-symbols-outlined text-primary">list_alt</span>
<h3 class="text-lg font-bold">Item Details</h3>
</div>
<button class="text-sm font-bold text-primary flex items-center gap-1 hover:underline">
<span class="material-symbols-outlined text-[18px]">add_circle</span> Add Item
                            </button>
</div>
<div class="overflow-x-auto">
<table class="w-full text-left border-collapse">
<thead>
<tr class="border-b border-primary/5 text-slate-500 text-xs uppercase tracking-wider font-bold">
<th class="pb-3 px-2">Item Name / SKU</th>
<th class="pb-3 px-2 w-24">Qty</th>
<th class="pb-3 px-2 w-32">Unit Price</th>
<th class="pb-3 px-2 w-32">Total</th>
<th class="pb-3 px-2 w-10"></th>
</tr>
</thead>
<tbody class="divide-y divide-primary/5">
<tr>
<td class="py-4 px-2">
<input class="w-full bg-transparent border-none focus:ring-0 p-0 text-sm" placeholder="Search item..." type="text" value="Wireless Keyboard MK-200"/>
</td>
<td class="py-4 px-2">
<input class="w-full rounded border-primary/10 bg-background-light dark:bg-background-dark/50 h-9 text-sm" type="number" value="25"/>
</td>
<td class="py-4 px-2">
<div class="flex items-center gap-1 text-sm">
<span>$</span>
<input class="w-full rounded border-primary/10 bg-background-light dark:bg-background-dark/50 h-9" type="number" value="45.00"/>
</div>
</td>
<td class="py-4 px-2 text-sm font-semibold text-slate-700 dark:text-slate-300">
                                            $1,125.00
                                        </td>
<td class="py-4 px-2">
<button class="text-slate-400 hover:text-red-500">
<span class="material-symbols-outlined text-[20px]">delete</span>
</button>
</td>
</tr>
<tr>
<td class="py-4 px-2">
<input class="w-full bg-transparent border-none focus:ring-0 p-0 text-sm" placeholder="Search item..." type="text" value="Optical Mouse OM-50"/>
</td>
<td class="py-4 px-2">
<input class="w-full rounded border-primary/10 bg-background-light dark:bg-background-dark/50 h-9 text-sm" type="number" value="50"/>
</td>
<td class="py-4 px-2">
<div class="flex items-center gap-1 text-sm">
<span>$</span>
<input class="w-full rounded border-primary/10 bg-background-light dark:bg-background-dark/50 h-9" type="number" value="12.50"/>
</div>
</td>
<td class="py-4 px-2 text-sm font-semibold text-slate-700 dark:text-slate-300">
                                            $625.00
                                        </td>
<td class="py-4 px-2">
<button class="text-slate-400 hover:text-red-500">
<span class="material-symbols-outlined text-[20px]">delete</span>
</button>
</td>
</tr>
</tbody>
</table>
</div>
</section>
<!-- Notes Section -->
<section class="bg-white dark:bg-slate-900/40 p-6 rounded-xl border border-primary/5 shadow-sm">
<div class="flex items-center gap-2 mb-4">
<span class="material-symbols-outlined text-primary">notes</span>
<h3 class="text-lg font-bold">Additional Notes</h3>
</div>
<textarea class="w-full rounded-lg border-primary/10 bg-background-light dark:bg-background-dark/50 focus:border-primary focus:ring-primary p-4" placeholder="Enter any special instructions for the vendor or warehouse team..." rows="3"></textarea>
</section>
</div>
<!-- Right Column: Summary & Workflow -->
<div class="flex flex-col gap-6">
<!-- Order Summary Card -->
<div class="bg-primary text-white p-6 rounded-xl shadow-xl shadow-primary/20">
<h3 class="text-lg font-bold mb-4">Order Summary</h3>
<div class="space-y-3 text-sm">
<div class="flex justify-between border-b border-white/20 pb-2">
<span class="opacity-80">Subtotal</span>
<span class="font-semibold">$1,750.00</span>
</div>
<div class="flex justify-between border-b border-white/20 pb-2">
<span class="opacity-80">Shipping &amp; Tax</span>
<span class="font-semibold">$140.00</span>
</div>
<div class="flex justify-between pt-2 text-xl font-extrabold">
<span>Total</span>
<span>$1,890.00</span>
</div>
</div>
<div class="mt-6 p-4 bg-white/10 rounded-lg flex items-start gap-3">
<span class="material-symbols-outlined text-white">info</span>
<p class="text-xs leading-relaxed">This request will be sent to the Finance Department for approval before being issued to the vendor.</p>
</div>
</div>
<!-- Approval Workflow -->
<div class="bg-white dark:bg-slate-900/40 p-6 rounded-xl border border-primary/5 shadow-sm">
<h3 class="text-lg font-bold mb-6">Approval Workflow</h3>
<div class="relative space-y-8 before:absolute before:left-[11px] before:top-2 before:h-[calc(100%-16px)] before:w-0.5 before:bg-primary/20">
<!-- Step 1 -->
<div class="relative flex items-start gap-4">
<div class="size-6 rounded-full bg-primary text-white flex items-center justify-center relative z-10">
<span class="material-symbols-outlined text-[14px]">check</span>
</div>
<div>
<p class="text-sm font-bold">Requester</p>
<p class="text-xs text-slate-500">Alex Johnson (You)</p>
<span class="text-[10px] font-bold uppercase tracking-widest text-primary mt-1 block">Current Step</span>
</div>
</div>
<!-- Step 2 -->
<div class="relative flex items-start gap-4">
<div class="size-6 rounded-full bg-slate-200 dark:bg-slate-800 text-slate-400 flex items-center justify-center relative z-10">
<span class="material-symbols-outlined text-[14px]">person</span>
</div>
<div>
<p class="text-sm font-bold text-slate-400">Department Head</p>
<p class="text-xs text-slate-500">Sarah Chen</p>
<span class="text-[10px] font-bold uppercase tracking-widest text-slate-400 mt-1 block">Pending</span>
</div>
</div>
<!-- Step 3 -->
<div class="relative flex items-start gap-4">
<div class="size-6 rounded-full bg-slate-200 dark:bg-slate-800 text-slate-400 flex items-center justify-center relative z-10">
<span class="material-symbols-outlined text-[14px]">payments</span>
</div>
<div>
<p class="text-sm font-bold text-slate-400">Finance Approval</p>
<p class="text-xs text-slate-500">Auto-assigned</p>
<span class="text-[10px] font-bold uppercase tracking-widest text-slate-400 mt-1 block">Upcoming</span>
</div>
</div>
</div>
</div>
<!-- Helpful Links -->
<div class="bg-white dark:bg-slate-900/40 p-6 rounded-xl border border-primary/5 shadow-sm">
<h3 class="text-sm font-bold text-slate-500 uppercase tracking-widest mb-4">Quick Links</h3>
<ul class="space-y-3">
<li>
<a class="flex items-center gap-2 text-sm font-medium hover:text-primary transition-colors" href="#">
<span class="material-symbols-outlined text-[18px]">history</span> View Purchase History
                                </a>
</li>
<li>
<a class="flex items-center gap-2 text-sm font-medium hover:text-primary transition-colors" href="#">
<span class="material-symbols-outlined text-[18px]">inventory</span> Check Live Stock
                                </a>
</li>
<li>
<a class="flex items-center gap-2 text-sm font-medium hover:text-primary transition-colors" href="#">
<span class="material-symbols-outlined text-[18px]">contact_support</span> Help &amp; Support
                                </a>
</li>
</ul>
</div>
</div>
</div>
</div>
</main>
@endsection