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
        <a href="{{ route('guests.create') }}" class="inline-flex items-center justify-center px-5 py-3 text-sm font-bold text-white transition-all duration-200 bg-primary rounded-xl hover:bg-primary/90 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary/50 shadow-lg shadow-primary/20">
            <span class="material-symbols-outlined text-xl">person_add</span>
            Add Guest
        </a>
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
                    @forelse ($guests as $guest)
                        <tr x-show="matches('{{ $guest->full_name }}', '{{ $guest->loyalty_member ? 'Gold' : '' }}')" x-transition.opacity class="hover:bg-stone-50/50 dark:hover:bg-stone-800/20 transition-all">
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-4">
                                    <div class="size-11 rounded-xl bg-primary/10 flex items-center justify-center text-primary font-black uppercase text-xs shadow-sm">{{ substr($guest->full_name, 0, 2) }}</div>
                                    <a href="{{ route('guests.show', $guest) }}" class="group/guest">
                                        <div class="text-sm font-bold text-text-main dark:text-text-light group-hover:text-primary transition-colors">{{ $guest->full_name }}</div>
                                    </a>
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <div class="text-[13px] font-bold text-text-main dark:text-text-light">{{ $guest->email }}</div>
                                <div class="text-[10px] text-text-sub font-black uppercase tracking-widest">{{ $guest->phone_number }}</div>
                            </td>
                            <td class="px-6 py-4 text-center">
                                <span class="text-sm font-black text-text-main dark:text-text-light bg-stone-100 dark:bg-stone-800 px-2 py-1 rounded-lg">{{ $guest->bookings->count() }}</span>
                            </td>
                            <td class="px-6 py-4">
                                @if ($guest->loyalty_member)
                                <div class="flex flex-col gap-1.5">
                                    <span class="text-[10px] font-black text-primary uppercase tracking-[0.1em]">Gold Member</span>
                                    <div class="w-24 bg-stone-100 dark:bg-stone-800 rounded-full h-1.5 overflow-hidden">
                                        <div class="bg-primary h-full rounded-full" style="width: 75%"></div>
                                    </div>
                                </div>
                                @else
                                 <span class="text-xs text-text-sub">Not a member</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-right">
                                <a href="{{ route('guests.edit', $guest) }}" class="px-4 py-2 rounded-lg border border-primary/30 text-slate-700 dark:text-slate-200 font-semibold hover:bg-primary/5 transition-colors">
                                    Edit
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-12 text-text-sub">No guests found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="bg-surface-light dark:bg-surface-dark px-6 py-3 border-t border-stone-100 dark:border-stone-800">
            {{ $guests->links() }}
        </div>
    </x-card>
</div>
@endsection
