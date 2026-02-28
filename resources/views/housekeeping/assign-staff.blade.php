@extends('layouts.app')

@section('title', 'Assign Staff')

@section('content')
<main 
    class="flex-1 flex flex-col min-h-0 bg-background-light dark:bg-background-dark"
    x-data="{ showTaskModal: false }"
>
    <header class="p-6 bg-white dark:bg-background-dark border-b border-slate-200 dark:border-slate-800">
        <div class="flex justify-between items-start">
            <div>
                <h1 class="text-2xl font-extrabold tracking-tight">Assign Staff</h1>
                <p class="text-sm text-slate-500 mt-1">Allocate housekeeping and maintenance requests to available personnel</p>
            </div>
            <div class="flex items-center gap-3">
                <div class="relative min-w-[300px]">
                    <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-slate-400">search</span>
                    <input class="w-full pl-10 pr-4 py-2 bg-slate-100 dark:bg-slate-800 border-none rounded-lg text-sm focus:ring-2 focus:ring-primary/50 outline-none" placeholder="Search tasks or staff..." type="text"/>
                </div>
                <div class="flex bg-slate-100 dark:bg-slate-800 p-1 rounded-lg">
                    <button class="px-4 py-1.5 text-xs font-bold rounded-md bg-white dark:bg-slate-700 shadow-sm">All</button>
                    <button class="px-4 py-1.5 text-xs font-bold rounded-md text-slate-500 hover:text-slate-700">Housekeeping</button>
                    <button class="px-4 py-1.5 text-xs font-bold rounded-md text-slate-500 hover:text-slate-700">Maintenance</button>
                </div>
            </div>
        </div>
    </header>
    <!-- Two-Pane Layout -->
    <div class="flex-1 flex overflow-hidden p-8 gap-8">
        <!-- Left Pane: Unassigned Tasks -->
        <section class="flex-1 flex flex-col bg-white dark:bg-background-dark rounded-xl border border-slate-200 dark:border-slate-800 shadow-sm overflow-hidden">
            <div class="p-5 border-b border-slate-200 dark:border-slate-800 flex justify-between items-center">
                <h3 class="font-bold flex items-center gap-2">
                    <span class="material-symbols-outlined text-primary">pending_actions</span>
                    Unassigned Tasks
                    <span class="ml-2 px-2 py-0.5 bg-slate-100 dark:bg-slate-800 rounded text-xs text-slate-500">8 total</span>
                </h3>
                <button class="text-xs font-bold text-primary flex items-center gap-1">
                    <span class="material-symbols-outlined text-sm">filter_list</span>
                    Priority
                </button>
            </div>
            <div class="flex-1 overflow-y-auto custom-scrollbar p-5 space-y-4">
                <!-- Task Item 1 -->
                <div @click="showTaskModal = true" class="p-4 rounded-lg border border-slate-100 dark:border-slate-800 bg-slate-50/50 dark:bg-slate-800/20 hover:border-primary/30 hover:bg-white dark:hover:bg-slate-800 transition-all cursor-pointer group">
                    <div class="flex justify-between items-start mb-3">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-lg bg-orange-100 dark:bg-orange-900/30 text-primary flex items-center justify-center font-bold">
                                306
                            </div>
                            <div>
                                <h4 class="font-bold text-sm">Checkout Cleaning</h4>
                                <p class="text-xs text-slate-500">Deluxe Suite • Due in 45m</p>
                            </div>
                        </div>
                        <span class="px-2 py-1 bg-red-100 dark:bg-red-900/30 text-red-600 dark:text-red-400 text-[10px] font-bold rounded uppercase tracking-wider">High Priority</span>
                    </div>
                    <div class="flex items-center justify-between mt-4">
                        <div class="flex -space-x-2">
                            <span class="w-6 h-6 rounded-full bg-slate-200 dark:bg-slate-700 border-2 border-white dark:border-slate-800 flex items-center justify-center text-[8px] font-bold">HP</span>
                        </div>
                        <button class="text-xs font-bold text-primary opacity-0 group-hover:opacity-100 transition-opacity flex items-center gap-1">
                            Quick Assign <span class="material-symbols-outlined text-sm">arrow_forward</span>
                        </button>
                    </div>
                </div>
                <!-- Task Item 2 -->
                <div @click="showTaskModal = true" class="p-4 rounded-lg border border-slate-100 dark:border-slate-800 bg-slate-50/50 dark:bg-slate-800/20 hover:border-primary/30 transition-all cursor-pointer group">
                    <div class="flex justify-between items-start mb-3">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-lg bg-blue-100 dark:bg-blue-900/30 text-blue-600 flex items-center justify-center font-bold">
                                402
                            </div>
                            <div>
                                <h4 class="font-bold text-sm">AC Unit Repair</h4>
                                <p class="text-xs text-slate-500">Standard Room • Maintenance</p>
                            </div>
                        </div>
                        <span class="px-2 py-1 bg-blue-100 dark:bg-blue-900/30 text-blue-600 dark:text-blue-400 text-[10px] font-bold rounded uppercase tracking-wider">Maintenance</span>
                    </div>
                    <div class="flex items-center justify-between mt-4 text-xs text-slate-500">
                        <span class="flex items-center gap-1">
                            <span class="material-symbols-outlined text-sm">schedule</span>
                            Reported 2h ago
                        </span>
                    </div>
                </div>
                <!-- Task Item 3 -->
                <div @click="showTaskModal = true" class="p-4 rounded-lg border border-slate-100 dark:border-slate-800 bg-slate-50/50 dark:bg-slate-800/20 hover:border-primary/30 transition-all cursor-pointer group">
                    <div class="flex justify-between items-start mb-3">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-lg bg-orange-100 dark:bg-orange-900/30 text-primary flex items-center justify-center font-bold">
                                215
                            </div>
                            <div>
                                <h4 class="font-bold text-sm">Turn-down Service</h4>
                                <p class="text-xs text-slate-500">Executive Floor • Housekeeping</p>
                            </div>
                        </div>
                    </div>
                    <div class="flex items-center justify-between mt-4">
                        <span class="text-[10px] text-slate-400 uppercase font-bold tracking-widest">Requested by Guest</span>
                    </div>
                </div>
                <!-- Task Item 4 -->
                <div @click="showTaskModal = true" class="p-4 rounded-lg border border-slate-100 dark:border-slate-800 bg-slate-50/50 dark:bg-slate-800/20 hover:border-primary/30 transition-all cursor-pointer group">
                    <div class="flex justify-between items-start mb-3">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-lg bg-blue-100 dark:bg-blue-900/30 text-blue-600 flex items-center justify-center font-bold">
                                108
                            </div>
                            <div>
                                <h4 class="font-bold text-sm">Leaking Faucet</h4>
                                <p class="text-xs text-slate-500">Standard Room • Maintenance</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- Right Pane: Available Staff -->
        <section class="flex-[1.2] flex flex-col bg-white dark:bg-background-dark rounded-xl border border-slate-200 dark:border-slate-800 shadow-sm overflow-hidden">
            <div class="p-5 border-b border-slate-200 dark:border-slate-800 flex justify-between items-center">
                <h3 class="font-bold flex items-center gap-2">
                    <span class="material-symbols-outlined text-primary">person_search</span>
                    Available Staff
                </h3>
                <div class="flex items-center gap-2">
                    <span class="w-2 h-2 rounded-full bg-green-500 animate-pulse"></span>
                    <span class="text-xs font-medium text-slate-500">12 online</span>
                </div>
            </div>
            <div class="flex-1 overflow-y-auto custom-scrollbar p-5">
                <div class="grid grid-cols-1 xl:grid-cols-2 gap-4">
                    <!-- Staff Card 1 -->
                    <div class="p-4 rounded-xl border border-slate-100 dark:border-slate-800 bg-white dark:bg-slate-900 flex flex-col hover:shadow-md transition-shadow">
                        <div class="flex gap-4 mb-4">
                            <img class="w-14 h-14 rounded-lg object-cover" data-alt="Staff member Maria housekeeping" src="https://lh3.googleusercontent.com/aida-public/AB6AXuDPXhbP_MIxqRmQNNmPs_VIKEE4I81oOsWmNapDbmVL6vyvOaEeopbl-M1aRlu-I5Vabtzc5pcfCiKvv5qlL6GXdCR5h7y5mTTUQ-BRyyphrsgwC1frRTyQVqmvUD3NCmA1uQvhzF-oHbFMuyOPs0Kp3SSjPbTWK1cukRLfEcOm4285A6pHV7ddnSg7wY756EB88cWVTiMvK4o115GhWZdb6GrXkvAqoRp4l9VTBQs15mNogUGxKW-NrhXmxceD6aSMLoIgzekbKuQ"/>
                            <div class="flex-1">
                                <h5 class="font-bold text-sm">Maria Gonzalez</h5>
                                <p class="text-xs text-slate-500">Housekeeping Lead</p>
                                <div class="flex items-center gap-1 mt-1">
                                    <span class="material-symbols-outlined text-[12px] text-yellow-400 fill-current">star</span>
                                    <span class="text-[10px] font-bold">4.9</span>
                                </div>
                            </div>
                        </div>
                        <div class="mb-4">
                            <div class="flex justify-between text-[10px] font-bold uppercase text-slate-400 mb-1.5">
                                <span>Daily Workload</span>
                                <span>4 / 5 Tasks</span>
                            </div>
                            <div class="w-full h-1.5 bg-slate-100 dark:bg-slate-800 rounded-full overflow-hidden">
                                <div class="h-full bg-primary rounded-full" style="width: 80%"></div>
                            </div>
                        </div>
                        <button class="w-full py-2 bg-primary/10 hover:bg-primary text-primary hover:text-white transition-colors text-xs font-bold rounded-lg flex items-center justify-center gap-2">
                            <span class="material-symbols-outlined text-sm">add_task</span>
                            Assign Task
                        </button>
                    </div>
                    <!-- Staff Card 2 -->
                    <div class="p-4 rounded-xl border border-slate-100 dark:border-slate-800 bg-white dark:bg-slate-900 flex flex-col hover:shadow-md transition-shadow">
                        <div class="flex gap-4 mb-4">
                            <img class="w-14 h-14 rounded-lg object-cover" data-alt="Staff member David maintenance" src="https://lh3.googleusercontent.com/aida-public/AB6AXuB0Dy2jpqD20cnMKc60ZCbqYHjXY1A836Ct_UtfnzJvD_-Ne3QAcfb0lwfxg8miL6OIALwIN5scdlV_JtSYBM5JW04aCcT3MmxzRPeMvgRhBSDANM8cw99D_lAxpd_b91g3If9mNVLF7OOW2abS_aTGVySoHHwd-zX9mwBFom2kh6iD94-UMgN44WJv6Up9juaa4KYXgeyLn6lAcdfXPE5LoRqzVrOFqskhBL6B0p7ZqkSGIKzwL33uYMVMUj2914v4GwYil3m4U74"/>
                            <div class="flex-1">
                                <h5 class="font-bold text-sm">David Chen</h5>
                                <p class="text-xs text-slate-500">Maintenance Tech</p>
                                <div class="flex items-center gap-1 mt-1">
                                    <span class="material-symbols-outlined text-[12px] text-yellow-400 fill-current">star</span>
                                    <span class="text-[10px] font-bold">4.7</span>
                                </div>
                            </div>
                        </div>
                        <div class="mb-4">
                            <div class="flex justify-between text-[10px] font-bold uppercase text-slate-400 mb-1.5">
                                <span>Daily Workload</span>
                                <span>1 / 5 Tasks</span>
                            </div>
                            <div class="w-full h-1.5 bg-slate-100 dark:bg-slate-800 rounded-full overflow-hidden">
                                <div class="h-full bg-primary rounded-full" style="width: 20%"></div>
                            </div>
                        </div>
                        <button class="w-full py-2 bg-primary/10 hover:bg-primary text-primary hover:text-white transition-colors text-xs font-bold rounded-lg flex items-center justify-center gap-2">
                            <span class="material-symbols-outlined text-sm">add_task</span>
                            Assign Task
                        </button>
                    </div>
                    <!-- Staff Card 3 -->
                    <div class="p-4 rounded-xl border border-slate-100 dark:border-slate-800 bg-white dark:bg-slate-900 flex flex-col hover:shadow-md transition-shadow">
                        <div class="flex gap-4 mb-4">
                            <img class="w-14 h-14 rounded-lg object-cover" data-alt="Staff member Sarah housekeeping" src="https://lh3.googleusercontent.com/aida-public/AB6AXuD1uxjga277mdGD97pihV_DVcATe-K_2-BH8_ASA41hKcFRbTRhLOfkKKtsjfSMnCTvQV_wV3ArCAJWOwOotL_CFRRZXnO6N0dmU6_d-LFjJtsUdK4mmFjWOT904rLtt_JscgVkpwhoSEXxpXIxpyhWWZg35jrIrg6X3naZadSO4xqnkOWCKiggcT6aQDGsatsGrSYbrnkuasihqZ5gUDc4FtcesNrFe_eIOFH1QPddLxyNmthAvxcnLAefFB5ssKwmKYo0jLUVaQc"/>
                            <div class="flex-1">
                                <h5 class="font-bold text-sm">Sarah Jenkins</h5>
                                <p class="text-xs text-slate-500">Housekeeping</p>
                                <div class="flex items-center gap-1 mt-1">
                                    <span class="material-symbols-outlined text-[12px] text-yellow-400 fill-current">star</span>
                                    <span class="text-[10px] font-bold">4.8</span>
                                </div>
                            </div>
                        </div>
                        <div class="mb-4">
                            <div class="flex justify-between text-[10px] font-bold uppercase text-slate-400 mb-1.5">
                                <span>Daily Workload</span>
                                <span>2 / 5 Tasks</span>
                            </div>
                            <div class="w-full h-1.5 bg-slate-100 dark:bg-slate-800 rounded-full overflow-hidden">
                                <div class="h-full bg-primary rounded-full" style="width: 40%"></div>
                            </div>
                        </div>
                        <button class="w-full py-2 bg-primary/10 hover:bg-primary text-primary hover:text-white transition-colors text-xs font-bold rounded-lg flex items-center justify-center gap-2">
                            <span class="material-symbols-outlined text-sm">add_task</span>
                            Assign Task
                        </button>
                    </div>
                    <!-- Staff Card 4 -->
                    <div class="p-4 rounded-xl border border-slate-100 dark:border-slate-800 bg-white dark:bg-slate-900 flex flex-col hover:shadow-md transition-shadow">
                        <div class="flex gap-4 mb-4">
                            <img class="w-14 h-14 rounded-lg object-cover" data-alt="Staff member Robert maintenance" src="https://lh3.googleusercontent.com/aida-public/AB6AXuAyqwjlr--1rNFgCZWo1aYD7CsL7epXmXRYG0H3HV0_SqERWKMvh80f_cXc6NQ8tNLOfZVur2NE_Q506HT1j2Bd0oRftzgpPZ43gE52wk1WTKSPl-IYHfuhEnP4Bev06NQtRcfiyMmFZcK6UAzKcNB6rGG848UIS_ZCVAJ-FQP1K5t4rpsus9YCtOsQjM3Uu_0HHugv7gdyrzzaWghzDwjNSv7_9UsfBjGT3pMnaQcCbQLcic0a5Dca7-I0V1cRMFkyaVcgJhCFPo0"/>
                            <div class="flex-1">
                                <h5 class="font-bold text-sm">Robert Wilson</h5>
                                <p class="text-xs text-slate-500">Maintenance Lead</p>
                                <div class="flex items-center gap-1 mt-1">
                                    <span class="material-symbols-outlined text-[12px] text-yellow-400 fill-current">star</span>
                                    <span class="text-[10px] font-bold">4.9</span>
                                </div>
                            </div>
                        </div>
                        <div class="mb-4">
                            <div class="flex justify-between text-[10px] font-bold uppercase text-slate-400 mb-1.5">
                                <span>Daily Workload</span>
                                <span>5 / 5 Tasks</span>
                            </div>
                            <div class="w-full h-1.5 bg-slate-100 dark:bg-slate-800 rounded-full overflow-hidden">
                                <div class="h-full bg-slate-400 rounded-full" style="width: 100%"></div>
                            </div>
                        </div>
                        <button class="w-full py-2 bg-slate-100 dark:bg-slate-800 text-slate-400 cursor-not-allowed text-xs font-bold rounded-lg flex items-center justify-center gap-2" disabled>
                            <span class="material-symbols-outlined text-sm">block</span>
                            Fully Booked
                        </button>
                    </div>
                </div>
            </div>
            <div class="p-4 bg-slate-50 dark:bg-slate-800/50 border-t border-slate-200 dark:border-slate-800">
                <div class="flex items-center justify-between text-xs text-slate-500">
                    <p>Showing 12 of 24 staff members</p>
                    <div class="flex gap-2">
                        <button class="w-8 h-8 flex items-center justify-center border border-slate-200 dark:border-slate-700 rounded bg-white dark:bg-slate-800">
                            <span class="material-symbols-outlined text-sm">chevron_left</span>
                        </button>
                        <button class="w-8 h-8 flex items-center justify-center border border-slate-200 dark:border-slate-700 rounded bg-white dark:bg-slate-800">
                            <span class="material-symbols-outlined text-sm">chevron_right</span>
                        </button>
                    </div>
                </div>
            </div>
        </section>
    </div>

    @include('housekeeping._task-details-modal')
</main>
@endsection
