<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\School;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class SchoolController extends Controller
{
    /**
     * (اختياري) إذا بغيتي صفحة مستقلة للمدارس
     * دابا راه dashboard كيعرضهم، ولكن نخليه مفيد.
     */
    public function index()
    {
        $schools = School::query()
            ->withCount('users')
            ->latest()
            ->get();

        return view('super.schools.index', compact('schools'));
    }

    public function create()
    {
        return view('super.schools.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'school_name'   => ['required', 'string', 'max:255'],
            'slug'          => ['nullable', 'string', 'max:255', 'unique:schools,slug'],
            'is_active'     => ['nullable'],
            'logo'          => ['nullable', 'image', 'max:2048'],

            // Admin user
            'admin_name'    => ['required', 'string', 'max:255'],
            'admin_email'   => ['required', 'email', 'max:255', 'unique:users,email'],
            'admin_password'=> ['required', 'string', 'min:6'],
        ]);

        return DB::transaction(function () use ($request) {

            $slug = $request->slug
                ? Str::slug($request->slug)
                : Str::slug($request->school_name);

            // ensure unique slug
            $base = $slug;
            $i = 1;
            while (School::where('slug', $slug)->exists()) {
                $slug = $base . '-' . $i++;
            }

            $school = School::create([
                'name'      => $request->school_name,
                'slug'      => $slug,
                'is_active' => (bool) $request->is_active,
            ]);

            if ($request->hasFile('logo')) {
                $path = $request->file('logo')->store("schools/{$school->id}", 'public');
                $school->update(['logo_path' => $path]);
            }

            // create admin of that school
            User::create([
                'name'      => $request->admin_name,
                'email'     => $request->admin_email,
                'password'  => bcrypt($request->admin_password),
                'role'      => 'admin',
                'school_id' => $school->id,
            ]);

            return redirect()
                ->route('super.dashboard')
                ->with('success', 'École créée ✅');
        });
    }

    public function edit(School $school)
    {
        // جبد admin ديال المدرسة (اختياري)
        $admin = User::query()
            ->where('school_id', $school->id)
            ->where('role', 'admin')
            ->first();

        return view('super.schools.edit', compact('school', 'admin'));
    }

    public function update(Request $request, School $school)
    {
        $request->validate([
            'name'      => ['required', 'string', 'max:255'],
            'slug'      => ['nullable', 'string', 'max:255', 'unique:schools,slug,' . $school->id],
            'is_active' => ['nullable'],
            'logo'      => ['nullable', 'image', 'max:2048'],

            // admin update (optional)
            'admin_name'  => ['nullable', 'string', 'max:255'],
            'admin_email' => ['nullable', 'email', 'max:255'],
            'admin_password' => ['nullable', 'string', 'min:6'],
        ]);

        return DB::transaction(function () use ($request, $school) {

            $school->update([
                'name'      => $request->name,
                'slug'      => $request->slug ? Str::slug($request->slug) : $school->slug,
                'is_active' => (bool) $request->is_active,
            ]);

            if ($request->hasFile('logo')) {
                if ($school->logo_path) {
                    Storage::disk('public')->delete($school->logo_path);
                }
                $path = $request->file('logo')->store("schools/{$school->id}", 'public');
                $school->update(['logo_path' => $path]);
            }

            // تحديث admin ديال المدرسة (إلا كان)
            $admin = User::query()
                ->where('school_id', $school->id)
                ->where('role', 'admin')
                ->first();

            if ($admin) {
                // email unique check إلا تبدل
                if ($request->filled('admin_email') && $request->admin_email !== $admin->email) {
                    $request->validate([
                        'admin_email' => ['unique:users,email'],
                    ]);
                }

                $admin->name = $request->admin_name ?? $admin->name;
                if ($request->filled('admin_email')) {
                    $admin->email = $request->admin_email;
                }
                if ($request->filled('admin_password')) {
                    $admin->password = bcrypt($request->admin_password);
                }
                $admin->save();
            }

            return redirect()
                ->route('super.dashboard')
                ->with('success', 'École modifiée ✅');
        });
    }

    public function destroy(School $school)
    {
        // HARD DELETE + CASCADE (handled in School model booted deleting)
        $schoolName = $school->name;

        $school->delete();

        return redirect()
            ->route('super.dashboard')
            ->with('success', "École supprimée définitivement ✅ ($schoolName)");
    }
}
