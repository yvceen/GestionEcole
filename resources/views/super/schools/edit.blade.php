<x-super-layout title="Modifier école">
    <div class="flex items-start justify-between gap-4">
        <div>
            <h1 class="text-2xl font-semibold tracking-tight text-slate-900">Modifier l’école</h1>
            <p class="mt-1 text-sm text-slate-500">تقدر تبدل الاسم/slug و تفعل/تعطل المدرسة.</p>
        </div>

        <a href="{{ route('super.dashboard') }}"
           class="rounded-2xl border border-black/10 bg-white px-5 py-2.5 text-sm font-semibold hover:bg-slate-50">
            ← Retour
        </a>
    </div>

    @if ($errors->any())
        <div class="mt-6 rounded-3xl border border-rose-200 bg-rose-50 p-4 text-rose-900">
            <div class="font-semibold">Erreur :</div>
            <ul class="mt-2 list-disc pl-5 text-sm">
                @foreach ($errors->all() as $e)
                    <li>{{ $e }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @php
        $logoUrl = $school->logo_path
            ? \Illuminate\Support\Facades\Storage::url($school->logo_path)
            : asset('images/edulogo.jpg');
    @endphp

    <form method="POST" action="{{ route('super.schools.update', $school) }}" enctype="multipart/form-data"
          class="mt-6 rounded-[28px] border border-black/5 bg-white p-6 shadow-[0_18px_45px_-30px_rgba(0,0,0,.25)]">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="text-sm font-semibold text-slate-800">Nom de l’école</label>
                <input name="name" value="{{ old('name', $school->name) }}"
                       class="mt-2 w-full rounded-2xl border border-black/10 bg-white px-4 py-2.5 text-sm shadow-sm focus:outline-none focus:ring-2 focus:ring-black/10" />
            </div>

            <div>
                <label class="text-sm font-semibold text-slate-800">Slug</label>
                <input name="slug" value="{{ old('slug', $school->slug) }}"
                       class="mt-2 w-full rounded-2xl border border-black/10 bg-white px-4 py-2.5 text-sm shadow-sm focus:outline-none focus:ring-2 focus:ring-black/10" />
                <div class="mt-1 text-xs text-slate-500">Optionnel — sera transformé en slug.</div>
            </div>

            <div class="md:col-span-2">
                <label class="text-sm font-semibold text-slate-800">Logo</label>
                <div class="mt-2 flex flex-wrap items-center gap-4">
                    <div class="h-14 w-14 rounded-full overflow-hidden border border-black/10 bg-white shadow-sm">
                        <img src="{{ $logoUrl }}" alt="Logo école" class="h-full w-full object-cover">
                    </div>
                    <input type="file" name="logo" accept="image/*"
                           class="flex-1 rounded-2xl border border-black/10 bg-white px-4 py-2.5 text-sm shadow-sm focus:outline-none focus:ring-2 focus:ring-black/10">
                </div>
                <div class="mt-1 text-xs text-slate-500">PNG/JPG — max 2MB.</div>
            </div>

            <div class="md:col-span-2 flex items-center justify-between rounded-2xl border border-black/5 bg-slate-50 px-4 py-3">
                <div>
                    <div class="text-sm font-semibold text-slate-900">État</div>
                    <div class="text-xs text-slate-500">Active = المدرسة خدامة / Inactive = موقوفة</div>
                </div>

                <label class="inline-flex items-center gap-2">
                    <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $school->is_active))
                           class="h-5 w-5 rounded border-black/20">
                    <span class="text-sm font-semibold text-slate-800">Active</span>
                </label>
            </div>
        </div>

        <div class="mt-8 border-t border-black/5 pt-6">
            <div class="text-sm font-semibold text-slate-900">Admin de l’école (optionnel)</div>
            <div class="mt-1 text-xs text-slate-500">إلا بغيتي تبدل admin (إلا كاين).</div>

            <div class="mt-4 grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                    <label class="text-sm font-semibold text-slate-800">Nom admin</label>
                    <input name="admin_name" value="{{ old('admin_name', $admin?->name) }}"
                           class="mt-2 w-full rounded-2xl border border-black/10 bg-white px-4 py-2.5 text-sm shadow-sm focus:outline-none focus:ring-2 focus:ring-black/10" />
                </div>

                <div>
                    <label class="text-sm font-semibold text-slate-800">Email admin</label>
                    <input name="admin_email" value="{{ old('admin_email', $admin?->email) }}"
                           class="mt-2 w-full rounded-2xl border border-black/10 bg-white px-4 py-2.5 text-sm shadow-sm focus:outline-none focus:ring-2 focus:ring-black/10" />
                </div>

                <div>
                    <label class="text-sm font-semibold text-slate-800">Nouveau mot de passe</label>
                    <input type="password" name="admin_password"
                           class="mt-2 w-full rounded-2xl border border-black/10 bg-white px-4 py-2.5 text-sm shadow-sm focus:outline-none focus:ring-2 focus:ring-black/10" />
                    <div class="mt-1 text-xs text-slate-500">خليه فارغ إلا ما بغيتيش تبدلو.</div>
                </div>
            </div>
        </div>

        <div class="mt-8 flex items-center justify-end gap-2">
            <a href="{{ route('super.dashboard') }}"
               class="rounded-2xl border border-black/10 bg-white px-5 py-2.5 text-sm font-semibold hover:bg-slate-50">
                Annuler
            </a>

            <button class="rounded-2xl bg-black text-white px-6 py-2.5 text-sm font-semibold hover:bg-slate-900">
                Enregistrer ✅
            </button>
        </div>
    </form>
</x-super-layout>
