@extends('layouts.app')

@section('content')
<main class="flex-1 flex flex-col min-w-0 overflow-y-auto">
    <div class="p-6">
        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4 mb-6">
            <div>
                <h2 class="text-2xl font-extrabold text-text-main dark:text-text-light">Hotel Operations Roster</h2>
                <p class="text-text-sub">October 16 - October 22, 2026</p>
            </div>
            <div class="flex items-center gap-2 bg-surface-light dark:bg-surface-dark p-1 rounded-xl shadow-sm border border-stone-200 dark:border-stone-700 self-start">
                <x-button variant="secondary" size="sm">
                    <span class="material-symbols-outlined">chevron_left</span>
                </x-button>
                <x-button variant="secondary" size="sm" class="px-4">Today</x-button>
                <x-button variant="secondary" size="sm">
                    <span class="material-symbols-outlined">chevron_right</span>
                </x-button>
                <div class="h-6 w-px bg-stone-200 dark:bg-stone-700 mx-1"></div>
                <select class="border-none bg-transparent text-sm font-bold text-text-main dark:text-text-light focus:ring-0 cursor-pointer">
                    <option>Week View</option>
                    <option>Month View</option>
                    <option>Day View</option>
                </select>
            </div>
        </div>
        <div class="flex gap-4 mb-6 overflow-x-auto scrollbar-hide">
            <x-button variant="primary" class="rounded-full whitespace-nowrap">All Departments</x-button>
            <x-button variant="secondary" class="rounded-full whitespace-nowrap">Front Office</x-button>
            <x-button variant="secondary" class="rounded-full whitespace-nowrap">Housekeeping</x-button>
            <x-button variant="secondary" class="rounded-full whitespace-nowrap">Food & Beverage</x-button>
            <x-button variant="secondary" class="rounded-full whitespace-nowrap">Maintenance</x-button>
        </div>
        <x-card class="overflow-hidden overflow-x-auto">
            <div class="min-w-[1000px]">
                <div class="grid grid-cols-[240px_repeat(7,1fr)] border-b border-stone-100 dark:border-stone-800 bg-stone-50/50 dark:bg-stone-800/20">
                    <div class="p-4 font-bold text-text-sub text-xs uppercase tracking-wider border-r border-stone-100 dark:border-stone-800">Staff Member</div>
                    <div class="p-4 text-center">
                        <div class="text-xs font-bold text-text-sub uppercase">Mon</div>
                        <div class="text-lg font-extrabold text-text-main dark:text-text-light">16</div>
                    </div>
                    <div class="p-4 text-center">
                        <div class="text-xs font-bold text-text-sub uppercase">Tue</div>
                        <div class="text-lg font-extrabold text-text-main dark:text-text-light">17</div>
                    </div>
                    <div class="p-4 text-center">
                        <div class="text-xs font-bold text-text-sub uppercase">Wed</div>
                        <div class="text-lg font-extrabold text-text-main dark:text-text-light">18</div>
                    </div>
                    <div class="p-4 text-center bg-primary/5">
                        <div class="text-xs font-bold text-primary uppercase">Thu</div>
                        <div class="text-lg font-extrabold text-primary">19</div>
                    </div>
                    <div class="p-4 text-center">
                        <div class="text-xs font-bold text-text-sub uppercase">Fri</div>
                        <div class="text-lg font-extrabold text-text-main dark:text-text-light">20</div>
                    </div>
                    <div class="p-4 text-center">
                        <div class="text-xs font-bold text-text-sub uppercase">Sat</div>
                        <div class="text-lg font-extrabold text-text-sub">21</div>
                    </div>
                    <div class="p-4 text-center">
                        <div class="text-xs font-bold text-text-sub uppercase">Sun</div>
                        <div class="text-lg font-extrabold text-text-sub">22</div>
                    </div>
                </div>
                <div class="divide-y divide-stone-100 dark:divide-stone-800">
                    <div class="grid grid-cols-[240px_repeat(7,1fr)] hover:bg-stone-50/50 dark:hover:bg-stone-800/20 transition-colors">
                        <a href="{{ route('staff.show', 1) }}" class="p-4 flex items-center gap-3 border-r border-stone-100 dark:border-stone-800 group/staff">
                            <div class="size-9 rounded-full bg-cover" style='background-image: url("https://lh3.googleusercontent.com/aida-public/AB6AXuDkQKsnIQ98LMBCSBbUedjthzLFKch94vcWJWbz3o_wiwTM1EDOEeoNHMccr2po55cgLYmd8-BLVYDFWWqtzNq0LJ8eLJnO47iFFUV1wC82FmK-mO4KAOQx5aB5Te3ZN1RXSy-tEin5gOPY6kvNxS2C6imzt7XhoMYpus7rzRj_EedL-6AVhhfmGvp5zaOdotpz234r6E3S_uFZWykLLTjZma3I6K2a6skeqMx13BleLORHdLF_8r258ZaG403iSuggP0pKrw_hL0Q");'></div>
                            <div>
                                <p class="text-sm font-bold text-text-main dark:text-text-light group-hover/staff:text-primary transition-colors">Sarah Miller</p>
                                <p class="text-xs text-text-sub">Front Desk Manager</p>
                            </div>
                        </a>
                        <div class="p-2 border-r border-stone-100 dark:border-stone-800">
                            <div class="h-full w-full bg-primary/10 border-l-4 border-primary p-2 rounded flex flex-col justify-between">
                                <span class="text-[10px] font-bold text-primary uppercase">Day Shift</span>
                                <span class="text-[11px] font-semibold text-text-main dark:text-text-light">08:00 - 16:00</span>
                            </div>
                        </div>
                        <div class="p-2 border-r border-stone-100 dark:border-stone-800">
                            <div class="h-full w-full bg-primary/10 border-l-4 border-primary p-2 rounded flex flex-col justify-between">
                                <span class="text-[10px] font-bold text-primary uppercase">Day Shift</span>
                                <span class="text-[11px] font-semibold text-text-main dark:text-text-light">08:00 - 16:00</span>
                            </div>
                        </div>
                        <div class="p-2 border-r border-stone-100 dark:border-stone-800 flex items-center justify-center">
                            <button class="size-8 rounded-full border-2 border-dashed border-stone-200 dark:border-stone-700 flex items-center justify-center text-stone-300 dark:text-stone-600 hover:border-primary hover:text-primary transition-all">
                                <span class="material-symbols-outlined text-sm">add</span>
                            </button>
                        </div>
                        <div class="p-2 border-r border-stone-100 dark:border-stone-800 bg-primary/5">
                            <div class="h-full w-full bg-primary p-2 rounded flex flex-col justify-between shadow-sm">
                                <span class="text-[10px] font-bold text-white uppercase">Double</span>
                                <span class="text-[11px] font-semibold text-white">08:00 - 20:00</span>
                            </div>
                        </div>
                        <div class="p-2 border-r border-stone-100 dark:border-stone-800">
                            <div class="h-full w-full bg-primary/10 border-l-4 border-primary p-2 rounded flex flex-col justify-between">
                                <span class="text-[10px] font-bold text-primary uppercase">Day Shift</span>
                                <span class="text-[11px] font-semibold text-text-main dark:text-text-light">08:00 - 16:00</span>
                            </div>
                        </div>
                        <div class="p-2 border-r border-stone-100 dark:border-stone-800"></div>
                        <div class="p-2"></div>
                    </div>
                    <div class="grid grid-cols-[240px_repeat(7,1fr)] hover:bg-stone-50/50 dark:hover:bg-stone-800/20 transition-colors">
                        <a href="{{ route('staff.show', 1) }}" class="p-4 flex items-center gap-3 border-r border-stone-100 dark:border-stone-800 group/staff">
                            <div class="size-9 rounded-full bg-cover" style='background-image: url("https://lh3.googleusercontent.com/aida-public/AB6AXuDJ3cyfoHUEQ-ta_tXNKdcnJbuoqo1lxn2g8N-9V8zvycKJMEF30gFjzaex7I17diXzaSzvFUmoBNDmt8Y-TpvosRzt4uG20bsAxaKzmM6IF7LNHiqV0EeoCEm0gHB8RfccRnkzNmfXBD0qIR-Kiys_vFushCAX-TJOIzNZpUCITOUvNEX9fFBVR6lGIlgbd55PyPNGl7bR3bmbtSECvZ3FsHnLgDGPc8iQ2_sJez3Wcdsl-ma0ZMMWuMAueO8DdV0WaQv3u6u4mow");'></div>
                            <div>
                                <p class="text-sm font-bold text-text-main dark:text-text-light group-hover/staff:text-primary transition-colors">James Wilson</p>
                                <p class="text-xs text-text-sub">Executive Concierge</p>
                            </div>
                        </a>
                        <div class="p-2 border-r border-stone-100 dark:border-stone-800 flex items-center justify-center">
                            <button class="size-8 rounded-full border-2 border-dashed border-stone-200 dark:border-stone-700 flex items-center justify-center text-stone-300 dark:text-stone-600 hover:border-primary hover:text-primary transition-all">
                                <span class="material-symbols-outlined text-sm">add</span>
                            </button>
                        </div>
                        <div class="p-2 border-r border-stone-100 dark:border-stone-800">
                            <div class="h-full w-full bg-slate-800 border-l-4 border-slate-900 p-2 rounded flex flex-col justify-between">
                                <span class="text-[10px] font-bold text-slate-400 uppercase">Night</span>
                                <span class="text-[11px] font-semibold text-white">22:00 - 06:00</span>
                            </div>
                        </div>
                        <div class="p-2 border-r border-stone-100 dark:border-stone-800">
                            <div class="h-full w-full bg-slate-800 border-l-4 border-slate-900 p-2 rounded flex flex-col justify-between">
                                <span class="text-[10px] font-bold text-slate-400 uppercase">Night</span>
                                <span class="text-[11px] font-semibold text-white">22:00 - 06:00</span>
                            </div>
                        </div>
                        <div class="p-2 border-r border-stone-100 dark:border-stone-800 bg-primary/5">
                            <div class="h-full w-full bg-slate-800 border-l-4 border-slate-900 p-2 rounded flex flex-col justify-between">
                                <span class="text-[10px] font-bold text-slate-400 uppercase">Night</span>
                                <span class="text-[11px] font-semibold text-white">22:00 - 06:00</span>
                            </div>
                        </div>
                        <div class="p-2 border-r border-stone-100 dark:border-stone-800">
                            <div class="h-full w-full bg-slate-800 border-l-4 border-slate-900 p-2 rounded flex flex-col justify-between">
                                <span class="text-[10px] font-bold text-slate-400 uppercase">Night</span>
                                <span class="text-[11px] font-semibold text-white">22:00 - 06:00</span>
                            </div>
                        </div>
                        <div class="p-2 border-r border-stone-100 dark:border-stone-800"></div>
                        <div class="p-2"></div>
                    </div>
                    <div class="grid grid-cols-[240px_repeat(7,1fr)] hover:bg-stone-50/50 dark:hover:bg-stone-800/20 transition-colors">
                        <a href="{{ route('staff.show', 1) }}" class="p-4 flex items-center gap-3 border-r border-stone-100 dark:border-stone-800 group/staff">
                            <div class="size-9 rounded-full bg-cover" style='background-image: url("https://lh3.googleusercontent.com/aida-public/AB6AXuA_PUguqeuFqKfRXx_zKPAcFXyBtIj_zCjj1Y2r8l5LYOv9TtSlNhNbymepK-eJRxu_miUwYWfnrMO5H5wFIdm6uxgqs435qe8ufLhyf-2owVXA4FbV5cDIIfyw9d8AvVCeo2rb5eLqcOwsIzvLlbBhxBdt7-lFvaKIhzwBrMWLPhERzMTqFK6FxD4TZ_uMTyw45NFUI300kEd-l_JpGE8TyFXEeV3JHHD_HeJtHRmCG19fX-C16XPPqvG5d8_uJ8WQVj5pqZMVxws");'></div>
                            <div>
                                <p class="text-sm font-bold text-text-main dark:text-text-light group-hover/staff:text-primary transition-colors">Elena Rodriguez</p>
                                <p class="text-xs text-text-sub">Housekeeping Staff</p>
                            </div>
                        </a>
                        <div class="p-2 border-r border-stone-100 dark:border-stone-800 flex items-center justify-center">
                            <button class="size-8 rounded-full border-2 border-dashed border-stone-200 dark:border-stone-700 flex items-center justify-center text-stone-300 dark:text-stone-600 hover:border-primary hover:text-primary transition-all">
                                <span class="material-symbols-outlined text-sm">add</span>
                            </button>
                        </div>
                        <div class="p-2 border-r border-stone-100 dark:border-stone-800">
                            <div class="h-full w-full bg-orange-100 border-l-4 border-orange-400 p-2 rounded flex flex-col justify-between">
                                <span class="text-[10px] font-bold text-orange-600 uppercase">Evening</span>
                                <span class="text-[11px] font-semibold text-text-main dark:text-text-light">16:00 - 00:00</span>
                            </div>
                        </div>
                        <div class="p-2 border-r border-stone-100 dark:border-stone-800">
                            <div class="h-full w-full bg-orange-100 border-l-4 border-orange-400 p-2 rounded flex flex-col justify-between">
                                <span class="text-[10px] font-bold text-orange-600 uppercase">Evening</span>
                                <span class="text-[11px] font-semibold text-text-main dark:text-text-light">16:00 - 00:00</span>
                            </div>
                        </div>
                        <div class="p-2 border-r border-stone-100 dark:border-stone-800 bg-primary/5">
                            <div class="h-full w-full bg-orange-100 border-l-4 border-orange-400 p-2 rounded flex flex-col justify-between">
                                <span class="text-[10px] font-bold text-orange-600 uppercase">Evening</span>
                                <span class="text-[11px] font-semibold text-text-main dark:text-text-light">16:00 - 00:00</span>
                            </div>
                        </div>
                        <div class="p-2 border-r border-stone-100 dark:border-stone-800">
                            <div class="h-full w-full bg-orange-100 border-l-4 border-orange-400 p-2 rounded flex flex-col justify-between">
                                <span class="text-[10px] font-bold text-orange-600 uppercase">Evening</span>
                                <span class="text-[11px] font-semibold text-text-main dark:text-text-light">16:00 - 00:00</span>
                            </div>
                        </div>
                        <div class="p-2 border-r border-stone-100 dark:border-stone-800">
                            <div class="h-full w-full bg-orange-100 border-l-4 border-orange-400 p-2 rounded flex flex-col justify-between">
                                <span class="text-[10px] font-bold text-orange-600 uppercase">Weekend</span>
                                <span class="text-[11px] font-semibold text-text-main dark:text-text-light">12:00 - 20:00</span>
                            </div>
                        </div>
                        <div class="p-2"></div>
                    </div>
                    <div class="grid grid-cols-[240px_repeat(7,1fr)] hover:bg-stone-50/50 dark:hover:bg-stone-800/20 transition-colors">
                        <a href="{{ route('staff.show', 1) }}" class="p-4 flex items-center gap-3 border-r border-stone-100 dark:border-stone-800 group/staff">
                            <div class="size-9 rounded-full bg-cover" style='background-image: url("https://lh3.googleusercontent.com/aida-public/AB6AXuA_aCCvmmG_OF0iEyadATqOGd9R7MlHNfzVIXksnvgMhQXPIXPne1tUC589C0NmELAxY2Xd6_5MQEcYht6vf22XV4oHzqCxMM7it7mhWvO7NmS_TpB4PZJ2H0Zv_JZyfRrvpJb89pPpNG8q0d5Z1SBPBeY8GSGP3rYtlcd-x9EgdhJlCRP2yWRd0HEOgGiV4BaL8dpshedc9e_qlfAFCsjtFY9o3eIO8lMskwhP4VWb4skVOdj6AMNRt0ukxFsMUklovGU5Fod7aH8");'></div>
                            <div>
                                <p class="text-sm font-bold text-text-main dark:text-text-light group-hover/staff:text-primary transition-colors">Michael Chen</p>
                                <p class="text-xs text-text-sub">F&B Supervisor</p>
                            </div>
                        </a>
                        <div class="p-2 border-r border-stone-100 dark:border-stone-800">
                            <div class="h-full w-full bg-primary/10 border-l-4 border-primary p-2 rounded flex flex-col justify-between">
                                <span class="text-[10px] font-bold text-primary uppercase">Day Shift</span>
                                <span class="text-[11px] font-semibold text-text-main dark:text-text-light">08:00 - 16:00</span>
                            </div>
                        </div>
                        <div class="p-2 border-r border-stone-100 dark:border-stone-800 flex items-center justify-center">
                            <button class="size-8 rounded-full border-2 border-dashed border-stone-200 dark:border-stone-700 flex items-center justify-center text-stone-300 dark:text-stone-600 hover:border-primary hover:text-primary transition-all">
                                <span class="material-symbols-outlined text-sm">add</span>
                            </button>
                        </div>
                        <div class="p-2 border-r border-stone-100 dark:border-stone-800">
                            <div class="h-full w-full bg-primary/10 border-l-4 border-primary p-2 rounded flex flex-col justify-between">
                                <span class="text-[10px] font-bold text-primary uppercase">Day Shift</span>
                                <span class="text-[11px] font-semibold text-text-main dark:text-text-light">08:00 - 16:00</span>
                            </div>
                        </div>
                        <div class="p-2 border-r border-stone-100 dark:border-stone-800 bg-primary/5">
                            <div class="h-full w-full bg-primary/10 border-l-4 border-primary p-2 rounded flex flex-col justify-between">
                                <span class="text-[10px] font-bold text-primary uppercase">Day Shift</span>
                                <span class="text-[11px] font-semibold text-text-main dark:text-text-light">08:00 - 16:00</span>
                            </div>
                        </div>
                        <div class="p-2 border-r border-stone-100 dark:border-stone-800">
                            <div class="h-full w-full bg-primary/10 border-l-4 border-primary p-2 rounded flex flex-col justify-between">
                                <span class="text-[10px] font-bold text-primary uppercase">Day Shift</span>
                                <span class="text-[11px] font-semibold text-text-main dark:text-text-light">08:00 - 16:00</span>
                            </div>
                        </div>
                        <div class="p-2 border-r border-stone-100 dark:border-stone-800"></div>
                        <div class="p-2"></div>
                    </div>
                </div>
            </div>
        </x-card>
        <div class="mt-8 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            <x-card class="p-5 flex items-center gap-4">
                <div class="size-12 rounded-full bg-primary/10 flex items-center justify-center text-primary">
                    <span class="material-symbols-outlined text-3xl">emergency</span>
                </div>
                <div>
                    <p class="text-xs font-bold text-text-sub uppercase tracking-wide">On Duty</p>
                    <p class="text-2xl font-black text-text-main dark:text-text-light">42 Staff</p>
                </div>
            </x-card>
            <x-card class="p-5 flex items-center gap-4">
                <div class="size-12 rounded-full bg-blue-100 flex items-center justify-center text-blue-600">
                    <span class="material-symbols-outlined text-3xl">person_alert</span>
                </div>
                <div>
                    <p class="text-xs font-bold text-text-sub uppercase tracking-wide">Open Slots</p>
                    <p class="text-2xl font-black text-text-main dark:text-text-light">12 Shifts</p>
                </div>
            </x-card>
            <x-card class="p-5 flex items-center gap-4">
                <div class="size-12 rounded-full bg-green-100 flex items-center justify-center text-green-600">
                    <span class="material-symbols-outlined text-3xl">fact_check</span>
                </div>
                <div>
                    <p class="text-xs font-bold text-text-sub uppercase tracking-wide">Confirmed</p>
                    <p class="text-2xl font-black text-text-main dark:text-text-light">94%</p>
                </div>
            </x-card>
            <x-card class="p-5 flex items-center gap-4">
                <div class="size-12 rounded-full bg-red-100 flex items-center justify-center text-red-600">
                    <span class="material-symbols-outlined text-3xl">event_busy</span>
                </div>
                <div>
                    <p class="text-xs font-bold text-text-sub uppercase tracking-wide">Time Off</p>
                    <p class="text-2xl font-black text-text-main dark:text-text-light">4 Requests</p>
                </div>
            </x-card>
        </div>
    </div>
</main>
@endsection