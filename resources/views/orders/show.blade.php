@extends('layouts.app')

@section('title', 'Detail Order')

@section('content')
<div class="space-y-6">

    {{-- HEADER ORDER --}}
    <div class="bg-white p-5 rounded shadow">
        <div class="flex justify-between items-start">
            <div>
                <h2 class="text-xl font-semibold text-gray-800">
                    Order {{ $order->order_no }}
                </h2>
                <p class="text-sm text-gray-600 mt-1">
                    Tanggal: {{ \Carbon\Carbon::parse($order->order_date)->format('d-m-Y') }}
                </p>
                <p class="text-sm text-gray-600">
                    Kasir: {{ $order->user->name }}
                </p>
            </div>

            <div class="text-right">
                <span class="inline-block px-3 py-1 text-sm rounded
                    {{ $order->payment_type == 'cash'
                        ? 'bg-green-100 text-green-700'
                        : 'bg-blue-100 text-blue-700' }}">
                    {{ ucfirst($order->payment_type) }}
                </span>
            </div>
        </div>
    </div>

    {{-- FORM TAMBAH PRODUK --}}
    <div class="bg-white p-5 rounded shadow">
        <h3 class="font-semibold mb-4">Tambah Produk</h3>

        <form action="{{ route('order-details.store') }}" method="POST"
              class="grid grid-cols-1 md:grid-cols-4 gap-4">
            @csrf

            <input type="hidden" name="order_id" value="{{ $order->id }}">

            <div>
                <label class="text-sm">Produk</label>
                <select name="product_id" required
                        class="w-full border rounded px-3 py-2">
                    @foreach ($products as $product)
                        <option value="{{ $product->id }}">
                            {{ $product->product_name }} (Stok: {{ $product->stock }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="text-sm">Qty</label>
                <input type="number" name="quantity" min="1" required
                       class="w-full border rounded px-3 py-2">
            </div>

            <div class="flex items-end">
                <button
                    class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
                    Tambah
                </button>
            </div>
        </form>
    </div>

    {{-- DETAIL PRODUK --}}
    <div class="bg-white rounded shadow overflow-x-auto">
        <table class="w-full border">
            <thead class="bg-gray-100">
                <tr>
                    <th class="border px-3 py-2 text-left">Produk</th>
                    <th class="border px-3 py-2 text-right">Harga</th>
                    <th class="border px-3 py-2 text-center">Qty</th>
                    <th class="border px-3 py-2 text-right">Subtotal</th>
                    <th class="border px-3 py-2 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($order->details as $detail)
                <tr>
                    <td class="border px-3 py-2">
                        {{ $detail->product->product_name }}
                    </td>
                    <td class="border px-3 py-2 text-right">
                        {{ number_format($detail->price) }}
                    </td>
                    <td class="border px-3 py-2 text-center">
                        {{ $detail->quantity }}
                    </td>
                    <td class="border px-3 py-2 text-right">
                        {{ number_format($detail->subtotal) }}
                    </td>
                    <td class="border px-3 py-2 text-center">
                        <form action="{{ route('order-details.destroy', $detail->id) }}"
                              method="POST">
                            @csrf
                            @method('DELETE')
                            <button class="text-red-600 hover:underline">
                                Hapus
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="py-4 text-center text-gray-500">
                        Belum ada produk
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- RINGKASAN PEMBAYARAN --}}
    <div class="bg-white p-5 rounded shadow max-w-md ml-auto">
        <div class="space-y-2 text-sm">
            <div class="flex justify-between">
                <span>Total</span>
                <span class="font-semibold">
                    Rp {{ number_format($order->total) }}
                </span>
            </div>

            <div class="flex justify-between">
                <span>Dibayar</span>
                <span>
                    Rp {{ number_format($order->pay) }}
                </span>
            </div>

            <div class="flex justify-between border-t pt-2">
                <span class="font-semibold">Kembalian</span>
                <span class="font-semibold text-green-600">
                    Rp {{ number_format($order->change) }}
                </span>
            </div>
        </div>
    </div>

</div>
@endsection
