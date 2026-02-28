@extends('layouts.app')

@section('title', 'Edit Guest')

@section('content')
<div x-data="{ open: true, step: 1 }">
    <!-- Modal Overlay -->
    <div x-show="open" x-cloak class="fixed inset-0 bg-slate-900/40 backdrop-blur-sm z-10 flex items-center justify-center p-4">
        <!-- Modal Content -->
        <div class="bg-background-light dark:bg-background-dark w-full max-w-2xl rounded-xl shadow-2xl border border-primary/10 flex flex-col overflow-hidden animate-in fade-in zoom-in duration-300">
            <!-- Form Action -->
            <form action="{{ route('guests.update', $guest) }}" method="POST">
                @csrf
                @method('PUT')
                <!-- Progress Header -->
                <div class="p-6 border-b border-primary/10 bg-white dark:bg-slate-900/20">
                    <div class="flex justify-between items-center mb-4">
                        <div class="flex items-center gap-2">
                            <span class="material-symbols-outlined text-primary">person</span>
                            <h2 class="text-xl font-bold text-slate-900 dark:text-slate-100">Edit Guest</h2>
                        </div>
                        <a href="{{ route('guests.index') }}" class="text-slate-400 hover:text-slate-600 dark:hover:text-slate-200">
                            <span class="material-symbols-outlined">close</span>
                        </a>
                    </div>
                </div>

                <!-- Form Content -->
                <div class="p-8 overflow-y-auto max-h-[70vh]">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Full Name -->
                        <div class="md:col-span-2">
                            <label for="full_name" class="block text-sm font-semibold text-slate-900 dark:text-slate-100 mb-2">Full Name</label>
                            <div class="relative">
                                <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-xl">person</span>
                                <input id="full_name" name="full_name" class="w-full pl-10 pr-4 py-3 rounded-lg border border-primary/20 bg-white dark:bg-slate-800 text-slate-900 dark:text-slate-100 focus:ring-2 focus:ring-primary/30 focus:border-primary outline-none transition-all" placeholder="e.g. Johnathan Doe" type="text" value="{{ old('full_name', $guest->full_name) }}" required>
                            </div>
                        </div>
                        <!-- Email Address -->
                        <div>
                            <label for="email" class="block text-sm font-semibold text-slate-900 dark:text-slate-100 mb-2">Email Address</label>
                            <div class="relative">
                                <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-xl">mail</span>
                                <input id="email" name="email" class="w-full pl-10 pr-4 py-3 rounded-lg border border-primary/20 bg-white dark:bg-slate-800 text-slate-900 dark:text-slate-100 focus:ring-2 focus:ring-primary/30 focus:border-primary outline-none transition-all" placeholder="john.doe@example.com" type="email" value="{{ old('email', $guest->email) }}" required>
                            </div>
                        </div>
                        <!-- Phone Number -->
                        <div>
                            <label for="phone_number" class="block text-sm font-semibold text-slate-900 dark:text-slate-100 mb-2">Phone Number</label>
                            <div class="relative">
                                <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-xl">call</span>
                                <input id="phone_number" name="phone_number" class="w-full pl-10 pr-4 py-3 rounded-lg border border-primary/20 bg-white dark:bg-slate-800 text-slate-900 dark:text-slate-100 focus:ring-2 focus:ring-primary/30 focus:border-primary outline-none transition-all" placeholder="+1 (555) 000-0000" type="tel" value="{{ old('phone_number', $guest->phone_number) }}" required>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Modal Footer -->
                <div class="p-6 border-t border-primary/10 bg-white dark:bg-slate-900/20 flex justify-end gap-3">
                    <a href="{{ route('guests.index') }}" class="px-6 py-2.5 rounded-lg border border-primary/30 text-slate-700 dark:text-slate-200 font-semibold hover:bg-primary/5 transition-colors">Cancel</a>
                    <button type="submit" class="px-8 py-2.5 bg-primary hover:bg-primary/90 text-white rounded-lg font-bold shadow-lg shadow-primary/20 flex items-center gap-2 transition-all">Update Guest</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
