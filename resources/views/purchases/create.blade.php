@extends('layouts.app')

@section('title', 'Tambah Pembelian')

@section('content')
<div class="w-full max-w-3xl">

    {{-- Header --}}
    <div class="mb-6">
        <h2 class="text-2xl font-semibold text-gray-800">Tambah Pembelian</h2>
    </div>

    <form action="{{ route('purchases.store') }}" method="POST"
          class="bg-white p-6 rounded shadow space-y-4">
        @csrf

        {{-- Supplier --}}
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">
                Supplier
            </label>
            <select name="supplier_id"
                    class="w-full border border-gray-300 rounded px-3 py-2 text-sm focus:ring focus:ring-blue-200">
                <option value="">-- Pilih Supplier --</option>
                @foreach ($suppliers as $supplier)
                    <option value="{{ $supplier->id }}">
                        {{ $supplier->name }}
                    </option>
                @endforeach
            </select>
        </div>

        {{-- Tanggal --}}
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">
                Tanggal Pembelian
            </label>
            <input type="date"
                   name="purchase_date"
                   class="w-full border border-gray-300 rounded px-3 py-2 text-sm focus:ring focus:ring-blue-200">
        </div>

        {{-- Status --}}
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">
                Status
            </label>
            <select name="purchase_status"
                    class="w-full border border-gray-300 rounded px-3 py-2 text-sm focus:ring focus:ring-blue-200">
                <option value="pending">Pending</option>
                <option value="completed">Completed</option>
                <option value="canceled">Canceled</option>
            </select>
        </div>

        {{-- Action --}}
        <div class="flex justify-end gap-2 pt-4">
            <a href="{{ route('purchases.index') }}"
               class="px-4 py-2 text-sm text-white bg-gray-500 rounded hover:bg-gray-600">
                Batal
            </a>

            <button
                class="px-4 py-2 text-sm text-white bg-blue-600 rounded hover:bg-blue-700">
                Simpan
            </button>
        </div>
    </form>

</div>
@endsection
