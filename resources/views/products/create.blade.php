@extends('layouts.app')

@section('title', 'Tambah Produk')

@section('content')
<div class="max-w-4xl bg-white p-6 rounded shadow">

    <h2 class="text-xl font-semibold text-gray-700 mb-6">
        Tambah Produk
    </h2>

    {{-- Error Validation --}}
    @if ($errors->any())
        <div class="mb-4 p-4 bg-red-100 text-red-700 rounded">
            <ul class="list-disc list-inside text-sm">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('products.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="grid grid-cols-2 gap-4">

            {{-- Nama Produk --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">
                    Nama Produk
                </label>
                <input type="text" name="product_name"
                       value="{{ old('product_name') }}"
                       class="w-full border rounded px-3 py-2 focus:outline-none focus:ring"
                       required>
            </div>

            {{-- Kode Produk --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">
                    Kode Produk
                </label>
                <input type="text" name="product_code"
                       value="{{ old('product_code') }}"
                       class="w-full border rounded px-3 py-2 focus:outline-none focus:ring"
                       required>
            </div>

            {{-- Kategori --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">
                    Kategori
                </label>
                <select name="category_id"
                        class="w-full border rounded px-3 py-2"
                        required>
                    <option value="">-- Pilih Kategori --</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}"
                            {{ old('category_id') == $category->id ? 'selected' : '' }}>
                            {{ $category->category_name }}
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- Unit --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">
                    Satuan
                </label>
                <select name="unit_id"
                        class="w-full border rounded px-3 py-2"
                        required>
                    <option value="">-- Pilih Satuan --</option>
                    @foreach ($units as $unit)
                        <option value="{{ $unit->id }}"
                            {{ old('unit_id') == $unit->id ? 'selected' : '' }}>
                            {{ $unit->unit_name }}
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- Harga Beli --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">
                    Harga Beli
                </label>
                <input type="number" name="buying_price"
                       value="{{ old('buying_price') }}"
                       class="w-full border rounded px-3 py-2"
                       required>
            </div>

            {{-- Harga Jual --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">
                    Harga Jual
                </label>
                <input type="number" name="selling_price"
                       value="{{ old('selling_price') }}"
                       class="w-full border rounded px-3 py-2"
                       required>
            </div>

            {{-- Stok --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">
                    Stok Awal
                </label>
                <input type="number" name="stock"
                       value="{{ old('stock', 0) }}"
                       class="w-full border rounded px-3 py-2"
                       required>
            </div>

            {{-- Gambar Produk --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">
                    Gambar Produk
                </label>
                <input type="file" name="product_image"
                       class="w-full border rounded px-3 py-2">
            </div>

        </div>

        {{-- Buttons --}}
        <div class="mt-6 flex gap-3">
            <button type="submit"
                    class="px-5 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
                Simpan
            </button>

            <a href="{{ route('products.index') }}"
               class="px-5 py-2 bg-gray-300 text-gray-700 rounded hover:bg-gray-400">
                Kembali
            </a>
        </div>

    </form>
</div>
@endsection
