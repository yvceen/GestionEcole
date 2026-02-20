@props([
    'title' => 'Gestion des eleves',
    'subtitle' => '',
    'createRoute' => null,
])

<div class="mb-6 flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between">
    <div>
        <h1 class="app-title">{{ $title }}</h1>
        @if($subtitle)
            <p class="app-subtitle">{{ $subtitle }}</p>
        @endif
    </div>

    <div class="flex w-full flex-col gap-2 sm:flex-row sm:items-center sm:justify-end lg:w-auto">
        {{ $slot }}
        @if($createRoute)
            <x-ui.button :href="$createRoute" variant="primary" size="lg">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" class="h-4 w-4" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 5v14M5 12h14" />
                </svg>
                Nouvel eleve
            </x-ui.button>
        @endif
    </div>
</div>
