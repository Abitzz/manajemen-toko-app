<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use App\Models\Unit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::with(['category', 'unit'])->latest()->get();
        return view('products.index', compact('products'));
    }

    public function create()
    {
        return view('products.create', [
            'categories' => Category::all(),
            'units' => Unit::all(),
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'product_name'  => 'required|max:150',
            'category_id'   => 'required|integer',
            'unit_id'       => 'required|integer',
            'product_code'  => 'required|max:50|unique:products',
            'buying_price'  => 'required|numeric',
            'selling_price' => 'required|numeric',
            'stock'         => 'required|numeric',
            'product_image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $image = $request->hasFile('product_image')
            ? $request->file('product_image')->store('products', 'public')
            : null;

        Product::create(array_merge(
            $request->except('product_image'),
            ['product_image' => $image]
        ));

        return redirect()->route('products.index')->with('success', 'Product created');
    }

    public function edit(Product $product)
    {
        return view('products.edit', [
            'product' => $product,
            'categories' => Category::all(),
            'units' => Unit::all(),
        ]);
    }


    public function update(Request $request, $id)
    {
        $product = Product::findOrFail($id);

        $request->validate([
            'product_name'  => 'required|max:150',
            'product_code'  => 'required|max:50|unique:products,product_code,' . $id,
            'product_image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $image = $product->product_image;

        if ($request->hasFile('product_image')) {
            if ($image) Storage::disk('public')->delete($image);
            $image = $request->file('product_image')->store('products', 'public');
        }

        $product->update(array_merge(
            $request->except('product_image'),
            ['product_image' => $image]
        ));

        return redirect()->route('products.index')->with('success', 'Product updated');
    }

    public function destroy($id)
    {
        $product = Product::findOrFail($id);
        if ($product->product_image) Storage::disk('public')->delete($product->product_image);
        $product->delete();

        return redirect()->route('products.index')->with('success', 'Product deleted');
    }
}
