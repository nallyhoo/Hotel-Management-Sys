@extends('layouts.app')

@section('title', 'Guest Directory')

@section('content')
<div class="max-w-7xl mx-auto flex flex-col gap-8">
    <div class="flex justify-between items-center">
        <div>
            <h1 class="text-3xl font-bold text-text-main dark:text-text-light">Guest Directory</h1>
            <p class="text-text-sub">Manage guest profiles, history, and preferences</p>
        </div>
        <x-button>
            <span class="material-symbols-outlined text-xl">person_add</span>
            Add New Guest
        </x-button>
    </div>
    <div class="px-8 pb-6 flex flex-wrap items-center gap-4 shrink-0">
        <x-input type="text" placeholder="Search by name, email, or phone number..." icon="search" class="flex-1 min-w-[300px] max-w-lg" />
        <div class="flex items-center gap-2 overflow-x-auto pb-1 no-scrollbar">
            <x-button variant="primary" class="whitespace-nowrap">All Guests</x-button>
            <x-button variant="secondary" class="whitespace-nowrap">VIP Members</x-button>
            <x-button variant="secondary" class="whitespace-nowrap">Currently In-House</x-button>
            <x-button variant="secondary" class="whitespace-nowrap">Past Guests</x-button>
        </div>
    </div>
    <x-card class="flex-1 flex flex-col overflow-hidden">
        <div class="overflow-auto flex-1">
            <table class="min-w-full divide-y divide-stone-100 dark:divide-stone-800">
                <thead class="bg-stone-50 dark:bg-stone-800/50 sticky top-0 z-10">
                    <tr>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-text-sub uppercase tracking-wider" scope="col">Guest Name</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-text-sub uppercase tracking-wider" scope="col">Contact Info</th>
                        <th class="px-6 py-4 text-center text-xs font-semibold text-text-sub uppercase tracking-wider" scope="col">Stays</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-text-sub uppercase tracking-wider" scope="col">Loyalty Status</th>
                        <th class="px-6 py-4 text-right text-xs font-semibold text-text-sub uppercase tracking-wider" scope="col">Action</th>
                    </tr>
                </thead>
                <tbody class="bg-surface-light dark:bg-surface-dark divide-y divide-stone-100 dark:divide-stone-800">
                    <tr class="bg-orange-50/50 hover:bg-stone-50 dark:hover:bg-stone-800/50 transition-colors cursor-pointer group">
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="flex items-center">
                                <div class="h-10 w-10 rounded-full bg-primary/10 flex items-center justify-center text-primary font-bold text-sm shrink-0">
                                    AJ
                                </div>
                                <div class="ml-4">
                                    <div class="text-sm font-bold text-text-main dark:text-text-light">Alice Johnson</div>
                                    <div class="text-xs text-green-600 bg-green-100 px-2 py-0.5 rounded-full inline-block mt-1 font-medium">Checked In</div>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm text-text-main dark:text-text-light">alice.j@example.com</div>
                            <div class="text-xs text-text-sub">+1 (555) 012-3456</div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-center">
                            <span class="text-sm font-semibold text-text-main dark:text-text-light">12</span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="flex flex-col gap-1">
                                <div class="text-xs font-bold text-primary uppercase tracking-wide">Gold Tier</div>
                                <div class="w-full bg-stone-100 rounded-full h-1.5 max-w-[100px]">
                                    <div class="bg-primary h-1.5 rounded-full" style="width: 75%"></div>
                                </div>
                                <div class="text-[10px] text-text-sub">2,400 pts</div>
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                            <span class="text-primary hover:text-orange-700 material-symbols-outlined">chevron_right</span>
                        </td>
                    </tr>
                    <tr class="hover:bg-stone-50 dark:hover:bg-stone-800/50 transition-colors cursor-pointer">
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="flex items-center">
                                <div class="h-10 w-10 rounded-full bg-stone-100 dark:bg-stone-800 flex items-center justify-center text-text-sub font-bold text-sm shrink-0">
                                    BS
                                </div>
                                <div class="ml-4">
                                    <div class="text-sm font-medium text-text-main dark:text-text-light">Bob Smith</div>
                                    <div class="text-xs text-text-sub mt-1">Last stay: 2 months ago</div>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm text-text-main dark:text-text-light">bob.smith@test.com</div>
                            <div class="text-xs text-text-sub">+1 (555) 987-6543</div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-center">
                            <span class="text-sm font-semibold text-text-main dark:text-text-light">3</span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="px-2.5 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-stone-100 dark:bg-stone-800 text-text-sub">
                                Silver Tier
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                            <span class="text-text-sub hover:text-primary material-symbols-outlined">chevron_right</span>
                        </td>
                    </tr>
                    <tr class="hover:bg-stone-50 dark:hover:bg-stone-800/50 transition-colors cursor-pointer">
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="flex items-center">
                                <div class="h-10 w-10 rounded-full bg-purple-100 flex items-center justify-center text-purple-600 font-bold text-sm shrink-0">
                                    CW
                                </div>
                                <div class="ml-4">
                                    <div class="text-sm font-medium text-text-main dark:text-text-light">Carol White</div>
                                    <div class="text-xs text-text-sub mt-1">Last stay: 1 week ago</div>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm text-text-main dark:text-text-light">carol.w@domain.com</div>
                            <div class="text-xs text-text-sub">+1 (555) 456-7890</div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-center">
                            <span class="text-sm font-semibold text-text-main dark:text-text-light">25</span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="flex flex-col gap-1">
                                <div class="text-xs font-bold text-purple-600 uppercase tracking-wide">Platinum</div>
                                <div class="w-full bg-stone-100 rounded-full h-1.5 max-w-[100px]">
                                    <div class="bg-purple-500 h-1.5 rounded-full" style="width: 90%"></div>
                                </div>
                                <div class="text-[10px] text-text-sub">5,000 pts</div>
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                            <span class="text-text-sub hover:text-primary material-symbols-outlined">chevron_right</span>
                        </td>
                    </tr>
                    <tr class="hover:bg-stone-50 dark:hover:bg-stone-800/50 transition-colors cursor-pointer">
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="flex items-center">
                                <div class="h-10 w-10 rounded-full bg-stone-100 dark:bg-stone-800 flex items-center justify-center text-text-sub font-bold text-sm shrink-0">
                                    DB
                                </div>
                                <div class="ml-4">
                                    <div class="text-sm font-medium text-text-main dark:text-text-light">David Brown</div>
                                    <div class="text-xs text-text-sub mt-1">Last stay: Yesterday</div>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm text-text-main dark:text-text-light">d.brown@site.com</div>
                            <div class="text-xs text-text-sub">+1 (555) 111-2222</div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-center">
                            <span class="text-sm font-semibold text-text-main dark:text-text-light">1</span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="px-2.5 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-stone-100 dark:bg-stone-800 text-text-sub">
                                Member
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                            <span class="text-text-sub hover:text-primary material-symbols-outlined">chevron_right</span>
                        </td>
                    </tr>
                    <tr class="hover:bg-stone-50 dark:hover:bg-stone-800/50 transition-colors cursor-pointer">
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="flex items-center">
                                <div class="h-10 w-10 rounded-full bg-stone-100 dark:bg-stone-800 flex items-center justify-center text-text-sub font-bold text-sm shrink-0">
                                    ED
                                </div>
                                <div class="ml-4">
                                    <div class="text-sm font-medium text-text-main dark:text-text-light">Eve Davis</div>
                                    <div class="text-xs text-green-600 bg-green-100 px-2 py-0.5 rounded-full inline-block mt-1 font-medium">Reserved</div>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm text-text-main dark:text-text-light">eve.d@email.com</div>
                            <div class="text-xs text-text-sub">+1 (555) 333-4444</div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-center">
                            <span class="text-sm font-semibold text-text-main dark:text-text-light">8</span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="flex flex-col gap-1">
                                <div class="text-xs font-bold text-primary uppercase tracking-wide">Gold Tier</div>
                                <div class="w-full bg-stone-100 rounded-full h-1.5 max-w-[100px]">
                                    <div class="bg-primary h-1.5 rounded-full" style="width: 45%"></div>
                                </div>
                                <div class="text-[10px] text-text-sub">1,600 pts</div>
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                            <span class="text-text-sub hover:text-primary material-symbols-outlined">chevron_right</span>
                        </td>
                    </tr>
                </tbody>
            </table>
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