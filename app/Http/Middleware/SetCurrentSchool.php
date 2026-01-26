<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SetCurrentSchool
{
    public function handle(Request $request, Closure $next)
    {
        $schoolId = null;

        if (Auth::check()) {
            $schoolId = Auth::user()->school_id; // can be null for super_admin
        }

        // ✅ always bind (even null) to avoid container error
        app()->instance('current_school_id', $schoolId);

        return $next($request);
    }
}
