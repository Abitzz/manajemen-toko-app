<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $orders = Order::with('creator')->latest()->get();
        return view('orders.index', compact('orders'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('orders.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'order_date'   => 'required|date',
            'payment_type' => 'required|in:cash,cashless',
            'pay'          => 'required|integer|min:0',
        ]);

        $order = Order::create([
            'order_no'     => 'ORD-' . now()->format('YmdHis'),
            'order_date'   => $request->order_date,
            'payment_type' => $request->payment_type,
            'total'        => 0,
            'pay'          => $request->pay,
            'change'       => 0,
            'user_id'      => Auth::id(),
        ]);

    return redirect()
        ->route('orders.show', $order->id)
        ->with('success', 'Order berhasil dibuat, silakan tambahkan produk');
}

    /**
     * Display the specified resource.
     */
    public function show(Order $order)
    {
        $order->load(['creator','details.product']);
        return view('orders.show', compact('order'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
