@extends('layouts.app')

@section('title', 'Edit User')

@section('content')
<h1 class="text-2xl font-bold mb-4">Edit User</h1>

<form method="POST" action="{{ route('users.update', $user->id) }}" class="space-y-4">
    @csrf
    @method('PUT')

    <div>
        <label class="font-semibold">Nama</label>
        <input type="text" name="name" value="{{ $user->name }}" 
               class="w-full border px-3 py-2 rounded">
    </div>

    <div>
        <label class="font-semibold">Username</label>
        <input type="text" name="username" value="{{ $user->username }}" 
               class="w-full border px-3 py-2 rounded">
    </div>

    <div>
        <label class="font-semibold">Email</label>
        <input type="email" name="email" value="{{ $user->email }}" 
               class="w-full border px-3 py-2 rounded">
    </div>

    <div>
        <label class="font-semibold">Role</label>
        <select name="role" class="w-full border px-3 py-2 rounded">
            <option value="admin" {{ $user->role == 'admin' ? 'selected' : '' }}>Admin</option>
            <option value="staff" {{ $user->role == 'staff' ? 'selected' : '' }}>Staff</option>
            <option value="owner" {{ $user->role == 'owner' ? 'selected' : '' }}>Owner</option>
        </select>
    </div>

    <button class="bg-blue-600 text-white px-4 py-2 rounded">Update</button>

</form>
@endsection
