@extends('layouts.app')

@section('title', 'Add New Guest')

@section('content')
<div x-data="{ open: true, step: 1 }">
    <!-- Modal Overlay -->
    <div x-show="open" x-cloak class="fixed inset-0 bg-slate-900/40 backdrop-blur-sm z-10 flex items-center justify-center p-4">
        <!-- Modal Content -->
        <div class="bg-background-light dark:bg-background-dark w-full max-w-2xl rounded-xl shadow-2xl border border-primary/10 flex flex-col overflow-hidden animate-in fade-in zoom-in duration-300">
            <!-- Form Action -->
            <form action="{{ route('guests.store') }}" method="POST">
                @csrf
                <!-- Progress Header -->
                <div class="p-6 border-b border-primary/10 bg-white dark:bg-slate-900/20">
                    <div class="flex justify-between items-center mb-4">
                        <div class="flex items-center gap-2">
                            <span class="material-symbols-outlined text-primary">person_add</span>
                            <h2 class="text-xl font-bold text-slate-900 dark:text-slate-100">Add New Guest</h2>
                        </div>
                        <a href="{{ route('guests.index') }}" class="text-slate-400 hover:text-slate-600 dark:hover:text-slate-200">
                            <span class="material-symbols-outlined">close</span>
                        </a>
                    </div>
                    <!-- Step 1 Header -->
                    <div x-show="step === 1" class="space-y-2">
                        <div class="flex justify-between items-end">
                            <p class="text-slate-900 dark:text-slate-100 text-sm font-medium">Step 1 of 2: Guest Information</p>
                            <p class="text-slate-500 dark:text-slate-400 text-xs font-normal">50% Complete</p>
                        </div>
                        <div class="w-full h-2 bg-primary/10 rounded-full overflow-hidden">
                            <div class="h-full bg-primary rounded-full transition-all duration-500" style="width: 50%;"></div>
                        </div>
                        <p class="text-primary text-xs font-medium">Next: Preferences</p>
                    </div>
                    <!-- Step 2 Header -->
                    <div x-show="step === 2" class="space-y-2" style="display: none;">
                        <div class="flex justify-between items-end">
                            <p class="text-slate-900 dark:text-slate-100 text-sm font-medium">Step 2 of 2: Preferences & Loyalty</p>
                            <p class="text-slate-500 dark:text-slate-400 text-xs font-normal">100% Complete</p>
                        </div>
                        <div class="w-full h-2 bg-primary/10 rounded-full overflow-hidden">
                            <div class="h-full bg-primary rounded-full transition-all duration-500" style="width: 100%;"></div>
                        </div>
                        <p class="text-primary text-xs font-medium">Step 2: Guest Details</p>
                    </div>
                </div>

                <!-- Form Content -->
                <div class="p-8 overflow-y-auto max-h-[70vh]">
                    <!-- Step 1: Guest Information -->
                    <div x-show="step === 1">
                        <div class="mb-6">
                            <h3 class="text-2xl font-bold text-slate-900 dark:text-slate-100 mb-1">Guest Information</h3>
                            <p class="text-slate-500 dark:text-slate-400 text-sm">Please provide the essential identification details for the registration.</p>
                        </div>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- Full Name -->
                            <div class="md:col-span-2">
                                <label for="full_name" class="block text-sm font-semibold text-slate-900 dark:text-slate-100 mb-2">Full Name</label>
                                <div class="relative">
                                    <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-xl">person</span>
                                    <input id="full_name" name="full_name" class="w-full pl-10 pr-4 py-3 rounded-lg border border-primary/20 bg-white dark:bg-slate-800 text-slate-900 dark:text-slate-100 focus:ring-2 focus:ring-primary/30 focus:border-primary outline-none transition-all" placeholder="e.g. Johnathan Doe" type="text" required>
                                </div>
                            </div>
                            <!-- Email Address -->
                            <div>
                                <label for="email" class="block text-sm font-semibold text-slate-900 dark:text-slate-100 mb-2">Email Address</label>
                                <div class="relative">
                                    <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-xl">mail</span>
                                    <input id="email" name="email" class="w-full pl-10 pr-4 py-3 rounded-lg border border-primary/20 bg-white dark:bg-slate-800 text-slate-900 dark:text-slate-100 focus:ring-2 focus:ring-primary/30 focus:border-primary outline-none transition-all" placeholder="john.doe@example.com" type="email" required>
                                </div>
                            </div>
                            <!-- Phone Number -->
                            <div>
                                <label for="phone_number" class="block text-sm font-semibold text-slate-900 dark:text-slate-100 mb-2">Phone Number</label>
                                <div class="relative">
                                    <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-xl">call</span>
                                    <input id="phone_number" name="phone_number" class="w-full pl-10 pr-4 py-3 rounded-lg border border-primary/20 bg-white dark:bg-slate-800 text-slate-900 dark:text-slate-100 focus:ring-2 focus:ring-primary/30 focus:border-primary outline-none transition-all" placeholder="+1 (555) 000-0000" type="tel" required>
                                </div>
                            </div>
                            <!-- Date of Birth -->
                            <div>
                                <label for="dob" class="block text-sm font-semibold text-slate-900 dark:text-slate-100 mb-2">Date of Birth</label>
                                <div class="relative">
                                    <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-xl">calendar_today</span>
                                    <input id="dob" name="date_of_birth" class="w-full pl-10 pr-4 py-3 rounded-lg border border-primary/20 bg-white dark:bg-slate-800 text-slate-900 dark:text-slate-100 focus:ring-2 focus:ring-primary/30 focus:border-primary outline-none transition-all appearance-none" type="date">
                                </div>
                            </div>
                            <!-- Gender -->
                            <div>
                                <label for="gender" class="block text-sm font-semibold text-slate-900 dark:text-slate-100 mb-2">Gender</label>
                                <div class="relative">
                                    <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-xl">wc</span>
                                    <select id="gender" name="gender" class="w-full pl-10 pr-4 py-3 rounded-lg border border-primary/20 bg-white dark:bg-slate-800 text-slate-900 dark:text-slate-100 focus:ring-2 focus:ring-primary/30 focus:border-primary outline-none transition-all appearance-none">
                                        <option disabled selected value="">Select gender</option>
                                        <option value="male">Male</option>
                                        <option value="female">Female</option>
                                        <option value="other">Other</option>
                                        <option value="prefer-not-to-say">Prefer not to say</option>
                                    </select>
                                    <span class="material-symbols-outlined absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 pointer-events-none">expand_more</span>
                                </div>
                            </div>
                            <!-- ID / Passport Number -->
                            <div class="md:col-span-2">
                                <label for="id_number" class="block text-sm font-semibold text-slate-900 dark:text-slate-100 mb-2">ID/Passport Number</label>
                                <div class="relative">
                                    <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-xl">badge</span>
                                    <input id="id_number" name="id_number" class="w-full pl-10 pr-4 py-3 rounded-lg border border-primary/20 bg-white dark:bg-slate-800 text-slate-900 dark:text-slate-100 focus:ring-2 focus:ring-primary/30 focus:border-primary outline-none transition-all" placeholder="Enter ID or Passport Number" type="text">
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- Step 2: Preferences & Loyalty -->
                    <div x-show="step === 2" style="display: none;">
                         <div class="mb-6">
                            <h3 class="text-2xl font-bold text-slate-900 dark:text-slate-100 mb-1">Preferences & Loyalty</h3>
                            <p class="text-slate-500 dark:text-slate-400 text-sm">Add guest preferences for a personalized experience.</p>
                        </div>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                             <!-- Dietary Requirements -->
                            <div class="md:col-span-2">
                                <label for="dietary_requirements" class="block text-sm font-semibold text-slate-900 dark:text-slate-100 mb-2">Dietary Requirements</label>
                                <textarea id="dietary_requirements" name="dietary_requirements" rows="3" class="w-full px-4 py-3 rounded-lg border border-primary/20 bg-white dark:bg-slate-800 text-slate-900 dark:text-slate-100 focus:ring-2 focus:ring-primary/30 focus:border-primary outline-none transition-all" placeholder="Allergies, intolerances, or preferences..."></textarea>
                            </div>
                             <!-- Pillow Preferences -->
                            <div>
                                <label for="pillow_preferences" class="block text-sm font-semibold text-slate-900 dark:text-slate-100 mb-2">Pillow Preferences</label>
                                <select id="pillow_preferences" name="pillow_preferences" class="w-full px-4 py-3 rounded-lg border border-primary/20 bg-white dark:bg-slate-800 text-slate-900 dark:text-slate-100 focus:ring-2 focus:ring-primary/30 focus:border-primary outline-none transition-all appearance-none">
                                    <option disabled selected value="">Select pillow type</option>
                                    <option value="feather">Feather</option>
                                    <option value="memory-foam">Memory Foam</option>
                                    <option value="synthetic">Synthetic</option>
                                </select>
                                <p class="text-xs text-slate-500 mt-1">This will be noted for future stays.</p>
                            </div>
                        </div>
                        <div class="mt-6">
                            <label for="special_occasions" class="block text-sm font-semibold text-slate-900 dark:text-slate-100 mb-2">Special Occasions / Notes</label>
                             <textarea id="special_occasions" name="notes" rows="3" class="w-full px-4 py-3 rounded-lg border border-primary/20 bg-white dark:bg-slate-800 text-slate-900 dark:text-slate-100 focus:ring-2 focus:ring-primary/30 focus:border-primary outline-none transition-all" placeholder="Birthdays, anniversaries, or general guest notes..."></textarea>
                        </div>
                        <div class="mt-6 p-4 rounded-lg bg-primary/5 border border-primary/20 flex items-center justify-between">
                            <div>
                                <h4 class="font-bold text-slate-800 dark:text-slate-200">Join Loyalty Program</h4>
                                <p class="text-sm text-slate-500">Enroll guest to earn points and exclusive rewards.</p>
                            </div>
                            <label for="loyalty_program" class="relative inline-flex items-center cursor-pointer">
                                <input type="checkbox" name="loyalty_member" value="1" id="loyalty_program" class="sr-only peer">
                                <div class="w-11 h-6 bg-stone-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-primary/30 dark:peer-focus:ring-primary rounded-full peer dark:bg-stone-700 peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-stone-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all dark:border-stone-600 peer-checked:bg-primary"></div>
                            </label>
                        </div>
                    </div>
                </div>

                <!-- Modal Footer -->
                <div class="p-6 border-t border-primary/10 bg-white dark:bg-slate-900/20 flex justify-end gap-3">
                    <!-- Step 1 Buttons -->
                    <div x-show="step === 1" class="flex justify-end gap-3 w-full">
                        <a href="{{ route('guests.index') }}" class="px-6 py-2.5 rounded-lg border border-primary/30 text-slate-700 dark:text-slate-200 font-semibold hover:bg-primary/5 transition-colors">
                            Cancel
                        </a>
                        <button type="button" @click="step = 2" class="px-8 py-2.5 bg-primary hover:bg-primary/90 text-white rounded-lg font-bold shadow-lg shadow-primary/20 flex items-center gap-2 transition-all">
                            Next: Preferences
                            <span class="material-symbols-outlined text-lg">arrow_forward</span>
                        </button>
                    </div>
                    <!-- Step 2 Buttons -->
                    <div x-show="step === 2" class="flex justify-end gap-3 w-full" style="display: none;">
                        <button type="button" @click="step = 1" class="px-6 py-2.5 rounded-lg border border-primary/30 text-slate-700 dark:text-slate-200 font-semibold hover:bg-primary/5 transition-colors">
                            Back
                        </button>
                         <a href="{{ route('guests.index') }}" class="px-6 py-2.5 rounded-lg border border-primary/30 text-slate-700 dark:text-slate-200 font-semibold hover:bg-primary/5 transition-colors">
                            Cancel
                        </a>
                        <button type="submit" class="px-8 py-2.5 bg-primary hover:bg-primary/90 text-white rounded-lg font-bold shadow-lg shadow-primary/20 flex items-center gap-2 transition-all">
                            Save Guest
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
