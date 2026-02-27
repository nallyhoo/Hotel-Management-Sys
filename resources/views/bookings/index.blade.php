@extends('layouts.app')

@section('title', 'All Bookings')

@section('content')
<div x-data="{ 
    search: '', 
    statusFilter: 'all',
    matches(name, type, status) {
        const query = this.search.toLowerCase();
        const mSearch = !query || name.toLowerCase().includes(query) || type.toLowerCase().includes(query);
        const mStatus = this.statusFilter === 'all' || status.toLowerCase() === this.statusFilter.toLowerCase();
        return mSearch && mStatus;
    }
}" class="max-w-7xl mx-auto flex flex-col gap-8">
    <div class="flex justify-between items-center">
        <div>
            <h1 class="text-3xl font-bold text-text-main dark:text-text-light">All Bookings</h1>
            <p class="text-text-sub">Manage and view all reservation details across your property.</p>
        </div>
        <div class="flex items-center gap-4">
            <x-button href="{{ route('bookings.create') }}" variant="primary" size="lg">
                <span class="material-symbols-outlined">add</span>
                Add New Booking
            </x-button>
        </div>
    </div>

    <x-card>
        <div class="p-5">
            <div class="flex flex-wrap justify-between items-center mb-6 gap-4">
                <div class="flex flex-wrap items-center gap-4 flex-1">
                    <div class="relative w-full md:w-96">
                        <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-text-sub">search</span>
                        <input
                            x-model="search"
                            class="pl-10 pr-4 py-2.5 w-full rounded-xl bg-white dark:bg-background-dark border border-stone-100 dark:border-stone-800 focus:outline-none focus:ring-2 focus:ring-primary/50 text-sm text-text-main dark:text-text-light placeholder-text-sub shadow-sm transition-all"
                            placeholder="Guest name, room type..."
                            type="text" />
                    </div>
                    <div class="flex flex-wrap gap-1.5 p-1 bg-stone-100 dark:bg-stone-800 rounded-xl">
                        <button @click="statusFilter = 'all'" :class="statusFilter === 'all' ? 'bg-white dark:bg-surface-dark shadow text-primary font-bold' : 'text-text-sub'" class="px-4 py-1.5 rounded-lg text-xs transition-all">All</button>
                        <button @click="statusFilter = 'confirmed'" :class="statusFilter === 'confirmed' ? 'bg-white dark:bg-surface-dark shadow text-primary font-bold' : 'text-text-sub'" class="px-4 py-1.5 rounded-lg text-xs transition-all">Confirmed</button>
                        <button @click="statusFilter = 'pending'" :class="statusFilter === 'pending' ? 'bg-white dark:bg-surface-dark shadow text-primary font-bold' : 'text-text-sub'" class="px-4 py-1.5 rounded-lg text-xs transition-all">Pending</button>
                    </div>
                </div>
                <div class="flex items-center gap-2">
                    <x-button variant="secondary">
                        <span class="material-symbols-outlined">download</span>
                        Export
                    </x-button>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="text-[11px] uppercase font-black tracking-widest text-text-sub border-b border-stone-50 dark:border-stone-800/50">
                            <th class="p-4"><input type="checkbox" class="rounded-lg border-stone-200 text-primary focus:ring-primary/50" /></th>
                            <th class="p-4">Guest Info</th>
                            <th class="p-4">Room Type</th>
                            <th class="p-4">Schedule</th>
                            <th class="p-4">Amount</th>
                            <th class="p-4">Status</th>
                            <th class="p-4 text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="text-sm">
                        @foreach ($bookings as $booking)
                        <tr x-show="matches('{{ $booking->first_name }} {{ $booking->last_name }}', '{{ $booking->room_type }}', '{{ $booking->status }}')"
                            x-transition.opacity
                            class="hover:bg-stone-50/50 dark:hover:bg-stone-800/20 transition-all border-b border-stone-50/50 dark:border-stone-800/50 cursor-pointer"
                            onclick="window.location='{{ route('bookings.show', $booking) }}'">
                            <td class="p-4"><input type="checkbox" class="rounded-lg border-stone-200 text-primary focus:ring-primary/50" /></td>
                            <td class="p-4">
                                <div class="flex items-center gap-3">
                                    <div class="size-10 rounded-xl bg-primary/10 flex items-center justify-center text-primary font-black uppercase text-xs shadow-sm">{{ substr($booking->first_name, 0, 1) }}{{ substr($booking->last_name, 0, 1) }}</div>
                                    <div>
                                        <div class="font-bold text-text-main dark:text-text-light">{{ $booking->first_name }} {{ $booking->last_name }}</div>
                                        <div class="text-[10px] font-black text-text-sub uppercase tracking-tighter">{{ $booking->adults + $booking->children }} guests</div>
                                    </div>
                                </div>
                            </td>
                            <td class="p-4">
                                <span class="font-bold text-text-main dark:text-text-light">{{ $booking->room_type }}</span>
                            </td>
                            <td class="p-4">
                                <div class="text-xs font-bold text-text-sub">{{ \Carbon\Carbon::parse($booking->check_in_date)->format('M d') }} - {{ \Carbon\Carbon::parse($booking->check_out_date)->format('M d, Y') }}</div>
                            </td>
                            <td class="p-4 font-black text-text-main dark:text-text-light">${{ number_format($booking->total_cost, 0) }}</td>
                            <td class="p-4">
                                <span @class([ 'px-2.5 py-1 rounded-lg text-[10px] font-black uppercase tracking-widest' , 'bg-green-100 text-green-700 dark:bg-green-900/30 dark:text-green-400'=> $booking->status === 'confirmed',
                                    'bg-amber-100 text-amber-700 dark:bg-amber-900/30 dark:text-amber-400' => $booking->status === 'pending',
                                    'bg-red-100 text-red-700 dark:bg-red-900/30 dark:text-red-400' => $booking->status === 'cancelled',
                                    ])>
                                    {{ $booking->status }}
                                </span>
                            </td>
                            <td class="p-4 text-center">
                                <button class="size-9 rounded-xl hover:bg-stone-100 dark:hover:bg-stone-800 text-text-sub transition-all">
                                    <span class="material-symbols-outlined">more_horiz</span>
                                </button>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="flex justify-between items-center mt-4">
                <div class="text-sm text-text-sub">Showing {{ $bookings->firstItem() }} to {{ $bookings->lastItem() }} of {{ $bookings->total() }} results</div>
                <div>
                    {{ $bookings->links() }}
                </div>
            </div>
        </div>
    </x-card>
    @include('bookings.partials._add_booking_modal')
</div>
@endsection