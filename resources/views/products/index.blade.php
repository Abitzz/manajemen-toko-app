@extends('layouts.app')

@section('title', 'Produk')

@section('content')
<div class="space-y-6">

    {{-- Header --}}
    <div class="flex items-center justify-between">
        <h2 class="text-2xl font-semibold text-gray-700">Daftar Produk</h2>

        <a href="{{ route('products.create') }}"
           class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700 transition">
            + Tambah Produk
        </a>
    </div>

    {{-- Table --}}
    <div class="overflow-x-auto bg-white rounded shadow">
        <table class="min-w-full border border-gray-200 text-sm">
            <thead class="bg-gray-100 text-gray-700">
                <tr>
                    <th class="px-4 py-3 border">#</th>
                    <th class="px-4 py-3 border">Nama Produk</th>
                    <th class="px-4 py-3 border">Kategori</th>
                    <th class="px-4 py-3 border">Satuan</th>
                    <th class="px-4 py-3 border">Kode</th>
                    <th class="px-4 py-3 border">Harga Beli</th>
                    <th class="px-4 py-3 border">Harga Jual</th>
                    <th class="px-4 py-3 border">Stok</th>
                    <th class="px-4 py-3 border">Gambar</th>
                    <th class="px-4 py-3 border">Dibuat</th>
                    <th class="px-4 py-3 border">Diperbarui</th>
                    <th class="px-4 py-3 border">Aksi</th>
                </tr>
            </thead>

            <tbody class="text-gray-700">
                @forelse ($products as $product)
                <tr class="hover:bg-gray-50">
                    <td class="px-4 py-2 border text-center">
                        {{ $loop->iteration }}
                    </td>

                    <td class="px-4 py-2 border font-medium">
                        {{ $product->product_name }}
                    </td>

                    <td class="px-4 py-2 border">
                        {{ $product->category->category_name ?? '-' }}
                    </td>

                    <td class="px-4 py-2 border">
                        {{ $product->unit->unit_name ?? '-' }}
                    </td>

                    <td class="px-4 py-2 border">
                        {{ $product->product_code }}
                    </td>

                    <td class="px-4 py-2 border text-right">
                        Rp {{ number_format($product->buying_price) }}
                    </td>

                    <td class="px-4 py-2 border text-right">
                        Rp {{ number_format($product->selling_price) }}
                    </td>

                    <td class="px-4 py-2 border text-center">
                        {{ $product->stock }}
                    </td>

                    <td class="px-4 py-2 border text-center">
                        @if ($product->product_image)
                            <img src="{{ asset('uploads/products/' . $product->product_image) }}"
                                 class="w-14 h-14 object-cover rounded mx-auto">
                        @else
                            <span class="text-gray-400 italic">Tidak ada</span>
                        @endif
                    </td>

                    <td class="px-4 py-2 border">
                        {{ $product->created_at->format('d-m-Y H:i') }}
                    </td>

                    <td class="px-4 py-2 border">
                        {{ $product->updated_at->format('d-m-Y H:i') }}
                    </td>

                    <td class="px-4 py-2 border">
                        <div class="flex gap-2">
                            <a href="{{ route('products.edit', $product->id) }}"
                               class="px-3 py-1 bg-yellow-500 text-white rounded hover:bg-yellow-600 text-xs">
                                Edit
                            </a>

                            <form action="{{ route('products.destroy', $product->id) }}" method="POST"
                                  onsubmit="return confirm('Yakin dihapus?')">
                                @csrf
                                @method('DELETE')

                                <button
                                    class="px-3 py-1 bg-red-600 text-white rounded hover:bg-red-700 text-xs">
                                    Hapus
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="12" class="px-4 py-6 text-center text-gray-500">
                        Belum ada produk
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</div>
@endsection
