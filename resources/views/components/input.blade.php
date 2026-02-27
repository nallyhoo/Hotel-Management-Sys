@props([
    'type' => 'text',
    'name' => '',
    'id' => '',
    'placeholder' => '',
    'value' => '',
    'disabled' => false,
])

@php
    $baseClasses = 'w-full px-4 py-2 rounded-lg bg-white dark:bg-surface-dark border border-stone-200 dark:border-stone-700 focus:outline-none focus:ring-2 focus:ring-primary/50 text-sm text-text-main dark:text-text-light placeholder-text-sub';
@endphp

<input 
    type="{{ $type }}" 
    name="{{ $name }}" 
    id="{{ $id }}" 
    placeholder="{{ $placeholder }}" 
    value="{{ $value }}"
    {{ $disabled ? 'disabled' : '' }}
    {{ $attributes->merge(['class' => $baseClasses]) }}
/>
