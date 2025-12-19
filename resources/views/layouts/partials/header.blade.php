<header class="w-full bg-white border-b border-gray-200">

    <div class="flex items-center justify-between px-6 py-4">

        {{-- Left: Page Title --}}
        <div>
            <h2 class="text-xl font-semibold text-gray-700">
                @yield('title', 'Dashboard')
            </h2>
        </div>

        {{-- Right: User Info --}}
        <div class="flex items-center gap-4">

            {{-- User Info --}}
            <div class="text-right">
                <p class="text-sm font-medium text-gray-700">
                    {{ auth()->user()->name ?? '-' }}
                </p>
                <p class="text-xs text-gray-500 capitalize">
                    {{ auth()->user()->role ?? '-' }}
                </p>
            </div>

            {{-- User Avatar --}}
            <div class="w-10 h-10 rounded-full bg-gray-300 flex items-center justify-center text-gray-700 font-semibold">
                {{ strtoupper(substr(auth()->user()->name ?? 'U', 0, 1)) }}
            </div>

            {{-- Logout --}}
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button
                    class="px-3 py-1 bg-red-500 text-white text-sm rounded hover:bg-red-600">
                    Logout
                </button>
            </form>

        </div>

    </div>

</header>
