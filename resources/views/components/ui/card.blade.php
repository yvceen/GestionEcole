@props([
    'title' => null,
    'subtitle' => null,
    'padding' => 'p-6',
    'class' => '',
])

<section {{ $attributes->merge(['class' => "app-card rounded-2xl {$padding} {$class}"]) }}>
    @if($title || $subtitle)
        <header class="mb-4">
            @if($title)
                <h2 class="text-base font-semibold text-slate-900">{{ $title }}</h2>
            @endif
            @if($subtitle)
                <p class="mt-1 text-sm text-slate-500">{{ $subtitle }}</p>
            @endif
        </header>
    @endif
    {{ $slot }}
</section>
