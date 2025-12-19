<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['category_name' => 'Sembako'],
            ['category_name' => 'Minuman'],
            ['category_name' => 'Makanan Ringan'],
            ['category_name' => 'Alat Rumah Tangga'],
            ['category_name' => 'Elektronik'],
        ];

        foreach ($categories as $category) {
            DB::table('categories')->insert([
                'category_name' => $category['category_name'],
                'created_at'   => now(),
                'updated_at'   => now(),
            ]);
        }
    }
}
