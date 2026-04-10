@props([
    'href' => null,
    'variant' => 'primary',
    'type' => 'button',
    'icon' => null,
    'size' => 'md',
    'form' => null,
    'class' => '',
])

@php
    $base = 'inline-flex items-center justify-center gap-2 rounded-xl font-semibold transition focus:outline-none focus:ring-2 focus:ring-offset-2';
    $sizes = [
        'sm' => 'px-3 py-1.5 text-xs',
        'md' => 'px-4 py-2 text-sm',
        'lg' => 'px-5 py-2.5 text-sm',
    ];
    $variants = [
        'primary' => 'bg-blue-600 text-white hover:bg-blue-700 focus:ring-blue-300',
        'soft' => 'border border-blue-100 bg-blue-50 text-blue-700 hover:bg-blue-100 focus:ring-blue-200',
        'outline' => 'border border-slate-300 bg-white text-slate-700 hover:bg-slate-50 focus:ring-slate-200',
        'secondary' => 'border border-teal-200 bg-white text-teal-700 hover:bg-teal-50 focus:ring-teal-200',
        'ghost' => 'border border-slate-200 bg-white text-slate-700 hover:bg-slate-50 focus:ring-slate-200',
        'danger' => 'border border-red-200 bg-red-50 text-red-700 hover:bg-red-100 focus:ring-red-200',
    ];
    $classes = trim($base.' '.($sizes[$size] ?? $sizes['md']).' '.($variants[$variant] ?? $variants['primary']).' '.$class);
@endphp

@if($href)
    <a href="{{ $href }}" {{ $attributes->merge(['class' => $classes]) }}>
        @if($icon)
            <span class="h-4 w-4">{!! $icon !!}</span>
        @endif
        {{ $slot }}
    </a>
@else
    <button type="{{ $type }}" @if($form) form="{{ $form }}" @endif {{ $attributes->merge(['class' => $classes]) }}>
        @if($icon)
            <span class="h-4 w-4">{!! $icon !!}</span>
        @endif
        {{ $slot }}
    </button>
@endif
