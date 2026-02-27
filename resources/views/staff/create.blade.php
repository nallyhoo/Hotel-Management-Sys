@extends('layouts.app')

@section('title', 'Add New Employee')

@section('content')
<div x-data="{ step: 1, open: true }">
    <div x-show="open" class="fixed inset-0 bg-black/30 z-50" @click="open = false"></div>

    <div x-show="open" class="fixed inset-0 z-50 flex items-center justify-center">
        <div class="bg-white dark:bg-surface-dark rounded-xl shadow-lg w-full max-w-2xl max-h-[90vh] flex flex-col">
            <div class="p-6 border-b border-stone-200 dark:border-stone-700 flex items-center justify-between">
                <h2 class="text-lg font-bold">Add New Employee</h2>
                <button @click="open = false" class="text-text-sub hover:text-text-main">
                    <span class="material-symbols-outlined">close</span>
                </button>
            </div>

            <div class="p-8 flex-1 overflow-y-auto">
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

                <form action="{{ route('staff.store') }}" method="POST">
                    @csrf
                    <!-- Step 1: Personal Information -->
                    <div x-show="step === 1">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div class="md:col-span-2">
                                <label for="full_name" class="block text-sm font-medium text-text-sub mb-1">Full Name</label>
                                <input type="text" id="full_name" name="full_name" class="w-full rounded-lg border-stone-200 dark:border-stone-700 dark:bg-background-dark" placeholder="e.g. Johnathan Alexander Doe">
                            </div>
                            <div>
                                <label for="dob" class="block text-sm font-medium text-text-sub mb-1">Date of Birth</label>
                                <input type="text" id="dob" name="dob" class="w-full rounded-lg border-stone-200 dark:border-stone-700 dark:bg-background-dark" placeholder="dd/mm/yyyy">
                            </div>
                            <div>
                                <label for="gender" class="block text-sm font-medium text-text-sub mb-1">Gender</label>
                                <select id="gender" name="gender" class="w-full rounded-lg border-stone-200 dark:border-stone-700 dark:bg-background-dark">
                                    <option>Select gender</option>
                                    <option>Male</option>
                                    <option>Female</option>
                                    <option>Other</option>
                                </select>
                            </div>
                            <div>
                                <label for="email" class="block text-sm font-medium text-text-sub mb-1">Personal Email</label>
                                <input type="email" id="email" name="email" class="w-full rounded-lg border-stone-200 dark:border-stone-700 dark:bg-background-dark" placeholder="john.doe@email.com">
                            </div>
                            <div>
                                <label for="phone" class="block text-sm font-medium text-text-sub mb-1">Phone Number</label>
                                <input type="text" id="phone" name="phone" class="w-full rounded-lg border-stone-200 dark:border-stone-700 dark:bg-background-dark" placeholder="+1 (555) 000-0000">
                            </div>
                            <div class="md:col-span-2">
                                <label for="address" class="block text-sm font-medium text-text-sub mb-1">Home Address</label>
                                <input type="text" id="address" name="address" class="w-full rounded-lg border-stone-200 dark:border-stone-700 dark:bg-background-dark" placeholder="Street name, Apartment, City, Postal Code">
                            </div>
                        </div>
                    </div>

                    <!-- Step 2: Professional Details -->
                    <div x-show="step === 2">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label for="employee_id" class="block text-sm font-medium text-text-sub mb-1">Employee ID</label>
                                <input type="text" id="employee_id" name="employee_id" value="EMP-2024-0842" readonly class="w-full rounded-lg border-stone-200 dark:border-stone-700 dark:bg-background-dark bg-stone-100 dark:bg-stone-800">
                            </div>
                            <div>
                                <label for="joining_date" class="block text-sm font-medium text-text-sub mb-1">Joining Date</label>
                                <input type="text" id="joining_date" name="joining_date" class="w-full rounded-lg border-stone-200 dark:border-stone-700 dark:bg-background-dark" placeholder="dd/mm/yyyy">
                            </div>
                            <div>
                                <label for="department" class="block text-sm font-medium text-text-sub mb-1">Department</label>
                                <select id="department" name="department" class="w-full rounded-lg border-stone-200 dark:border-stone-700 dark:bg-background-dark">
                                    <option>Front Office</option>
                                    <option>Housekeeping</option>
                                    <option>Management</option>
                                    <option>Maintenance</option>
                                </select>
                            </div>
                            <div>
                                <label for="job_title" class="block text-sm font-medium text-text-sub mb-1">Job Title</label>
                                <select id="job_title" name="job_title" class="w-full rounded-lg border-stone-200 dark:border-stone-700 dark:bg-background-dark">
                                    <option>Receptionist</option>
                                    <option>Floor Supervisor</option>
                                    <option>General Manager</option>
                                    <option>Head of Reception</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-text-sub mb-1">Contract Type</label>
                                <div class="flex gap-2">
                                    <button type="button" class="px-4 py-2 text-sm font-semibold rounded-lg bg-primary/10 text-primary">Full-time</button>
                                    <button type="button" class="px-4 py-2 text-sm font-semibold rounded-lg text-text-sub hover:bg-stone-100 dark:hover:bg-stone-800">Part-time</button>
                                    <button type="button" class="px-4 py-2 text-sm font-semibold rounded-lg text-text-sub hover:bg-stone-100 dark:hover:bg-stone-800">Contractor</button>
                                </div>
                            </div>
                            <div>
                                <label for="salary" class="block text-sm font-medium text-text-sub mb-1">Salary / Wage (USD)</label>
                                <input type="text" id="salary" name="salary" class="w-full rounded-lg border-stone-200 dark:border-stone-700 dark:bg-background-dark" placeholder="$ 0.00">
                            </div>
                        </div>
                    </div>

                    <!-- Step 3: Access & Security -->
                    <div x-show="step === 3">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div class="md:col-span-2">
                                <label for="system_role" class="block text-sm font-medium text-text-sub mb-1">System Role</label>
                                <select id="system_role" name="system_role" class="w-full rounded-lg border-stone-200 dark:border-stone-700 dark:bg-background-dark">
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
                                <input type="email" id="professional_email" name="professional_email" class="w-full rounded-lg border-stone-200 dark:border-stone-700 dark:bg-background-dark" placeholder="e.g. alex.smith@grandhotel.com">
                            </div>
                            <div>
                                <label for="password" class="block text-sm font-medium text-text-sub mb-1">Temporary Password</label>
                                <input type="password" id="password" name="password" class="w-full rounded-lg border-stone-200 dark:border-stone-700 dark:bg-background-dark" value="••••••••">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-text-sub mb-1">&nbsp;</label>
                                <button type="button" class="w-full flex items-center justify-center gap-2 h-10 px-4 border border-stone-200 dark:border-stone-700 text-text-sub text-sm font-bold rounded-lg hover:bg-stone-100 dark:hover:bg-stone-800">Regenerate</button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>

            <div class="p-6 border-t border-stone-200 dark:border-stone-700 flex justify-between items-center">
                <button x-show="step > 1" @click="step--" class="px-4 py-2 text-sm font-semibold rounded-lg text-text-sub hover:bg-stone-100 dark:hover:bg-stone-800">Back</button>
                <div class="flex gap-2">
                    <button x-show="step < 3" @click="step++" class="px-4 py-2 text-sm font-bold rounded-lg bg-primary text-white hover:bg-primary/90">Next</button>
                    <button x-show="step === 3" type="submit" form="add-employee-form" class="px-4 py-2 text-sm font-bold rounded-lg bg-primary text-white hover:bg-primary/90">Complete Onboarding</button>
                    <button @click="open = false" class="px-4 py-2 text-sm font-semibold rounded-lg text-text-sub hover:bg-stone-100 dark:hover:bg-stone-800">Cancel</button>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
