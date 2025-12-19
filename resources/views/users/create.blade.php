@extends('layouts.app')

@section('title', 'Tambah User')

@section('content')
<h1 class="text-2xl font-bold mb-4">Tambah User</h1>

<form method="POST" action="{{ route('users.store') }}" class="space-y-4">
    @csrf

    <div>
        <label class="font-semibold">Nama</label>
        <input type="text" name="name" class="w-full border px-3 py-2 rounded" required>
    </div>

    <div>
        <label class="font-semibold">Username</label>
        <input type="text" name="username" class="w-full border px-3 py-2 rounded" required>
    </div>

    <div>
        <label class="font-semibold">Email</label>
        <input type="email" name="email" class="w-full border px-3 py-2 rounded" required>
    </div>

    <div>
        <label class="font-semibold">Password</label>
        <input type="password" name="password" class="w-full border px-3 py-2 rounded" required>
    </div>

    <div>
        <label class="font-semibold">Role</label>
        <select name="role" class="w-full border px-3 py-2 rounded">
            <option value="admin">Admin</option>
            <option value="staff">Staff</option>
            <option value="owner">Owner</option>
        </select>
    </div>

    <button class="bg-blue-600 text-white px-4 py-2 rounded">Simpan</button>
</form>
@endsection
