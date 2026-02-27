@extends('layouts.app')

@section('title', 'Guest Directory')

@section('content')
<div class="max-w-7xl mx-auto flex flex-col gap-8" x-data="{ 
    search: '', 
    activeFilter: 'all',
    matches(name, tier) {
        const query = this.search.toLowerCase();
        const mSearch = !query || name.toLowerCase().includes(query);
        const mFilter = this.activeFilter === 'all' || tier.toLowerCase().includes(this.activeFilter.toLowerCase());
        return mSearch && mFilter;
    }
}">
    <div class="flex justify-between items-center">
        <div>
            <h1 class="text-3xl font-bold text-text-main dark:text-text-light">Guest Directory</h1>
            <p class="text-text-sub">Manage guest profiles, history, and loyalty preferences.</p>
        </div>
        <x-button class="shadow-lg shadow-primary/20">
            <span class="material-symbols-outlined text-xl">person_add</span>
            Add Guest
        </x-button>
    </div>
    <div class="flex flex-wrap items-center gap-4">
        <div class="relative flex-1 max-w-lg">
            <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-text-sub">search</span>
            <input
                x-model="search"
                class="pl-10 pr-4 py-3 w-full rounded-2xl bg-white dark:bg-background-dark border border-stone-100 dark:border-stone-800 focus:outline-none focus:ring-2 focus:ring-primary/50 text-sm text-text-main dark:text-text-light placeholder-text-sub shadow-sm transition-all"
                placeholder="Search by name, email..."
                type="text" />
        </div>
        <div class="flex flex-wrap gap-1.5 p-1 bg-stone-100 dark:bg-stone-800 rounded-xl">
            <button @click="activeFilter = 'all'" :class="activeFilter === 'all' ? 'bg-white dark:bg-surface-dark shadow text-primary font-bold' : 'text-text-sub'" class="px-5 py-2 rounded-lg text-xs transition-all font-black uppercase tracking-widest">All</button>
            <button @click="activeFilter = 'gold'" :class="activeFilter === 'gold' ? 'bg-white dark:bg-surface-dark shadow text-primary font-bold' : 'text-text-sub'" class="px-5 py-2 rounded-lg text-xs transition-all font-black uppercase tracking-widest">Gold</button>
            <button @click="activeFilter = 'platinum'" :class="activeFilter === 'platinum' ? 'bg-white dark:bg-surface-dark shadow text-primary font-bold' : 'text-text-sub'" class="px-5 py-2 rounded-lg text-xs transition-all font-black uppercase tracking-widest">Platinum</button>
        </div>
    </div>
    <x-card class="overflow-hidden border-none shadow-xl">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-stone-50 dark:divide-stone-800">
                <thead class="bg-stone-50/50 dark:bg-stone-800/30">
                    <tr>
                        <th class="px-6 py-4 text-left text-[11px] font-black text-text-sub uppercase tracking-[0.2em]">Guest Profile</th>
                        <th class="px-6 py-4 text-left text-[11px] font-black text-text-sub uppercase tracking-[0.2em]">Contact</th>
                        <th class="px-6 py-4 text-center text-[11px] font-black text-text-sub uppercase tracking-[0.2em]">Stays</th>
                        <th class="px-6 py-4 text-left text-[11px] font-black text-text-sub uppercase tracking-[0.2em]">Loyalty</th>
                        <th class="px-6 py-4 text-right text-[11px] font-black text-text-sub uppercase tracking-[0.2em]">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-100 dark:divide-stone-800">
                    <tr x-show="matches('Alice Johnson', 'Gold')" x-transition.opacity class="hover:bg-stone-50/50 dark:hover:bg-stone-800/20 transition-all">
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-4">
                                <div class="size-11 rounded-xl bg-primary/10 flex items-center justify-center text-primary font-black uppercase text-xs shadow-sm">AJ</div>
                                <a href="{{ route('guests.show', 1) }}" class="group/guest">
                                    <div class="text-sm font-bold text-text-main dark:text-text-light group-hover:text-primary transition-colors">Alice Johnson</div>
                                    <div class="text-[10px] font-black text-green-600 bg-green-50 dark:bg-green-950/30 px-2 py-0.5 rounded-full inline-block mt-0.5 uppercase tracking-tighter">Checked In</div>
                                </a>
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            <div class="text-[13px] font-bold text-text-main dark:text-text-light">alice.j@example.com</div>
                            <div class="text-[10px] text-text-sub font-black uppercase tracking-widest">+1 (555) 012-3456</div>
                        </td>
                        <td class="px-6 py-4 text-center">
                            <span class="text-sm font-black text-text-main dark:text-text-light bg-stone-100 dark:bg-stone-800 px-2 py-1 rounded-lg">12</span>
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex flex-col gap-1.5">
                                <span class="text-[10px] font-black text-primary uppercase tracking-[0.1em]">Gold Member</span>
                                <div class="w-24 bg-stone-100 dark:bg-stone-800 rounded-full h-1.5 overflow-hidden">
                                    <div class="bg-primary h-full rounded-full" style="width: 75%"></div>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4 text-right">
                            <button class="size-9 rounded-xl hover:bg-stone-100 dark:hover:bg-stone-800 text-text-sub transition-all"><span class="material-symbols-outlined">more_horiz</span></button>
                        </td>
                    </tr>
                    <tr x-show="matches('Carol White', 'Platinum')" x-transition.opacity class="hover:bg-stone-50/50 dark:hover:bg-stone-800/20 transition-all">
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-4">
                                <div class="size-11 rounded-xl bg-purple-100 dark:bg-purple-900/30 flex items-center justify-center text-purple-600 dark:text-purple-400 font-black uppercase text-xs shadow-sm">CW</div>
                                <div>
                                    <div class="text-sm font-bold text-text-main dark:text-text-light">Carol White</div>
                                    <div class="text-[10px] font-black text-text-sub uppercase tracking-tighter">Platinum Elite</div>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            <div class="text-[13px] font-bold text-text-main dark:text-text-light">carol.w@domain.com</div>
                            <div class="text-[10px] text-text-sub font-black uppercase tracking-widest">+1 (555) 456-7890</div>
                        </td>
                        <td class="px-6 py-4 text-center">
                            <span class="text-sm font-black text-text-main dark:text-text-light bg-stone-100 dark:bg-stone-800 px-2 py-1 rounded-lg">25</span>
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex flex-col gap-1.5">
                                <span class="text-[10px] font-black text-purple-600 dark:text-purple-400 uppercase tracking-[0.1em]">Platinum</span>
                                <div class="w-24 bg-stone-100 dark:bg-stone-800 rounded-full h-1.5 overflow-hidden">
                                    <div class="bg-purple-600 h-full rounded-full" style="width: 90%"></div>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4 text-right">
                            <button class="size-9 rounded-xl hover:bg-stone-100 dark:hover:bg-stone-800 text-text-sub transition-all"><span class="material-symbols-outlined">more_horiz</span></button>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
</div>
<div class="bg-surface-light dark:bg-surface-dark px-6 py-3 border-t border-stone-100 dark:border-stone-800 flex items-center justify-between">
    <span class="text-sm text-text-sub">Showing 1 to 5 of 124 results</span>
    <div class="flex gap-2">
        <x-button variant="secondary" disabled>Previous</x-button>
        <x-button variant="primary">1</x-button>
        <x-button variant="secondary">2</x-button>
        <x-button variant="secondary">3</x-button>
        <span class="px-2 py-1 text-text-sub">...</span>
        <x-button variant="secondary">Next</x-button>
    </div>
</div>
</x-card>
</div>
@endsection