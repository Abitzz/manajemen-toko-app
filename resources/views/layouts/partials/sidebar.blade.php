<aside class="w-64 min-h-screen bg-gray-800 text-gray-100">

    {{-- Brand --}}
    <div class="px-6 py-4 border-b border-gray-700">
        <h1 class="text-lg font-semibold tracking-wide">
            Manajemen Toko
        </h1>
    </div>

    {{-- Menu --}}
    <nav class="px-4 py-4 space-y-6 text-sm">

        {{-- DASHBOARD --}}
        <div>
            <p class="px-2 mb-2 text-xs font-semibold text-gray-400 uppercase">
                Dashboard
            </p>
            <a href="{{ route('dashboard') }}"
               class="flex items-center px-3 py-2 rounded hover:bg-gray-700">
                📊 <span class="ml-2">Dashboard</span>
            </a>
        </div>

        {{-- MASTER DATA --}}
        <div>
            <p class="px-2 mb-2 text-xs font-semibold text-gray-400 uppercase">
                Master Data
            </p>

            <a href="{{ route('products.index') }}"
               class="flex items-center px-3 py-2 rounded hover:bg-gray-700">
                📦 <span class="ml-2">Produk</span>
            </a>

            <a href="{{ route('suppliers.index') }}"
               class="flex items-center px-3 py-2 rounded hover:bg-gray-700">
                🏭 <span class="ml-2">Supplier</span>
            </a>
        </div>

        {{-- TRANSAKSI --}}
        <div>
            <p class="px-2 mb-2 text-xs font-semibold text-gray-400 uppercase">
                Transaksi
            </p>

            <a href="{{ route('purchases.index') }}"
               class="flex items-center px-3 py-2 rounded hover:bg-gray-700">
                🛒 <span class="ml-2">Pembelian</span>
            </a>

            <a href="{{ route('orders.index') }}"
               class="flex items-center px-3 py-2 rounded hover:bg-gray-700">
                💰 <span class="ml-2">Penjualan</span>
            </a>
        </div>

        {{-- USER MANAGEMENT --}}
        <div>
            <p class="px-2 mb-2 text-xs font-semibold text-gray-400 uppercase">
                Manajemen
            </p>

            <a href="{{ route('users.index') }}"
               class="flex items-center px-3 py-2 rounded hover:bg-gray-700">
                👤 <span class="ml-2">Users</span>
            </a>
        </div>

        {{-- LOGOUT --}}
        <div class="pt-4 border-t border-gray-700">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button
                    class="w-full flex items-center px-3 py-2 rounded hover:bg-red-600 text-left">
                    🚪 <span class="ml-2">Logout</span>
                </button>
            </form>
        </div>

    </nav>
</aside>
