<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rules\Password;

class UserController extends Controller
{
    private function schoolIdOrFail(): int
    {
        $schoolId = app()->bound('current_school_id') ? app('current_school_id') : null;
        if (!$schoolId) {
            abort(403, 'School context missing.');
        }
        return (int) $schoolId;
    }

    private function allowedRoles(): array
    {
        return ['admin', 'director', 'teacher', 'parent', 'student', 'chauffeur'];
    }

    public function index(Request $request)
    {
        $schoolId = $this->schoolIdOrFail();

        $role = $request->get('role'); // admin|director|teacher|parent
        $q = trim((string)$request->get('q'));

        $users = User::query()
            ->where('school_id', $schoolId) // ✅ مهم
            ->when($role, fn($qq) => $qq->where('role', $role))
            ->when($q !== '', function ($qq) use ($q) {
                $qq->where(function ($sub) use ($q) {
                    $sub->where('name', 'like', "%{$q}%")
                        ->orWhere('email', 'like', "%{$q}%")
                        ->orWhere('phone', 'like', "%{$q}%");
                });
            })
            ->orderBy('id', 'desc')
            ->paginate(20)
            ->withQueryString();

        return view('admin.users.index', compact('users', 'role', 'q'));
    }

    public function suggest(Request $request)
    {
        $schoolId = $this->schoolIdOrFail();

        $q = trim((string)$request->get('q'));
        $role = $request->get('role');

        if (mb_strlen($q) < 2) return response()->json([]);

        $items = User::query()
            ->where('school_id', $schoolId) // ✅ مهم
            ->when($role, fn($qq) => $qq->where('role', $role))
            ->where(function ($sub) use ($q) {
                $sub->where('name', 'like', "%{$q}%")
                    ->orWhere('email', 'like', "%{$q}%")
                    ->orWhere('phone', 'like', "%{$q}%");
            })
            ->orderBy('name')
            ->limit(8)
            ->get()
            ->map(fn($u) => [
                'id' => $u->id,
                'label' => $u->name,
                'meta' => ($u->email ?? '-') . ' • ' . ($u->phone ?? '-') . ' • ' . $u->role,
            ]);

        return response()->json($items);
    }

    public function create()
    {
        // إذا الview ديالك فيها select role ثابت، غادي نصلحوها من بعد فـ blade
        // دابا كنمررو roles باش تقدر تستعملهم بسهولة
        return view('admin.users.create', [
            'roles' => $this->allowedRoles(),
        ]);
    }

    public function store(Request $request)
    {
        $schoolId = $this->schoolIdOrFail();

        $data = $request->validate([
            'name' => ['required','string','max:255'],
            'email' => ['required','email','max:255','unique:users,email'],
            'phone' => ['nullable','string','max:30'],
            'role' => ['required', 'in:' . implode(',', $this->allowedRoles())], // ✅ director هنا
            'password' => ['required', Password::min(6)],
        ]);

        User::create([
            'school_id' => $schoolId, // ✅ مهم
            'name' => $data['name'],
            'email' => $data['email'],
            'phone' => $data['phone'] ?? null,
            'role' => $data['role'],
            'password' => Hash::make($data['password']),
        ]);

        return redirect()->route('admin.users.index')
            ->with('success', 'Utilisateur créé.');
    }

    public function edit(User $user)
    {
        $schoolId = $this->schoolIdOrFail();
        abort_if((int)$user->school_id !== (int)$schoolId, 404);

        return view('admin.users.edit', [
            'user' => $user,
            'roles' => $this->allowedRoles(),
        ]);
    }

    public function update(Request $request, User $user)
    {
        $schoolId = $this->schoolIdOrFail();
        abort_if((int)$user->school_id !== (int)$schoolId, 404);

        $data = $request->validate([
            'name' => ['required','string','max:255'],
            'email' => ['required','email','max:255','unique:users,email,' . $user->id],
            'phone' => ['nullable','string','max:30'],
            'role' => ['required', 'in:' . implode(',', $this->allowedRoles())], // ✅ director هنا
            'password' => ['nullable', Password::min(8)],
        ]);

        if (!empty($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        } else {
            unset($data['password']);
        }

        $user->update($data);

        return redirect()->route('admin.users.index')->with('success', 'Utilisateur modifié.');
    }

    public function destroy(User $user)
    {
        $schoolId = $this->schoolIdOrFail();
        abort_if((int)$user->school_id !== (int)$schoolId, 404);

        if (Auth::id() === $user->id) {
            return back()->with('success', 'Impossible de supprimer votre propre compte.');
        }

        $user->delete();
        return redirect()->route('admin.users.index')->with('success', 'Utilisateur supprimé.');
    }

    public function suggestParents(Request $request)
    {
        $schoolId = $this->schoolIdOrFail();

        $q = trim((string) $request->get('q'));
        if (mb_strlen($q) < 2) return response()->json([]);

        $items = User::query()
            ->where('school_id', $schoolId) // ✅ مهم
            ->where('role', 'parent')
            ->where(function($qq) use ($q){
                $qq->where('name', 'like', "%{$q}%")
                   ->orWhere('email', 'like', "%{$q}%")
                   ->orWhere('phone', 'like', "%{$q}%");
            })
            ->orderBy('name')
            ->limit(10)
            ->get()
            ->map(fn($u) => [
                'id' => $u->id,
                'label' => $u->name . ' (' . $u->email . ')' . ($u->phone ? (' • ' . $u->phone) : ''),
            ]);

        return response()->json($items);
    }
}
