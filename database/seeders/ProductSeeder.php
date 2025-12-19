<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $products = [
            [
                'product_name'   => 'Beras Premium 5kg',
                'category_id'    => 1,
                'unit_id'        => 1,
                'product_code'   => 'BR-001',
                'buying_price'   => 60000,
                'selling_price'  => 70000,
                'stock'          => 50,
                'product_image'  => null,
            ],
            [
                'product_name'   => 'Minyak Goreng 2L',
                'category_id'    => 1,
                'unit_id'        => 1,
                'product_code'   => 'MG-002',
                'buying_price'   => 28000,
                'selling_price'  => 32000,
                'stock'          => 40,
                'product_image'  => null,
            ],
            [
                'product_name'   => 'Gula Pasir 1kg',
                'category_id'    => 1,
                'unit_id'        => 1,
                'product_code'   => 'GL-003',
                'buying_price'   => 13000,
                'selling_price'  => 16000,
                'stock'          => 100,
                'product_image'  => null,
            ],
            [
                'product_name'   => 'Teh Celup',
                'category_id'    => 2,
                'unit_id'        => 2,
                'product_code'   => 'TH-004',
                'buying_price'   => 7000,
                'selling_price'  => 10000,
                'stock'          => 80,
                'product_image'  => null,
            ],
        ];

        foreach ($products as $product) {
            DB::table('products')->insert([
                ...$product,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
