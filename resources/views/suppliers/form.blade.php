<div class="grid grid-cols-2 gap-4">

    <div>
        <label class="block mb-1">Nama Supplier</label>
        <input type="text" name="name"
            value="{{ old('name', $supplier->name ?? '') }}"
            class="w-full border px-3 py-2 rounded" required>
    </div>

    <div>
        <label class="block mb-1">Email</label>
        <input type="email" name="email"
            value="{{ old('email', $supplier->email ?? '') }}"
            class="w-full border px-3 py-2 rounded" required>
    </div>

    <div>
        <label class="block mb-1">Telepon</label>
        <input type="text" name="phone"
            value="{{ old('phone', $supplier->phone ?? '') }}"
            class="w-full border px-3 py-2 rounded">
    </div>

    <div>
        <label class="block mb-1">Nama Toko</label>
        <input type="text" name="shopname"
            value="{{ old('shopname', $supplier->shopname ?? '') }}"
            class="w-full border px-3 py-2 rounded">
    </div>

    <div>
        <label class="block mb-1">Bank</label>
        <input type="text" name="bank_name"
            value="{{ old('bank_name', $supplier->bank_name ?? '') }}"
            class="w-full border px-3 py-2 rounded">
    </div>

    <div>
        <label class="block mb-1">Atas Nama</label>
        <input type="text" name="account_holder"
            value="{{ old('account_holder', $supplier->account_holder ?? '') }}"
            class="w-full border px-3 py-2 rounded">
    </div>

    <div>
        <label class="block mb-1">No Rekening</label>
        <input type="text" name="account_number"
            value="{{ old('account_number', $supplier->account_number ?? '') }}"
            class="w-full border px-3 py-2 rounded">
    </div>

    <div class="col-span-2">
        <label class="block mb-1">Alamat</label>
        <textarea name="address"
            class="w-full border px-3 py-2 rounded"
            rows="3">{{ old('address', $supplier->address ?? '') }}</textarea>
    </div>

    <div class="col-span-2">
        <label class="block mb-1">Foto Supplier</label>
        <input type="file" name="photo" class="w-full border px-3 py-2 rounded">

        @isset($supplier->photo)
            <img src="{{ asset('uploads/suppliers/'.$supplier->photo) }}"
                 class="mt-2 w-20 rounded">
        @endisset
    </div>

</div>
