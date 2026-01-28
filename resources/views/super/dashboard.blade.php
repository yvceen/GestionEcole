<x-super-layout title="Super Admin">
    <div class="flex items-start justify-between gap-4">
        <div>
            <h1 class="text-2xl font-semibold tracking-tight text-slate-900">Schools</h1>
            <p class="mt-1 text-sm text-slate-500">تقدر تزيد مدارس جدد وتراقب عدد المستخدمين.</p>
        </div>

        <a href="{{ route('super.schools.create') }}"
           class="rounded-2xl bg-black text-white px-5 py-2.5 text-sm font-semibold hover:bg-slate-900">
            + Nouvelle école
        </a>
    </div>

    @if(session('success'))
        <div class="mt-6 rounded-3xl border border-emerald-200 bg-emerald-50 p-4 text-emerald-900">
            {{ session('success') }}
        </div>
    @endif

    <div class="mt-6 grid grid-cols-1 md:grid-cols-2 gap-4">
        @foreach($schools as $s)
            <div class="rounded-[28px] border border-black/5 bg-white p-5 shadow-[0_18px_45px_-30px_rgba(0,0,0,.25)]">
                <div class="flex items-start justify-between gap-4">
                    <div>
                        <div class="text-sm font-semibold text-slate-900">{{ $s->name }}</div>
                        <div class="mt-1 text-xs text-slate-500">
                            Slug: <span class="font-semibold text-slate-900">{{ $s->slug }}</span>
                        </div>
                        <div class="mt-2 text-xs text-slate-500">
                            Utilisateurs: <span class="font-semibold text-slate-900">{{ $s->users_count }}</span>
                        </div>

                        <div class="mt-3">
                            @if($s->is_active)
                                <span class="inline-flex items-center rounded-full border border-emerald-200 bg-emerald-50 px-3 py-1 text-xs font-semibold text-emerald-800">
                                    Active
                                </span>
                            @else
                                <span class="inline-flex items-center rounded-full border border-rose-200 bg-rose-50 px-3 py-1 text-xs font-semibold text-rose-800">
                                    Inactive
                                </span>
                            @endif
                        </div>
                    </div>

                    <div class="flex flex-col items-end gap-2">
                        <span class="inline-flex items-center rounded-full border border-black/10 bg-white px-3 py-1 text-xs font-semibold text-slate-700">
                            ID: {{ $s->id }}
                        </span>

                        <div class="flex items-center gap-2">
                            <a href="{{ route('super.schools.edit', $s) }}"
                               class="rounded-xl border border-black/10 bg-white px-3 py-2 text-xs font-semibold text-slate-800 hover:bg-slate-50">
                                Modifier
                            </a>

                            <form method="POST" action="{{ route('super.schools.destroy', $s) }}"
                                  onsubmit="return confirm('⚠️ Suppression définitive. Tout ce qui est lié à cette école sera supprimé (élèves, classes, cours, devoirs...). Continuer ?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                        class="rounded-xl border border-rose-200 bg-rose-50 px-3 py-2 text-xs font-semibold text-rose-700 hover:bg-rose-100">
                                    Supprimer
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</x-super-layout>
