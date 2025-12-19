@extends('layouts.app')

@section('title', 'Edit Pembelian')

@section('content')
<div class="max-w-xl bg-white p-6 rounded shadow">

    <h2 class="text-lg font-semibold mb-4">Edit Pembelian</h2>

    <form action="{{ route('purchases.update', $purchase->id) }}" method="POST">
        @csrf
        @method('PUT')

        {{-- Supplier --}}
        <div class="mb-4">
            <label class="block text-sm mb-1">Supplier</label>
            <select name="supplier_id"
                    class="w-full border rounded px-3 py-2">
                @foreach ($suppliers as $supplier)
                    <option value="{{ $supplier->id }}"
                        @selected($supplier->id == $purchase->supplier_id)>
                        {{ $supplier->name }}
                    </option>
                @endforeach
            </select>
        </div>

        {{-- Tanggal --}}
        <div class="mb-4">
            <label class="block text-sm mb-1">Tanggal Pembelian</label>
            <input type="date"
                   name="purchase_date"
                   value="{{ $purchase->purchase_date }}"
                   class="w-full border rounded px-3 py-2">
        </div>

        {{-- Status --}}
        <div class="mb-4">
            <label class="block text-sm mb-1">Status</label>
            <select name="purchase_status"
                    class="w-full border rounded px-3 py-2">
                <option value="pending" @selected($purchase->purchase_status=='pending')>Pending</option>
                <option value="completed" @selected($purchase->purchase_status=='completed')>Completed</option>
                <option value="canceled" @selected($purchase->purchase_status=='canceled')>Canceled</option>
            </select>
        </div>

        {{-- Tombol --}}
        <div class="flex gap-2">
            <button class="px-4 py-2 bg-green-600 text-white rounded">
                Update
            </button>

            <a href="{{ route('purchases.show', $purchase->id) }}"
               class="px-4 py-2 bg-gray-500 text-white rounded">
                Batal
            </a>
        </div>

    </form>
</div>
@endsection
