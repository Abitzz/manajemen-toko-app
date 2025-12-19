@extends('layouts.app')

@section('title', 'Data Supplier')

@section('content')
<div class="max-w-7xl mx-auto">

    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-semibold">Data Supplier</h1>
        <a href="{{ route('suppliers.create') }}"
           class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
            + Tambah Supplier
        </a>
    </div>

    <div class="overflow-x-auto bg-white shadow rounded">
        <table class="w-full border border-gray-200 text-sm">
            <thead class="bg-gray-100">
                <tr>
                    <th class="border px-3 py-2">#</th>
                    <th class="border px-3 py-2">Foto</th>
                    <th class="border px-3 py-2">Nama</th>
                    <th class="border px-3 py-2">Email</th>
                    <th class="border px-3 py-2">Telepon</th>
                    <th class="border px-3 py-2">Toko</th>
                    <th class="border px-3 py-2">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($suppliers as $supplier)
                <tr class="hover:bg-gray-50">
                    <td class="border px-3 py-2 text-center">{{ $loop->iteration }}</td>

                    <td class="border px-3 py-2 text-center">
                        @if ($supplier->photo)
                            <img src="{{ asset('uploads/suppliers/'.$supplier->photo) }}"
                                 class="w-12 h-12 object-cover rounded mx-auto">
                        @else
                            <span class="text-gray-400">-</span>
                        @endif
                    </td>

                    <td class="border px-3 py-2">{{ $supplier->name }}</td>
                    <td class="border px-3 py-2">{{ $supplier->email }}</td>
                    <td class="border px-3 py-2">{{ $supplier->phone ?? '-' }}</td>
                    <td class="border px-3 py-2">{{ $supplier->shopname ?? '-' }}</td>

                    <td class="border px-3 py-2 text-center space-x-2">
                        
                        <a href="{{ route('suppliers.show', $supplier->id) }}"
                            class="px-2 py-1 bg-blue-500 text-white rounded text-sm">
                            Detail
                        </a>
                        <a href="{{ route('suppliers.edit', $supplier->id) }}"
                           class="px-3 py-1 bg-yellow-500 text-white rounded text-xs hover:bg-yellow-600">
                            Edit
                        </a>

                        <form action="{{ route('suppliers.destroy', $supplier->id) }}"
                              method="POST" class="inline">
                            @csrf
                            @method('DELETE')
                            <button onclick="return confirm('Hapus supplier ini?')"
                                class="px-3 py-1 bg-red-600 text-white rounded text-xs hover:bg-red-700">
                                Hapus
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center py-4 text-gray-500">
                        Data supplier belum ada
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</div>
@endsection
