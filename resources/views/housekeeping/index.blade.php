@extends('layouts.app')

@section('title', 'Housekeeping')

@section('content')
<div class="max-w-7xl mx-auto flex flex-col gap-8">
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
    <div class="flex items-center gap-2">
        <x-button variant="primary" class="flex items-center gap-2">
            <span class="material-symbols-outlined text-lg">hotel</span>
            All Rooms
        </x-button>
        <x-button variant="secondary" class="flex items-center gap-2">
            <span class="material-symbols-outlined text-lg">priority_high</span>
            Dirty (5)
        </x-button>
        <x-button variant="secondary" class="flex items-center gap-2">
            <span class="material-symbols-outlined text-lg">autorenew</span>
            In Progress (3)
        </x-button>
        <x-button variant="secondary" class="flex items-center gap-2">
            <span class="material-symbols-outlined text-lg">check</span>
            Clean (12)
        </x-button>
        <x-button variant="secondary" class="flex items-center gap-2">
            <span class="material-symbols-outlined text-lg">build</span>
            Maintenance (2)
        </x-button>
    </div>
    <x-card class="overflow-hidden">
        <table class="min-w-full divide-y divide-stone-100 dark:divide-stone-800">
            <thead class="bg-stone-50 dark:bg-stone-800/50">
                <tr>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-text-sub uppercase tracking-wider">Room Info</th>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-text-sub uppercase tracking-wider">Status</th>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-text-sub uppercase tracking-wider">Priority</th>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-text-sub uppercase tracking-wider">Assigned Staff</th>
                    <th class="px-6 py-4 text-right text-xs font-semibold text-text-sub uppercase tracking-wider">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-stone-100 dark:divide-stone-800">
                <tr>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="font-bold text-text-main dark:text-text-light">304</div>
                        <div class="text-sm text-text-sub">Deluxe Suite</div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="inline-flex items-center gap-1.5 bg-red-100 dark:bg-red-500/10 text-red-600 dark:text-red-400 text-xs font-bold px-2 py-1 rounded-full">
                            <span class="size-2 bg-red-500 rounded-full"></span>
                            Dirty
                        </span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="font-bold text-red-500">! High</span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="flex items-center gap-3">
                            <div class="size-8 rounded-full bg-stone-100 dark:bg-stone-700 flex items-center justify-center text-text-sub">
                                <img src="https://i.pravatar.cc/32?u=sarah" alt="Sarah J." class="rounded-full">
                            </div>
                            <div>
                                <div class="font-bold text-text-main dark:text-text-light">Sarah J.</div>
                                <div class="text-xs text-text-sub">Housekeeping</div>
                            </div>
                        </div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-right">
                        <x-button variant="icon">
                            <span class="material-symbols-outlined text-xl">more_vert</span>
                        </x-button>
                    </td>
                </tr>
                <tr>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="font-bold text-text-main dark:text-text-light">305</div>
                        <div class="text-sm text-text-sub">Standard King</div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="inline-flex items-center gap-1.5 bg-blue-100 dark:bg-blue-500/10 text-blue-600 dark:text-blue-400 text-xs font-bold px-2 py-1 rounded-full">
                            <span class="material-symbols-outlined text-sm">autorenew</span>
                            In Progress
                        </span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="text-text-sub">Normal</span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="flex items-center gap-3">
                            <div class="size-8 rounded-full bg-stone-100 dark:bg-stone-700 flex items-center justify-center text-text-sub">
                                <img src="https://i.pravatar.cc/32?u=mike" alt="Mike R." class="rounded-full">
                            </div>
                            <div>
                                <div class="font-bold text-text-main dark:text-text-light">Mike R.</div>
                                <div class="text-xs text-text-sub">Housekeeping</div>
                            </div>
                        </div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-right">
                        <x-button variant="icon">
                            <span class="material-symbols-outlined text-xl">more_vert</span>
                        </x-button>
                    </td>
                </tr>
                <tr>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="font-bold text-text-main dark:text-text-light">306</div>
                        <div class="text-sm text-text-sub">Standard Queen</div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="inline-flex items-center gap-1.5 bg-green-100 dark:bg-green-500/10 text-green-600 dark:text-green-400 text-xs font-bold px-2 py-1 rounded-full">
                            <span class="material-symbols-outlined text-sm">check</span>
                            Clean
                        </span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="text-text-sub">Low</span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="text-text-sub italic">Unassigned</span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-right">
                        <x-button variant="icon">
                            <span class="material-symbols-outlined text-xl">more_vert</span>
                        </x-button>
                    </td>
                </tr>
                <tr>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="font-bold text-text-main dark:text-text-light">401</div>
                        <div class="text-sm text-text-sub">Penthouse</div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="inline-flex items-center gap-1.5 bg-red-100 dark:bg-red-500/10 text-red-600 dark:text-red-400 text-xs font-bold px-2 py-1 rounded-full">
                            <span class="size-2 bg-red-500 rounded-full"></span>
                            Dirty
                        </span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="font-bold text-red-500">! High</span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <x-button variant="link">+ Assign</x-button>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-right">
                        <x-button variant="icon">
                            <span class="material-symbols-outlined text-xl">more_vert</span>
                        </x-button>
                    </td>
                </tr>
                <tr>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="font-bold text-text-main dark:text-text-light">402</div>
                        <div class="text-sm text-text-sub">Double</div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="inline-flex items-center gap-1.5 bg-yellow-100 dark:bg-yellow-500/10 text-yellow-600 dark:text-yellow-400 text-xs font-bold px-2 py-1 rounded-full">
                            <span class="material-symbols-outlined text-sm">build</span>
                            Maintenance
                        </span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="text-text-sub">Normal</span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="flex items-center gap-3">
                            <div class="size-8 rounded-full bg-stone-100 dark:bg-stone-700 flex items-center justify-center text-text-sub">
                                <img src="https://i.pravatar.cc/32?u=alex" alt="Alex T." class="rounded-full">
                            </div>
                            <div>
                                <div class="font-bold text-text-main dark:text-text-light">Alex T.</div>
                                <div class="text-xs text-text-sub">Technician</div>
                            </div>
                        </div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-right">
                        <x-button variant="icon">
                            <span class="material-symbols-outlined text-xl">more_vert</span>
                        </x-button>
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