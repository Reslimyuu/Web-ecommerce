<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Product;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Product::create([
            'name' => 'Laptop',
            'description' => 'A high-performance laptop for work',
            'price' => 15000000.00,
            'stock' => 10
        ]);

        Product::create([
            'name' => 'Tws',
            'description' => 'A high-performance wireless earbuds',
            'price' => 20000000.00,
            'stock' => 20
        ]);

        
    }
}
