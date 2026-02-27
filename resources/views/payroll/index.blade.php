@extends('layouts.app')

@section('content')
<main class="flex-1 flex flex-col min-w-0 bg-background-light dark:bg-background-dark overflow-y-auto">
<header class="p-6 flex justify-between items-center border-b border-slate-200 dark:border-slate-800">
<h1 class="text-2xl font-extrabold text-slate-900 dark:text-white">Payroll Management</h1>
<div class="flex items-center gap-4">
<button class="flex items-center justify-center gap-2 h-10 px-4 bg-primary hover:bg-primary/90 text-white text-sm font-bold rounded-lg transition-colors shadow-md shadow-primary/20">
<span class="material-symbols-outlined text-sm">add_circle</span>
                        Run New Payroll
                    </button>
</div>
</header>
<div class="p-8 space-y-8">
<!-- Header Stats Section -->
<div class="flex flex-col md:flex-row justify-between items-start md:items-end gap-4">
<div>
<h2 class="text-3xl font-black tracking-tight">October 2023 Payroll</h2>
<p class="text-slate-500 font-medium">Processing period: Oct 01 - Oct 31, 2023</p>
</div>
<div class="flex gap-2">
<button class="px-4 py-2 bg-slate-100 dark:bg-slate-800 rounded-lg text-sm font-semibold border border-slate-200 dark:border-slate-700">Export CSV</button>
<button class="px-4 py-2 bg-slate-100 dark:bg-slate-800 rounded-lg text-sm font-semibold border border-slate-200 dark:border-slate-700">Print Summary</button>
</div>
</div>
<!-- Summary Cards -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
<div class="bg-white dark:bg-slate-900 p-6 rounded-xl border border-slate-200 dark:border-slate-800 shadow-sm">
<p class="text-sm font-medium text-slate-500 uppercase tracking-wider mb-2">Total Gross Pay</p>
<p class="text-3xl font-black">$425,800.00</p>
<div class="mt-4 flex items-center gap-2 text-emerald-600 text-sm font-bold">
<span class="material-symbols-outlined text-sm">trending_up</span>
<span>4.2% vs last month</span>
</div>
</div>
<div class="bg-white dark:bg-slate-900 p-6 rounded-xl border border-slate-200 dark:border-slate-800 shadow-sm">
<p class="text-sm font-medium text-slate-500 uppercase tracking-wider mb-2">Total Bonuses</p>
<p class="text-3xl font-black">$12,400.00</p>
<div class="mt-4 flex items-center gap-2 text-emerald-600 text-sm font-bold">
<span class="material-symbols-outlined text-sm">trending_up</span>
<span>1.5% vs last month</span>
</div>
</div>
<div class="bg-white dark:bg-slate-900 p-6 rounded-xl border border-slate-200 dark:border-slate-800 shadow-sm">
<p class="text-sm font-medium text-slate-500 uppercase tracking-wider mb-2">Net Deductions</p>
<p class="text-3xl font-black">$3,200.00</p>
<div class="mt-4 flex items-center gap-2 text-rose-600 text-sm font-bold">
<span class="material-symbols-outlined text-sm">trending_down</span>
<span>0.8% vs last month</span>
</div>
</div>
<div class="bg-white dark:bg-slate-900 p-6 rounded-xl border border-slate-200 dark:border-slate-800 shadow-sm">
<p class="text-sm font-medium text-slate-500 uppercase tracking-wider mb-2">Total Employees</p>
<p class="text-3xl font-black">142</p>
<div class="mt-4 flex items-center gap-2 text-slate-400 text-sm font-bold">
<span class="material-symbols-outlined text-sm">person_add</span>
<span>3 new this month</span>
</div>
</div>
</div>
<!-- Main Layout Grid -->
<div class="grid grid-cols-1 xl:grid-cols-3 gap-8">
<!-- Payroll List Table -->
<div class="xl:col-span-2 bg-white dark:bg-slate-900 rounded-xl border border-slate-200 dark:border-slate-800 shadow-sm overflow-hidden">
<div class="p-6 border-b border-slate-200 dark:border-slate-800 flex justify-between items-center">
<h3 class="font-bold text-lg">Employee Breakdown</h3>
<div class="flex gap-2">
<button class="p-2 hover:bg-slate-100 dark:hover:bg-slate-800 rounded-lg">
<span class="material-symbols-outlined text-slate-500">filter_list</span>
</button>
</div>
</div>
<div class="overflow-x-auto">
<table class="w-full text-left">
<thead class="bg-slate-50 dark:bg-slate-800/50 text-slate-500 text-xs font-bold uppercase tracking-wider">
<tr>
<th class="px-6 py-4">Employee</th>
<th class="px-6 py-4">Salary</th>
<th class="px-6 py-4">Bonus</th>
<th class="px-6 py-4">Deduction</th>
<th class="px-6 py-4">Net Pay</th>
<th class="px-6 py-4 text-right">Action</th>
</tr>
</thead>
<tbody class="divide-y divide-slate-100 dark:divide-slate-800">
<tr class="hover:bg-slate-50 dark:hover:bg-slate-800/30 transition-colors">
<td class="px-6 py-4">
<div class="flex items-center gap-3">
<div class="size-8 rounded-full bg-slate-200 dark:bg-slate-700 overflow-hidden">
<img alt="Jordan" class="size-full" data-alt="Employee profile picture" src="https://lh3.googleusercontent.com/aida-public/AB6AXuCSHYtNPL6hGJcy_WqRUU67DhKmJEh1L_JmjjxhT0DvZyocOHq6ouCVdo87oUv-u6YE6YTIbDCf2bQjGmTqRY8NifnJWphaixCJLLqfZTwm_mHT5AW-DTVadM1YoLu9ghanqlTRF2ENEl6glF32Vsnxjm01Bq-pVuJ4XgnDHsLWqzwsOWisg9ieAhVTtcm_S-Q1GteqR0meVtalP6T3EsQ1HDmm_M4aSkAVs5uJZ8m2Vcfi2Lm3RlyfsdWVVHzyIxUOIUOoG1zIMNA"/>
</div>
<div>
<p class="text-sm font-bold">Jordan Smith</p>
<p class="text-xs text-slate-500">Software Engineer</p>
</div>
</div>
</td>
<td class="px-6 py-4 text-sm font-medium">$8,500.00</td>
<td class="px-6 py-4 text-sm font-medium text-emerald-600">+$500.00</td>
<td class="px-6 py-4 text-sm font-medium text-rose-600">-$240.00</td>
<td class="px-6 py-4 text-sm font-bold">$8,760.00</td>
<td class="px-6 py-4 text-right">
<button class="text-slate-400 hover:text-primary">
<span class="material-symbols-outlined">more_vert</span>
</button>
</td>
</tr>
<tr class="hover:bg-slate-50 dark:hover:bg-slate-800/30 transition-colors">
<td class="px-6 py-4">
<div class="flex items-center gap-3">
<div class="size-8 rounded-full bg-slate-200 dark:bg-slate-700 overflow-hidden">
<img alt="Sarah" class="size-full" data-alt="Employee profile picture" src="https://lh3.googleusercontent.com/aida-public/AB6AXuBGEnZCOn2iTJn8YIDHeuAGPoElvGqGXhZfPD84gkosQ6auvJ6S0r88_bNSiDWgZ3p221MRFUV0lTtc-vRoJOeo8OV0BzO6tfk2IGhkXtB06zT7GDokzhB321o3FZtOgI6TVrodIV-SULpPQNKspkzt-Lct2sY-Pcxub_9Jrr8imO2fhie8r1Vs_J69oEaLAGoTQnKnxyyu2FnWO_Eg0rUpwrPzr-930C_C0ANvvr5bcCShmKtDf71SZEFOs1yHgd2IUl_Ufxpi1LY"/>
</div>
<div>
<p class="text-sm font-bold">Sarah Chen</p>
<p class="text-xs text-slate-500">UX Designer</p>
</div>
</div>
</td>
<td class="px-6 py-4 text-sm font-medium">$7,800.00</td>
<td class="px-6 py-4 text-sm font-medium text-emerald-600">+$250.00</td>
<td class="px-6 py-4 text-sm font-medium text-rose-600">-$180.00</td>
<td class="px-6 py-4 text-sm font-bold">$7,870.00</td>
<td class="px-6 py-4 text-right">
<button class="text-slate-400 hover:text-primary">
<span class="material-symbols-outlined">more_vert</span>
</button>
</td>
</tr>
<tr class="hover:bg-slate-50 dark:hover:bg-slate-800/30 transition-colors">
<td class="px-6 py-4">
<div class="flex items-center gap-3">
<div class="size-8 rounded-full bg-slate-200 dark:bg-slate-700 overflow-hidden">
<img alt="Michael" class="size-full" data-alt="Employee profile picture" src="https://lh3.googleusercontent.com/aida-public/AB6AXuDWLACnueuU1CaQuOagKIRgxuFkttTWH91SjHvFfle4K30vKVZTMO9VS7gfzuOKn2vxGhUBcIV25oxXj4gsDE3cqBoAaC7YFkhX8a83a0LH1m98fgxEo0O3pU21sc_dn0LZEDw05n3m66faOyRITQNyfBERkW-Y--mUC2BsM_lFI8QPpO7O9eUGA0Ewn7J1QSZl-ibJGCmoZtcvgaDyz_TcDKKd3Ym6Hyv9FsJQ-jX8jxCFhis-NYoCbsNkhH0rPs9mJUYCfym0UTs"/>
</div>
<div>
<p class="text-sm font-bold">Michael Brown</p>
<p class="text-xs text-slate-500">Product Manager</p>
</div>
</div>
</td>
<td class="px-6 py-4 text-sm font-medium">$10,200.00</td>
<td class="px-6 py-4 text-sm font-medium text-emerald-600">+$1,200.00</td>
<td class="px-6 py-4 text-sm font-medium text-rose-600">-$310.00</td>
<td class="px-6 py-4 text-sm font-bold">$11,090.00</td>
<td class="px-6 py-4 text-right">
<button class="text-slate-400 hover:text-primary">
<span class="material-symbols-outlined">more_vert</span>
</button>
</td>
</tr>
<tr class="hover:bg-slate-50 dark:hover:bg-slate-800/30 transition-colors">
<td class="px-6 py-4">
<div class="flex items-center gap-3">
<div class="size-8 rounded-full bg-slate-200 dark:bg-slate-700 overflow-hidden">
<img alt="Emily" class="size-full" data-alt="Employee profile picture" src="https://lh3.googleusercontent.com/aida-public/AB6AXuD4XIPwoQWVfHKjFwQo3Em_XVF5LAJjDrrTHFsE7AwlFewRgZnvqDjgCu4DdD8lrs-ec8oOgZ1TOQoMk5z8PpBNVUb2_U1HG8IFNjS9qsGsKVMRaej6PpNXdRaWbiQZDmDlT4HrqLf_4xOl4fKo1sM7D9pD0gSCeknaEmq9TzdA-hwkFj6qeWFIr3T325V-JQ_cWyvS8r9a1_Z426Kf5Yu5sX-MiglgM0-7_a6QJi7XCrHV17crwepbR46zaitAa9HokLjZoWw5Hwk"/>
</div>
<div>
<p class="text-sm font-bold">Emily Watson</p>
<p class="text-xs text-slate-500">DevOps Engineer</p>
</div>
</div>
</td>
<td class="px-6 py-4 text-sm font-medium">$9,100.00</td>
<td class="px-6 py-4 text-sm font-medium text-emerald-600">$0.00</td>
<td class="px-6 py-4 text-sm font-medium text-rose-600">-$210.00</td>
<td class="px-6 py-4 text-sm font-bold">$8,890.00</td>
<td class="px-6 py-4 text-right">
<button class="text-slate-400 hover:text-primary">
<span class="material-symbols-outlined">more_vert</span>
</button>
</td>
</tr>
</tbody>
</table>
</div>
<div class="p-6 border-t border-slate-200 dark:border-slate-800 flex items-center justify-between">
<p class="text-sm text-slate-500">Showing 4 of 142 employees</p>
<div class="flex gap-2">
<button class="px-3 py-1 bg-slate-100 dark:bg-slate-800 rounded-lg text-sm disabled:opacity-50">Previous</button>
<button class="px-3 py-1 bg-slate-100 dark:bg-slate-800 rounded-lg text-sm">Next</button>
</div>
</div>
</div>
<!-- Right Column Sidebars -->
<div class="space-y-8">
<!-- Chart Card -->
<div class="bg-white dark:bg-slate-900 p-6 rounded-xl border border-slate-200 dark:border-slate-800 shadow-sm">
<h3 class="font-bold text-lg mb-6">Monthly Cost Trend</h3>
<div class="h-48 flex items-end gap-2 px-2">
<div class="flex-1 bg-primary/20 hover:bg-primary transition-colors rounded-t h-[40%]" title="May: $380k"></div>
<div class="flex-1 bg-primary/20 hover:bg-primary transition-colors rounded-t h-[55%]" title="Jun: $395k"></div>
<div class="flex-1 bg-primary/20 hover:bg-primary transition-colors rounded-t h-[70%]" title="Jul: $410k"></div>
<div class="flex-1 bg-primary/20 hover:bg-primary transition-colors rounded-t h-[65%]" title="Aug: $405k"></div>
<div class="flex-1 bg-primary/20 hover:bg-primary transition-colors rounded-t h-[85%]" title="Sep: $418k"></div>
<div class="flex-1 bg-primary rounded-t h-[100%]" title="Oct: $425.8k"></div>
</div>
<div class="flex justify-between mt-4 px-2 text-[10px] font-bold text-slate-400 uppercase tracking-widest">
<span>May</span>
<span>Jun</span>
<span>Jul</span>
<span>Aug</span>
<span>Sep</span>
<span>Oct</span>
</div>
</div>
<!-- Payroll Status/Action Card -->
<div class="bg-primary/5 dark:bg-primary/10 p-6 rounded-xl border border-primary/20">
<h3 class="font-bold text-lg mb-2">Finalize Payroll</h3>
<p class="text-sm text-slate-600 dark:text-slate-400 mb-6">Review all staff earnings and deductions. Once confirmed, payments will be scheduled for November 1st.</p>
<ul class="space-y-3 mb-6">
<li class="flex items-center gap-2 text-sm text-emerald-600 font-medium">
<span class="material-symbols-outlined text-sm">check_circle</span>
                                    Gross calculations complete
                                </li>
<li class="flex items-center gap-2 text-sm text-emerald-600 font-medium">
<span class="material-symbols-outlined text-sm">check_circle</span>
                                    Taxes &amp; Deductions applied
                                </li>
<li class="flex items-center gap-2 text-sm text-slate-500">
<span class="material-symbols-outlined text-sm">pending</span>
                                    Awaiting Senior Approval
                                </li>
</ul>
<button class="w-full bg-primary py-3 rounded-lg text-white font-bold text-sm shadow-lg shadow-primary/20">
                                Send for Approval
                            </button>
</div>
</div>
</div>
</div>
</main>
@endsection
