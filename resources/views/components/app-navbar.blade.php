@props([
    'title' => null,
    'links' => [],
    'navigationTitle' => 'Navigation principale',
])

@php
    use App\Models\AppNotification;
    use Illuminate\Support\Facades\Route;
    use Illuminate\Support\Facades\Schema;
    use Illuminate\Support\Facades\Storage;
    use Illuminate\Support\Str;

    $user = auth()->user();
    $currentSchool = app()->bound('currentSchool')
        ? app('currentSchool')
        : (app()->bound('current_school') ? app('current_school') : null);

    $roleLabel = match ($user?->role) {
        'super_admin' => 'Super administrateur',
        'admin' => 'Administrateur',
        'director' => 'Directeur',
        'teacher' => 'Enseignant',
        'parent' => 'Parent',
        'student' => 'Eleve',
        default => 'Utilisateur',
    };

    $logoPath = $currentSchool?->logo ?? $currentSchool?->logo_path ?? null;
    $schoolName = $currentSchool?->name ?? 'MyEdu';
    $schoolLogoUrl = null;
    if (is_string($logoPath) && $logoPath !== '') {
        $trimmedLogoPath = ltrim($logoPath, '/');
        if (Str::startsWith($logoPath, ['http://', 'https://'])) {
            $schoolLogoUrl = $logoPath;
        } else {
            $schoolLogoUrl = Storage::url($trimmedLogoPath);
        }
    }

    $quickLinks = collect(is_array($links) ? $links : [])
        ->filter(fn ($item) => is_array($item) && !empty($item['route']) && Route::has($item['route']))
        ->take(3)
        ->values();

    $roleActions = collect(match ((string) $user?->role) {
        'admin' => [
            ['label' => 'Nouveau devoir', 'route' => 'admin.homeworks.create'],
            ['label' => 'Valider devoirs', 'route' => 'admin.homeworks.index'],
            ['label' => 'Messages', 'route' => 'admin.messages.index'],
        ],
        'teacher' => [
            ['label' => 'Nouveau devoir', 'route' => 'teacher.homeworks.create'],
            ['label' => 'Mes devoirs', 'route' => 'teacher.homeworks.index'],
            ['label' => 'Messages', 'route' => 'teacher.messages.index'],
        ],
        'parent' => [
            ['label' => 'Mes enfants', 'route' => 'parent.children.index'],
            ['label' => 'Rendez-vous', 'route' => 'parent.appointments.create'],
            ['label' => 'Messages', 'route' => 'parent.messages.index'],
        ],
        default => [],
    })->filter(fn ($item) => is_array($item) && !empty($item['route']) && Route::has($item['route']))->values();

    $notificationRoutePrefix = in_array((string) $user?->role, ['admin', 'teacher', 'student', 'parent'], true)
        ? (string) $user->role
        : null;
    $notificationUserColumn = Schema::hasTable('notifications') && Schema::hasColumn('notifications', 'recipient_user_id')
        ? 'recipient_user_id'
        : 'user_id';

    $notifications = collect();
    $notificationUnreadCount = 0;
    if (
        $user
        && $notificationRoutePrefix
        && Route::has($notificationRoutePrefix . '.notifications.index')
        && Schema::hasTable('notifications')
        && Schema::hasColumn('notifications', $notificationUserColumn)
    ) {
        $notifications = AppNotification::query()
            ->where($notificationUserColumn, $user->id)
            ->latest('id')
            ->limit(8)
            ->get();
        $notificationUnreadCount = AppNotification::query()
            ->where($notificationUserColumn, $user->id)
            ->whereNull('read_at')
            ->count();
    }

    $notificationsIndexUrl = $notificationRoutePrefix && Route::has($notificationRoutePrefix . '.notifications.index')
        ? route($notificationRoutePrefix . '.notifications.index')
        : null;
@endphp

<style>[x-cloak]{display:none!important;}</style>

<header
    x-data="{
        mobileOpen: false,
        hasShadow: false,
        unreadCount: {{ (int) $notificationUnreadCount }},
        refreshTimer: null,
        init() {
            this.handleScroll();
            window.addEventListener('scroll', () => this.handleScroll(), { passive: true });
            window.addEventListener('mobile-sidebar-changed', (event) => {
                this.mobileOpen = !!(event?.detail?.open);
            });
            window.addEventListener('resize', () => {
                if (window.innerWidth >= 1280) this.mobileOpen = false;
            });
            this.refreshUnreadCount();
            this.refreshTimer = setInterval(() => this.refreshUnreadCount(), 30000);
        },
        handleScroll() {
            this.hasShadow = window.scrollY > 8;
        },
        async refreshUnreadCount() {
            const url = @js($notificationsIndexUrl);
            if (!url) return;
            try {
                const response = await fetch(window.location.href, {
                    headers: { 'X-Requested-With': 'XMLHttpRequest' },
                    credentials: 'same-origin',
                    cache: 'no-store',
                });
                if (!response.ok) return;
                const html = await response.text();
                const match = html.match(/data-notification-unread=\"(\\d+)\"/);
                if (match && match[1] !== undefined) {
                    this.unreadCount = Number(match[1]);
                }
            } catch (e) {
            }
        }
    }"
    class="sticky top-0 z-30 border-b border-blue-100/80 bg-white/70 backdrop-blur-xl transition-shadow duration-300"
    :class="hasShadow ? 'shadow-[0_12px_40px_-26px_rgba(15,23,42,.45)]' : ''"
    data-notification-unread="{{ (int) $notificationUnreadCount }}"
>
    <div class="mx-auto flex h-16 max-w-7xl items-center justify-between gap-3 px-4 sm:px-6 lg:px-8">
        <div class="flex min-w-0 items-center gap-3">
            <button
                type="button"
                class="relative z-50 grid h-9 w-9 place-items-center rounded-xl border border-slate-200 bg-white/85 text-slate-700 hover:bg-slate-50 xl:hidden"
                @click="$dispatch('toggle-mobile-sidebar')"
                @keydown.escape.window="$dispatch('close-mobile-sidebar')"
                aria-label="Ouvrir le menu"
                aria-controls="app-mobile-sidebar"
                :aria-expanded="mobileOpen ? 'true' : 'false'"
            >
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 6h18M3 12h18M3 18h18"/>
                </svg>
            </button>

            <div class="grid h-10 w-10 place-items-center overflow-hidden rounded-xl ring-1 ring-slate-200/80">
                @if($schoolLogoUrl)
                    <img src="{{ $schoolLogoUrl }}" class="h-full w-full object-contain" alt="Logo ecole" />
                @else
                    <img src="{{ asset('images/edulogo.jpg') }}?v=3" class="h-full w-full object-cover" alt="MyEdu" />
                @endif
            </div>

            <div class="min-w-0 leading-tight">
                <p class="truncate text-sm font-bold text-slate-900">{{ $schoolName }}</p>
                <p class="truncate text-xs text-slate-600">MyEdu</p>
            </div>
        </div>

        <div class="hidden w-full max-w-sm lg:block">
            <input class="app-input h-10 text-slate-900 placeholder:text-slate-500" type="search" placeholder="Rechercher un eleve, un cours, un devoir..." aria-label="Rechercher">
        </div>

        <div class="flex items-center gap-2 sm:gap-3">
            @if($quickLinks->isNotEmpty())
                <div class="hidden items-center gap-2 xl:flex">
                    @foreach($quickLinks as $item)
                        <a href="{{ route($item['route']) }}" class="rounded-xl border border-slate-200 bg-white/80 px-2.5 py-1.5 text-xs font-semibold text-slate-700 hover:bg-slate-50">
                            {{ $item['label'] }}
                        </a>
                    @endforeach
                </div>
            @endif

            @if($roleActions->isNotEmpty())
                <details class="relative hidden md:block">
                    <summary class="app-button-secondary px-3 list-none cursor-pointer">Actions</summary>
                    <div class="absolute right-0 z-50 mt-2 w-52 rounded-2xl border border-slate-200 bg-white p-2 shadow-xl">
                        @foreach($roleActions as $action)
                            <a href="{{ route($action['route']) }}" class="block rounded-xl px-3 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50">{{ $action['label'] }}</a>
                        @endforeach
                    </div>
                </details>
            @endif

            @if($notificationRoutePrefix && Route::has($notificationRoutePrefix . '.notifications.index'))
                <details class="relative">
                    <summary class="app-button-secondary px-3 list-none cursor-pointer" aria-label="Notifications">
                        <span class="relative inline-flex">
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.4-1.4A2 2 0 0118 14.2V11a6 6 0 10-12 0v3.2a2 2 0 01-.6 1.4L4 17h5m6 0a3 3 0 11-6 0m6 0H9"/>
                            </svg>
                            <template x-if="unreadCount > 0">
                                <span class="absolute -right-2 -top-2 inline-flex h-4 min-w-4 items-center justify-center rounded-full bg-rose-600 px-1 text-[10px] font-bold text-white">
                                    <span x-text="unreadCount > 99 ? '99+' : unreadCount"></span>
                                </span>
                            </template>
                        </span>
                    </summary>
                    <div class="absolute right-0 z-50 mt-2 w-96 rounded-2xl border border-slate-200 bg-white p-3 shadow-xl">
                        <div class="mb-2 flex items-center justify-between">
                            <p class="text-sm font-semibold text-slate-900">Notifications</p>
                            <a href="{{ route($notificationRoutePrefix . '.notifications.index') }}" class="text-xs font-semibold text-slate-700 hover:underline">Voir tout</a>
                        </div>
                        <div class="max-h-80 space-y-2 overflow-auto">
                            @forelse($notifications as $n)
                                <a href="{{ route($notificationRoutePrefix . '.notifications.open', $n) }}" class="block rounded-xl border border-slate-200 p-3 hover:bg-slate-50">
                                    <p class="text-xs font-semibold text-slate-900">{{ $n->title }}</p>
                                    <p class="mt-1 text-xs text-slate-600">{{ Str::limit($n->body, 90) }}</p>
                                    <p class="mt-1 text-[11px] text-slate-500">{{ optional($n->created_at)->diffForHumans() }}</p>
                                </a>
                            @empty
                                <p class="rounded-xl border border-slate-200 p-3 text-xs text-slate-600">Aucune notification.</p>
                            @endforelse
                        </div>
                    </div>
                </details>
            @else
                <button type="button" class="app-button-secondary px-3" aria-label="Notifications">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.4-1.4A2 2 0 0118 14.2V11a6 6 0 10-12 0v3.2a2 2 0 01-.6 1.4L4 17h5m6 0a3 3 0 11-6 0m6 0H9"/>
                    </svg>
                </button>
            @endif

            <details class="relative">
                <summary class="list-none cursor-pointer">
                    <div class="flex items-center gap-2 rounded-xl border border-slate-200 bg-white/80 px-2 py-1.5 hover:bg-slate-50">
                        <div class="grid h-8 w-8 place-items-center rounded-full bg-blue-600 text-xs font-semibold text-white">
                            {{ strtoupper(substr($user?->name ?? 'U', 0, 1)) }}
                        </div>
                        <div class="hidden text-left sm:block">
                            <p class="max-w-28 truncate text-xs font-semibold text-slate-900">{{ $user?->name }}</p>
                            <p class="text-[11px] text-slate-500">{{ $roleLabel }}</p>
                        </div>
                    </div>
                </summary>
                <div class="absolute right-0 z-50 mt-2 w-56 rounded-2xl border border-slate-200 bg-white p-2 shadow-xl">
                    @if(Route::has('profile.edit'))
                        <a href="{{ route('profile.edit') }}" class="block rounded-xl px-3 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50">Mon profil</a>
                    @endif
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="mt-1 block w-full rounded-xl px-3 py-2 text-left text-sm font-medium text-rose-600 hover:bg-rose-50">Deconnexion</button>
                    </form>
                </div>
            </details>
        </div>
    </div>
</header>
