<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        Product::create([
            'name'  => 'Nasi Goreng Spesial',
            'price' => 25000,
        ]);

        Product::create([
            'name'  => 'Es Teh Manis',
            'price' => 5000,
        ]);

        Product::create([
            'name'  => 'Kentang Goreng',
            'price' => 15000,
        ]);
    }
}
