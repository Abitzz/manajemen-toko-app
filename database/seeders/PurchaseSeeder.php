<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Purchase;

class PurchaseSeeder extends Seeder
{
    public function run(): void
    {
        Purchase::insert([
            [
                'supplier_id'     => 1,
                'purchase_date'   => now()->subDays(3)->toDateString(),
                'purchase_no'     => 'PUR-001',
                'purchase_status' => 'completed',
                'created_by'      => 1,
                'updated_by'      => null,
                'created_at'      => now(),
                'updated_at'      => now(),
            ],
            [
                'supplier_id'     => 2,
                'purchase_date'   => now()->subDays(1)->toDateString(),
                'purchase_no'     => 'PUR-002',
                'purchase_status' => 'pending',
                'created_by'      => 1,
                'updated_by'      => null,
                'created_at'      => now(),
                'updated_at'      => now(),
            ],
        ]);
    }
}
