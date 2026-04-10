@props([
    'label' => null,
    'name' => null,
    'type' => 'text',
    'value' => null,
    'required' => false,
    'hint' => null,
    'class' => '',
])

<div>
    @if($label)
        <label @if($name) for="{{ $name }}" @endif class="mb-1 block text-sm font-semibold text-slate-700">
            {{ $label }}
        </label>
    @endif
    <input
        @if($name) id="{{ $name }}" name="{{ $name }}" @endif
        type="{{ $type }}"
        value="{{ $value }}"
        @if($required) required @endif
        {{ $attributes->merge(['class' => "app-input {$class}"]) }}
    >
    @if($hint)
        <p class="mt-1 text-xs text-slate-500">{{ $hint }}</p>
    @endif
</div>
