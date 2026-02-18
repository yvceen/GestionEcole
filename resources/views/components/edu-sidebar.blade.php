@props([
    'nav' => [],
    'heading' => 'Navigation',
    'label' => 'Navigation',
    'tip' => null,
    'user' => null,
])

@php
    use Illuminate\Support\Facades\Route;
@endphp

<div class="edu-sidebar-root" data-edu-sidebar-root data-edu-sidebar-open="false">
    <div class="edu-sidebar-overlay" data-edu-sidebar-overlay aria-hidden="true"></div>
    <div class="edu-sidebar-panel" data-edu-sidebar-panel role="navigation" aria-label="{{ $heading }}">
        <div class="edu-sidebar-head">
            <div>
                <p class="text-xs font-semibold uppercase tracking-[0.3em] text-slate-500">{{ $label }}</p>
                <p class="text-lg font-semibold text-slate-900 leading-tight">{{ $heading }}</p>
            </div>
            <button type="button" class="edu-sidebar-close lg:hidden" data-edu-sidebar-close aria-label="Fermer la navigation">
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none">
                    <path d="M6 6l12 12M18 6L6 18" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                </svg>
            </button>
        </div>

        <div class="edu-sidebar-user">
            <x-school-logo :size="44" />
            <div>
                <div class="text-sm font-semibold text-slate-900">{{ $user?->name ?? 'Utilisateur' }}</div>
                <span class="text-xs text-slate-500 capitalize">{{ $user?->role ?? 'Équipe éducative' }}</span>
            </div>
        </div>

        <nav class="edu-sidebar-nav" aria-label="{{ $heading }} liens">
            @foreach ($nav as $item)
                @php
                    $routeName = $item['route'] ?? null;
                    $hasRoute = $routeName && Route::has($routeName);
                    $isActive = $item['active'] ?? false;
                    $classes = 'edu-sidebar-item' . ($isActive ? ' edu-sidebar-item-active' : '');
                @endphp

                @if ($hasRoute)
                    <a href="{{ route($routeName) }}" class="{{ $classes }}">
                        <span class="edu-sidebar-icon">
                            <svg viewBox="0 0 24 24" fill="none">
                                <path d="M4 7h16M4 12h16M4 17h10" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                            </svg>
                        </span>
                        <span class="flex-1 text-sm font-semibold">{{ $item['label'] }}</span>
                        <span class="text-xs text-slate-500 opacity-70">→</span>
                    </a>
                @else
                    <div class="{{ $classes }} edu-sidebar-item-disabled">
                        <span class="edu-sidebar-icon">
                            <svg viewBox="0 0 24 24" fill="none">
                                <path d="M4 7h16M4 12h16M4 17h10" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                            </svg>
                        </span>
                        <span class="flex-1 text-sm font-semibold">{{ $item['label'] }}</span>
                        <span class="text-xs text-slate-400 opacity-50">—</span>
                    </div>
                @endif
            @endforeach
        </nav>

        @if ($tip)
            <div class="edu-sidebar-tip">
                {{ $tip }}
            </div>
        @endif
    </div>
</div>

@once
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const root = document.querySelector('[data-edu-sidebar-root]');
            if (!root) return;

            const overlay = root.querySelector('[data-edu-sidebar-overlay]');
            const closeBtn = root.querySelector('[data-edu-sidebar-close]');
            const openBtns = document.querySelectorAll('[data-edu-sidebar-toggle-target="eduNav"]');

            const setOpen = (value) => root.setAttribute('data-edu-sidebar-open', value ? 'true' : 'false');
            const close = () => setOpen(false);

            openBtns.forEach((btn) => btn.addEventListener('click', () => setOpen(true)));
            overlay?.addEventListener('click', close);
            closeBtn?.addEventListener('click', close);

            document.addEventListener('keydown', (event) => {
                if (event.key === 'Escape') close();
            });
        });
    </script>
@endonce
