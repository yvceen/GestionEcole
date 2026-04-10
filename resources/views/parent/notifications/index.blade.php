<x-parent-layout title="Notifications">
    <div class="space-y-4">
        <div>
            <h2 class="text-xl font-semibold text-slate-900">Notifications</h2>
            <p class="text-sm text-slate-600">Historique de vos notifications ciblees.</p>
        </div>

        <div class="rounded-[28px] border border-black/10 bg-white/80 backdrop-blur-xl p-4 shadow-sm">
            <div class="space-y-3">
                @forelse($notifications as $notification)
                    <article class="rounded-2xl border border-black/10 bg-white p-4">
                        <div class="flex items-start justify-between gap-3">
                            <div>
                                <h3 class="text-sm font-semibold text-slate-900">{{ $notification->title }}</h3>
                                <p class="mt-1 text-sm text-slate-700">{{ $notification->body }}</p>
                                <p class="mt-2 text-xs text-slate-500">{{ optional($notification->created_at)->format('d/m/Y H:i') }}</p>
                            </div>
                            @if($notification->read_at)
                                <span class="rounded-xl border border-emerald-200 bg-emerald-50 px-2 py-1 text-xs font-semibold text-emerald-700">Lu</span>
                            @else
                                <span class="rounded-xl border border-amber-200 bg-amber-50 px-2 py-1 text-xs font-semibold text-amber-700">Nouveau</span>
                            @endif
                        </div>

                        <div class="mt-3 flex items-center gap-2">
                            <a
                                href="{{ route('parent.notifications.open', $notification) }}"
                                class="rounded-xl bg-slate-900 px-3 py-1.5 text-xs font-semibold text-white hover:bg-black"
                            >
                                Ouvrir
                            </a>
                            @if(!$notification->read_at)
                                <form method="POST" action="{{ route('parent.notifications.read', $notification) }}">
                                    @csrf
                                    <button class="rounded-xl border border-black/10 bg-white px-3 py-1.5 text-xs font-semibold text-slate-700 hover:bg-slate-50">
                                        Marquer lu
                                    </button>
                                </form>
                            @endif
                        </div>
                    </article>
                @empty
                    <div class="rounded-2xl border border-black/10 bg-white p-6 text-sm text-slate-600">
                        Aucune notification.
                    </div>
                @endforelse
            </div>
        </div>

        <div>
            {{ $notifications->links() }}
        </div>
    </div>
</x-parent-layout>

