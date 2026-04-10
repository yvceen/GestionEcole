<x-parent-layout title="Mes enfants">
    <div class="space-y-6">
        <div>
            <h1 class="text-2xl font-semibold text-slate-900">Mes enfants</h1>
            <p class="mt-1 text-sm text-slate-500">Accedez aux cours et devoirs de chaque enfant.</p>
        </div>

        @if($children->isEmpty())
            <div class="rounded-2xl border border-black/10 bg-white p-6 text-sm text-slate-600">
                Aucun eleve lie a ce compte parent.
            </div>
        @else
            <div class="grid gap-4 md:grid-cols-2">
                @foreach($children as $child)
                    <div class="rounded-2xl border border-black/10 bg-white p-5 shadow-sm">
                        <div class="text-lg font-semibold text-slate-900">{{ $child->full_name }}</div>
                        <div class="mt-1 text-sm text-slate-600">
                            Classe: {{ $child->classroom?->name ?? '-' }}
                            @if($child->classroom?->level)
                                ({{ $child->classroom->level->name }})
                            @endif
                        </div>

                        <div class="mt-4 flex gap-2">
                            <a href="{{ route('parent.children.courses', $child) }}"
                               class="rounded-xl bg-slate-900 px-3 py-2 text-xs font-semibold text-white hover:bg-black">
                                Voir cours
                            </a>
                            <a href="{{ route('parent.children.homeworks', $child) }}"
                               class="rounded-xl border border-black/10 px-3 py-2 text-xs font-semibold text-slate-800 hover:bg-slate-50">
                                Voir devoirs
                            </a>
                            @if(\Illuminate\Support\Facades\Route::has('parent.children.timetable'))
                                <a href="{{ route('parent.children.timetable', $child) }}"
                                   class="rounded-xl border border-teal-200 px-3 py-2 text-xs font-semibold text-teal-700 hover:bg-teal-50">
                                    Emploi du temps
                                </a>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</x-parent-layout>
