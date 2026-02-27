@extends('layouts.app')

@section('title', 'All Bookings')

@section('content')
<div x-data="{ isModalOpen: false }" class="max-w-7xl mx-auto flex flex-col gap-8">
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
            <div class="flex justify-between items-center mb-4">
                <div class="flex items-center gap-4">
                    <div class="relative w-96">
                        <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-text-sub">search</span>
                        <x-input class="pl-10 pr-4 py-2 w-full" placeholder="Search by guest, booking ID, or room..." type="text" />
                    </div>
                    <div class="flex items-center gap-2">
                        <x-button variant="primary">All</x-button>
                        <x-button variant="secondary">Confirmed</x-button>
                        <x-button variant="secondary">Pending</x-button>
                        <x-button variant="secondary">Cancelled</x-button>
                    </div>
                </div>
                <div class="flex items-center gap-4">
                    <x-button variant="secondary">
                        <span class="material-symbols-outlined">filter_list</span>
                        Filters
                    </x-button>
                    <x-button variant="secondary">
                        <span class="material-symbols-outlined">download</span>
                        Export
                    </x-button>
                </div>
            </div>

            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="text-xs text-text-sub border-b border-stone-100 dark:border-stone-800/50">
                        <th class="p-4 font-medium uppercase tracking-wider"><input type="checkbox" class="rounded border-stone-300 text-primary focus:ring-primary/50" /></th>
                        <th class="p-4 font-medium uppercase tracking-wider">Booking ID</th>
                        <th class="p-4 font-medium uppercase tracking-wider">Guest</th>
                        <th class="p-4 font-medium uppercase tracking-wider">Room</th>
                        <th class="p-4 font-medium uppercase tracking-wider">Date</th>
                        <th class="p-4 font-medium uppercase tracking-wider">Amount</th>
                        <th class="p-4 font-medium uppercase tracking-wider">Status</th>
                        <th class="p-4 font-medium uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="text-sm text-text-main dark:text-text-light">
                    @foreach ($bookings as $booking)
                        <tr class="hover:bg-stone-50 dark:hover:bg-stone-800/50 transition-colors cursor-pointer" onclick="window.location='{{ route('bookings.show', $booking) }}'">
                            <td class="p-4"><input type="checkbox" class="rounded border-stone-300 text-primary focus:ring-primary/50" /></td>
                            <td class="p-4 font-medium">#BK-{{ $booking->id }}</td>
                            <td class="p-4 font-medium">
                                <div class="flex items-center gap-3">
                                    <div class="w-8 h-8 rounded-full bg-blue-100 flex items-center justify-center text-blue-500 text-xs font-bold">{{ substr($booking->first_name, 0, 1) }}{{ substr($booking->last_name, 0, 1) }}</div>
                                    <div>
                                        <div>{{ $booking->first_name }} {{ $booking->last_name }}</div>
                                        <div class="text-xs text-text-sub">{{ $booking->adults + $booking->children }} guests</div>
                                    </div>
                                </div>
                            </td>
                            <td class="p-4 text-text-sub">{{ $booking->room_type }}</td>
                            <td class="p-4 text-text-sub">{{ \Carbon\Carbon::parse($booking->check_in_date)->format('M d, Y') }} to {{ \Carbon\Carbon::parse($booking->check_out_date)->format('M d, Y') }}</td>
                            <td class="p-4 font-medium">${{ number_format($booking->total_cost, 2) }}</td>
                            <td class="p-4">
                                <span @class([
                                    'px-2 py-1 rounded-full text-xs font-semibold',
                                    'bg-green-100 dark:bg-green-900/30 text-green-600 dark:text-green-400' => $booking->status === 'confirmed',
                                    'bg-yellow-100 dark:bg-yellow-900/30 text-yellow-600 dark:text-yellow-400' => $booking->status === 'pending',
                                    'bg-red-100 dark:bg-red-900/30 text-red-600 dark:text-red-400' => $booking->status === 'cancelled',
                                ])>
                                    {{ ucfirst($booking->status) }}
                                </span>
                            </td>
                            <td class="p-4 text-text-sub"><span class="material-symbols-outlined">more_horiz</span></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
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
