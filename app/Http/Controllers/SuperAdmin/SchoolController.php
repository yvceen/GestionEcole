<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\School;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class SchoolController extends Controller
{
    public function create()
    {
        return view('super.schools.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'school_name'     => 'required|string|max:255',
            'slug'            => 'required|string|max:120|unique:schools,slug',
            'admin_name'      => 'required|string|max:255',
            'admin_email'     => 'required|email|unique:users,email',
            'admin_password'  => 'required|min:6',
        ]);

        $slug = Str::slug(trim($data['slug'])); // ✅ clean

        $school = School::create([
            'name' => trim($data['school_name']),
            'slug' => $slug,
            'is_active' => true,
        ]);

        User::create([
            'school_id' => $school->id,
            'name'      => trim($data['admin_name']),
            'email'     => strtolower(trim($data['admin_email'])),
            'password'  => bcrypt($data['admin_password']),
            'role'      => 'admin',
        ]);

        return redirect()->route('super.dashboard')
            ->with('success', '✅ École créée avec succès.');
    }
}
