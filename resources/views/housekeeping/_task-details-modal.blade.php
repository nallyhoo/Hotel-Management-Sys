<!-- Task Details Modal -->
<div 
    x-show="showTaskModal" 
    x-transition:enter="transition ease-out duration-300"
    x-transition:enter-start="opacity-0 scale-90"
    x-transition:enter-end="opacity-100 scale-100"
    x-transition:leave="transition ease-in duration-200"
    x-transition:leave-start="opacity-100 scale-100"
    x-transition:leave-end="opacity-0 scale-90"
    class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 p-4"
    style="display: none;"
>
    <div class="bg-white dark:bg-slate-900 w-full max-w-2xl rounded-xl shadow-2xl flex flex-col overflow-hidden max-h-[90vh]" @click.away="showTaskModal = false">
        <!-- Modal Header -->
        <header class="flex items-center justify-between border-b border-slate-100 dark:border-slate-800 px-6 py-4">
            <div class="flex items-center gap-3">
                <div class="size-10 bg-primary/10 text-primary flex items-center justify-center rounded-lg">
                    <span class="material-symbols-outlined">cleaning_services</span>
                </div>
                <div>
                    <h2 class="text-xl font-bold leading-tight">Task #306: Checkout Cleaning</h2>
                    <div class="flex items-center gap-2 mt-0.5">
                        <span class="inline-flex items-center gap-1 rounded-full bg-orange-100 dark:bg-orange-900/30 px-2 py-0.5 text-xs font-semibold text-primary">
                            <span class="material-symbols-outlined text-[14px] font-bold">priority_high</span>
                            High Priority
                        </span>
                        <span class="text-slate-400 dark:text-slate-500 text-xs font-medium">• Room 402</span>
                    </div>
                </div>
            </div>
            <button @click="showTaskModal = false" class="size-10 flex items-center justify-center rounded-full hover:bg-slate-100 dark:hover:bg-slate-800 text-slate-500 transition-colors">
                <span class="material-symbols-outlined">close</span>
            </button>
        </header>

        <!-- Modal Content (Scrollable) -->
        <div class="flex-1 overflow-y-auto p-6 space-y-8">
            <!-- Quick Info Grid -->
            <div class="grid grid-cols-3 gap-4">
                <div class="bg-slate-50 dark:bg-slate-800/50 p-4 rounded-xl border border-slate-100 dark:border-slate-800">
                    <p class="text-slate-500 dark:text-slate-400 text-xs uppercase tracking-wider font-bold mb-1">Room</p>
                    <p class="font-semibold">Deluxe Suite 402</p>
                </div>
                <div class="bg-slate-50 dark:bg-slate-800/50 p-4 rounded-xl border border-slate-100 dark:border-slate-800">
                    <p class="text-slate-500 dark:text-slate-400 text-xs uppercase tracking-wider font-bold mb-1">Due</p>
                    <p class="font-semibold text-primary">in 45m</p>
                </div>
                <div class="bg-slate-50 dark:bg-slate-800/50 p-4 rounded-xl border border-slate-100 dark:border-slate-800">
                    <p class="text-slate-500 dark:text-slate-400 text-xs uppercase tracking-wider font-bold mb-1">Reported</p>
                    <p class="font-semibold">10:15 AM</p>
                </div>
            </div>
            <!-- Sub-tasks Checklist -->
            <div>
                <h3 class="text-sm font-bold text-slate-900 dark:text-slate-100 mb-4 flex items-center gap-2">
                    <span class="material-symbols-outlined text-[18px]">checklist</span>
                    Sub-tasks Checklist
                </h3>
                <div class="space-y-3">
                    <label class="flex items-center gap-3 p-3 bg-white dark:bg-slate-800 border border-slate-100 dark:border-slate-700 rounded-lg cursor-pointer hover:border-primary/50 transition-colors">
                        <input class="w-5 h-5 rounded border-slate-300 text-primary focus:ring-primary" type="checkbox"/>
                        <span class="text-sm font-medium">Change linens and make bed</span>
                    </label>
                    <label class="flex items-center gap-3 p-3 bg-white dark:bg-slate-800 border border-slate-100 dark:border-slate-700 rounded-lg cursor-pointer hover:border-primary/50 transition-colors">
                        <input class="w-5 h-5 rounded border-slate-300 text-primary focus:ring-primary" type="checkbox"/>
                        <span class="text-sm font-medium">Restock minibar and snacks</span>
                    </label>
                    <label class="flex items-center gap-3 p-3 bg-white dark:bg-slate-800 border border-slate-100 dark:border-slate-700 rounded-lg cursor-pointer hover:border-primary/50 transition-colors">
                        <input class="w-5 h-5 rounded border-slate-300 text-primary focus:ring-primary" type="checkbox"/>
                        <span class="text-sm font-medium">Sanitize all high-touch surfaces</span>
                    </label>
                </div>
            </div>
            <!-- Required Equipment -->
            <div>
                <h3 class="text-sm font-bold text-slate-900 dark:text-slate-100 mb-3 flex items-center gap-2">
                    <span class="material-symbols-outlined text-[18px]">inventory_2</span>
                    Required Equipment
                </h3>
                <div class="flex flex-wrap gap-2">
                    <span class="px-3 py-1.5 bg-slate-100 dark:bg-slate-800 rounded-lg text-sm font-medium flex items-center gap-2">
                        <span class="material-symbols-outlined text-[16px]">shopping_cart</span>
                        Cleaning Cart
                    </span>
                    <span class="px-3 py-1.5 bg-slate-100 dark:bg-slate-800 rounded-lg text-sm font-medium flex items-center gap-2">
                        <span class="material-symbols-outlined text-[16px]">vacuum</span>
                        Vacuum Cleaner
                    </span>
                    <span class="px-3 py-1.5 bg-slate-100 dark:bg-slate-800 rounded-lg text-sm font-medium flex items-center gap-2">
                        <span class="material-symbols-outlined text-[16px]">sanitizer</span>
                        Disinfectant Kit
                    </span>
                </div>
            </div>
            <!-- Assigned Staff Selection -->
            <div>
                <h3 class="text-sm font-bold text-slate-900 dark:text-slate-100 mb-3 flex items-center gap-2">
                    <span class="material-symbols-outlined text-[18px]">person_add</span>
                    Assign Staff Member
                </h3>
                <div class="relative group">
                    <select class="w-full appearance-none bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-xl px-4 py-3 pr-10 text-sm font-medium focus:outline-none focus:ring-2 focus:ring-primary/50 transition-all">
                        <option value="">Select a staff member...</option>
                        <option value="1">Maria Gonzalez (Available)</option>
                        <option value="2">James Chen (In Shift)</option>
                        <option value="3">Sarah Miller (Available)</option>
                        <option value="4">Robert Wilson (On Break)</option>
                    </select>
                    <div class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none text-slate-400">
                        <span class="material-symbols-outlined">expand_more</span>
                    </div>
                </div>
                <p class="mt-2 text-xs text-slate-500">Only showing staff members currently clocked in for the morning shift.</p>
            </div>
        </div>

        <!-- Modal Footer -->
        <footer class="border-t border-slate-100 dark:border-slate-800 p-6 flex items-center justify-end gap-3 bg-slate-50/50 dark:bg-slate-900/50">
            <button @click="showTaskModal = false" class="px-6 py-2.5 rounded-xl text-sm font-bold text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800 transition-colors">
                Cancel
            </button>
            <button class="px-8 py-2.5 bg-primary text-white rounded-xl text-sm font-bold hover:shadow-lg hover:shadow-primary/20 transition-all flex items-center gap-2">
                Confirm Assignment
                <span class="material-symbols-outlined text-[18px]">check_circle</span>
            </button>
        </footer>
    </div>
</div>