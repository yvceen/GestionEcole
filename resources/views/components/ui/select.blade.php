@props([
    'label' => null,
    'name' => null,
    'hint' => null,
    'class' => '',
])

<div>
    @if($label)
        <label @if($name) for="{{ $name }}" @endif class="mb-1 block text-sm font-semibold text-slate-700">
            {{ $label }}
        </label>
    @endif
    <select
        @if($name) id="{{ $name }}" name="{{ $name }}" @endif
        {{ $attributes->merge(['class' => "app-input {$class}"]) }}
    >
        {{ $slot }}
    </select>
    @if($hint)
        <p class="mt-1 text-xs text-slate-500">{{ $hint }}</p>
    @endif
</div>
