<div x-show="isModalOpen" class="fixed inset-0 z-50 overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true" style="display: none;">
    <div class="flex items-end justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:block sm:p-0">
        <div x-show="isModalOpen" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" class="fixed inset-0 bg-background-dark/80 backdrop-blur-sm" @click="isModalOpen = false" aria-hidden="true"></div>

        <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>

        <div x-show="isModalOpen" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100" x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100" x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" class="inline-block align-bottom bg-surface-light dark:bg-surface-dark rounded-2xl text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-4xl sm:w-full">
            <div x-data="bookingModal(bookingData)">
                <!-- Modal Header -->
                <div class="px-8 py-6 border-b border-stone-200 dark:border-stone-700">
                    <h3 class="text-2xl font-bold text-text-main dark:text-text-light" id="modal-title">Edit Booking</h3>
                    <button type="button" @click="isModalOpen = false" class="absolute top-6 right-6 text-text-sub hover:text-text-main dark:hover:text-text-light transition-colors">
                        <span class="material-symbols-outlined">close</span>
                    </button>
                </div>

                <!-- Stepper -->
                <div class="px-8 py-6">
                    <div class="flex items-center justify-between">
                        <div class="flex flex-col items-center gap-2" :class="{ 'text-primary': step >= 1, 'text-text-sub': step < 1 }">
                            <div class="w-10 h-10 flex items-center justify-center rounded-full border-2" :class="{ 'bg-primary/10 border-primary': step >= 1, 'bg-stone-100 dark:bg-stone-800 border-stone-200 dark:border-stone-700': step < 1 }">
                                <span x-show="step > 1" class="material-symbols-outlined">check</span>
                                <span x-show="step <= 1">1</span>
                            </div>
                            <span class="text-sm font-bold">Guest Info</span>
                        </div>
                        <div class="flex-1 h-px mx-4 bg-stone-200 dark:bg-stone-700">
                            <div class="h-full bg-primary transition-all duration-300" :style="`width: ${step > 1 ? '100%' : '0%'}`"></div>
                        </div>
                        <div class="flex flex-col items-center gap-2" :class="{ 'text-primary': step >= 2, 'text-text-sub': step < 2 }">
                            <div class="w-10 h-10 flex items-center justify-center rounded-full border-2" :class="{ 'bg-primary/10 border-primary': step >= 2, 'bg-stone-100 dark:bg-stone-800 border-stone-200 dark:border-stone-700': step < 2 }">
                                <span x-show="step > 2" class="material-symbols-outlined">check</span>
                                <span x-show="step <= 2">2</span>
                            </div>
                            <span class="text-sm font-bold">Room Selection</span>
                        </div>
                         <div class="flex-1 h-px mx-4 bg-stone-200 dark:bg-stone-700">
                            <div class="h-full bg-primary transition-all duration-300" :style="`width: ${step > 2 ? '100%' : '0%'}`"></div>
                        </div>
                        <div class="flex flex-col items-center gap-2" :class="{ 'text-primary': step >= 3, 'text-text-sub': step < 3 }">
                            <div class="w-10 h-10 flex items-center justify-center rounded-full border-2" :class="{ 'bg-primary/10 border-primary': step >= 3, 'bg-stone-100 dark:bg-stone-800 border-stone-200 dark:border-stone-700': step < 3 }">
                                3
                            </div>
                            <span class="text-sm font-bold">Summary</span>
                        </div>
                    </div>
                </div>

                <!-- Step 1: Guest Info -->
                <div x-show="step === 1" class="px-8 pb-8">
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
                        <div class="sm:col-span-1">
                            <label class="block text-sm font-bold text-text-main dark:text-text-light">Guest Photo</label>
                            <div class="mt-1 flex items-center">
                                <span class="inline-block h-24 w-24 rounded-full overflow-hidden bg-stone-100 dark:bg-stone-800">
                                    <template x-if="guest.photoPreview">
                                        <img :src="guest.photoPreview" alt="Guest photo" class="h-full w-full object-cover">
                                    </template>
                                    <template x-if="!guest.photoPreview">
                                        <svg class="h-full w-full text-stone-300 dark:text-stone-600" fill="currentColor" viewBox="0 0 24 24">
                                            <path d="M24 20.993V24H0v-2.993A14.977 14.977 0 0012.004 15c4.904 0 9.26 2.354 11.996 5.993zM16.002 8.999a4 4 0 11-8 0 4 4 0 018 0z" />
                                        </svg>
                                    </template>
                                </span>
                                <label for="photo_edit" class="ml-5 bg-surface-light dark:bg-surface-dark py-2.5 px-4 border border-stone-200 dark:border-stone-700 rounded-lg text-sm font-bold text-text-main dark:text-text-light hover:bg-stone-50 dark:hover:bg-stone-800/50 cursor-pointer">
                                    <span>Upload Photo</span>
                                    <input id="photo_edit" name="photo" type="file" class="sr-only" @change="guest.photo = $event.target.files[0]; guest.photoPreview = URL.createObjectURL($event.target.files[0])">
                                </label>
                            </div>
                        </div>
                        <div class="sm:col-span-2 grid grid-cols-1 sm:grid-cols-2 gap-6">
                            <div>
                                <label for="first_name_edit" class="block text-sm font-bold text-text-main dark:text-text-light">First Name</label>
                                <input x-model="guest.firstName" type="text" name="first_name" id="first_name_edit" class="mt-1 block w-full pl-3 pr-3 py-2.5 border-stone-200 rounded-lg leading-5 bg-surface-light dark:bg-surface-dark placeholder-text-sub focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent sm:text-sm shadow-sm" placeholder="e.g. John">
                            </div>
                            <div>
                                <label for="last_name_edit" class="block text-sm font-bold text-text-main dark:text-text-light">Last Name</label>
                                <input x-model="guest.lastName" type="text" name="last_name" id="last_name_edit" class="mt-1 block w-full pl-3 pr-3 py-2.5 border-stone-200 rounded-lg leading-5 bg-surface-light dark:bg-surface-dark placeholder-text-sub focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent sm:text-sm shadow-sm" placeholder="e.g. Doe">
                            </div>
                            <div class="sm:col-span-2">
                                <label for="email_edit" class="block text-sm font-bold text-text-main dark:text-text-light">Email Address</label>
                                <input x-model="guest.email" type="email" name="email" id="email_edit" class="mt-1 block w-full pl-3 pr-3 py-2.5 border-stone-200 rounded-lg leading-5 bg-surface-light dark:bg-surface-dark placeholder-text-sub focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent sm:text-sm shadow-sm" placeholder="john.doe@example.com">
                            </div>
                            <div>
                                <label for="phone_number_edit" class="block text-sm font-bold text-text-main dark:text-text-light">Phone Number</label>
                                <input x-model="guest.phone" type="text" name="phone_number" id="phone_number_edit" class="mt-1 block w-full pl-3 pr-3 py-2.5 border-stone-200 rounded-lg leading-5 bg-surface-light dark:bg-surface-dark placeholder-text-sub focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent sm:text-sm shadow-sm" placeholder="+1 (555) 000-0000">
                            </div>
                            <div>
                                <label for="passport_number_edit" class="block text-sm font-bold text-text-main dark:text-text-light">ID / Passport Number</label>
                                <input x-model="guest.idNumber" type="text" name="passport_number" id="passport_number_edit" class="mt-1 block w-full pl-3 pr-3 py-2.5 border-stone-200 rounded-lg leading-5 bg-surface-light dark:bg-surface-dark placeholder-text-sub focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent sm:text-sm shadow-sm" placeholder="A12345678">
                            </div>
                        </div>
                    </div>
                     <div class="mt-8 flex justify-end gap-4">
                        <button type="button" @click="isModalOpen = false" class="px-6 py-2.5 text-sm font-bold text-text-sub hover:text-text-main dark:hover:text-text-light transition-colors rounded-lg">Cancel</button>
                        <button type="button" @click="step = 2" class="px-6 py-2.5 text-sm font-bold text-white bg-primary hover:bg-primary/90 rounded-lg shadow-md shadow-primary/30 flex items-center gap-2">
                            Next: Select Room
                            <span class="material-symbols-outlined">arrow_forward</span>
                        </button>
                    </div>
                </div>

                <!-- Step 2: Room Selection -->
                <div x-show="step === 2" class="px-8 pb-8" style="display: none;">
                    <div class="p-4 rounded-lg bg-stone-50 dark:bg-stone-900/50 border border-stone-200 dark:border-stone-700 flex items-center gap-4">
                        <div class="flex-1">
                             <label for="checkin_checkout_edit" class="block text-xs font-bold text-text-sub uppercase">Check-in - Check-out</label>
                             <input x-ref="checkin_checkout" type="text" id="checkin_checkout_edit" class="mt-1 block w-full bg-transparent font-bold text-text-main dark:text-text-light focus:outline-none" placeholder="Select Dates">
                        </div>
                        <div class="w-px h-8 bg-stone-200 dark:bg-stone-700"></div>
                        <div class="flex-1">
                             <label for="guests_edit" class="block text-xs font-bold text-text-sub uppercase">Guests</label>
                             <select x-model="booking.guests" id="guests_edit" class="mt-1 block w-full bg-transparent font-bold text-text-main dark:text-text-light focus:outline-none appearance-none">
                                <option>2 Adults</option>
                                <option>1 Adult</option>
                                <option>2 Adults, 1 Child</option>
                             </select>
                        </div>
                        <button class="px-6 py-2.5 text-sm font-bold text-white bg-primary hover:bg-primary/90 rounded-lg shadow-md shadow-primary/30">Update Search</button>
                    </div>
                    <p class="text-sm font-bold text-text-main dark:text-text-light my-6">Available Rooms <span class="text-text-sub font-medium">(4 types available)</span></p>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 h-[400px] overflow-y-auto pr-2">
                        <!-- Room Card 1 -->
                        <div @click="selectRoom(1)" :class="{ 'border-primary bg-primary/5 dark:bg-primary/10': booking.roomId === 1, 'border-transparent hover:border-primary/50 bg-stone-50 dark:bg-stone-800/50': booking.roomId !== 1 }" class="rounded-xl border-2 p-1 cursor-pointer">
                            <div class="h-48 rounded-lg bg-cover bg-center" style="background-image: url('https://images.unsplash.com/photo-1595526114035-0d45ed16433d?q=80&w=2070&auto=format&fit=crop&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D')"></div>
                            <div class="p-4">
                                <div class="flex justify-between items-start">
                                    <h4 class="text-xl font-bold text-text-main dark:text-text-light">Deluxe King Room</h4>
                                    <div class="text-right">
                                        <p class="text-xl font-bold text-primary">$450</p>
                                        <p class="text-xs text-text-sub">per night</p>
                                    </div>
                                </div>
                                <div class="text-sm text-text-sub flex items-center gap-4 mt-2">
                                    <span>1 King Bed</span>
                                    <span>&#8226;</span>
                                    <span>45m²</span>
                                    <span>&#8226;</span>
                                    <span>Ocean View</span>
                                </div>
                                <div class="flex items-center gap-2 mt-4">
                                    <span class="text-xs font-medium bg-stone-100 dark:bg-stone-800 text-text-sub px-2 py-1 rounded">Free Wifi</span>
                                    <span class="text-xs font-medium bg-stone-100 dark:bg-stone-800 text-text-sub px-2 py-1 rounded">Breakfast Included</span>
                                </div>
                                <button :class="{ 'bg-primary/20 text-primary': booking.roomId === 1, 'bg-primary text-white': booking.roomId !== 1 }" class="w-full mt-4 font-bold py-2.5 rounded-lg border-2 border-primary/50">
                                    <span x-show="booking.roomId === 1">Selected</span>
                                    <span x-show="booking.roomId !== 1">Select Room</span>
                                </button>
                            </div>
                        </div>
                        <!-- Room Card 2 -->
                         <div @click="selectRoom(2)" :class="{ 'border-primary bg-primary/5 dark:bg-primary/10': booking.roomId === 2, 'border-transparent hover:border-primary/50 bg-stone-50 dark:bg-stone-800/50': booking.roomId !== 2 }" class="rounded-xl border-2 p-1 cursor-pointer">
                            <div class="h-48 rounded-lg bg-cover bg-center" style="background-image: url('https://images.unsplash.com/photo-1582719478250-c89cae4dc85b?q=80&w=2070&auto=format&fit=crop&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D')"></div>
                            <div class="p-4">
                                <div class="flex justify-between items-start">
                                    <h4 class="text-xl font-bold text-text-main dark:text-text-light">Standard Twin Room</h4>
                                    <div class="text-right">
                                        <p class="text-xl font-bold text-primary">$280</p>
                                        <p class="text-xs text-text-sub">per night</p>
                                    </div>
                                </div>
                                <div class="text-sm text-text-sub flex items-center gap-4 mt-2">
                                    <span>2 Twin Beds</span>
                                    <span>&#8226;</span>
                                    <span>32m²</span>
                                    <span>&#8226;</span>
                                    <span>City View</span>
                                </div>
                                <div class="flex items-center gap-2 mt-4">
                                    <span class="text-xs font-medium bg-stone-100 dark:bg-stone-800 text-text-sub px-2 py-1 rounded">Free Wifi</span>
                                </div>
                                <button :class="{ 'bg-primary/20 text-primary': booking.roomId === 2, 'bg-primary text-white': booking.roomId !== 2 }" class="w-full mt-4 font-bold py-2.5 rounded-lg">
                                    <span x-show="booking.roomId === 2">Selected</span>
                                    <span x-show="booking.roomId !== 2">Select Room</span>
                                </button>
                            </div>
                        </div>
                    </div>
                    <div class="mt-8 flex justify-between items-center">
                        <button type="button" @click="step = 1" class="px-6 py-2.5 text-sm font-bold text-text-sub hover:text-text-main dark:hover:text-text-light transition-colors rounded-lg flex items-center gap-2">
                             <span class="material-symbols-outlined">arrow_back</span>
                            Back
                        </button>
                        <button type="button" @click="step = 3" class="px-6 py-2.5 text-sm font-bold text-white bg-primary hover:bg-primary/90 rounded-lg shadow-md shadow-primary/30 flex items-center gap-2">
                            Next: Final Summary
                             <span class="material-symbols-outlined">arrow_forward</span>
                        </button>
                    </div>
                </div>

                <!-- Step 3: Summary -->
                <div x-show="step === 3" class="p-8" style="display: none;">
                    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                        <div class="lg:col-span-2 flex flex-col gap-8">
                            <!-- Guest Info -->
                            <div class="p-6 bg-stone-50 dark:bg-stone-900/50 rounded-xl border border-stone-200 dark:border-stone-700">
                               <div class="flex items-center gap-4">
                                    <span class="material-symbols-outlined text-3xl text-primary">person</span>
                                    <div>
                                        <h4 class="font-bold text-text-main dark:text-text-light">GUEST INFORMATION</h4>
                                        <p class="text-sm text-text-sub" x-text="`${guest.firstName} ${guest.lastName}`"></p>
                                        <p class="text-sm text-text-sub" x-text="`${guest.email} / ${guest.phone}`"></p>
                                    </div>
                               </div>
                            </div>
                            <!-- Stay Details -->
                            <div class="p-6 bg-stone-50 dark:bg-stone-900/50 rounded-xl border border-stone-200 dark:border-stone-700">
                               <div class="flex items-center gap-4">
                                    <span class="material-symbols-outlined text-3xl text-primary">calendar_month</span>
                                    <div>
                                        <h4 class="font-bold text-text-main dark:text-text-light">STAY DETAILS</h4>
                                        <p class="text-sm text-text-sub" x-text="`Check-in: ${booking.checkIn} (3:00 PM) / Check-out: ${booking.checkOut} (11:00 AM)`"></p>
                                        <p class="font-bold text-sm text-text-main dark:text-text-light">Duration: <span x-text="duration"></span> Nights</p>
                                    </div>
                               </div>
                            </div>
                            <!-- Room Selection -->
                            <div class="p-6 bg-stone-50 dark:bg-stone-900/50 rounded-xl border border-stone-200 dark:border-stone-700 flex items-start gap-4">
                                <img src="https://images.unsplash.com/photo-1595526114035-0d45ed16433d?q=80&w=200&h=200&auto=format&fit=crop" class="size-24 rounded-lg object-cover" />
                                <div>
                                    <h4 class="font-bold text-text-main dark:text-text-light">ROOM SELECTION</h4>
                                    <p class="text-lg font-bold text-text-main dark:text-text-light">Deluxe King Room <span class="text-base text-text-sub font-medium">(Room 402 - 3rd Floor - Ocean View)</span></p>
                                    <div class="flex items-center gap-2 mt-2">
                                        <span class="text-xs font-medium bg-white dark:bg-stone-800 text-text-sub px-2 py-1 rounded">King Bed</span>
                                        <span class="text-xs font-medium bg-white dark:bg-stone-800 text-text-sub px-2 py-1 rounded">Free Wi-Fi</span>
                                        <span class="text-xs font-medium bg-white dark:bg-stone-800 text-text-sub px-2 py-1 rounded">Breakfast Included</span>
                                    </div>
                                </div>
                                <p class="text-lg font-bold text-primary ml-auto whitespace-nowrap">$112.50 <span class="text-sm font-normal text-text-sub">/night</span></p>
                            </div>
                             <!-- Special Requests -->
                            <div>
                                <label for="special_requests_edit" class="block text-sm font-bold text-text-main dark:text-text-light">Special Requests</label>
                                <textarea x-model="booking.specialRequests" name="special_requests" id="special_requests_edit" rows="3" class="mt-1 block w-full pl-3 pr-3 py-2.5 border-stone-200 rounded-lg leading-5 bg-surface-light dark:bg-surface-dark placeholder-text-sub focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent sm:text-sm shadow-sm" placeholder="Enter any special requests from the guest (e.g. early check-in, extra pillows)..."></textarea>
                            </div>
                        </div>
                        <!-- Price Breakdown -->
                        <div class="p-6 bg-stone-50 dark:bg-stone-900/50 rounded-xl border border-stone-200 dark:border-stone-700 h-fit">
                            <h4 class="text-lg font-bold text-text-main dark:text-text-light border-b border-stone-200 dark:border-stone-700 pb-4">Price Breakdown</h4>
                            <div class="flex flex-col gap-4 py-4 border-b border-stone-200 dark:border-stone-700">
                                <div class="flex justify-between text-sm">
                                    <span class="text-text-sub">Room Charge (<span x-text="duration"></span> nights)</span>
                                    <span class="font-bold text-text-main dark:text-text-light">$450.00</span>
                                </div>
                                <div class="flex justify-between text-sm">
                                    <span class="text-text-sub">Service Fee</span>
                                    <span class="font-bold text-text-main dark:text-text-light">$25.00</span>
                                </div>
                                <div class="flex justify-between text-sm">
                                    <span class="text-text-sub">Taxes (10%)</span>
                                    <span class="font-bold text-text-main dark:text-text-light">$47.50</span>
                                </div>
                            </div>
                            <div class="flex justify-between items-center py-4">
                                <span class="text-lg font-bold text-text-main dark:text-text-light">Total Amount</span>
                                <span class="text-2xl font-bold text-primary">$522.50</span>
                            </div>
                            <p class="text-xs text-text-sub text-center">Includes all applicable taxes and fees.</p>

                            <div class="flex justify-between items-center bg-stone-100 dark:bg-stone-800 p-3 rounded-lg mt-6">
                                <label for="send_confirmation_edit" class="text-sm font-bold text-text-main dark:text-text-light">Send Confirmation</label>
                                <div class="relative inline-block w-10 mr-2 align-middle select-none transition duration-200 ease-in">
                                    <input type="checkbox" name="send_confirmation" id="send_confirmation_edit" class="toggle-checkbox absolute block w-6 h-6 rounded-full bg-white border-4 appearance-none cursor-pointer"/>
                                    <label for="send_confirmation_edit" class="toggle-label block overflow-hidden h-6 rounded-full bg-stone-300 dark:bg-stone-700 cursor-pointer"></label>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="mt-8 flex justify-between items-center">
                         <button type="button" @click="step = 2" class="px-6 py-2.5 text-sm font-bold text-text-sub hover:text-text-main dark:hover:text-text-light transition-colors rounded-lg flex items-center gap-2">
                             <span class="material-symbols-outlined">arrow_back</span>
                            Back to Room Selection
                        </button>
                        <button type="button" @click="isModalOpen = false" class="px-8 py-3 text-base font-bold text-white bg-primary hover:bg-primary/90 rounded-lg shadow-lg shadow-primary/40 flex items-center gap-3">
                            <span class="material-symbols-outlined">check_circle</span>
                            Save Changes
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.toggle-checkbox:checked {
  right: 0;
  border-color: #f27f0d;
}
.toggle-checkbox:checked + .toggle-label {
  background-color: #f27f0d;
}
</style>

<script>
    function bookingModal(initialData = { guest: {}, booking: {} }) {
        return {
            step: 1,
            guest: {
                firstName: initialData.guest.firstName || '',
                lastName: initialData.guest.lastName || '',
                email: initialData.guest.email || '',
                phone: initialData.guest.phone || '',
                idNumber: initialData.guest.idNumber || '',
                photo: null,
                photoPreview: initialData.guest.photoPreview || null
            },
            booking: {
                checkIn: initialData.booking.checkIn || '',
                checkOut: initialData.booking.checkOut || '',
                guests: initialData.booking.guests || '2 Adults',
                roomId: initialData.booking.roomId || null,
                specialRequests: initialData.booking.specialRequests || ''
            },
            get duration() {
                if (!this.booking.checkIn || !this.booking.checkOut) return 0;
                const start = new Date(this.booking.checkIn);
                const end = new Date(this.booking.checkOut);
                return Math.ceil((end - start) / (1000 * 60 * 60 * 24));
            },
            init() {
                flatpickr(this.$refs.checkin_checkout, {
                    mode: "range",
                    dateFormat: "M d, Y",
                    defaultDate: [this.booking.checkIn, this.booking.checkOut],
                    onChange: (selectedDates) => {
                        if (selectedDates.length === 2) {
                            this.booking.checkIn = selectedDates[0].toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' });
                            this.booking.checkOut = selectedDates[1].toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' });
                        }
                    }
                });
            },
            selectRoom(roomId) {
                this.booking.roomId = roomId;
            }
        }
    }
</script>