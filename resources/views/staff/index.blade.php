@extends('layouts.app')

@section('title', 'Staff Directory')

@section('content')
<div x-data="{ 
    showModal: false, 
    search: '', 
    activeDept: 'all',
    matches(name, role, dept) {
        const query = this.search.toLowerCase();
        const matchesSearch = !query || name.toLowerCase().includes(query) || role.toLowerCase().includes(query);
        const matchesDept = this.activeDept === 'all' || dept.toLowerCase().includes(this.activeDept.toLowerCase());
        return matchesSearch && matchesDept;
    }
}">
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
                <input
                    x-model="search"
                    class="pl-10 pr-4 py-3 w-full md:w-96 rounded-xl bg-white dark:bg-background-dark border border-stone-200 dark:border-stone-700 focus:outline-none focus:ring-2 focus:ring-primary/50 text-sm text-text-main dark:text-text-light placeholder-text-sub shadow-sm transition-all"
                    placeholder="Search by name, role, or ID..."
                    type="text" />
            </div>
            <div class="flex flex-wrap gap-2">
                <button
                    @click="activeDept = 'all'"
                    :class="activeDept === 'all' ? 'bg-primary text-white' : 'bg-stone-50 dark:bg-stone-800 text-text-sub'"
                    class="px-4 py-2 text-xs font-black uppercase tracking-widest rounded-lg transition-all">All</button>
                <button
                    @click="activeDept = 'Reception'"
                    :class="activeDept === 'Reception' ? 'bg-primary text-white' : 'bg-stone-50 dark:bg-stone-800 text-text-sub'"
                    class="px-4 py-2 text-xs font-black uppercase tracking-widest rounded-lg transition-all">Reception</button>
                <button
                    @click="activeDept = 'Housekeeping'"
                    :class="activeDept === 'Housekeeping' ? 'bg-primary text-white' : 'bg-stone-50 dark:bg-stone-800 text-text-sub'"
                    class="px-4 py-2 text-xs font-black uppercase tracking-widest rounded-lg transition-all">Housekeeping</button>
                <button
                    @click="activeDept = 'Management'"
                    :class="activeDept === 'Management' ? 'bg-primary text-white' : 'bg-stone-50 dark:bg-stone-800 text-text-sub'"
                    class="px-4 py-2 text-xs font-black uppercase tracking-widest rounded-lg transition-all">Management</button>
                <button
                    @click="activeDept = 'Maintenance'"
                    :class="activeDept === 'Maintenance' ? 'bg-primary text-white' : 'bg-stone-50 dark:bg-stone-800 text-text-sub'"
                    class="px-4 py-2 text-xs font-black uppercase tracking-widest rounded-lg transition-all">Maintenance</button>
            </div>
        </div>

        <!-- Staff Table -->
        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead class="text-[11px] font-black uppercase text-text-sub tracking-widest border-b border-stone-100 dark:border-stone-800">
                    <tr>
                        <th class="py-4 px-4">Employee</th>
                        <th class="py-4 px-4">Role & Dept</th>
                        <th class="py-4 px-4">Contact Info</th>
                        <th class="py-4 px-4 text-center">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-50 dark:divide-stone-800/50">
                    @foreach ($users as $staff)
                    <tr x-show="matches('{{ $staff->name }}', '{{ $staff->job_title }}', '{{ $staff->department }}')"
                        x-transition.opacity
                        class="hover:bg-stone-50/50 dark:hover:bg-stone-800/20 group">
                        <td class="py-4 px-4">
                            <div class="flex items-center gap-3">
                                <div class="w-12 h-12 rounded-xl bg-cover bg-center shrink-0 shadow-sm" style="background-image: url('https://i.pravatar.cc/150?u={{ $staff->id }}')"></div>
                                <a href="{{ route('staff.show', $staff->id) }}" class="group/name">
                                    <p class="font-bold text-text-main dark:text-text-light group-hover/name:text-primary transition-colors">{{ $staff->name }}</p>
                                    <p class="text-[10px] font-black text-text-sub uppercase tracking-tighter">{{ $staff->employee_id }}</p>
                                </a>
                            </div>
                        </td>
                        <td class="py-4 px-4">
                            <p class="font-bold text-text-main dark:text-text-light">{{ $staff->job_title }}</p>
                            <span class="inline-block mt-1 px-2 py-0.5 bg-stone-100 dark:bg-stone-800 text-text-sub text-[10px] font-black rounded uppercase tracking-tighter">{{ $staff->department }}</span>
                        </td>
                        <td class="py-4 px-4">
                            <p class="flex items-center gap-1.5 text-sm font-medium text-text-main dark:text-text-light"><span class="material-symbols-outlined text-sm text-primary">mail</span> {{ $staff->professional_email }}</p>
                            <p class="flex items-center gap-1.5 text-[11px] text-text-sub"><span class="material-symbols-outlined text-sm">call</span> {{ $staff->phone }}</p>
                        </td>
                        <td class="py-4 px-4 text-center">
                            <button class="size-9 rounded-lg hover:bg-primary/10 hover:text-primary text-text-sub transition-all flex items-center justify-center mx-auto">
                                <span class="material-symbols-outlined">more_horiz</span>
                            </button>
                        </td>
                    </tr>
                    @endforeach
                    @if($users->isEmpty())
                    @foreach (range(1, 4) as $item)
                    <tr class="opacity-50 grayscale">
                        <td class="py-4 px-4" colspan="5">
                            <div class="text-center text-text-sub italic py-4">Demo Data Placeholder</div>
                        </td>
                    </tr>
                    @endforeach
                    @endif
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

    <!-- Staff Onboarding Link (Replaced Modal for stability) -->
    <div x-show="showModal" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/50 backdrop-blur-sm">
        <div class="bg-white dark:bg-surface-dark rounded-2xl shadow-2xl max-w-lg w-full p-8 text-center" @click.away="showModal = false">
            <div class="w-20 h-20 bg-primary/10 rounded-full flex items-center justify-center mx-auto mb-6 text-primary">
                <span class="material-symbols-outlined text-4xl">person_add</span>
            </div>
            <h3 class="text-2xl font-bold text-text-main dark:text-text-light mb-2">Ready to expand?</h3>
            <p class="text-text-sub mb-8">We'll guide you through the process of onboarding a new member to the Grand Hotel team.</p>
            <div class="flex flex-col gap-3">
                <a href="{{ route('staff.create') }}" class="w-full h-12 flex items-center justify-center bg-primary text-white font-bold rounded-xl shadow-lg shadow-primary/20 hover:bg-primary/90 transition-all">
                    Start Onboarding
                </a>
                <button @click="showModal = false" class="w-full h-12 text-text-sub font-bold hover:text-text-main transition-colors">
                    Maybe Later
                </button>
            </div>
        </div>
    </div>
</div>
@endsection