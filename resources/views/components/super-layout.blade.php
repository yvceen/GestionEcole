@props(['title' => 'Super Admin'])

@php
    $user = auth()->user();
@endphp

<x-app-layout>
    <div class="min-h-screen bg-[#F5F5F7] text-slate-900">
        {{-- Soft background --}}
        <div class="pointer-events-none fixed inset-0 -z-10">
            <div class="absolute -top-24 -left-24 h-96 w-96 rounded-full bg-white/60 blur-3xl"></div>
            <div class="absolute top-40 -right-24 h-[28rem] w-[28rem] rounded-full bg-white/60 blur-3xl"></div>
            <div class="absolute bottom-0 left-1/3 h-[30rem] w-[30rem] rounded-full bg-white/40 blur-3xl"></div>
        </div>

        {{-- Topbar --}}
        <header class="sticky top-0 z-40">
            <div class="border-b border-black/5 bg-white/75 backdrop-blur-xl">
                <div class="mx-auto max-w-[1200px] px-4 sm:px-6 lg:px-8">
                    <div class="flex h-16 items-center justify-between">
                        <div class="flex items-center gap-3">
                            <div class="h-10 w-10 rounded-2xl bg-black text-white grid place-items-center shadow-sm shadow-black/10">
                                <span class="text-sm font-semibold">SA</span>
                            </div>
                            <div class="leading-tight">
                                <div class="text-sm font-semibold text-slate-900">SaaS Super Admin</div>
                                <div class="text-xs text-slate-500">Gestion des écoles</div>
                            </div>
                        </div>

                        <div class="flex items-center gap-3">
                            <div class="hidden sm:block text-right">
                                <div class="text-sm font-semibold text-slate-900">{{ $user?->name }}</div>
                                <div class="text-xs text-slate-500 capitalize">{{ $user?->role }}</div>
                            </div>

                            <x-dropdown align="right" width="48">
                                <x-slot name="trigger">
                                    <button type="button"
                                        class="inline-flex items-center gap-2 rounded-2xl border border-black/5 bg-white px-3 py-2 text-sm shadow-[0_10px_25px_-18px_rgba(0,0,0,.35)] hover:shadow-[0_14px_32px_-20px_rgba(0,0,0,.45)] transition">
                                        <span class="h-9 w-9 rounded-2xl bg-slate-900 text-white grid place-items-center text-xs font-semibold">
                                            {{ strtoupper(substr($user?->name ?? 'S', 0, 1)) }}
                                        </span>
                                        <span class="hidden sm:inline font-medium text-slate-800">Compte</span>
                                        <svg class="h-4 w-4 text-slate-600" viewBox="0 0 20 20" fill="currentColor">
                                            <path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 011.06.02L10 10.94l3.71-3.71a.75.75 0 111.06 1.06l-4.24 4.25a.75.75 0 01-1.06 0L5.21 8.29a.75.75 0 01.02-1.08z" clip-rule="evenodd" />
                                        </svg>
                                    </button>
                                </x-slot>

                                <x-slot name="content">
                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <x-dropdown-link :href="route('logout')"
                                            onclick="event.preventDefault(); this.closest('form').submit();">
                                            Déconnexion
                                        </x-dropdown-link>
                                    </form>
                                </x-slot>
                            </x-dropdown>
                        </div>
                    </div>
                </div>
            </div>
        </header>

        <div class="mx-auto max-w-[1200px] px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-12 gap-6 py-8">
                <aside class="col-span-12 lg:col-span-3">
                    <div class="lg:sticky lg:top-24 space-y-4">
                        <div class="rounded-[28px] border border-black/5 bg-white p-5 shadow-[0_18px_45px_-30px_rgba(0,0,0,.45)]">
                            <div class="text-sm font-semibold text-slate-900">{{ $title }}</div>
                            <div class="mt-1 text-xs text-slate-500">Outils SaaS</div>

                            @php
                                $linkBase = "mt-4 flex items-center justify-between rounded-2xl px-3 py-2.5 text-sm font-semibold transition";
                                $inactive = "text-slate-700 hover:bg-slate-900/5";
                                $active = "bg-black text-white shadow-sm";
                            @endphp

                            <a href="{{ route('super.dashboard') }}"
                               class="{{ $linkBase }} {{ request()->is('super/dashboard') ? $active : $inactive }}">
                                <span>Dashboard</span><span class="opacity-70">→</span>
                            </a>

                            <a href="{{ route('super.schools.create') }}"
                               class="{{ $linkBase }} {{ request()->is('super/schools/create') ? $active : $inactive }}">
                                <span>Créer école</span><span class="opacity-70">→</span>
                            </a>
                        </div>
                    </div>
                </aside>

                <main class="col-span-12 lg:col-span-9">
                    <div class="rounded-[32px] border border-black/5 bg-white shadow-[0_22px_60px_-40px_rgba(0,0,0,.50)] overflow-hidden">
                        <div class="px-6 py-5 sm:px-8 sm:py-6 border-b border-black/5">
                            <div class="text-sm font-semibold text-slate-900">{{ $header ?? '' }}</div>
                        </div>
                        <div class="p-6 sm:p-8">
                            {{ $slot }}
                        </div>
                    </div>
                </main>
            </div>
        </div>
    </div>
</x-app-layout>
