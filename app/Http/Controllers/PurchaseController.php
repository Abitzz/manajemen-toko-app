<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use App\Models\Purchase;
use App\Models\PurchaseDetail;
use App\Models\Product;
use App\Models\Supplier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PurchaseController extends Controller
{
    public function index()
    {
        $purchases = Purchase::with('supplier')->latest()->get();
        return view('purchases.index', compact('purchases'));
    }

    public function create()
    {
        $suppliers = Supplier::all();
        $products  = Product::all();

        return view('purchases.create', compact('suppliers', 'products'));
    }

    public function store(Request $request)
    {
        DB::transaction(function () use ($request) {

            // ===== Generate Purchase No =====
            $today = now()->format('Ymd');

            $lastPurchase = Purchase::whereDate('created_at', now())
                ->orderBy('id', 'desc')
                ->first();

            $number = $lastPurchase
                ? str_pad((int) substr($lastPurchase->purchase_no, -4) + 1, 4, '0', STR_PAD_LEFT)
                : '0001';

            $purchaseNo = 'PUR-' . $today . '-' . $number;

            // ===== Create Purchase =====
            $purchase = Purchase::create([
                'purchase_no'     => $purchaseNo,
                'supplier_id'     => $request->supplier_id,
                'purchase_date'   => $request->purchase_date,
                'purchase_status' => $request->purchase_status,
                'total'           => 0,
                'created_by'      => Auth::id(),
            ]);

            $total = 0;

            if ($request->has('products') && is_array($request->products)) {

                foreach ($request->products as $item) {

                    $quantity = (int) ($item['quantity'] ?? 0);
                    $price    = (int) ($item['price'] ?? 0);

                    if ($quantity <= 0 || $price <= 0) {
                        continue;
                    }

                    $subtotal = $quantity * $price;

                    PurchaseDetail::create([
                        'purchase_id' => $purchase->id,
                        'product_id'  => $item['product_id'],
                        'quantity'    => $quantity,
                        'price'       => $price,
                        'subtotal'    => $subtotal,
                    ]);

                    Product::where('id', $item['product_id'])
                        ->increment('stock', $quantity);

                    $total += $subtotal;
                }
            }

            $purchase->update(['total' => $total]);
        });

        return redirect()->route('purchases.index')
            ->with('success', 'Pembelian berhasil disimpan');
    }

    public function show($id)
    {
        $purchase = Purchase::with([
            'supplier',
            'details.product'
        ])->findOrFail($id);

        return view('purchases.show', compact('purchase'));
    }

    public function edit($id)
    {
        $purchase  = Purchase::with('details')->findOrFail($id);
        $suppliers = Supplier::all();

        return view('purchases.edit', compact('purchase', 'suppliers'));
    }
}