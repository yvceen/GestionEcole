@props([
    'links' => null,
    'navigationTitle' => 'Navigation principale',
])

@php
    use Illuminate\Support\Facades\Route;

    $user = auth()->user();

    $defaultLinks = [];
    if (Route::has('dashboard')) {
        $defaultLinks[] = ['label' => 'Tableau de bord', 'route' => 'dashboard'];
    }

    if ($user) {
        $roleLinks = match ($user->role) {
            'admin' => [
                ['label' => 'Eleves', 'route' => 'admin.students.index'],
                ['label' => 'Utilisateurs', 'route' => 'admin.users.index'],
                ['label' => 'Finance', 'route' => 'admin.finance.index'],
                ['label' => 'Notifications', 'route' => 'admin.notifications.index'],
            ],
            'director' => [
                ['label' => 'Eleves', 'route' => 'director.students.index'],
                ['label' => 'Enseignants', 'route' => 'director.teachers.index'],
                ['label' => 'Suivi', 'route' => 'director.monitoring'],
            ],
            'teacher' => [
                ['label' => 'Cours', 'route' => 'teacher.courses.index'],
                ['label' => 'Devoirs', 'route' => 'teacher.homeworks.index'],
                ['label' => 'Messages', 'route' => 'teacher.messages.index'],
                ['label' => 'Notifications', 'route' => 'teacher.notifications.index'],
            ],
            'parent' => [
                ['label' => 'Mes enfants', 'route' => 'parent.children.index'],
                ['label' => 'Cours', 'route' => 'parent.courses.index'],
                ['label' => 'Devoirs', 'route' => 'parent.homeworks.index'],
                ['label' => 'Notifications', 'route' => 'parent.notifications.index'],
            ],
            'student' => [
                ['label' => 'Mes cours', 'route' => 'student.courses.index'],
                ['label' => 'Mes devoirs', 'route' => 'student.homeworks.index'],
                ['label' => 'Notifications', 'route' => 'student.notifications.index'],
            ],
            'super_admin' => [
                ['label' => 'Ecoles', 'route' => 'super.schools.create'],
            ],
            default => [],
        };

        foreach ($roleLinks as $item) {
            if (Route::has($item['route'])) {
                $defaultLinks[] = $item;
            }
        }
    }

    $resolvedLinks = is_array($links) && count($links) ? $links : $defaultLinks;

@endphp

<div
    class="app-shell-surface relative min-h-screen"
    x-data="{
        mobileOpen: false,
        closeSidebar() { this.mobileOpen = false; },
        toggleSidebar() { this.mobileOpen = !this.mobileOpen; },
    }"
    @toggle-mobile-sidebar.window="toggleSidebar()"
    @close-mobile-sidebar.window="closeSidebar()"
    @keydown.escape.window="closeSidebar()"
>
    <div class="app-shell-orb-1 pointer-events-none"></div>
    <div class="app-shell-orb-2 pointer-events-none"></div>
    <div class="app-shell-orb-3 pointer-events-none"></div>

    <div class="relative z-10 flex min-h-screen">
        <div
            x-cloak
            x-show="mobileOpen"
            x-transition.opacity
            class="fixed inset-0 z-40 bg-slate-900/35 backdrop-blur-[1px] xl:hidden"
            @click="closeSidebar()"
            aria-hidden="true"
        ></div>

        <aside
            id="app-mobile-sidebar"
            class="fixed inset-y-0 left-0 z-50 w-72 max-w-[85vw] border-r border-slate-200/70 bg-white/95 p-5 backdrop-blur transition-transform duration-300 ease-out xl:static xl:z-auto xl:w-72 xl:max-w-none xl:translate-x-0 xl:bg-white/85"
            :class="mobileOpen ? 'translate-x-0' : '-translate-x-full xl:translate-x-0'"
        >
            <div class="glass-panel p-4">
                <p class="text-xs font-semibold uppercase tracking-[0.2em] text-slate-500">{{ $navigationTitle }}</p>
                <nav class="mt-4 space-y-2">
                    @foreach($resolvedLinks as $item)
                        @php $active = request()->routeIs($item['route']) || request()->routeIs(str_replace('.index', '.*', $item['route'])); @endphp
                        <a href="{{ route($item['route']) }}"
                           class="app-sidebar-link {{ $active ? 'app-sidebar-link-active' : '' }}"
                           @click="closeSidebar()"
                        >
                            <span class="flex items-center gap-2">
                                <svg class="app-sidebar-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 7h16M4 12h16M4 17h10"/>
                                </svg>
                                {{ $item['label'] }}
                            </span>
                            <span class="text-xs opacity-80">-></span>
                        </a>
                    @endforeach
                </nav>
            </div>
        </aside>

        <div class="flex-1">
            <x-app-navbar :links="$resolvedLinks" :navigation-title="$navigationTitle" />
            <div x-effect="$dispatch('mobile-sidebar-changed', { open: mobileOpen })"></div>

            <main class="mx-auto max-w-7xl px-4 py-6 sm:px-6 lg:px-8">
                {{ $slot }}
            </main>
        </div>
    </div>
</div>
