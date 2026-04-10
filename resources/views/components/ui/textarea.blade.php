@props([
    'label' => null,
    'name' => null,
    'rows' => 4,
    'hint' => null,
    'class' => '',
])

<div>
    @if($label)
        <label @if($name) for="{{ $name }}" @endif class="mb-1 block text-sm font-semibold text-slate-700">
            {{ $label }}
        </label>
    @endif
    <textarea
        @if($name) id="{{ $name }}" name="{{ $name }}" @endif
        rows="{{ $rows }}"
        {{ $attributes->merge(['class' => "app-input {$class}"]) }}
    >{{ $slot }}</textarea>
    @if($hint)
        <p class="mt-1 text-xs text-slate-500">{{ $hint }}</p>
    @endif
</div>
