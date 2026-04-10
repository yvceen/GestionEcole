@props([
    'variant' => 'info',
])

@php
    $styles = match ($variant) {
        'success' => 'border-teal-200 bg-teal-50 text-teal-800',
        'error' => 'border-red-200 bg-red-50 text-red-800',
        'warning' => 'border-amber-200 bg-amber-50 text-amber-800',
        default => 'border-blue-200 bg-blue-50 text-blue-800',
    };
@endphp

<div {{ $attributes->merge(['class' => "rounded-2xl border px-4 py-3 text-sm {$styles}"]) }}>
    {{ $slot }}
</div>
