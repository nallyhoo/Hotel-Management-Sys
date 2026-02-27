@extends('layouts.app')

@section('title', 'Housekeeping')

@section('content')
<div class="max-w-7xl mx-auto flex flex-col gap-8" x-data="{ 
    activeFilter: 'all',
    matches(status) {
        return this.activeFilter === 'all' || this.activeFilter === status;
    }
}">
    <div class="flex justify-between items-center">
        <div>
            <h1 class="text-3xl font-bold text-text-main dark:text-text-light">Housekeeping</h1>
            <p class="text-text-sub">Manage room cleaning schedules, status updates, and staff assignments.</p>
        </div>
        <div class="flex items-center gap-3">
            <x-button variant="secondary">
                <span class="material-symbols-outlined text-lg">download</span>
                Export Report
            </x-button>
            <x-button>
                <span class="material-symbols-outlined text-lg">add</span>
                Assign Staff
            </x-button>
        </div>
    </div>
    <div class="flex flex-wrap items-center gap-2">
        <button
            @click="activeFilter = 'all'"
            :class="activeFilter === 'all' ? 'bg-primary text-white' : 'bg-white dark:bg-surface-dark text-text-sub'"
            class="flex items-center gap-2 px-4 py-2 rounded-xl text-xs font-black uppercase tracking-widest transition-all shadow-sm">
            <span class="material-symbols-outlined text-lg">hotel</span>
            All
        </button>
        <button
            @click="activeFilter = 'dirty'"
            :class="activeFilter === 'dirty' ? 'bg-red-500 text-white' : 'bg-white dark:bg-surface-dark text-text-sub'"
            class="flex items-center gap-2 px-4 py-2 rounded-xl text-xs font-black uppercase tracking-widest transition-all shadow-sm">
            <span class="material-symbols-outlined text-lg">priority_high</span>
            Dirty
        </button>
        <button
            @click="activeFilter = 'in-progress'"
            :class="activeFilter === 'in-progress' ? 'bg-blue-500 text-white' : 'bg-white dark:bg-surface-dark text-text-sub'"
            class="flex items-center gap-2 px-4 py-2 rounded-xl text-xs font-black uppercase tracking-widest transition-all shadow-sm">
            <span class="material-symbols-outlined text-lg">autorenew</span>
            Progress
        </button>
        <button
            @click="activeFilter = 'clean'"
            :class="activeFilter === 'clean' ? 'bg-green-500 text-white' : 'bg-white dark:bg-surface-dark text-text-sub'"
            class="flex items-center gap-2 px-4 py-2 rounded-xl text-xs font-black uppercase tracking-widest transition-all shadow-sm">
            <span class="material-symbols-outlined text-lg">check</span>
            Clean
        </button>
    </div>
    <x-card class="overflow-hidden border-none shadow-xl">
        <table class="min-w-full divide-y divide-stone-50 dark:divide-stone-800">
            <thead class="bg-stone-50/50 dark:bg-stone-800/30">
                <tr>
                    <th class="px-6 py-4 text-left text-[11px] font-black text-text-sub uppercase tracking-[0.2em]">Room Info</th>
                    <th class="px-6 py-4 text-left text-[11px] font-black text-text-sub uppercase tracking-[0.2em]">Status</th>
                    <th class="px-6 py-4 text-left text-[11px] font-black text-text-sub uppercase tracking-[0.2em]">Priority</th>
                    <th class="px-6 py-4 text-left text-[11px] font-black text-text-sub uppercase tracking-[0.2em]">Assignment</th>
                    <th class="px-6 py-4 text-right text-[11px] font-black text-text-sub uppercase tracking-[0.2em]">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-stone-100 dark:divide-stone-800">
                <tr x-show="matches('dirty')" x-transition.opacity class="hover:bg-stone-50/50 dark:hover:bg-stone-800/20">
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="font-bold text-text-main dark:text-text-light text-base">304</div>
                        <div class="text-[10px] font-black text-text-sub uppercase tracking-tighter">Deluxe Suite</div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="inline-flex items-center gap-1.5 bg-red-100 dark:bg-red-500/10 text-red-600 dark:text-red-400 text-[10px] font-black uppercase px-2.5 py-1 rounded-lg">
                            <span class="size-1.5 bg-red-500 rounded-full animate-pulse"></span>
                            Dirty
                        </span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-red-500 font-black text-xs uppercase italic">! High</td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="flex items-center gap-3">
                            <div class="size-9 rounded-xl overflow-hidden shadow-sm">
                                <img src="https://i.pravatar.cc/150?u=sarah" class="size-full object-cover">
                            </div>
                            <div>
                                <div class="font-bold text-text-main dark:text-text-light text-sm">Sarah J.</div>
                                <div class="text-[10px] text-text-sub font-black uppercase">Staff</div>
                            </div>
                        </div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-right">
                        <button class="size-9 rounded-xl hover:bg-primary/10 text-text-sub hover:text-primary transition-all flex items-center justify-center ml-auto">
                            <span class="material-symbols-outlined text-xl">more_horiz</span>
                        </button>
                    </td>
                </tr>
                <tr x-show="matches('in-progress')" x-transition.opacity class="hover:bg-stone-50/50 dark:hover:bg-stone-800/20">
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="font-bold text-text-main dark:text-text-light text-base">305</div>
                        <div class="text-[10px] font-black text-text-sub uppercase tracking-tighter">Standard King</div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="inline-flex items-center gap-1.5 bg-blue-100 dark:bg-blue-500/10 text-blue-600 dark:text-blue-400 text-[10px] font-black uppercase px-2.5 py-1 rounded-lg">
                            <span class="material-symbols-outlined text-xs animate-spin-slow">autorenew</span>
                            In Progress
                        </span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-text-sub font-black text-xs uppercase tracking-tighter">Normal</td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="flex items-center gap-3">
                            <div class="size-9 rounded-xl overflow-hidden shadow-sm">
                                <img src="https://i.pravatar.cc/150?u=mike" class="size-full object-cover">
                            </div>
                            <div>
                                <div class="font-bold text-text-main dark:text-text-light text-sm">Mike R.</div>
                                <div class="text-[10px] text-text-sub font-black uppercase">Staff</div>
                            </div>
                        </div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-right">
                        <button class="size-9 rounded-xl hover:bg-primary/10 text-text-sub hover:text-primary transition-all flex items-center justify-center ml-auto">
                            <span class="material-symbols-outlined text-xl">more_horiz</span>
                        </button>
                    </td>
                </tr>
                <tr x-show="matches('clean')" x-transition.opacity class="hover:bg-stone-50/50 dark:hover:bg-stone-800/20">
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="font-bold text-text-main dark:text-text-light text-base">306</div>
                        <div class="text-[10px] font-black text-text-sub uppercase tracking-tighter">Royal Queen</div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="inline-flex items-center gap-1.5 bg-green-100 dark:bg-green-500/10 text-green-600 dark:text-green-400 text-[10px] font-black uppercase px-2.5 py-1 rounded-lg">
                            <span class="material-symbols-outlined text-xs">check</span>
                            Clean
                        </span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-text-sub font-black text-xs uppercase tracking-tighter">Normal</td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="text-xs font-black text-text-sub uppercase italic tracking-widest opacity-50">Auto-Ready</span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-right">
                        <button class="size-9 rounded-xl hover:bg-primary/10 text-text-sub hover:text-primary transition-all flex items-center justify-center ml-auto">
                            <span class="material-symbols-outlined text-xl">more_horiz</span>
                        </button>
                    </td>
                </tr>
            </tbody>
        </table>
    </x-card>
    <div class="flex items-center justify-between">
        <div class="text-sm text-text-sub">
            Showing <span class="font-bold text-text-main dark:text-text-light">1</span> to <span class="font-bold text-text-main dark:text-text-light">5</span> of <span class="font-bold text-text-main dark:text-text-light">24</span> entries
        </div>
        <div class="flex items-center gap-2">
            <x-button variant="icon" disabled>
                <span class="material-symbols-outlined text-sm">chevron_left</span>
            </x-button>
            <x-button variant="primary" class="w-8 h-8 p-0">1</x-button>
            <x-button variant="secondary" class="w-8 h-8 p-0">2</x-button>
            <x-button variant="secondary" class="w-8 h-8 p-0">3</x-button>
            <x-button variant="icon">
                <span class="material-symbols-outlined text-sm">chevron_right</span>
            </x-button>
        </div>
    </div>
</div>
@endsection