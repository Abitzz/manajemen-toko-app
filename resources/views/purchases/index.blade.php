@extends('layouts.app')

@section('title', 'Pembelian')

@section('content')
<div class="w-full">

    {{-- Header --}}
    <div class="flex items-center justify-between mb-6">
        <h2 class="text-2xl font-semibold text-gray-800">Daftar Pembelian</h2>

        <a href="{{ route('purchases.create') }}"
           class="px-4 py-2 text-sm font-medium text-white bg-blue-600 rounded hover:bg-blue-700 transition">
            + Tambah Pembelian
        </a>
    </div>

    {{-- Table --}}
    <div class="overflow-x-auto bg-white rounded shadow">
        <table class="min-w-full border border-gray-200">
            <thead class="bg-gray-100">
                <tr>
                    <th class="px-4 py-3 text-left text-sm font-semibold text-gray-700 border">#</th>
                    <th class="px-4 py-3 text-left text-sm font-semibold text-gray-700 border">No Pembelian</th>
                    <th class="px-4 py-3 text-left text-sm font-semibold text-gray-700 border">Tanggal</th>
                    <th class="px-4 py-3 text-left text-sm font-semibold text-gray-700 border">Supplier</th>
                    <th class="px-4 py-3 text-left text-sm font-semibold text-gray-700 border">Status</th>
                    <th class="px-4 py-3 text-center text-sm font-semibold text-gray-700 border">Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($purchases as $purchase)
                <tr class="hover:bg-gray-50">
                    <td class="px-4 py-2 border">{{ $loop->iteration }}</td>

                    <td class="px-4 py-2 border font-medium">
                        {{ $purchase->purchase_no }}
                    </td>

                    <td class="px-4 py-2 border">
                        {{ \Carbon\Carbon::parse($purchase->purchase_date)->format('d-m-Y') }}
                    </td>

                    <td class="px-4 py-2 border">
                        {{ $purchase->supplier->name ?? '-' }}
                    </td>

                    <td class="px-4 py-2 border">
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
                    </td>

                    <td class="px-4 py-2 border text-center space-x-2">
                        <a href="{{ route('purchases.show', $purchase->id) }}"
                           class="inline-block px-3 py-1 text-xs text-white bg-sky-500 rounded hover:bg-sky-600">
                            Detail
                        </a>

                        <a href="{{ route('purchases.edit', $purchase->id) }}"
                           class="inline-block px-3 py-1 text-xs text-white bg-yellow-500 rounded hover:bg-yellow-600">
                            Edit
                        </a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="px-4 py-6 text-center text-gray-500">
                        Belum ada pembelian
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</div>
@endsection
