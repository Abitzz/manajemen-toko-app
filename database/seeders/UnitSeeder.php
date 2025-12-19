<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class UnitSeeder extends Seeder
{
    public function run(): void
    {
        $units = [
            ['unit_name' => 'Pcs'],
            ['unit_name' => 'Pack'],
            ['unit_name' => 'Dus'],
            ['unit_name' => 'Kg'],
            ['unit_name' => 'Liter'],
        ];

        foreach ($units as $unit) {
            DB::table('units')->insert([
                'unit_name'   => $unit['unit_name'],
                'created_at'  => now(),
                'updated_at'  => now(),
            ]);
        }
    }
}
