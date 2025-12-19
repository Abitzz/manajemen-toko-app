@extends('layouts.app')

@section('title', 'Order')

@section('content')
<div class="w-full">

    {{-- Header --}}
    <div class="flex items-center justify-between mb-6">
        <h2 class="text-2xl font-semibold text-gray-800">Daftar Order</h2>

        <a href="{{ route('orders.create') }}"
           class="px-4 py-2 text-sm font-medium text-white bg-blue-600 rounded hover:bg-blue-700 transition">
            + Tambah Order
        </a>
    </div>

    {{-- Table --}}
    <div class="overflow-x-auto bg-white rounded shadow">
        <table class="min-w-full border border-gray-200">
            <thead class="bg-gray-100">
                <tr>
                    <th class="px-4 py-3 text-left text-sm font-semibold text-gray-700 border">#</th>
                    <th class="px-4 py-3 text-left text-sm font-semibold text-gray-700 border">No Order</th>
                    <th class="px-4 py-3 text-left text-sm font-semibold text-gray-700 border">Tanggal</th>
                    <th class="px-4 py-3 text-left text-sm font-semibold text-gray-700 border">Status</th>
                    <th class="px-4 py-3 text-left text-sm font-semibold text-gray-700 border">Dibuat oleh</th>
                    <th class="px-4 py-3 text-center text-sm font-semibold text-gray-700 border">Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($orders as $order)
                <tr class="hover:bg-gray-50">
                    <td class="px-4 py-2 border">{{ $loop->iteration }}</td>

                    <td class="px-4 py-2 border font-medium">
                        {{ $order->order_no }}
                    </td>

                    <td class="px-4 py-2 border">
                        {{ \Carbon\Carbon::parse($order->order_date)->format('d-m-Y') }}
                    </td>

                    <td class="px-4 py-2 border">
                        @if ($order->order_status === 'completed')
                            <span class="px-2 py-1 text-xs font-semibold text-green-700 bg-green-100 rounded">
                                Completed
                            </span>
                        @else
                            <span class="px-2 py-1 text-xs font-semibold text-yellow-700 bg-yellow-100 rounded">
                                Pending
                            </span>
                        @endif
                    </td>

                    <td class="px-4 py-2 border">
                        {{ $order->user->name ?? '-' }}
                    </td>

                    <td class="px-4 py-2 border text-center space-x-2">
                        <a href="{{ route('orders.show', $order->id) }}"
                           class="inline-block px-3 py-1 text-xs text-white bg-sky-500 rounded hover:bg-sky-600">
                            Detail
                        </a>

                        <a href="{{ route('orders.edit', $order->id) }}"
                           class="inline-block px-3 py-1 text-xs text-white bg-yellow-500 rounded hover:bg-yellow-600">
                            Edit
                        </a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="px-4 py-6 text-center text-gray-500">
                        Belum ada order
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</div>
@endsection
