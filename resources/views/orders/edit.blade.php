@extends('layouts.app')

@section('title', 'Edit Order')

@section('content')
<div class="container">
    <h2 class="mb-3">Edit Order</h2>

    <form action="{{ route('orders.update', $order->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label class="form-label">Tanggal Order</label>
            <input type="date" name="order_date" class="form-control"
                   value="{{ $order->order_date }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Status</label>
            <select name="order_status" class="form-control">
                <option value="pending" {{ $order->order_status == 'pending' ? 'selected' : '' }}>
                    Pending
                </option>
                <option value="completed" {{ $order->order_status == 'completed' ? 'selected' : '' }}>
                    Completed
                </option>
            </select>
        </div>

        <button class="btn btn-warning">Update</button>
        <a href="{{ route('orders.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection
