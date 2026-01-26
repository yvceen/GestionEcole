<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl">Create User</h2>
    </x-slot>

    <div class="p-6 max-w-xl">
        @if($errors->any())
            <div class="mb-4 p-3 bg-red-100 rounded">
                <ul class="list-disc ml-5">
                    @foreach($errors->all() as $e)
                        <li>{{ $e }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('admin.users.store') }}" class="space-y-4 bg-white p-6 rounded">
            @csrf

            <div>
                <label class="block mb-1">Name</label>
                <input name="name" class="w-full border rounded p-2" value="{{ old('name') }}" required />
            </div>

            <div>
                <label class="block mb-1">Email</label>
                <input name="email" type="email" class="w-full border rounded p-2" value="{{ old('email') }}" required />
            </div>

            <div>
                <label class="block mb-1">Phone (optionnel)</label>
                <input name="phone" class="w-full border rounded p-2" value="{{ old('phone') }}" placeholder="+212..." />
            </div>

            <div>
                <label class="block mb-1">Role</label>
                <select name="role" class="w-full border rounded p-2" required>
                    <option value="admin" @selected(old('role')==='admin')>Admin</option>
                    <option value="teacher" @selected(old('role')==='teacher')>Teacher</option>
                    <option value="parent" @selected(old('role','parent')==='parent')>Parent</option>
                </select>
            </div>

            <div>
                <label class="block mb-1">Password</label>
                <input name="password" type="password" class="w-full border rounded p-2" required />
            </div>

            <button class="px-4 py-2 bg-black text-white rounded">Create</button>
        </form>
    </div>
</x-app-layout>
