@extends('layouts.app')

@section('title', 'Tambah Order')

@section('content')
<div class="max-w-xl">

    {{-- Title --}}
    <h2 class="text-2xl font-semibold text-gray-800 mb-6">
        Tambah Order
    </h2>

    {{-- Form --}}
    <form action="{{ route('orders.store') }}" method="POST"
          class="bg-white p-6 rounded shadow space-y-5">
        @csrf

        {{-- Order Date --}}
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">
                Tanggal Order
            </label>
            <input type="date" name="order_date" required
                   class="w-full px-3 py-2 border border-gray-300 rounded
                          focus:outline-none focus:ring focus:ring-blue-200">
        </div>

        {{-- Order Status --}}
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">
                Status
            </label>
            <select name="order_status"
                    class="w-full px-3 py-2 border border-gray-300 rounded
                           focus:outline-none focus:ring focus:ring-blue-200">
                <option value="pending">Pending</option>
                <option value="completed">Completed</option>
            </select>
        </div>

        {{-- Actions --}}
        <div class="flex items-center gap-3 pt-4">
            <button type="submit"
                    class="px-5 py-2 text-sm font-medium text-white bg-blue-600 rounded
                           hover:bg-blue-700 transition">
                Simpan
            </button>

            <a href="{{ route('orders.index') }}"
               class="px-5 py-2 text-sm font-medium text-gray-700 bg-gray-200 rounded
                      hover:bg-gray-300 transition">
                Kembali
            </a>
        </div>
    </form>

</div>
@endsection
