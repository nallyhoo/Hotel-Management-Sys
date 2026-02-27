@extends('layouts.checkin')

@section('title', 'Guest Check-in')

@section('content')
<div x-data="{
    isModalOpen: false
}">
    <!-- Page Header -->
    <div class="flex flex-col md:flex-row md:items-end justify-between gap-6 mb-8">
        <div class="flex flex-col gap-2">
            <div class="flex items-center gap-2 text-text-sub text-sm mb-1">
                <a class="hover:text-primary" href="{{ route('bookings.index') }}">Bookings</a>
                <span class="material-symbols-outlined text-xs">chevron_right</span>
                <a class="hover:text-primary" href="{{ route('bookings.show', $booking) }}">#BK-{{ $booking->id }}</a>
                <span class="material-symbols-outlined text-xs">chevron_right</span>
                <span>Check-in</span>
            </div>
            <h1 class="text-3xl md:text-4xl font-extrabold tracking-tight text-text-main dark:text-text-light">Guest Check-in</h1>
            <p class="text-text-sub text-base">Verify guest details, assign a room, and collect signature to complete the process.</p>
        </div>
        <div class="flex items-center gap-3">
            <span @class([
                'px-3 py-1 rounded-full text-sm font-bold flex items-center gap-1',
                'bg-green-100 dark:bg-green-900/30 text-green-700 dark:text-green-300' => $booking->status === 'confirmed',
                'bg-yellow-100 dark:bg-yellow-900/30 text-yellow-700 dark:text-yellow-300' => $booking->status === 'pending',
                'bg-red-100 dark:bg-red-900/30 text-red-700 dark:text-red-300' => $booking->status === 'cancelled',
                'bg-blue-100 dark:bg-blue-900/30 text-blue-700 dark:text-blue-300' => $booking->status === 'checked-in',
            ])>
            <span class="material-symbols-outlined text-sm">schedule</span>
                {{ ucfirst($booking->status) }}
            </span>
        </div>
    </div>
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
        <!-- Left Column: Check-in Form -->
        <div class="lg:col-span-8 flex flex-col gap-8">
            <!-- Guest Info Card -->
            <x-card>
                <div class="px-6 py-4 border-b border-stone-200 dark:border-stone-700 flex justify-between items-center bg-stone-50/50 dark:bg-stone-800/20">
                    <h2 class="text-lg font-bold flex items-center gap-2">
                        <span class="material-symbols-outlined text-primary">person</span>
                        Guest Information
                    </h2>
                    <x-button variant="link" @click="isModalOpen = true">Edit Details</x-button>
                </div>
                <div class="p-6 grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="flex items-start gap-4">
                        <div class="size-12 rounded-full bg-primary/10 flex items-center justify-center text-primary font-bold text-xl">{{ substr($booking->first_name, 0, 1) }}{{ substr($booking->last_name, 0, 1) }}</div>
                        <div>
                            <p class="text-sm text-text-sub font-medium">Primary Guest</p>
                            <p class="text-lg font-bold text-text-main dark:text-text-light">{{ $booking->first_name }} {{ $booking->last_name }}</p>
                            <p class="text-sm text-text-sub mt-1">{{ $booking->phone }}</p>
                            <p class="text-sm text-text-sub">{{ $booking->email }}</p>
                        </div>
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <p class="text-xs font-semibold uppercase tracking-wider text-text-sub mb-1">Check-in</p>
                            <p class="font-medium text-text-main dark:text-text-light">{{ \Carbon\Carbon::parse($booking->check_in_date)->format('M d, Y') }}</p>
                        </div>
                        <div>
                            <p class="text-xs font-semibold uppercase tracking-wider text-text-sub mb-1">Check-out</p>
                            <p class="font-medium text-text-main dark:text-text-light">{{ \Carbon\Carbon::parse($booking->check_out_date)->format('M d, Y') }}</p>
                        </div>
                        <div>
                            <p class="text-xs font-semibold uppercase tracking-wider text-text-sub mb-1">Guests</p>
                            <p class="font-medium text-text-main dark:text-text-light">{{ $booking->adults }} Adults, {{ $booking->children }} Children</p>
                        </div>
                        <div>
                            <p class="text-xs font-semibold uppercase tracking-wider text-text-sub mb-1">Nights</p>
                            <p class="font-medium text-text-main dark:text-text-light">{{ \Carbon\Carbon::parse($booking->check_in_date)->diffInDays($booking->check_out_date) }} Nights</p>
                        </div>
                    </div>
                </div>
            </x-card>
            <!-- ID Verification & Room Assignment -->
            <x-card>
                <div class="px-6 py-4 border-b border-stone-200 dark:border-stone-700 flex items-center gap-2 bg-stone-50/50 dark:bg-stone-800/20">
                    <span class="material-symbols-outlined text-primary">badge</span>
                    <h2 class="text-lg font-bold">Verification &amp; Assignment</h2>
                </div>
                <div class="p-6 space-y-6">
                    <!-- ID Upload -->
                    <div class="grid md:grid-cols-2 gap-6">
                        <div class="space-y-3">
                            <label class="block text-sm font-semibold text-text-main dark:text-text-light">ID Document Type</label>
                            <select class="w-full h-11 px-3 rounded-lg border border-stone-200 dark:border-stone-700 bg-background-light dark:bg-background-dark text-text-main dark:text-text-light focus:ring-2 focus:ring-primary focus:border-transparent">
                                <option>Passport</option>
                                <option>Driver's License</option>
                                <option>National ID Card</option>
                            </select>
                        </div>
                        <x-input type="text" placeholder="Enter ID Number" label="Document Number" />
                    </div>
                    <div class="p-4 border border-dashed border-text-sub/40 dark:border-text-sub/40 rounded-lg bg-background-light/50 dark:bg-background-dark/50 flex flex-col items-center justify-center gap-2 cursor-pointer hover:bg-background-light dark:hover:bg-background-dark transition-colors">
                        <span class="material-symbols-outlined text-3xl text-text-sub">cloud_upload</span>
                        <div class="text-center">
                            <p class="text-sm font-medium text-primary">Click to upload ID scan</p>
                            <p class="text-xs text-text-sub">SVG, PNG, JPG or PDF (max. 800x400px)</p>
                        </div>
                    </div>
                    <hr class="border-stone-200 dark:border-stone-700"/>
                    <!-- Room Assignment -->
                    <div class="space-y-4">
                        <h3 class="text-base font-bold text-text-main dark:text-text-light">Room Assignment</h3>
                        <div class="grid md:grid-cols-2 gap-6">
                            <div class="space-y-3">
                                <label class="block text-sm font-semibold text-text-main dark:text-text-light">Room Category</label>
                                <div class="h-11 px-3 flex items-center rounded-lg border border-stone-200 dark:border-stone-700 bg-background-light/50 dark:bg-background-dark/50 text-text-sub cursor-not-allowed">
                                    {{ $booking->room_type }}
                                </div>
                            </div>
                            <div class="space-y-3">
                                <label class="block text-sm font-semibold text-text-main dark:text-text-light">Assign Room Number</label>
                                <select class="w-full h-11 px-3 rounded-lg border border-stone-200 dark:border-stone-700 bg-surface-light dark:bg-surface-dark text-text-main dark:text-text-light focus:ring-2 focus:ring-primary focus:border-transparent">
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
            </x-card>
            <!-- Digital Signature -->
            <x-card x-data="signaturePad()">
                <div class="px-6 py-4 border-b border-stone-200 dark:border-stone-700 flex items-center gap-2 bg-stone-50/50 dark:bg-stone-800/20">
                    <span class.blade.php class="material-symbols-outlined text-primary">draw</span>
                    <h2 class="text-lg font-bold">Guest Signature</h2>
                </div>
                <div class="p-6">
                    <p class="text-sm text-text-sub mb-4">
                        By signing, the guest agrees to the <a class="text-primary hover:underline" href="#">Terms of Service</a> and <a class="text-primary hover:underline" href="#">Hotel Policy</a>.
                    </p>
                    <div class="w-full h-40 bg-white border border-stone-200 dark:border-stone-700 rounded-lg relative cursor-crosshair shadow-inner">
                        <canvas x-ref="canvas" class="w-full h-full"></canvas>
                        <p x-show="isEmpty" class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 text-text-sub/20 text-2xl font-bold select-none pointer-events-none">Sign Here</p>
                    </div>
                    <div class="flex justify-end mt-2">
                        <x-button variant="link" @click="clear">
                            <span class="material-symbols-outlined text-sm">restart_alt</span>
                            Clear Signature
                        </x-button>
                    </div>
                </div>
            </x-card>
        </div>
        <!-- Right Column: Summary & Payment -->
        <div class="lg:col-span-4 flex flex-col gap-6">
            <!-- Booking Summary Card -->
            <x-card class="sticky top-24">
                <div class="relative h-32 w-full">
                    <div class="absolute inset-0 bg-cover bg-center rounded-t-xl" data-alt="Interior of a luxury hotel deluxe suite bedroom" style='background-image: url("https://images.unsplash.com/photo-1611892440504-42a792e24d32?q=80&w=2070&auto=format&fit=crop&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D");'></div>
                    <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent rounded-t-xl"></div>
                    <div class="absolute bottom-3 left-4 text-white">
                        <h3 class="text-lg font-bold shadow-sm">{{ $booking->room_type }}</h3>
                    </div>
                </div>
                <div class="p-6 space-y-6">
                    <!-- Breakdown -->
                    <div class="space-y-3">
                        <div class="flex justify-between text-sm">
                            <span class="text-text-sub">Total Cost</span>
                            <span class="font-medium text-text-main dark:text-text-light">${{ number_format($booking->total_cost, 2) }}</span>
                        </div>
                    </div>
                    <div class="border-t border-dashed border-stone-200 dark:border-stone-700"></div>
                    <!-- Total -->
                    <div class="flex justify-between items-end">
                        <span class="text-base font-bold text-text-sub">Total Due</span>
                        <span class="text-2xl font-extrabold text-primary">${{ number_format($booking->total_cost, 2) }}</span>
                    </div>
                    <!-- Payment Status -->
                    <div class="bg-primary/10 rounded-lg p-3 flex items-start gap-3">
                        <span class="material-symbols-outlined text-primary mt-0.5">info</span>
                        <div>
                            <p class="text-sm font-bold text-text-main dark:text-text-light">Payment Required</p>
                            <p class="text-xs text-text-sub">Card on file will be charged upon completion.</p>
                        </div>
                    </div>
                    <!-- Action Buttons -->
                    <div class="space-y-3 pt-2">
                        <x-button as="a" href="{{ route('bookings.checkout', $booking) }}" class="w-full">
                            <span class="material-symbols-outlined">check_circle</span>
                            Complete Check-in
                        </x-button>
                        <x-button variant="secondary" class="w-full">
                            <span class="material-symbols-outlined">print</span>
                            Print Reg. Card
                        </x-button>
                    </div>
                </div>
            </x-card>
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
