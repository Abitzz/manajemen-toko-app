<?php

namespace App\Http\Controllers;

use App\Models\Supplier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class SupplierController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $suppliers = Supplier::latest()->get();
        return view('suppliers.index', compact('suppliers'));
    }

    /**
     * Display more info.
     */
    public function show(Supplier $supplier)
    {
        return view('suppliers.show', compact('supplier'));
    }


    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('suppliers.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name'            => 'required|string|max:100',
            'email'           => 'required|email|unique:suppliers,email',
            'phone'           => 'nullable|string|max:13',
            'address'         => 'nullable|string|max:255',
            'shopname'        => 'nullable|string|max:50',
            'bank_name'       => 'nullable|string|max:50',
            'account_holder'  => 'nullable|string|max:50',
            'account_number'  => 'nullable|string|max:50',
            'photo'           => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $data = $request->except('photo');

        // Upload foto
        if ($request->hasFile('photo')) {
            $photo = $request->file('photo');
            $filename = time() . '_' . $photo->getClientOriginalName();
            $photo->move(public_path('uploads/suppliers'), $filename);
            $data['photo'] = $filename;
        }

        Supplier::create($data);

        return redirect()
            ->route('suppliers.index')
            ->with('success', 'Supplier berhasil ditambahkan');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Supplier $supplier)
    {
        return view('suppliers.edit', compact('supplier'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Supplier $supplier)
    {
        $request->validate([
            'name'            => 'required|string|max:100',
            'email'           => 'required|email|unique:suppliers,email,' . $supplier->id,
            'phone'           => 'nullable|string|max:13',
            'address'         => 'nullable|string|max:255',
            'shopname'        => 'nullable|string|max:50',
            'bank_name'       => 'nullable|string|max:50',
            'account_holder'  => 'nullable|string|max:50',
            'account_number'  => 'nullable|string|max:50',
            'photo'           => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $data = $request->except('photo');

        // Jika upload foto baru
        if ($request->hasFile('photo')) {

            // Hapus foto lama
            if ($supplier->photo && File::exists(public_path('uploads/suppliers/'.$supplier->photo))) {
                File::delete(public_path('uploads/suppliers/'.$supplier->photo));
            }

            $photo = $request->file('photo');
            $filename = time() . '_' . $photo->getClientOriginalName();
            $photo->move(public_path('uploads/suppliers'), $filename);
            $data['photo'] = $filename;
        }

        $supplier->update($data);

        return redirect()
            ->route('suppliers.index')
            ->with('success', 'Supplier berhasil diperbarui');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Supplier $supplier)
    {
        // Hapus foto jika ada
        if ($supplier->photo && File::exists(public_path('uploads/suppliers/'.$supplier->photo))) {
            File::delete(public_path('uploads/suppliers/'.$supplier->photo));
        }

        $supplier->delete();

        return redirect()
            ->route('suppliers.index')
            ->with('success', 'Supplier berhasil dihapus');
    }
}
