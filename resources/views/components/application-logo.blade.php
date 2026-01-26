@props(['size' => 40])

@php
    // يمكنك تبدّل الحروف حسب اسم المنصة
    $letters = config('app.name') ? strtoupper(substr(config('app.name'), 0, 2)) : 'SA';
@endphp

<div {{ $attributes->merge(['class' => 'inline-flex items-center gap-3']) }}>
    {{-- Logo mark --}}
    <div class="grid place-items-center rounded-2xl bg-slate-900 text-white shadow-sm"
         style="width: {{ (int)$size }}px; height: {{ (int)$size }}px;">
        <span class="text-sm font-semibold tracking-wide">{{ $letters }}</span>
    </div>

    {{-- Optional text (hidden on small if you want) --}}
    <div class="leading-tight">
        <div class="text-sm font-semibold text-slate-900">
            {{ config('app.name', 'SchoolApp') }}
        </div>
        <div class="text-xs text-slate-500">
            Plateforme scolaire
        </div>
    </div>
</div>
