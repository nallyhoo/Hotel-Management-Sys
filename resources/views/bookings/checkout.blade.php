@extends('layouts.billing')

@section('title', 'Billing & Checkout')

@section('content')
<div x-data="{ paymentMethod: 'credit-card' }">
    <!-- Page Header -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-6 mb-8">
        <div class="flex items-center gap-4">
            <a href="#" class="p-2 rounded-full bg-surface-light dark:bg-surface-dark border border-border-light dark:border-border-dark hover:bg-background-light dark:hover:bg-background-dark/50 transition-colors">
                <span class="material-symbols-outlined">arrow_back</span>
            </a>
            <div>
                <h1 class="text-2xl md:text-3xl font-bold tracking-tight text-text-primary-light dark:text-text-primary-dark">Billing & Checkout</h1>
                <div class="flex items-center gap-2 text-sm text-text-secondary-light dark:text-text-secondary-dark">
                    <span class="px-2 py-0.5 rounded-full bg-green-100 dark:bg-green-900/30 text-green-700 dark:text-green-300 font-semibold">CONFIRMED</span>
                    <span>Guest: <span class="font-semibold text-text-primary-light dark:text-text-primary-dark">John Doe</span></span>
                    <span>&bull;</span>
                    <span>Room 304</span>
                    <span>&bull;</span>
                    <span>Booking #45821</span>
                </div>
            </div>
        </div>
        <div class="flex items-center gap-3">
            <button class="px-4 py-2.5 bg-surface-light dark:bg-surface-dark border border-border-light dark:border-border-dark text-sm font-bold rounded-lg flex items-center gap-2 hover:bg-background-light dark:hover:bg-background-dark/50 transition-colors">
                <span class="material-symbols-outlined">print</span>
                Print Invoice
            </button>
            <button class="px-4 py-2.5 bg-surface-light dark:bg-surface-dark border border-border-light dark:border-border-dark text-sm font-bold rounded-lg flex items-center gap-2 hover:bg-background-light dark:hover:bg-background-dark/50 transition-colors">
                <span class="material-symbols-outlined">mail</span>
                Email Invoice
            </button>
        </div>
    </div>

    <!-- Main Content -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Left Column: Invoice Details -->
        <div class="lg:col-span-2 bg-surface-light dark:bg-surface-dark rounded-xl border border-border-light dark:border-border-dark shadow-sm">
            <div class="px-6 py-4 border-b border-border-light dark:border-border-dark flex justify-between items-center">
                <h2 class="text-lg font-bold">Invoice Details</h2>
                <button class="text-primary text-sm font-semibold hover:underline">Edit Items</button>
            </div>
            <div class="p-2">
                <table class="w-full">
                    <thead>
                        <tr class="text-left text-xs text-text-secondary-light dark:text-text-secondary-dark uppercase">
                            <th class="px-4 py-2">Description</th>
                            <th class="px-4 py-2">Date</th>
                            <th class="px-4 py-2 text-center">Qty</th>
                            <th class="px-4 py-2 text-right">Unit Price</th>
                            <th class="px-4 py-2 text-right">Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr class="border-b border-border-light dark:border-border-dark">
                            <td class="px-4 py-4 font-semibold text-sm">Deluxe Suite - Night 1</td>
                            <td class="px-4 py-4 text-sm text-text-secondary-light dark:text-text-secondary-dark">Oct 12, 2023</td>
                            <td class="px-4 py-4 text-sm text-text-secondary-light dark:text-text-secondary-dark text-center">1</td>
                            <td class="px-4 py-4 text-sm text-text-secondary-light dark:text-text-secondary-dark text-right">$250.00</td>
                            <td class="px-4 py-4 text-sm font-semibold text-right">$250.00</td>
                        </tr>
                        <tr class="border-b border-border-light dark:border-border-dark">
                            <td class="px-4 py-4 font-semibold text-sm">Deluxe Suite - Night 2</td>
                            <td class="px-4 py-4 text-sm text-text-secondary-light dark:text-text-secondary-dark">Oct 13, 2023</td>
                            <td class="px-4 py-4 text-sm text-text-secondary-light dark:text-text-secondary-dark text-center">1</td>
                            <td class="px-4 py-4 text-sm text-text-secondary-light dark:text-text-secondary-dark text-right">$250.00</td>
                            <td class="px-4 py-4 text-sm font-semibold text-right">$250.00</td>
                        </tr>
                        <tr class="border-b border-border-light dark:border-border-dark">
                            <td class="px-4 py-4 font-semibold text-sm flex items-center gap-2"><span class="material-symbols-outlined text-base">restaurant</span> Room Service - Breakfast</td>
                            <td class="px-4 py-4 text-sm text-text-secondary-light dark:text-text-secondary-dark">Oct 13, 2023</td>
                            <td class="px-4 py-4 text-sm text-text-secondary-light dark:text-text-secondary-dark text-center">2</td>
                            <td class="px-4 py-4 text-sm text-text-secondary-light dark:text-text-secondary-dark text-right">$25.00</td>
                            <td class="px-4 py-4 text-sm font-semibold text-right">$50.00</td>
                        </tr>
                        <tr class="border-b border-border-light dark:border-border-dark">
                            <td class="px-4 py-4 font-semibold text-sm flex items-center gap-2"><span class="material-symbols-outlined text-base">liquor</span> Mini Bar Usage</td>
                            <td class="px-4 py-4 text-sm text-text-secondary-light dark:text-text-secondary-dark">Oct 13, 2023</td>
                            <td class="px-4 py-4 text-sm text-text-secondary-light dark:text-text-secondary-dark text-center">1</td>
                            <td class="px-4 py-4 text-sm text-text-secondary-light dark:text-text-secondary-dark text-right">$15.00</td>
                            <td class="px-4 py-4 text-sm font-semibold text-right">$15.00</td>
                        </tr>
                        <tr>
                            <td class="px-4 py-4 font-semibold text-sm flex items-center gap-2"><span class="material-symbols-outlined text-base">spa</span> Spa Treatment</td>
                            <td class="px-4 py-4 text-sm text-text-secondary-light dark:text-text-secondary-dark">Oct 14, 2023</td>
                            <td class="px-4 py-4 text-sm text-text-secondary-light dark:text-text-secondary-dark text-center">1</td>
                            <td class="px-4 py-4 text-sm text-text-secondary-light dark:text-text-secondary-dark text-right">$120.00</td>
                            <td class="px-4 py-4 text-sm font-semibold text-right">$120.00</td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <div class="p-6 border-t border-border-light dark:border-border-dark flex justify-end gap-4">
                <button class="text-primary text-sm font-bold">+ Add Charge</button>
                <button class="text-primary text-sm font-bold">% Apply Discount</button>
            </div>
        </div>

        <!-- Right Column: Payment Summary -->
        <div class="lg:col-span-1 flex flex-col gap-8">
            <div class="bg-surface-light dark:bg-surface-dark rounded-xl border border-border-light dark:border-border-dark shadow-sm">
                <div class="px-6 py-4 border-b border-border-light dark:border-border-dark">
                    <h2 class="text-lg font-bold">Payment Summary</h2>
                </div>
                <div class="p-6 space-y-4">
                    <div class="flex justify-between text-sm">
                        <span class="text-text-secondary-light dark:text-text-secondary-dark">Subtotal</span>
                        <span class="font-semibold text-text-primary-light dark:text-text-primary-dark">$685.00</span>
                    </div>
                    <div class="flex justify-between text-sm">
                        <span class="text-text-secondary-light dark:text-text-secondary-dark">Taxes (10%)</span>
                        <span class="font-semibold text-text-primary-light dark:text-text-primary-dark">$68.50</span>
                    </div>
                    <div class="flex justify-between text-sm">
                        <span class="text-text-secondary-light dark:text-text-secondary-dark">Service Charge</span>
                        <span class="font-semibold text-text-primary-light dark:text-text-primary-dark">$30.00</span>
                    </div>
                    <div class="border-t border-dashed border-border-light dark:border-border-dark"></div>
                    <div class="flex justify-between items-center">
                        <span class="text-base font-bold text-text-primary-light dark:text-text-primary-dark">Total Due</span>
                        <span class="text-xl font-bold text-text-primary-light dark:text-text-primary-dark">$783.50</span>
                    </div>
                    <div class="flex justify-between text-sm text-green-600 dark:text-green-400">
                        <span>Deposit Paid</span>
                        <span class="font-semibold">-$200.00</span>
                    </div>
                    <div class="bg-primary/10 rounded-lg p-4 flex justify-between items-center">
                        <span class="text-base font-bold text-primary">Balance Remaining</span>
                        <span class="text-2xl font-extrabold text-primary">$583.50</span>
                    </div>
                </div>
            </div>

            <div class="bg-surface-light dark:bg-surface-dark rounded-xl border border-border-light dark:border-border-dark shadow-sm">
                <div class="px-6 py-4 border-b border-border-light dark:border-border-dark">
                    <h2 class="text-lg font-bold">Select Payment Method</h2>
                </div>
                <div class="p-6 space-y-4">
                    <div class="grid grid-cols-2 gap-4">
                        <div @click="paymentMethod = 'credit-card'" :class="{ 'border-primary bg-primary/5 dark:bg-primary/10 text-primary': paymentMethod === 'credit-card', 'border-border-light dark:border-border-dark bg-background-light dark:bg-background-dark/50': paymentMethod !== 'credit-card' }" class="rounded-lg border-2 p-4 flex flex-col items-center justify-center gap-2 cursor-pointer transition-colors">
                            <span class="material-symbols-outlined">credit_card</span>
                            <span class="text-sm font-semibold">Credit Card</span>
                        </div>
                        <div @click="paymentMethod = 'cash'" :class="{ 'border-primary bg-primary/5 dark:bg-primary/10 text-primary': paymentMethod === 'cash', 'border-border-light dark:border-border-dark bg-background-light dark:bg-background-dark/50': paymentMethod !== 'cash' }" class="rounded-lg border-2 p-4 flex flex-col items-center justify-center gap-2 cursor-pointer transition-colors">
                            <span class="material-symbols-outlined">payments</span>
                            <span class="text-sm font-semibold">Cash</span>
                        </div>
                        <div @click="paymentMethod = 'corporate'" :class="{ 'border-primary bg-primary/5 dark:bg-primary/10 text-primary': paymentMethod === 'corporate', 'border-border-light dark:border-border-dark bg-background-light dark:bg-background-dark/50': paymentMethod !== 'corporate' }" class="rounded-lg border-2 p-4 flex flex-col items-center justify-center gap-2 cursor-pointer transition-colors">
                            <span class="material-symbols-outlined">business_center</span>
                            <span class="text-sm font-semibold">Corporate</span>
                        </div>
                        <div @click="paymentMethod = 'split'" :class="{ 'border-primary bg-primary/5 dark:bg-primary/10 text-primary': paymentMethod === 'split', 'border-border-light dark:border-border-dark bg-background-light dark:bg-background-dark/50': paymentMethod !== 'split' }" class="rounded-lg border-2 p-4 flex flex-col items-center justify-center gap-2 cursor-pointer transition-colors">
                            <span class="material-symbols-outlined">call_split</span>
                            <span class="text-sm font-semibold">Split Bill</span>
                        </div>
                    </div>
                    <div x-show="paymentMethod === 'credit-card'" class="space-y-4">
                        <div class="border-t border-border-light dark:border-border-dark pt-4">
                            <label class="block text-sm font-semibold text-text-primary-light dark:text-text-primary-dark mb-2">Card on File</label>
                            <div class="flex items-center justify-between p-3 rounded-lg bg-background-light dark:bg-background-dark/50 border border-border-light dark:border-border-dark">
                                <div class="flex items-center gap-3">
                                    <img src="https://www.gstatic.com/images/icons/material/credit_card/light/2x/baseline_credit_card_black_36dp.png" class="h-6 w-auto">
                                    <p class="text-sm font-semibold">•••• •••• •••• 8832 <span class="text-text-secondary-light dark:text-text-secondary-dark font-normal">Exp: 09/25</span></p>
                                </div>
                                <button class="text-primary text-sm font-semibold hover:underline">Change</button>
                            </div>
                        </div>
                    </div>
                    <div class="flex items-center gap-2 pt-4">
                        <input id="send-receipt" type="checkbox" checked class="h-4 w-4 rounded border-gray-300 text-primary focus:ring-primary">
                        <label for="send-receipt" class="text-sm text-text-primary-light dark:text-text-primary-dark">Send receipt to <span class="font-semibold">john.doe@email.com</span></label>
                    </div>
                    <button class="w-full h-12 bg-primary hover:bg-primary-hover text-white font-bold rounded-lg shadow-md flex items-center justify-center gap-2 transition-transform active:scale-[0.98]">
                        Process Payment ($583.50)
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
