<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <title>Login</title>
</head>
<body class="bg-gray-100 min-h-screen flex items-center justify-center">

    <div class="bg-white shadow-md p-8 rounded-lg w-96">
        <h2 class="text-2xl font-bold text-center mb-6">Login</h2>

        @if(session('error'))
            <div class="bg-red-200 text-red-800 px-3 py-2 rounded mb-3">
                {{ session('error') }}
            </div>
        @endif

        <form method="POST" action="{{ route('login.process') }}">
            @csrf

            <label class="block mb-2 font-semibold">Username</label>
            <input type="text" name="username" class="w-full border rounded px-3 py-2 mb-4" required>

            <label class="block mb-2 font-semibold">Password</label>
            <input type="password" name="password" class="w-full border rounded px-3 py-2 mb-4" required>

            <button class="bg-blue-600 hover:bg-blue-700 text-white w-full py-2 rounded">
                Login
            </button>
        </form>
    </div>

</body>
</html>
