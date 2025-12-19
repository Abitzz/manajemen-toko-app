@extends('layouts.app')

@section('title', 'Detail Pembelian')

@section('content')
<div class="w-full max-w-4xl">

    {{-- Header --}}
    <div class="mb-6 flex justify-between items-center">
        <h2 class="text-2xl font-semibold text-gray-800">Detail Pembelian</h2>

        <a href="{{ route('purchases.index') }}"
           class="px-4 py-2 text-sm text-white bg-gray-600 rounded hover:bg-gray-700">
            Kembali
        </a>
    </div>

    {{-- Info --}}
    <div class="bg-white p-6 rounded shadow mb-6 grid grid-cols-2 gap-4 text-sm">
        <div><strong>No Pembelian:</strong> {{ $purchase->purchase_no }}</div>
        <div><strong>Tanggal:</strong> {{ $purchase->purchase_date }}</div>
        <div><strong>Supplier:</strong> {{ $purchase->supplier->name ?? '-' }}</div>
        <div>
            <strong>Status:</strong>
            <span class="px-2 py-1 text-xs font-semibold rounded
                @if($purchase->purchase_status === 'completed')
                    text-green-700 bg-green-100
                @elseif($purchase->purchase_status === 'pending')
                    text-yellow-700 bg-yellow-100
                @else
                    text-red-700 bg-red-100
                @endif">
                {{ ucfirst($purchase->purchase_status) }}
            </span>
        </div>
    </div>

    {{-- Detail Table --}}
    <div class="overflow-x-auto bg-white rounded shadow">
        <table class="min-w-full border border-gray-200 text-sm">
            <thead class="bg-gray-100">
                <tr>
                    <th class="px-4 py-3 border text-left">Produk</th>
                    <th class="px-4 py-3 border text-right">Qty</th>
                    <th class="px-4 py-3 border text-right">Harga</th>
                    <th class="px-4 py-3 border text-right">Subtotal</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($purchase->details as $detail)
                <tr>
                    <td class="px-4 py-2 border">{{ $detail->product->name }}</td>
                    <td class="px-4 py-2 border text-right">{{ $detail->quantity }}</td>
                    <td class="px-4 py-2 border text-right">
                        Rp {{ number_format($detail->price) }}
                    </td>
                    <td class="px-4 py-2 border text-right">
                        Rp {{ number_format($detail->subtotal) }}
                    </td>
                </tr>
                @endforeach
            </tbody>
            <tfoot>
                <tr class="bg-gray-50 font-semibold">
                    <td colspan="3" class="px-4 py-3 border text-right">Total</td>
                    <td class="px-4 py-3 border text-right">
                        Rp {{ number_format($purchase->total) }}
                    </td>
                </tr>
            </tfoot>
        </table>
    </div>

</div>
@endsection
