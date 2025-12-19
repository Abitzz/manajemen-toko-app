<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Supplier;

class SupplierSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Supplier::insert([
            [
                'name' => 'PT contoh 1',
                'email' => 'supplier1@gmail.com',
                'phone' => '081234567890',
                'address' => 'Jakarta',
                'shopname' => 'contoh1',
                'bank_name' => 'BCA',
                'account_holder' => 'PT contoh 1',
                'account_number' => '1234567890',
                'photo' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'CV contoh 2',
                'email' => 'supplier2@gmail.com',
                'phone' => '081298765432',
                'address' => 'Surabaya',
                'shopname' => 'contoh2',
                'bank_name' => 'BRI',
                'account_holder' => 'CV Contoh 2',
                'account_number' => '9876543210',
                'photo' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'UD Contoh 3',
                'email' => 'supplier3@gmail.com',
                'phone' => '081355566677',
                'address' => 'Malang',
                'shopname' => 'Contoh 3',
                'bank_name' => 'Mandiri',
                'account_holder' => 'UD Contoh 3',
                'account_number' => '111222333444',
                'photo' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
