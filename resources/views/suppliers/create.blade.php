@extends('layouts.app')

@section('title', 'Tambah Supplier')

@section('content')
<div class="max-w-3xl mx-auto bg-white p-6 shadow rounded">

    <h1 class="text-xl font-semibold mb-6">Tambah Supplier</h1>

    <form action="{{ route('suppliers.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        @include('suppliers.form')

        <div class="mt-6 flex gap-3">
            <button class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
                Simpan
            </button>
            <a href="{{ route('suppliers.index') }}"
               class="px-4 py-2 bg-gray-300 rounded hover:bg-gray-400">
                Kembali
            </a>
        </div>
    </form>

</div>
@endsection
