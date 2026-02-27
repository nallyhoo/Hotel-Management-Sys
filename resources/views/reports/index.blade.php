@extends('layouts.app')

@section('title', 'Financial Reports')

@section('content')
    <!-- Header -->
    <header class="mb-8 flex flex-wrap items-center justify-between gap-4">
        <div>
            <h2 class="text-2xl font-bold text-slate-900 dark:text-white">Financial Overview</h2>
            <p class="text-slate-500 dark:text-slate-400">Track revenue, ADR, and operational metrics.</p>
        </div>
        <div class="flex items-center gap-3">
            <div class="relative">
                <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-slate-400">search</span>
                <input class="h-10 w-64 rounded-lg border-slate-200 bg-background-light pl-10 text-sm focus:border-primary focus:ring-primary dark:border-slate-700 dark:bg-background-dark dark:text-white" placeholder="Search reports..." type="text">
            </div>
            <button class="flex h-10 items-center gap-2 rounded-lg border border-slate-200 px-4 text-sm font-semibold text-slate-700 hover:bg-slate-50 dark:border-slate-700 dark:text-slate-300 dark:hover:bg-slate-800">
                <span class="material-symbols-outlined text-[18px]">download</span>
                Export
            </button>
            <button class="flex h-10 items-center gap-2 rounded-lg bg-primary px-4 text-sm font-bold text-white shadow-sm hover:bg-orange-600 transition-colors">
                <span class="material-symbols-outlined text-[18px]">add</span>
                New Report
            </button>
        </div>
    </header>

    <!-- Filters Section -->
    <section class="mb-8 grid grid-cols-1 gap-4 rounded-xl bg-background-light p-4 dark:bg-background-dark md:grid-cols-4">
        <div class="flex flex-col gap-1">
            <label class="text-xs font-semibold uppercase tracking-wider text-slate-500">Date Range</label>
            <div class="flex items-center gap-2 rounded-lg bg-white px-3 py-2 shadow-sm dark:bg-[#2c241b]">
                <span class="material-symbols-outlined text-slate-400">calendar_today</span>
                <select class="w-full bg-transparent border-none p-0 text-sm font-medium focus:ring-0 dark:text-white">
                    <option>Last 30 Days</option>
                    <option>This Quarter</option>
                    <option>This Year</option>
                    <option>Custom Range</option>
                </select>
            </div>
        </div>
        <div class="flex flex-col gap-1">
            <label class="text-xs font-semibold uppercase tracking-wider text-slate-500">Property</label>
            <div class="flex items-center gap-2 rounded-lg bg-white px-3 py-2 shadow-sm dark:bg-[#2c241b]">
                <span class="material-symbols-outlined text-slate-400">apartment</span>
                <select class="w-full bg-transparent border-none p-0 text-sm font-medium focus:ring-0 dark:text-white">
                    <option>All Properties</option>
                    <option>Grand Hotel</option>
                    <option>Seaside Resort</option>
                </select>
            </div>
        </div>
        <div class="flex flex-col gap-1">
            <label class="text-xs font-semibold uppercase tracking-wider text-slate-500">Compare To</label>
            <div class="flex items-center gap-2 rounded-lg bg-white px-3 py-2 shadow-sm dark:bg-[#2c241b]">
                <span class="material-symbols-outlined text-slate-400">compare_arrows</span>
                <select class="w-full bg-transparent border-none p-0 text-sm font-medium focus:ring-0 dark:text-white">
                    <option>Previous Period</option>
                    <option>Previous Year</option>
                    <option>Target</option>
                </select>
            </div>
        </div>
        <div class="flex flex-col gap-1 justify-end">
            <div class="flex gap-2">
                <button class="flex-1 flex items-center justify-center gap-2 rounded-lg border border-slate-200 bg-white py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50 dark:border-slate-700 dark:bg-[#2c241b] dark:text-slate-300 dark:hover:bg-slate-800">
                    <span class="material-symbols-outlined text-[18px] text-red-500">picture_as_pdf</span>
                    PDF
                </button>
                <button class="flex-1 flex items-center justify-center gap-2 rounded-lg border border-slate-200 bg-white py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50 dark:border-slate-700 dark:bg-[#2c241b] dark:text-slate-300 dark:hover:bg-slate-800">
                    <span class="material-symbols-outlined text-[18px] text-green-600">table_view</span>
                    Excel
                </button>
            </div>
        </div>
    </section>

    <!-- KPI Cards -->
    <div class="mb-8 grid grid-cols-1 gap-6 md:grid-cols-3">
        <div class="rounded-xl border border-slate-100 bg-white p-6 shadow-sm dark:border-slate-800 dark:bg-background-dark">
            <div class="mb-4 flex items-center justify-between">
                <h3 class="text-sm font-semibold text-slate-500 dark:text-slate-400">Total Revenue</h3>
                <div class="rounded-full bg-primary/10 p-2 text-primary">
                    <span class="material-symbols-outlined">attach_money</span>
                </div>
            </div>
            <div class="flex items-end gap-3">
                <span class="text-3xl font-bold text-slate-900 dark:text-white">$142,300</span>
                <span class="mb-1 flex items-center text-sm font-medium text-green-600">
<span class="material-symbols-outlined text-sm">trending_up</span>
12.5%
</span>
            </div>
            <p class="mt-2 text-xs text-slate-400">vs. previous 30 days</p>
        </div>
        <div class="rounded-xl border border-slate-100 bg-white p-6 shadow-sm dark:border-slate-800 dark:bg-background-dark">
            <div class="mb-4 flex items-center justify-between">
                <h3 class="text-sm font-semibold text-slate-500 dark:text-slate-400">ADR (Avg Daily Rate)</h3>
                <div class="rounded-full bg-primary/10 p-2 text-primary">
                    <span class="material-symbols-outlined">hotel</span>
                </div>
            </div>
            <div class="flex items-end gap-3">
                <span class="text-3xl font-bold text-slate-900 dark:text-white">$215.50</span>
                <span class="mb-1 flex items-center text-sm font-medium text-green-600">
<span class="material-symbols-outlined text-sm">trending_up</span>
4.2%
</span>
            </div>
            <p class="mt-2 text-xs text-slate-400">vs. previous 30 days</p>
        </div>
        <div class="rounded-xl border border-slate-100 bg-white p-6 shadow-sm dark:border-slate-800 dark:bg-background-dark">
            <div class="mb-4 flex items-center justify-between">
                <h3 class="text-sm font-semibold text-slate-500 dark:text-slate-400">RevPAR</h3>
                <div class="rounded-full bg-primary/10 p-2 text-primary">
                    <span class="material-symbols-outlined">bar_chart</span>
                </div>
            </div>
            <div class="flex items-end gap-3">
                <span class="text-3xl font-bold text-slate-900 dark:text-white">$178.20</span>
                <span class="mb-1 flex items-center text-sm font-medium text-red-500">
<span class="material-symbols-outlined text-sm">trending_down</span>
1.8%
</span>
            </div>
            <p class="mt-2 text-xs text-slate-400">vs. previous 30 days</p>
        </div>
    </div>

    <!-- Charts Section -->
    <div class="mb-8 grid grid-cols-1 gap-6 lg:grid-cols-2">
        <!-- Revenue Chart -->
        <div class="rounded-xl border border-slate-100 bg-white p-6 shadow-sm dark:border-slate-800 dark:bg-background-dark">
            <div class="mb-6 flex items-center justify-between">
                <h3 class="text-lg font-bold text-slate-900 dark:text-white">Revenue Analysis</h3>
                <button class="text-slate-400 hover:text-primary">
                    <span class="material-symbols-outlined">more_horiz</span>
                </button>
            </div>
            <!-- Mock Chart Visualization -->
            <div class="flex h-64 w-full items-end gap-4">
                <div class="group relative flex h-full w-full flex-col justify-end gap-2">
                    <div class="h-[60%] w-full rounded-t-md bg-slate-200 transition-all hover:bg-primary/40 dark:bg-slate-700"></div>
                    <span class="text-center text-xs text-slate-400">Jan</span>
                </div>
                <div class="group relative flex h-full w-full flex-col justify-end gap-2">
                    <div class="h-[75%] w-full rounded-t-md bg-slate-200 transition-all hover:bg-primary/40 dark:bg-slate-700"></div>
                    <span class="text-center text-xs text-slate-400">Feb</span>
                </div>
                <div class="group relative flex h-full w-full flex-col justify-end gap-2">
                    <div class="h-[50%] w-full rounded-t-md bg-slate-200 transition-all hover:bg-primary/40 dark:bg-slate-700"></div>
                    <span class="text-center text-xs text-slate-400">Mar</span>
                </div>
                <div class="group relative flex h-full w-full flex-col justify-end gap-2">
                    <div class="h-[80%] w-full rounded-t-md bg-slate-200 transition-all hover:bg-primary/40 dark:bg-slate-700"></div>
                    <span class="text-center text-xs text-slate-400">Apr</span>
                </div>
                <div class="group relative flex h-full w-full flex-col justify-end gap-2">
                    <div class="h-[65%] w-full rounded-t-md bg-slate-200 transition-all hover:bg-primary/40 dark:bg-slate-700"></div>
                    <span class="text-center text-xs text-slate-400">May</span>
                </div>
                <div class="group relative flex h-full w-full flex-col justify-end gap-2">
                    <div class="h-[90%] w-full rounded-t-md bg-primary transition-all hover:bg-primary/80">
                        <div class="absolute -top-8 left-1/2 -translate-x-1/2 rounded bg-slate-900 px-2 py-1 text-xs text-white opacity-0 transition-opacity group-hover:opacity-100">$42k</div>
                    </div>
                    <span class="text-center text-xs font-bold text-slate-900 dark:text-white">Jun</span>
                </div>
                <div class="group relative flex h-full w-full flex-col justify-end gap-2">
                    <div class="h-[70%] w-full rounded-t-md bg-slate-200 transition-all hover:bg-primary/40 dark:bg-slate-700"></div>
                    <span class="text-center text-xs text-slate-400">Jul</span>
                </div>
            </div>
        </div>

        <!-- Occupancy Trend -->
        <div class="rounded-xl border border-slate-100 bg-white p-6 shadow-sm dark:border-slate-800 dark:bg-background-dark">
            <div class="mb-6 flex items-center justify-between">
                <h3 class="text-lg font-bold text-slate-900 dark:text-white">Occupancy &amp; ADR Trends</h3>
                <div class="flex items-center gap-3">
                    <div class="flex items-center gap-1">
                        <div class="h-3 w-3 rounded-full bg-primary"></div>
                        <span class="text-xs text-slate-500">ADR</span>
                    </div>
                    <div class="flex items-center gap-1">
                        <div class="h-3 w-3 rounded-full bg-slate-300"></div>
                        <span class="text-xs text-slate-500">Occupancy</span>
                    </div>
                </div>
            </div>
            <!-- Mock Line Chart -->
            <div class="relative h-64 w-full pt-8">
                <!-- Grid Lines -->
                <div class="absolute left-0 top-0 flex h-full w-full flex-col justify-between border-l border-b border-slate-200 dark:border-slate-700">
                    <div class="w-full border-t border-dashed border-slate-100 dark:border-slate-800"></div>
                    <div class="w-full border-t border-dashed border-slate-100 dark:border-slate-800"></div>
                    <div class="w-full border-t border-dashed border-slate-100 dark:border-slate-800"></div>
                    <div class="w-full border-t border-dashed border-slate-100 dark:border-slate-800"></div>
                    <div class="w-full border-t border-dashed border-slate-100 dark:border-slate-800"></div>
                </div>
                <!-- Line 1 (ADR) -->
                <svg class="absolute inset-0 h-full w-full overflow-visible p-1" preserveaspectratio="none">
                    <path d="M0,150 C50,140 100,60 150,80 C200,100 250,40 300,50 C350,60 400,20 450,40 L450,200 L0,200 Z" fill="url(#gradientPrimary)" opacity="0.1"></path>
                    <path d="M0,150 C50,140 100,60 150,80 C200,100 250,40 300,50 C350,60 400,20 450,40" fill="none" stroke="#f27f0d" stroke-width="3" vector-effect="non-scaling-stroke"></path>
                    <defs>
                        <lineargradient id="gradientPrimary" x1="0%" x2="0%" y1="0%" y2="100%">
                            <stop offset="0%" style="stop-color:#f27f0d;stop-opacity:1"></stop>
                            <stop offset="100%" style="stop-color:#f27f0d;stop-opacity:0"></stop>
                        </lineargradient>
                    </defs>
                </svg>
                <!-- Points -->
                <div class="absolute left-[15%] top-[40%] h-3 w-3 -translate-x-1/2 -translate-y-1/2 rounded-full border-2 border-white bg-primary shadow-sm"></div>
                <div class="absolute left-[50%] top-[30%] h-3 w-3 -translate-x-1/2 -translate-y-1/2 rounded-full border-2 border-white bg-primary shadow-sm"></div>
                <div class="absolute left-[85%] top-[15%] h-3 w-3 -translate-x-1/2 -translate-y-1/2 rounded-full border-2 border-white bg-primary shadow-sm"></div>
                <!-- Labels X-Axis -->
                <div class="absolute bottom-[-24px] flex w-full justify-between text-xs text-slate-400">
                    <span>Week 1</span>
                    <span>Week 2</span>
                    <span>Week 3</span>
                    <span>Week 4</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Detailed Table -->
    <div class="rounded-xl border border-slate-100 bg-white shadow-sm dark:border-slate-800 dark:bg-background-dark">
        <div class="flex items-center justify-between border-b border-slate-100 p-6 dark:border-slate-800">
            <h3 class="text-lg font-bold text-slate-900 dark:text-white">Monthly Breakdown</h3>
            <button class="text-sm font-semibold text-primary hover:underline">View Full Report</button>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead class="bg-background-light text-xs font-semibold uppercase text-slate-500 dark:bg-[#2c241b]">
                <tr>
                    <th class="px-6 py-4">Month</th>
                    <th class="px-6 py-4 text-right">Revenue</th>
                    <th class="px-6 py-4 text-right">Occupancy</th>
                    <th class="px-6 py-4 text-right">ADR</th>
                    <th class="px-6 py-4 text-right">RevPAR</th>
                    <th class="px-6 py-4 text-center">Status</th>
                </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-sm dark:divide-slate-800">
                <tr class="hover:bg-slate-50 dark:hover:bg-slate-800/50">
                    <td class="px-6 py-4 font-medium text-slate-900 dark:text-white">June 2023</td>
                    <td class="px-6 py-4 text-right font-medium text-slate-700 dark:text-slate-300">$42,300</td>
                    <td class="px-6 py-4 text-right text-slate-500 dark:text-slate-400">88%</td>
                    <td class="px-6 py-4 text-right text-slate-500 dark:text-slate-400">$220</td>
                    <td class="px-6 py-4 text-right text-slate-500 dark:text-slate-400">$193.60</td>
                    <td class="px-6 py-4 text-center">
<span class="inline-flex items-center rounded-full bg-green-100 px-2.5 py-0.5 text-xs font-medium text-green-800 dark:bg-green-900 dark:text-green-200">
On Target
</span>
                    </td>
                </tr>
                <tr class="hover:bg-slate-50 dark:hover:bg-slate-800/50">
                    <td class="px-6 py-4 font-medium text-slate-900 dark:text-white">May 2023</td>
                    <td class="px-6 py-4 text-right font-medium text-slate-700 dark:text-slate-300">$38,150</td>
                    <td class="px-6 py-4 text-right text-slate-500 dark:text-slate-400">82%</td>
                    <td class="px-6 py-4 text-right text-slate-500 dark:text-slate-400">$210</td>
                    <td class="px-6 py-4 text-right text-slate-500 dark:text-slate-400">$172.20</td>
                    <td class="px-6 py-4 text-center">
<span class="inline-flex items-center rounded-full bg-yellow-100 px-2.5 py-0.5 text-xs font-medium text-yellow-800 dark:bg-yellow-900 dark:text-yellow-200">
Review
</span>
                    </td>
                </tr>
                <tr class="hover:bg-slate-50 dark:hover:bg-slate-800/50">
                    <td class="px-6 py-4 font-medium text-slate-900 dark:text-white">April 2023</td>
                    <td class="px-6 py-4 text-right font-medium text-slate-700 dark:text-slate-300">$35,400</td>
                    <td class="px-6 py-4 text-right text-slate-500 dark:text-slate-400">75%</td>
                    <td class="px-6 py-4 text-right text-slate-500 dark:text-slate-400">$195</td>
                    <td class="px-6 py-4 text-right text-slate-500 dark:text-slate-400">$146.25</td>
                    <td class="px-6 py-4 text-center">
<span class="inline-flex items-center rounded-full bg-green-100 px-2.5 py-0.5 text-xs font-medium text-green-800 dark:bg-green-900 dark:text-green-200">
On Target
</span>
                    </td>
                </tr>
                </tbody>
            </table>
        </div>
    </div>
@endsection
