@extends('layouts.app')

@section('title', 'Detail Supplier')

@section('content')
<div class="max-w-4xl mx-auto bg-white p-6 rounded shadow">

    <h2 class="text-xl font-semibold mb-4">Detail Supplier</h2>

    <div class="grid grid-cols-2 gap-4">

        <div>
            <p class="text-sm text-gray-500">Nama</p>
            <p class="font-medium">{{ $supplier->name }}</p>
        </div>

        <div>
            <p class="text-sm text-gray-500">Email</p>
            <p class="font-medium">{{ $supplier->email }}</p>
        </div>

        <div>
            <p class="text-sm text-gray-500">Telepon</p>
            <p class="font-medium">{{ $supplier->phone ?? '-' }}</p>
        </div>

        <div>
            <p class="text-sm text-gray-500">Alamat</p>
            <p class="font-medium">{{ $supplier->address ?? '-' }}</p>
        </div>

        <div>
            <p class="text-sm text-gray-500">Nama Toko</p>
            <p class="font-medium">{{ $supplier->shopname ?? '-' }}</p>
        </div>

        <div>
            <p class="text-sm text-gray-500">Bank</p>
            <p class="font-medium">{{ $supplier->bank_name ?? '-' }}</p>
        </div>

        <div>
            <p class="text-sm text-gray-500">Atas Nama</p>
            <p class="font-medium">{{ $supplier->account_holder ?? '-' }}</p>
        </div>

        <div>
            <p class="text-sm text-gray-500">No Rekening</p>
            <p class="font-medium">{{ $supplier->account_number ?? '-' }}</p>
        </div>

    </div>

    {{-- Foto --}}
    <div class="mt-6">
        <p class="text-sm text-gray-500 mb-2">Foto Supplier</p>

        @if ($supplier->photo)
            <img src="{{ asset('uploads/suppliers/'.$supplier->photo) }}"
                 class="w-40 rounded border">
        @else
            <p class="text-gray-400 italic">Tidak ada foto</p>
        @endif
    </div>

    {{-- Tombol --}}
    <div class="mt-6 flex gap-2">
        <a href="{{ route('suppliers.edit', $supplier->id) }}"
           class="px-4 py-2 bg-yellow-500 text-white rounded">
            Edit
        </a>

        <a href="{{ route('suppliers.index') }}"
           class="px-4 py-2 bg-gray-500 text-white rounded">
            Kembali
        </a>
    </div>

</div>
@endsection
