<?php

namespace App\Http\Middleware;

use App\Models\School;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Str;

class SetCurrentSchool
{
    public function handle(Request $request, Closure $next)
    {
        $user = Auth::user();
        $userSchool = null;
        if ($user && !empty($user->school_id)) {
            $userSchool = School::find((int) $user->school_id);
        }

        $hostSchool = $this->resolveSchoolFromHost($request->getHost());
        $school = $hostSchool ?: $userSchool;

        if ($hostSchool && $user && ($user->role ?? null) !== 'super_admin') {
            if (!empty($user->school_id) && (int) $user->school_id !== (int) $hostSchool->id) {
                abort(403, 'School access mismatch.');
            }
        }

        if (
            !$school
            && $user
            && ($user->role ?? null) !== 'super_admin'
            && $this->routeRequiresSchoolContext($request)
        ) {
            abort(404, 'School context missing.');
        }

        $schoolId = (int) ($school?->id ?? 0) ?: null;

        app()->instance('current_school_id', $schoolId);
        app()->instance('current_school', $school);
        app()->instance('currentSchool', $school);
        View::share('currentSchool', $school);
        View::share('current_school', $school);
        View::share('current_school_id', $schoolId);

        return $next($request);
    }

    private function resolveSchoolFromHost(?string $host): ?School
    {
        if (
            !Schema::hasTable('schools')
            || !Schema::hasColumn('schools', 'slug')
        ) {
            return null;
        }

        $host = strtolower(trim((string) $host));
        if ($host === '' || filter_var($host, FILTER_VALIDATE_IP)) {
            return null;
        }

        $baseDomainsRaw = (string) env('APP_BASE_DOMAINS', 'myedu.test,myedu.school');
        $baseDomains = collect(explode(',', $baseDomainsRaw))
            ->map(fn ($item) => strtolower(trim($item)))
            ->filter()
            ->values();

        $slug = null;
        foreach ($baseDomains as $baseDomain) {
            if ($host === $baseDomain || $host === 'www.' . $baseDomain) {
                return null;
            }

            $suffix = '.' . $baseDomain;
            if (Str::endsWith($host, $suffix)) {
                $sub = Str::beforeLast($host, $suffix);
                if ($sub !== '') {
                    $slug = explode('.', $sub)[0] ?? null;
                }
                break;
            }
        }

        if (!$slug && !in_array($host, ['localhost', '127.0.0.1'], true)) {
            $parts = explode('.', $host);
            if (count($parts) >= 3) {
                $slug = $parts[0] ?? null;
            }
        }

        $slug = strtolower(trim((string) $slug));
        if ($slug === '' || $slug === 'www') {
            return null;
        }

        $query = School::query()->where('slug', $slug);
        if (Schema::hasColumn('schools', 'is_active')) {
            $query->where('is_active', true);
        }

        return $query->first();
    }

    private function routeRequiresSchoolContext(Request $request): bool
    {
        $segment = strtolower((string) $request->segment(1));

        return in_array($segment, ['admin', 'teacher', 'parent', 'student', 'director'], true);
    }
}
