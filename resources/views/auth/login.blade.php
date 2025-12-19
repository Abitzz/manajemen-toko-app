@extends('layouts.auth')

@section('title', 'Login')

@section('content')
<div class="w-full max-w-sm mx-auto bg-white shadow p-6 rounded-lg">
    <h2 class="text-2xl font-bold mb-4 text-center">Login</h2>

    @if(session('success'))
        <div class="p-3 bg-green-200 text-green-800 rounded mb-3">
            {{ session('success') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="p-3 bg-red-200 text-red-800 rounded mb-3">
            {{ $errors->first() }}
        </div>
    @endif

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <div class="mb-3">
            <label class="block mb-1">Username</label>
            <input type="text" name="username" value="{{ old('username') }}"
                class="w-full px-3 py-2 border rounded" required>
        </div>

        <div class="mb-3">
            <label class="block mb-1">Password</label>
            <input type="password" name="password"
                class="w-full px-3 py-2 border rounded" required>
        </div>

        <button class="w-full bg-blue-600 text-white py-2 rounded hover:bg-blue-700">
            Login
        </button>
    </form>
</div>
@endsection
