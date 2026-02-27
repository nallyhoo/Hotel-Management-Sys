@extends('layouts.checkin')

@section('title', 'Guest Check-in')

@section('content')
<div x-data="{
    isModalOpen: false,
    bookingData: {
        guest: {
            firstName: 'Alice',
            lastName: 'Johnson',
            email: 'alice.j@example.com',
            phone: '+1 (555) 123-4567',
            idNumber: 'P1234567'
        },
        booking: {
            checkIn: 'Oct 24, 2023',
            checkOut: 'Oct 28, 2023',
            guests: '2 Adults, 1 Child',
            roomId: 1,
            specialRequests: 'Late check-in requested'
        }
    }
}">
    <!-- Page Header -->
    <div class="flex flex-col md:flex-row md:items-end justify-between gap-6 mb-8">
        <div class="flex flex-col gap-2">
            <div class="flex items-center gap-2 text-text-secondary-light dark:text-text-secondary-dark text-sm mb-1">
                <a class="hover:text-primary" href="#">Bookings</a>
                <span class="material-symbols-outlined text-xs">chevron_right</span>
                <a class="hover:text-primary" href="#">#BK-2023-8492</a>
                <span class="material-symbols-outlined text-xs">chevron_right</span>
                <span>Check-in</span>
            </div>
            <h1 class="text-3xl md:text-4xl font-extrabold tracking-tight text-text-primary-light dark:text-text-primary-dark">Guest Check-in</h1>
            <p class="text-text-secondary-light dark:text-text-secondary-dark text-base">Verify guest details, assign a room, and collect signature to complete the process.</p>
        </div>
        <div class="flex items-center gap-3">
            <span class="px-3 py-1 rounded-full bg-blue-100 dark:bg-blue-900/30 text-blue-700 dark:text-blue-300 text-sm font-bold flex items-center gap-1">
            <span class="material-symbols-outlined text-sm">schedule</span>
                                Pending Arrival
                            </span>
        </div>
    </div>
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
        <!-- Left Column: Check-in Form -->
        <div class="lg:col-span-8 flex flex-col gap-8">
            <!-- Guest Info Card -->
            <section class="bg-surface-light dark:bg-surface-dark rounded-xl border border-border-light dark:border-border-dark shadow-sm overflow-hidden">
                <div class="px-6 py-4 border-b border-border-light dark:border-border-dark flex justify-between items-center bg-background-light/50 dark:bg-background-dark/50">
                    <h2 class="text-lg font-bold flex items-center gap-2">
                        <span class="material-symbols-outlined text-primary">person</span>
                                            Guest Information
                                        </h2>
                    <button @click="isModalOpen = true" class="text-primary text-sm font-semibold hover:underline">Edit Details</button>
                </div>
                <div class="p-6 grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="flex items-start gap-4">
                        <div class="size-12 rounded-full bg-primary/10 flex items-center justify-center text-primary font-bold text-xl">AJ</div>
                        <div>
                            <p class="text-sm text-text-secondary-light dark:text-text-secondary-dark font-medium">Primary Guest</p>
                            <p class="text-lg font-bold text-text-primary-light dark:text-text-primary-dark">Alice Johnson</p>
                            <p class="text-sm text-text-secondary-light dark:text-text-secondary-dark mt-1">+1 (555) 123-4567</p>
                            <p class="text-sm text-text-secondary-light dark:text-text-secondary-dark">alice.j@example.com</p>
                        </div>
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <p class="text-xs font-semibold uppercase tracking-wider text-text-secondary-light dark:text-text-secondary-dark mb-1">Check-in</p>
                            <p class="font-medium text-text-primary-light dark:text-text-primary-dark">Oct 24, 2023</p>
                        </div>
                        <div>
                            <p class="text-xs font-semibold uppercase tracking-wider text-text-secondary-light dark:text-text-secondary-dark mb-1">Check-out</p>
                            <p class="font-medium text-text-primary-light dark:text-text-primary-dark">Oct 28, 2023</p>
                        </div>
                        <div>
                            <p class="text-xs font-semibold uppercase tracking-wider text-text-secondary-light dark:text-text-secondary-dark mb-1">Guests</p>
                            <p class="font-medium text-text-primary-light dark:text-text-primary-dark">2 Adults, 1 Child</p>
                        </div>
                        <div>
                            <p class="text-xs font-semibold uppercase tracking-wider text-text-secondary-light dark:text-text-secondary-dark mb-1">Nights</p>
                            <p class="font-medium text-text-primary-light dark:text-text-primary-dark">4 Nights</p>
                        </div>
                    </div>
                </div>
            </section>
            <!-- ID Verification & Room Assignment -->
            <section class="bg-surface-light dark:bg-surface-dark rounded-xl border border-border-light dark:border-border-dark shadow-sm">
                <div class="px-6 py-4 border-b border-border-light dark:border-border-dark flex items-center gap-2 bg-background-light/50 dark:bg-background-dark/50">
                    <span class="material-symbols-outlined text-primary">badge</span>
                    <h2 class="text-lg font-bold">Verification &amp; Assignment</h2>
                </div>
                <div class="p-6 space-y-6">
                    <!-- ID Upload -->
                    <div class="grid md:grid-cols-2 gap-6">
                        <div class="space-y-3">
                            <label class="block text-sm font-semibold text-text-primary-light dark:text-text-primary-dark">ID Document Type</label>
                            <select class="w-full h-11 px-3 rounded-lg border border-border-light dark:border-border-dark bg-background-light dark:bg-background-dark text-text-primary-light dark:text-text-primary-dark focus:ring-2 focus:ring-primary focus:border-transparent">
                                <option>Passport</option>
                                <option>Driver's License</option>
                                <option>National ID Card</option>
                            </select>
                        </div>
                        <div class="space-y-3">
                            <label class="block text-sm font-semibold text-text-primary-light dark:text-text-primary-dark">Document Number</label>
                            <input class="w-full h-11 px-3 rounded-lg border border-border-light dark:border-border-dark bg-background-light dark:bg-background-dark text-text-primary-light dark:text-text-primary-dark focus:ring-2 focus:ring-primary focus:border-transparent" placeholder="Enter ID Number" type="text"/>
                        </div>
                    </div>
                    <div class="p-4 border border-dashed border-text-secondary-light/40 dark:border-text-secondary-dark/40 rounded-lg bg-background-light/50 dark:bg-background-dark/50 flex flex-col items-center justify-center gap-2 cursor-pointer hover:bg-background-light dark:hover:bg-background-dark transition-colors">
                        <span class="material-symbols-outlined text-3xl text-text-secondary-light">cloud_upload</span>
                        <div class="text-center">
                            <p class="text-sm font-medium text-primary">Click to upload ID scan</p>
                            <p class="text-xs text-text-secondary-light dark:text-text-secondary-dark">SVG, PNG, JPG or PDF (max. 800x400px)</p>
                        </div>
                    </div>
                    <hr class="border-border-light dark:border-border-dark"/>
                    <!-- Room Assignment -->
                    <div class="space-y-4">
                        <h3 class="text-base font-bold text-text-primary-light dark:text-text-primary-dark">Room Assignment</h3>
                        <div class="grid md:grid-cols-2 gap-6">
                            <div class="space-y-3">
                                <label class="block text-sm font-semibold text-text-primary-light dark:text-text-primary-dark">Room Category</label>
                                <div class="h-11 px-3 flex items-center rounded-lg border border-border-light dark:border-border-dark bg-background-light/50 dark:bg-background-dark/50 text-text-secondary-light dark:text-text-secondary-dark cursor-not-allowed">
                                                                    Deluxe Suite (King Bed)
                                                                </div>
                            </div>
                            <div class="space-y-3">
                                <label class="block text-sm font-semibold text-text-primary-light dark:text-text-primary-dark">Assign Room Number</label>
                                <select class="w-full h-11 px-3 rounded-lg border border-border-light dark:border-border-dark bg-surface-light dark:bg-surface-dark text-text-primary-light dark:text-text-primary-dark focus:ring-2 focus:ring-primary focus:border-transparent">
                                    <option disabled="" selected="" value="">Select a clean room...</option>
                                    <option value="304">304 - Garden View (Clean)</option>
                                    <option value="308">308 - Ocean View (Clean)</option>
                                    <option value="402">402 - Near Elevator (Clean)</option>
                                    <option value="410">410 - Quiet Zone (Clean)</option>
                                </select>
                                <p class="text-xs text-green-600 dark:text-green-400 flex items-center gap-1">
                                    <span class="material-symbols-outlined text-sm">check_circle</span>
                                                                    4 rooms available in this category
                                                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
            <!-- Digital Signature -->
            <section x-data="signaturePad()" class="bg-surface-light dark:bg-surface-dark rounded-xl border border-border-light dark:border-border-dark shadow-sm">
                <div class="px-6 py-4 border-b border-border-light dark:border-border-dark flex items-center gap-2 bg-background-light/50 dark:bg-background-dark/50">
                    <span class.blade.php class="material-symbols-outlined text-primary">draw</span>
                    <h2 class="text-lg font-bold">Guest Signature</h2>
                </div>
                <div class="p-6">
                    <p class="text-sm text-text-secondary-light dark:text-text-secondary-dark mb-4">
                                        By signing, the guest agrees to the <a class="text-primary hover:underline" href="#">Terms of Service</a> and <a class="text-primary hover:underline" href="#">Hotel Policy</a>.
                                    </p>
                    <div class="w-full h-40 bg-white border border-border-light dark:border-border-dark rounded-lg relative cursor-crosshair shadow-inner">
                        <canvas x-ref="canvas" class="w-full h-full"></canvas>
                        <p x-show="isEmpty" class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 text-text-secondary-light/20 text-2xl font-bold select-none pointer-events-none">Sign Here</p>
                    </div>
                    <div class="flex justify-end mt-2">
                        <button @click="clear" class="text-xs text-text-secondary-light dark:text-text-secondary-dark hover:text-red-500 font-medium uppercase tracking-wider flex items-center gap-1">
                            <span class="material-symbols-outlined text-sm">restart_alt</span>
                                                            Clear Signature
                                                        </button>
                    </div>
                </div>
            </section>
        </div>
        <!-- Right Column: Summary & Payment -->
        <div class="lg:col-span-4 flex flex-col gap-6">
            <!-- Booking Summary Card -->
            <div class="bg-surface-light dark:bg-surface-dark rounded-xl border border-border-light dark:border-border-dark shadow-sm sticky top-24">
                <div class="relative h-32 w-full">
                    <div class="absolute inset-0 bg-cover bg-center rounded-t-xl" data-alt="Interior of a luxury hotel deluxe suite bedroom" style='background-image: url("https://lh3.googleusercontent.com/aida-public/AB6AXuAj715XWevUiIuwqlz0SL8GbcXC0oFoudis7DpdJjZLdae_A_JhXcyNZlEKXeMnZQRxXq9oAzNf1yUnA1EcOi6QTmPHx52-erwu_yfesdbpzYB4fP7eRAE9_YlDLZH3GJ6Ex5Wkm2rW3PbBVnq7lyYwcC0Dhog2YFix6uLXtwRXJMZsVc08wpXwPMJVtAKeo8efHvv4lZaKZqCx_qZyDXVXVAgKJGeuVBPFEuE4Wsqr7f4pWwOVf8QLkCkchmNk3_RH-noTPAypBYQ");'></div>
                    <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent rounded-t-xl"></div>
                    <div class="absolute bottom-3 left-4 text-white">
                        <h3 class="text-lg font-bold shadow-sm">Deluxe Suite</h3>
                    </div>
                </div>
                <div class="p-6 space-y-6">
                    <!-- Breakdown -->
                    <div class="space-y-3">
                        <div class="flex justify-between text-sm">
                            <span class="text-text-secondary-light dark:text-text-secondary-dark">Room Rate (4 nights)</span>
                            <span class="font-medium text-text-primary-light dark:text-text-primary-dark">$1,200.00</span>
                        </div>
                        <div class="flex justify-between text-sm">
                            <span class="text-text-secondary-light dark:text-text-secondary-dark">Taxes &amp; Fees (12%)</span>
                            <span class="font-medium text-text-primary-light dark:text-text-primary-dark">$144.00</span>
                        </div>
                        <div class="flex justify-between text-sm">
                            <span class="text-text-secondary-light dark:text-text-secondary-dark">Service Charge</span>
                            <span class="font-medium text-text-primary-light dark:text-text-primary-dark">$50.00</span>
                        </div>
                        <div class="flex justify-between text-sm text-green-600 dark:text-green-400">
                            <span>Deposit Paid</span>
                            <span class="font-medium">-$200.00</span>
                        </div>
                    </div>
                    <div class="border-t border-dashed border-border-light dark:border-border-dark"></div>
                    <!-- Total -->
                    <div class="flex justify-between items-end">
                        <span class="text-base font-bold text-text-secondary-light dark:text-text-secondary-dark">Total Due</span>
                        <span class="text-2xl font-extrabold text-primary">$1,194.00</span>
                    </div>
                    <!-- Payment Status -->
                    <div class="bg-primary/10 rounded-lg p-3 flex items-start gap-3">
                        <span class="material-symbols-outlined text-primary mt-0.5">info</span>
                        <div>
                            <p class="text-sm font-bold text-text-primary-light dark:text-text-primary-dark">Payment Required</p>
                            <p class="text-xs text-text-secondary-light dark:text-text-secondary-dark">Card on file ending in •••• 4242 will be charged upon completion.</p>
                        </div>
                    </div>
                    <!-- Action Buttons -->
                    <div class="space-y-3 pt-2">
                        <a href="{{ route('bookings.checkout', ['booking' => 1]) }}" class="w-full h-12 bg-primary hover:bg-primary-hover text-white font-bold rounded-lg shadow-md flex items-center justify-center gap-2 transition-transform active:scale-[0.98]">
                            <span class="material-symbols-outlined">check_circle</span>
                            Complete Check-in
                        </a>
                        <button class="w-full h-10 bg-transparent border border-border-light dark:border-border-dark text-text-primary-light dark:text-text-primary-dark font-semibold rounded-lg hover:bg-background-light dark:hover:bg-border-dark flex items-center justify-center gap-2 transition-colors">
                            <span class="material-symbols-outlined">print</span>
                            Print Reg. Card
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @include('bookings.partials._edit_booking_modal')
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/signature_pad@4.0.0/dist/signature_pad.umd.min.js"></script>
<script>
    function signaturePad() {
        return {
            signaturePad: null,
            isEmpty: true,
            init() {
                this.signaturePad = new SignaturePad(this.$refs.canvas);
                this.signaturePad.addEventListener("afterUpdateStroke", () => {
                    this.isEmpty = this.signaturePad.isEmpty();
                }, { once: false });
            },
            clear() {
                this.signaturePad.clear();
                this.isEmpty = true;
            }
        }
    }
</script>
@endpush
