@extends('app')

@section('title', 'Register')

@section('content')
<div class="w-full max-w-lg mx-auto bg-white shadow p-6 rounded-lg">
    <h2 class="text-2xl font-bold mb-4 text-center">Register</h2>

    @if ($errors->any())
        <div class="p-3 bg-red-200 text-red-800 rounded mb-3">
            {{ $errors->first() }}
        </div>
    @endif

    <form method="POST" action="{{ route('register') }}">
        @csrf

        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block mb-1">Name</label>
                <input type="text" name="name" value="{{ old('name') }}"
                    class="w-full px-3 py-2 border rounded" required>
            </div>

            <div>
                <label class="block mb-1">Username</label>
                <input type="text" name="username" value="{{ old('username') }}"
                    class="w-full px-3 py-2 border rounded" required>
            </div>

            <div>
                <label class="block mb-1">Email</label>
                <input type="email" name="email" value="{{ old('email') }}"
                    class="w-full px-3 py-2 border rounded" required>
            </div>

            <div>
                <label class="block mb-1">Role</label>
                <select name="role" class="w-full px-3 py-2 border rounded" required>
                    <option value="admin">Admin</option>
                    <option value="staff">Staff</option>
                    <option value="owner">Owner</option>
                </select>
            </div>

            <div>
                <label class="block mb-1">Password</label>
                <input type="password" name="password"
                    class="w-full px-3 py-2 border rounded" required>
            </div>

            <div>
                <label class="block mb-1">Confirm Password</label>
                <input type="password" name="password_confirmation"
                    class="w-full px-3 py-2 border rounded" required>
            </div>
        </div>

        <button class="w-full mt-4 bg-green-600 text-white py-2 rounded hover:bg-green-700">
            Register
        </button>
    </form>
</div>
@endsection
