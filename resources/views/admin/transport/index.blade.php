<x-admin-layout title="Transport Management Dashboard">
    <div class="max-w-6xl mx-auto">
        <div class="mb-6">
            <div class="text-3xl font-semibold text-slate-900">Transport Management Dashboard</div>
            <div class="mt-1 text-slate-600">Manage vehicles, routes, and assignments for school ID: {{ $schoolId }}.</div>
        </div>

        {{-- Info Box --}}
        <div class="mb-6 rounded-2xl border border-emerald-200 bg-emerald-50 p-6">
            <div class="flex items-start gap-3">
                <div class="text-2xl">📋</div>
                <div>
                    <div class="font-semibold text-emerald-900">Summary</div>
                    <div class="mt-1 text-sm text-emerald-800">
                        Vehicles: {{ $vehiclesCount }} | Routes: {{ $routesCount }} | Assignments: {{ $assignmentsCount }}
                    </div>
                </div>
            </div>
        </div>

        {{-- Navigation Grid --}}
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            <a href="{{ route('admin.transport.vehicles.index') }}" class="block rounded-2xl border border-slate-200 bg-white p-6 hover:shadow">
                <div class="text-3xl mb-2">🚌</div>
                <div class="font-semibold text-slate-900 mb-1">Vehicles</div>
                <div class="text-sm text-slate-600 mb-4">Manage vehicles, chauffeurs, and assignments.</div>
            </a>

            <a href="{{ route('admin.transport.routes.index') }}" class="block rounded-2xl border border-slate-200 bg-white p-6 hover:shadow">
                <div class="text-3xl mb-2">🛣️</div>
                <div class="font-semibold text-slate-900 mb-1">Routes</div>
                <div class="text-sm text-slate-600 mb-4">Manage transport routes and itineraries.</div>
            </a>

            <a href="{{ route('admin.transport.assignments.index') }}" class="block rounded-2xl border border-slate-200 bg-white p-6 hover:shadow">
                <div class="text-3xl mb-2">👥</div>
                <div class="font-semibold text-slate-900 mb-1">Assignments</div>
                <div class="text-sm text-slate-600 mb-4">Assign students to transport routes.</div>
            </a>

            <div class="rounded-2xl border border-slate-200 bg-white p-6 opacity-60">
                <div class="text-3xl mb-2">📍</div>
                <div class="font-semibold text-slate-900 mb-1">Tracking</div>
                <div class="text-sm text-slate-600 mb-4">Real-time bus tracking (coming soon).</div>
                <button disabled class="w-full rounded-xl bg-slate-200 px-4 py-2 text-sm font-semibold text-slate-600 cursor-not-allowed">
                    Coming soon
                </button>
            </div>
        </div>

        {{-- Transport Costs Section --}}
        <div class="mt-8 rounded-2xl border border-slate-200 bg-white p-6">
            <div class="mb-4">
                <div class="font-semibold text-slate-900">Transport Costs</div>
                <div class="text-sm text-slate-600">Monthly transport fees are configured per student in the fee plans.</div>
            </div>

            <div class="rounded-xl bg-slate-50 p-4 text-sm text-slate-700">
                <strong>Note:</strong> Monthly transport amounts for each student are defined in the
                <a href="{{ route('admin.students.index') }}" class="font-semibold text-slate-900 underline hover:text-slate-700">
                    Students → Fees
                </a>
                section of the administration.
            </div>
        </div>

        {{-- Documentation --}}
        <div class="mt-8 rounded-2xl border border-slate-200 bg-slate-50 p-6">
            <div class="font-semibold text-slate-900 mb-3">In Development 🚀</div>
            <p class="text-sm text-slate-700 leading-relaxed">
                This module will enable full school transport management including:
            </p>
            <ul class="mt-3 space-y-2 text-sm text-slate-700">
                <li>✓ Creation and management of transport circuits</li>
                <li>✓ Configuration of stops with GPS addresses</li>
                <li>✓ Automatic assignment of students to circuits</li>
                <li>✓ Real-time bus tracking</li>
                <li>✓ Parent notifications in case of delays</li>
                <li>✓ Usage and cost reports</li>
            </ul>
        </div>
    </div>
</x-admin-layout>
