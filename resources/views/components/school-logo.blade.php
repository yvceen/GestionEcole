@props([
    'size' => 48,
])

@php
    $school = auth()->user()?->school;
    if (!$school && app()->bound('current_school')) {
        $school = app('current_school');
    }
    $logoPath = $school?->logo_path;
    $logoUrl = $logoPath
        ? \Illuminate\Support\Facades\Storage::url($logoPath)
        : asset('images/edulogo.jpg');
@endphp

<div {{ $attributes->merge(['class' => 'edu-logo-circle']) }} style="width: {{ (int) $size }}px; height: {{ (int) $size }}px;">
    <img src="{{ $logoUrl }}" alt="My Edu logo">
</div>
