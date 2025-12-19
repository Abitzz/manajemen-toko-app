@extends('layouts.app')

@section('title', 'Users')

@section('content')
<h1 class="text-2xl font-bold mb-4">Users</h1>

<a href="{{ route('users.create') }}" 
   class="bg-blue-600 text-white px-4 py-2 rounded mb-4 inline-block">
    + Tambah User
</a>

<table class="min-w-full bg-white shadow rounded mt-4">
    <thead class="bg-gray-200">
        <tr>
            <th class="px-4 py-2 text-left">Nama</th>
            <th class="px-4 py-2 text-left">Username</th>
            <th class="px-4 py-2 text-left">Email</th>
            <th class="px-4 py-2 text-left">Role</th>
            <th class="px-4 py-2 text-left">Aksi</th>
        </tr>
    </thead>

    <tbody>
        @foreach($users as $u)
        <tr class="border-b">
            <td class="px-4 py-2">{{ $u->name }}</td>
            <td class="px-4 py-2">{{ $u->username }}</td>
            <td class="px-4 py-2">{{ $u->email }}</td>
            <td class="px-4 py-2">{{ $u->role }}</td>
            <td class="px-4 py-2">
                <a href="{{ route('users.edit', $u->id) }}" 
                   class="text-blue-600 hover:underline">Edit</a>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection
