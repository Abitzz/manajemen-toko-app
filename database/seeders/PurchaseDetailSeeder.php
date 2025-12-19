<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\PurchaseDetail;

class PurchaseDetailSeeder extends Seeder
{
    public function run(): void
    {
        PurchaseDetail::insert([
            [
                'purchase_id' => 1,
                'product_id'  => 1,
                'quantity'    => 10,
                'unitcost'    => 5000,
                'total'       => 50000,
                'created_at'  => now(),
                'updated_at'  => now(),
            ],
            [
                'purchase_id' => 1,
                'product_id'  => 2,
                'quantity'    => 5,
                'unitcost'    => 8000,
                'total'       => 40000,
                'created_at'  => now(),
                'updated_at'  => now(),
            ],
        ]);
    }
}
