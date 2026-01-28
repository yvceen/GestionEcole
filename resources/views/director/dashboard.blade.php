<x-director-layout title="Director Dashboard">
    <div class="flex flex-col gap-2 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <h1 class="text-2xl sm:text-3xl font-semibold tracking-tight">Dashboard</h1>
            <p class="mt-1 text-sm text-slate-500">
                Weekly activity: {{ $startOfWeek->format('Y-m-d') }} → {{ $endOfWeek->format('Y-m-d') }}
            </p>
        </div>

        <a href="{{ route('director.monitoring') }}"
           class="rounded-2xl bg-slate-900 px-5 py-2.5 text-sm font-semibold text-white hover:bg-black">
            Open Monitoring →
        </a>
    </div>

    {{-- KPIs --}}
    <div class="mt-6 grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
        @php
            $card = "rounded-[28px] border border-black/5 bg-white/70 backdrop-blur-2xl p-5 shadow-[0_18px_45px_-35px_rgba(0,0,0,.45)]";
            $k = fn($label,$value,$hint) => "<div class='$card'><div class='text-xs uppercase tracking-wider text-slate-500'>$label</div><div class='mt-2 text-3xl font-semibold text-slate-900'>$value</div><div class='mt-1 text-xs text-slate-500'>$hint</div></div>";
        @endphp

        {!! $k('Students', $studentsCount, 'Total enrolled') !!}
        {!! $k('Classrooms', $classroomsCount, 'Active classes') !!}
        {!! $k('Teachers', $teachersCount, 'Staff') !!}
        {!! $k('Parents', $parentsCount, 'Linked accounts') !!}
    </div>

    <div class="mt-4 grid grid-cols-1 xl:grid-cols-3 gap-4">
        <div class="rounded-[28px] border border-black/5 bg-white/70 backdrop-blur-2xl p-6 shadow-[0_18px_45px_-35px_rgba(0,0,0,.45)]">
            <div class="flex items-center justify-between">
                <div class="text-sm font-semibold text-slate-900">This week</div>
                <div class="text-xs text-slate-500">Courses & Homeworks</div>
            </div>

            <div class="mt-4 grid grid-cols-2 gap-3">
                <div class="rounded-2xl border border-black/5 bg-white/60 p-4">
                    <div class="text-xs font-semibold text-slate-500">Courses</div>
                    <div class="mt-1 text-2xl font-semibold">{{ $coursesThisWeek }}</div>
                </div>
                <div class="rounded-2xl border border-black/5 bg-white/60 p-4">
                    <div class="text-xs font-semibold text-slate-500">Homeworks</div>
                    <div class="mt-1 text-2xl font-semibold">{{ $homeworksThisWeek }}</div>
                </div>
            </div>
        </div>

        {{-- Alerts --}}
        <div class="rounded-[28px] border border-black/5 bg-white/70 backdrop-blur-2xl p-6 shadow-[0_18px_45px_-35px_rgba(0,0,0,.45)]">
            <div class="text-sm font-semibold text-slate-900">Smart Alerts</div>
            <div class="mt-1 text-xs text-slate-500">Auto-detected gaps (weekly)</div>

            <div class="mt-4 space-y-3">
                <div class="rounded-2xl border border-black/5 bg-white/60 p-4">
                    <div class="text-xs font-semibold text-slate-500">Classrooms with 0 courses</div>
                    <div class="mt-2 flex flex-wrap gap-2">
                        @forelse($classroomsNoCourses as $c)
                            <span class="rounded-full border border-black/10 bg-white px-3 py-1 text-xs font-semibold">
                                {{ $c->name }}
                            </span>
                        @empty
                            <span class="text-sm text-slate-600">All classrooms have courses ✅</span>
                        @endforelse
                    </div>
                </div>

                <div class="rounded-2xl border border-black/5 bg-white/60 p-4">
                    <div class="text-xs font-semibold text-slate-500">Teachers with 0 homeworks</div>
                    <div class="mt-2 flex flex-wrap gap-2">
                        @forelse($teachersNoHomeworks as $t)
                            <span class="rounded-full border border-black/10 bg-white px-3 py-1 text-xs font-semibold">
                                {{ $t->name }}
                            </span>
                        @empty
                            <span class="text-sm text-slate-600">All teachers posted homeworks ✅</span>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>

        {{-- Ranking --}}
        <div class="rounded-[28px] border border-black/5 bg-white/70 backdrop-blur-2xl p-6 shadow-[0_18px_45px_-35px_rgba(0,0,0,.45)]">
            <div class="flex items-center justify-between">
                <div class="text-sm font-semibold text-slate-900">Lagging (Top 20)</div>
                <div class="text-xs text-slate-500">Lowest weekly activity</div>
            </div>

            <div class="mt-4 space-y-2">
                @foreach($laggingClassrooms as $c)
                    <div class="flex items-center justify-between rounded-2xl border border-black/5 bg-white/60 px-4 py-3">
                        <div class="min-w-0">
                            <div class="truncate text-sm font-semibold text-slate-900">{{ $c->name }}</div>
                            <div class="text-xs text-slate-500">
                                Teachers: {{ $c->teachers_count ?? 0 }}
                            </div>
                        </div>
                        <div class="text-right text-xs">
                            <div class="font-semibold">C: {{ $c->courses_week }}</div>
                            <div class="text-slate-500">H: {{ $c->homeworks_week }}</div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</x-director-layout>
