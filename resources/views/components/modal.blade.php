@props([
    'name' => '',
    'title' => '',
    'show' => false,
])

<div
    x-data="{
        show: {{ $show ? 'true' : 'false' }},
        name: '{{ $name }}',
        close() {
            this.show = false;
            $dispatch('modal-closed', { name: this.name });
        }
    }"
    x-show="show"
    x-on:open-modal.window="show = ($event.detail.name === name)"
    x-on:close-modal.window="close()"
    x-on:keydown.escape.window="close()"
    style="display: none;"
    class="fixed inset-0 z-50 flex items-center justify-center p-4 sm:p-0"
    x-cloak
>
    <!-- Overlay -->
    <div x-show="show" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" class="fixed inset-0 bg-black/50" x-on:click="close()"></div>

    <!-- Modal Dialog -->
    <div
        x-show="show"
        x-transition:enter="ease-out duration-300"
        x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
        x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
        x-transition:leave="ease-in duration-200"
        x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
        x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
        class="relative w-full max-w-lg bg-surface-light dark:bg-surface-dark rounded-xl shadow-xl transform transition-all"
    >
        <!-- Header -->
        <div class="flex items-center justify-between p-4 border-b border-stone-200 dark:border-stone-800">
            <h3 class="text-lg font-bold text-text-main dark:text-text-light">{{ $title }}</h3>
            <x-button variant="ghost" size="icon" x-on:click="close()">
                <span class="material-symbols-outlined">close</span>
            </x-button>
        </div>

        <!-- Content -->
        <div class="p-6">
            {{ $slot }}
        </div>
    </div>
</div>
