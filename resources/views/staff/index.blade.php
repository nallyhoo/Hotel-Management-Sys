@extends('layouts.app')

@section('title', 'Staff Directory')

@section('content')
    <div x-data="{ showModal: false }">
        <div class="bg-white dark:bg-surface-dark rounded-xl shadow-md p-6">
            <!-- Header -->
            <div class="flex flex-wrap items-center justify-between gap-4 mb-6">
                <div>
                    <h1 class="text-2xl font-bold text-text-main dark:text-text-light">Staff Directory</h1>
                    <p class="text-text-sub">Manage 124 employees across all departments</p>
                </div>
                <button @click="showModal = true" class="flex items-center justify-center gap-2 h-10 px-4 bg-primary hover:bg-primary/90 text-white text-sm font-bold rounded-lg transition-colors shadow-md shadow-primary/20">
                    <span class="material-symbols-outlined text-[20px]">add</span>
                    <span>Add Employee</span>
                </button>
            </div>

            <!-- Filters -->
            <div class="flex flex-wrap items-center justify-between gap-4 mb-6">
                <div class="relative w-full md:w-auto">
                    <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-text-sub">search</span>
                    <input class="pl-10 pr-4 py-2 w-full md:w-80 rounded-lg bg-white dark:bg-background-dark border border-stone-200 dark:border-stone-700 focus:outline-none focus:ring-2 focus:ring-primary/50 text-sm text-text-main dark:text-text-light placeholder-text-sub" placeholder="Search by name, role, or ID..." type="text" />
                </div>
                <div class="flex gap-2">
                    <button class="px-4 py-2 text-sm font-semibold rounded-lg bg-primary/10 text-primary">All Departments</button>
                    <button class="px-4 py-2 text-sm font-semibold rounded-lg text-text-sub hover:bg-stone-100 dark:hover:bg-stone-800">Reception</button>
                    <button class="px-4 py-2 text-sm font-semibold rounded-lg text-text-sub hover:bg-stone-100 dark:hover:bg-stone-800">Housekeeping</button>
                    <button class="px-4 py-2 text-sm font-semibold rounded-lg text-text-sub hover:bg-stone-100 dark:hover:bg-stone-800">Management</button>
                    <button class="px-4 py-2 text-sm font-semibold rounded-lg text-text-sub hover:bg-stone-100 dark:hover:bg-stone-800">Maintenance</button>
                </div>
            </div>

            <!-- Staff Table -->
            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead class="text-xs font-semibold uppercase text-text-sub border-b border-stone-200 dark:border-stone-700">
                        <tr>
                            <th class="py-3 px-4">Employee</th>
                            <th class="py-3 px-4">Role & Dept</th>
                            <th class="py-3 px-4">Contact Info</th>
                            <th class="py-3 px-4">Status</th>
                            <th class="py-3 px-4 text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-stone-100 dark:divide-stone-800">
                        @foreach (range(1, 5) as $item)
                            <tr class="hover:bg-stone-50 dark:hover:bg-stone-800/50">
                                <td class="py-4 px-4">
                                    <div class="flex items-center gap-3">
                                        <div class="w-10 h-10 rounded-full bg-cover bg-center shrink-0" style="background-image: url('https://i.pravatar.cc/150?img={{ $item }}')"></div>
                                        <div>
                                            <p class="font-bold text-text-main dark:text-text-light">{{ ['John Doe', 'Elena Rodriguez', 'Marcus Thorne', 'Lisa Wang', 'David Kim'][$item - 1] }}</p>
                                            <p class="text-xs text-text-sub">EMP-102{{ $item }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="py-4 px-4">
                                    <p class="font-medium text-text-main dark:text-text-light">{{ ['Head of Reception', 'Floor Supervisor', 'General Manager', 'Concierge Specialist', 'Head Maintenance'][$item - 1] }}</p>
                                    <p class="text-sm text-text-sub">{{ ['Front Desk', 'Housekeeping', 'Management', 'Front Desk', 'Maintenance'][$item - 1] }}</p>
                                </td>
                                <td class="py-4 px-4">
                                    <p class="flex items-center gap-1.5 text-sm text-text-main dark:text-text-light"><span class="material-symbols-outlined text-sm">mail</span> {{ ['john.d@luxestay.com', 'elena.r@luxestay.com', 'm.thorne@luxestay.com', 'l.wang@luxestay.com', 'd.kim@luxestay.com'][$item - 1] }}</p>
                                    <p class="flex items-center gap-1.5 text-sm text-text-sub"><span class="material-symbols-outlined text-sm">call</span> ext. {{ ['101', '305', '001', '115', '401'][$item - 1] }}</p>
                                </td>
                                <td class="py-4 px-4">
                                    @php
                                        $statuses = ['On Duty', 'Off Duty', 'On Duty', 'On Duty', 'On Break'];
                                        $colors = ['green', 'gray', 'green', 'green', 'orange'];
                                    @endphp
                                    <span class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-xs font-medium bg-{{ $colors[$item - 1] }}-100 text-{{ $colors[$item - 1] }}-800 dark:bg-{{ $colors[$item - 1] }}-900/50 dark:text-{{ $colors[$item - 1] }}-300">
                                        <span class="w-2 h-2 rounded-full bg-{{ $colors[$item - 1] }}-500"></span>
                                        {{ $statuses[$item - 1] }}
                                    </span>
                                </td>
                                <td class="py-4 px-4 text-center">
                                    <button class="text-text-sub hover:text-primary transition-colors">
                                        <span class="material-symbols-outlined">more_vert</span>
                                    </button>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Pagination & Summary -->
            <div class="flex flex-wrap items-center justify-between gap-4 mt-6">
                <p class="text-sm text-text-sub">Showing 1 to 5 of 124 employees</p>
                <div class="flex items-center gap-2">
                    <button class="px-3 py-1.5 text-sm font-semibold rounded-lg text-text-sub hover:bg-stone-100 dark:hover:bg-stone-800">Previous</button>
                    <button class="px-3 py-1.5 text-sm font-semibold rounded-lg bg-primary/10 text-primary">1</button>
                    <button class="px-3 py-1.5 text-sm font-semibold rounded-lg text-text-sub hover:bg-stone-100 dark:hover:bg-stone-800">2</button>
                    <button class="px-3 py-1.5 text-sm font-semibold rounded-lg text-text-sub hover:bg-stone-100 dark:hover:bg-stone-800">3</button>
                    <button class="px-3 py-1.5 text-sm font-semibold rounded-lg text-text-sub hover:bg-stone-100 dark:hover:bg-stone-800">Next</button>
                </div>
            </div>
        </div>

        <!-- Summary Cards -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mt-8">
            <div class="bg-white dark:bg-surface-dark rounded-xl shadow-md p-6 flex items-center gap-4">
                <div class="w-14 h-14 rounded-full bg-green-100 dark:bg-green-900/50 flex items-center justify-center">
                    <span class="material-symbols-outlined text-3xl text-green-600 dark:text-green-300">person_check</span>
                </div>
                <div>
                    <p class="text-sm text-text-sub uppercase font-semibold">On Duty Now</p>
                    <p class="text-2xl font-bold text-text-main dark:text-text-light">42 Staff Members</p>
                </div>
            </div>
            <div class="bg-white dark:bg-surface-dark rounded-xl shadow-md p-6 flex items-center gap-4">
                <div class="w-14 h-14 rounded-full bg-orange-100 dark:bg-orange-900/50 flex items-center justify-center">
                    <span class="material-symbols-outlined text-3xl text-orange-600 dark:text-orange-300">groups</span>
                </div>
                <div>
                    <p class="text-sm text-text-sub uppercase font-semibold">Total Headcount</p>
                    <p class="text-2xl font-bold text-text-main dark:text-text-light">124 Employees</p>
                </div>
            </div>
            <div class="bg-white dark:bg-surface-dark rounded-xl shadow-md p-6 flex items-center gap-4">
                <div class="w-14 h-14 rounded-full bg-stone-200 dark:bg-stone-800 flex items-center justify-center">
                    <span class="material-symbols-outlined text-3xl text-stone-600 dark:text-stone-400">person_off</span>
                </div>
                <div>
                    <p class="text-sm text-text-sub uppercase font-semibold">Off-Duty</p>
                    <p class="text-2xl font-bold text-text-main dark:text-text-light">82 Staff Members</p>
                </div>
            </div>
        </div>

        <div x-show="showModal" @click.away="showModal = false">
            @include('staff.create')
        </div>
    </div>
@endsection
