@extends('layouts.app')

@section('title', 'Add New Employee')

@section('content')
<div class="max-w-4xl mx-auto" x-data="{ step: 1 }">
    <x-card>
        <div class="p-6 border-b border-stone-200 dark:border-stone-700">
            <h2 class="text-lg font-bold">Add New Employee</h2>
        </div>
        <div class="p-8">
             <!-- Stepper -->
            <div class="mb-8">
                <div class="flex justify-between mb-2">
                    <span class="text-sm font-bold" :class="{ 'text-primary': step >= 1, 'text-text-sub': step < 1 }">Step 1: Personal Information</span>
                    <span class="text-sm font-bold" :class="{ 'text-primary': step >= 2, 'text-text-sub': step < 2 }">Step 2: Professional Details</span>
                    <span class="text-sm font-bold" :class="{ 'text-primary': step === 3, 'text-text-sub': step < 3 }">Step 3: Access & Security</span>
                </div>
                <div class="bg-stone-200 dark:bg-stone-700 rounded-full h-1.5">
                    <div class="bg-primary rounded-full h-1.5" :style="`width: ${step === 1 ? '33' : (step === 2 ? '66' : '100' )}%`"></div>
                </div>
            </div>

            <form action="{{ route('staff.store') }}" method="POST" id="add-employee-form">
                @csrf
                <!-- Step 1: Personal Information -->
                <div x-show="step === 1">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="md:col-span-2">
                            <label for="full_name" class="block text-sm font-medium text-text-sub mb-1">Full Name</label>
                            <x-input type="text" id="full_name" name="full_name" placeholder="e.g. Johnathan Alexander Doe" />
                        </div>
                        <div>
                            <label for="dob" class="block text-sm font-medium text-text-sub mb-1">Date of Birth</label>
                            <x-input type="text" id="dob" name="dob" placeholder="dd/mm/yyyy" />
                        </div>
                        <div>
                            <label for="gender" class="block text-sm font-medium text-text-sub mb-1">Gender</label>
                            <select id="gender" name="gender" class="w-full px-4 py-2 rounded-lg bg-white dark:bg-surface-dark border border-stone-200 dark:border-stone-700 focus:outline-none focus:ring-2 focus:ring-primary/50 text-sm text-text-main dark:text-text-light placeholder-text-sub">
                                <option>Select gender</option>
                                <option>Male</option>
                                <option>Female</option>
                                <option>Other</option>
                            </select>
                        </div>
                        <div>
                            <label for="email" class="block text-sm font-medium text-text-sub mb-1">Personal Email</label>
                            <x-input type="email" id="email" name="email" placeholder="john.doe@email.com" />
                        </div>
                        <div>
                            <label for="phone" class="block text-sm font-medium text-text-sub mb-1">Phone Number</label>
                            <x-input type="text" id="phone" name="phone" placeholder="+1 (555) 000-0000" />
                        </div>
                        <div class="md:col-span-2">
                            <label for="address" class="block text-sm font-medium text-text-sub mb-1">Home Address</label>
                            <x-input type="text" id="address" name="address" placeholder="Street name, Apartment, City, Postal Code" />
                        </div>
                    </div>
                </div>

                <!-- Step 2: Professional Details -->
                <div x-show="step === 2">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="employee_id" class="block text-sm font-medium text-text-sub mb-1">Employee ID</label>
                            <x-input type="text" id="employee_id" name="employee_id" value="EMP-2024-0842" readonly class="bg-stone-100 dark:bg-stone-800" />
                        </div>
                        <div>
                            <label for="joining_date" class="block text-sm font-medium text-text-sub mb-1">Joining Date</label>
                            <x-input type="text" id="joining_date" name="joining_date" placeholder="dd/mm/yyyy" />
                        </div>
                        <div>
                            <label for="department" class="block text-sm font-medium text-text-sub mb-1">Department</label>
                            <select id="department" name="department" class="w-full px-4 py-2 rounded-lg bg-white dark:bg-surface-dark border border-stone-200 dark:border-stone-700 focus:outline-none focus:ring-2 focus:ring-primary/50 text-sm text-text-main dark:text-text-light placeholder-text-sub">
                                <option>Front Office</option>
                                <option>Housekeeping</option>
                                <option>Management</option>
                                <option>Maintenance</option>
                            </select>
                        </div>
                        <div>
                            <label for="job_title" class="block text-sm font-medium text-text-sub mb-1">Job Title</label>
                            <select id="job_title" name="job_title" class="w-full px-4 py-2 rounded-lg bg-white dark:bg-surface-dark border border-stone-200 dark:border-stone-700 focus:outline-none focus:ring-2 focus:ring-primary/50 text-sm text-text-main dark:text-text-light placeholder-text-sub">
                                <option>Receptionist</option>
                                <option>Floor Supervisor</option>
                                <option>General Manager</option>
                                <option>Head of Reception</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-text-sub mb-1">Contract Type</label>
                            <div class="flex gap-2">
                                <x-button type="button" variant="primary">Full-time</x-button>
                                <x-button type="button" variant="secondary">Part-time</x-button>
                                <x-button type="button" variant="secondary">Contractor</x-button>
                            </div>
                        </div>
                        <div>
                            <label for="salary" class="block text-sm font-medium text-text-sub mb-1">Salary / Wage (USD)</label>
                            <x-input type="text" id="salary" name="salary" placeholder="$ 0.00" />
                        </div>
                    </div>
                </div>

                <!-- Step 3: Access & Security -->
                <div x-show="step === 3">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="md:col-span-2">
                            <label for="system_role" class="block text-sm font-medium text-text-sub mb-1">System Role</label>
                            <select id="system_role" name="system_role" class="w-full px-4 py-2 rounded-lg bg-white dark:bg-surface-dark border border-stone-200 dark:border-stone-700 focus:outline-none focus:ring-2 focus:ring-primary/50 text-sm text-text-main dark:text-text-light placeholder-text-sub">
                                <option>Select a role...</option>
                                <option>Administrator</option>
                                <option>Manager</option>
                                <option>Staff</option>
                            </select>
                        </div>
                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-text-sub mb-1">Workspace Access</label>
                            <div class="grid grid-cols-2 gap-4">
                                <div class="flex items-center gap-2">
                                    <input type="checkbox" id="bookings" name="workspace_access[]" value="bookings" class="rounded text-primary focus:ring-primary/50">
                                    <label for="bookings">Bookings & Reservations</label>
                                </div>
                                <div class="flex items-center gap-2">
                                    <input type="checkbox" id="guests" name="workspace_access[]" value="guests" class="rounded text-primary focus:ring-primary/50">
                                    <label for="guests">Guest Management</label>
                                </div>
                                <div class="flex items-center gap-2">
                                    <input type="checkbox" id="inventory" name="workspace_access[]" value="inventory" class="rounded text-primary focus:ring-primary/50">
                                    <label for="inventory">Inventory & Supplies</label>
                                </div>
                                <div class="flex items-center gap-2">
                                    <input type="checkbox" id="finance" name="workspace_access[]" value="finance" class="rounded text-primary focus:ring-primary/50">
                                    <label for="finance">Finance & Billing</label>
                                </div>
                                <div class="flex items-center gap-2">
                                    <input type="checkbox" id="housekeeping" name="workspace_access[]" value="housekeeping" class="rounded text-primary focus:ring-primary/50">
                                    <label for="housekeeping">Housekeeping Hub</label>
                                </div>
                                <div class="flex items-center gap-2">
                                    <input type="checkbox" id="analytics" name="workspace_access[]" value="analytics" class="rounded text-primary focus:ring-primary/50">
                                    <label for="analytics">Analytics Dashboard</label>
                                </div>
                            </div>
                        </div>
                        <div class="md:col-span-2">
                            <label for="professional_email" class="block text-sm font-medium text-text-sub mb-1">Professional Email</label>
                            <x-input type="email" id="professional_email" name="professional_email" placeholder="e.g. alex.smith@grandhotel.com" />
                        </div>
                        <div>
                            <label for="password" class="block text-sm font-medium text-text-sub mb-1">Temporary Password</label>
                            <x-input type="password" id="password" name="password" value="••••••••" />
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-text-sub mb-1">&nbsp;</label>
                            <x-button type="button" variant="secondary" class="w-full">Regenerate</x-button>
                        </div>
                    </div>
                </div>
            </form>
        </div>

        <div class="p-6 border-t border-stone-200 dark:border-stone-700 flex justify-between items-center">
            <x-button x-show="step > 1" @click="step--" variant="secondary">Back</x-button>
            <div class="flex gap-2 ml-auto">
                <x-button x-show="step < 3" @click="step++" variant="primary">Next</x-button>
                <x-button x-show="step === 3" type="submit" form="add-employee-form" variant="primary">Complete Onboarding</x-button>
                <a href="{{ route('staff.index') }}">
                    <x-button variant="secondary">Cancel</x-button>
                </a>
            </div>
        </div>
    </x-card>
</div>
@endsection
