<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\School;

class SetCurrentSchool
{
    public function handle(Request $request, Closure $next)
    {
        $schoolId = null;

        // user connecté
        if (Auth::check()) {
            // يمكن تكون null عند super_admin (عادي)
            $schoolId = Auth::user()->school_id;
        }

        // ✅ مهم: bind حتى إلا كانت null باش ما يطيحش شي middleware/controller كيعتمد عليها
        app()->instance('current_school_id', $schoolId);

        /**
         * ✅ NEW (ما كيكسر والو): bind المدرسة كاملة باش نقدر نعرض الاسم فـ layout
         * - إذا كان school_id null => current_school = null (عادي)
         * - إذا كان school_id موجود => كنجيب School مرة وحدة فكل request
         */
        $school = null;
        if ($schoolId) {
            $school = School::find($schoolId);
        }
        app()->instance('current_school', $school);

        return $next($request);
    }
}