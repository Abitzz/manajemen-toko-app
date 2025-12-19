@extends('layouts.app')

@section('title', 'Edit Supplier')

@section('content')
<div class="max-w-3xl mx-auto bg-white p-6 shadow rounded">

    <h1 class="text-xl font-semibold mb-6">Edit Supplier</h1>

    <form action="{{ route('suppliers.update', $supplier->id) }}"
          method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        @include('suppliers.form', ['supplier' => $supplier])

        <div class="mt-6 flex gap-3">
            <button class="px-4 py-2 bg-yellow-500 text-white rounded hover:bg-yellow-600">
                Update
            </button>
            <a href="{{ route('suppliers.index') }}"
               class="px-4 py-2 bg-gray-300 rounded hover:bg-gray-400">
                Kembali
            </a>
        </div>
    </form>

</div>
@endsection
