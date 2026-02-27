@props([
'variant' => 'primary',
'size' => 'base',
])

@php
$baseClasses = 'inline-flex items-center justify-center rounded-lg font-bold transition-colors focus:outline-none focus:ring-2 focus:ring-offset-2 dark:focus:ring-offset-background-dark';

$variantClasses = [
'primary' => 'bg-primary text-white hover:bg-primary/90 focus:ring-primary',
'secondary' => 'bg-stone-200 text-text-main dark:bg-stone-700 dark:text-text-light hover:bg-stone-300 dark:hover:bg-stone-600 focus:ring-stone-400',
'danger' => 'bg-red-500 text-white hover:bg-red-600 focus:ring-red-500',
'ghost' => 'hover:bg-stone-100 dark:hover:bg-stone-800 text-text-sub focus:ring-primary',
'icon' => 'bg-stone-200 text-text-main dark:bg-stone-700 dark:text-text-light hover:bg-stone-300 dark:hover:bg-stone-600 focus:ring-stone-400',
'link' => 'text-primary hover:text-primary/80 underline p-0 focus:ring-0',
];

$sizeClasses = [
'sm' => 'px-3 py-1.5 text-xs',
'base' => 'px-4 py-2 text-sm',
'lg' => 'px-6 py-3 text-base',
'icon' => 'p-2',
];

$classes = "$baseClasses {$variantClasses[$variant]} {$sizeClasses[$size]}";
@endphp

<button {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</button>