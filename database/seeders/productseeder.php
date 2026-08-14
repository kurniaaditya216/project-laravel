<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        // Data manual
        Product::create([
            'name' => 'Nasi Goreng Spesial',
            'price' => 25000,
        ]);

        Product::create([
            'name' => 'Es Teh Manis',
            'price' => 5000,
        ]);

        Product::create([
            'name' => 'Kentang Goreng',
            'price' => 15000,
        ]);

        // Data menggunakan Factory
        Product::factory(20)->create();
    }
}