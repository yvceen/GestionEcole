<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $role = $request->get('role'); // admin|teacher|parent
        $q = trim((string)$request->get('q'));

        $users = User::query()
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
        $q = trim((string)$request->get('q'));
        $role = $request->get('role');

        if (mb_strlen($q) < 2) return response()->json([]);

        $items = User::query()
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
        return view('admin.users.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required','string','max:255'],
            'email' => ['required','email','max:255','unique:users,email'],
            'phone' => ['nullable','string','max:30'],
            'role' => ['required','in:admin,teacher,parent'],
            'password' => ['required', Password::min(6)],
        ]);

        User::create([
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
        return view('admin.users.edit', compact('user'));
    }

    public function update(Request $request, User $user)
    {
        $data = $request->validate([
            'name' => ['required','string','max:255'],
            'email' => ['required','email','max:255','unique:users,email,' . $user->id],
            'phone' => ['nullable','string','max:30'],
            'role' => ['required','in:admin,teacher,parent'],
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
        if (auth()->id() === $user->id) {
            return back()->with('success', 'Impossible de supprimer votre propre compte.');
        }

        $user->delete();
        return redirect()->route('admin.users.index')->with('success', 'Utilisateur supprimé.');
    }

    public function suggestParents(Request $request)
    {
        $q = trim((string) $request->get('q'));
        if (mb_strlen($q) < 2) return response()->json([]);

        $items = User::where('role', 'parent')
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
