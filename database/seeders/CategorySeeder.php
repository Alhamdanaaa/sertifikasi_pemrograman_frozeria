<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        DB::table('categories')->insert([
            [
                'name' => 'Nugget & Olahan Ayam',
                'description' => 'Produk nugget, sosis ayam, dan olahan ayam beku',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Seafood Beku',
                'description' => 'Udang, ikan, dan olahan seafood frozen',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Makanan Siap Saji',
                'description' => 'Frozen food siap masak atau siap saji',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Snack Frozen',
                'description' => 'Kentang goreng, dimsum, dan snack beku',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}