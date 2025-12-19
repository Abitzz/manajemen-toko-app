@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="w-full">

    {{-- Header --}}
    <div class="mb-6">
        <h1 class="text-3xl font-bold text-gray-800">Dashboard</h1>
        <p class="text-sm text-gray-500">Ringkasan data sistem manajemen toko</p>
    </div>

    {{-- STAT CARDS --}}
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">

        <div class="p-5 bg-white rounded shadow border-l-4 border-blue-500">
            <h3 class="text-sm font-medium text-gray-500">Total Produk</h3>
            <p class="text-3xl font-bold text-gray-800 mt-2">
                {{ \App\Models\Product::count() }}
            </p>
        </div>

        <div class="p-5 bg-white rounded shadow border-l-4 border-green-500">
            <h3 class="text-sm font-medium text-gray-500">Total Supplier</h3>
            <p class="text-3xl font-bold text-gray-800 mt-2">
                {{ \App\Models\Supplier::count() }}
            </p>
        </div>

        <div class="p-5 bg-white rounded shadow border-l-4 border-purple-500">
            <h3 class="text-sm font-medium text-gray-500">Total User</h3>
            <p class="text-3xl font-bold text-gray-800 mt-2">
                {{ \App\Models\User::count() }}
            </p>
        </div>

        <div class="p-5 bg-white rounded shadow border-l-4 border-red-500">
            <h3 class="text-sm font-medium text-gray-500">Stok Menipis</h3>
            <p class="text-3xl font-bold text-gray-800 mt-2">
                {{ \App\Models\Product::where('stock', '<=', 5)->count() }}
            </p>
        </div>

    </div>

    {{-- TRANSACTION SUMMARY --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">

        <div class="p-5 bg-white rounded shadow">
            <h3 class="text-sm font-semibold text-gray-700 mb-2">Total Order</h3>
            <p class="text-2xl font-bold text-blue-600">
                {{ \App\Models\Order::count() }}
            </p>
        </div>

        <div class="p-5 bg-white rounded shadow">
            <h3 class="text-sm font-semibold text-gray-700 mb-2">Total Pembelian</h3>
            <p class="text-2xl font-bold text-green-600">
                {{ \App\Models\Purchase::count() }}
            </p>
        </div>

        <div class="p-5 bg-white rounded shadow">
            <h3 class="text-sm font-semibold text-gray-700 mb-2">Total Nilai Pembelian</h3>
            <p class="text-xl font-bold text-gray-800">
                Rp {{ number_format(\App\Models\PurchaseDetail::sum('total')) }}
            </p>
        </div>

    </div>

    {{-- RECENT ACTIVITY --}}
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

        {{-- Order Terbaru --}}
        <div class="bg-white rounded shadow">
            <div class="px-5 py-4 border-b">
                <h3 class="text-sm font-semibold text-gray-700">Order Terbaru</h3>
            </div>

            <table class="min-w-full text-sm">
                <tbody>
                    @foreach (\App\Models\Order::latest()->limit(5)->get() as $order)
                    <tr class="border-b hover:bg-gray-50">
                        <td class="px-5 py-3 font-medium">
                            {{ $order->order_no }}
                        </td>
                        <td class="px-5 py-3 text-right">
                            <span class="px-2 py-1 text-xs rounded
                                {{ $order->order_status == 'completed'
                                    ? 'bg-green-100 text-green-700'
                                    : 'bg-yellow-100 text-yellow-700' }}">
                                {{ ucfirst($order->order_status) }}
                            </span>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        {{-- Pembelian Terbaru --}}
        <div class="bg-white rounded shadow">
            <div class="px-5 py-4 border-b">
                <h3 class="text-sm font-semibold text-gray-700">Pembelian Terbaru</h3>
            </div>

            <table class="min-w-full text-sm">
                <tbody>
                    @foreach (\App\Models\Purchase::latest()->limit(5)->get() as $purchase)
                    <tr class="border-b hover:bg-gray-50">
                        <td class="px-5 py-3 font-medium">
                            {{ $purchase->purchase_no }}
                        </td>
                        <td class="px-5 py-3 text-right">
                            Rp {{ number_format($purchase->total) }}
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

    </div>

</div>
@endsection
