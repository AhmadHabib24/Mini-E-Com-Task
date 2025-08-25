<?php
// database/seeders/ProductSeeder.php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $vendor = User::where('role', 'vendor')->first();

        Product::create([
            'name' => 'Sample Product 1',
            'description' => 'This is a sample product description.',
            'price' => 99.99,
            'product_code' => generateProductCode(),
            'status' => 'pending',
            'vendor_id' => $vendor->id,
        ]);

        Product::create([
            'name' => 'Sample Product 2',
            'description' => 'This is another sample product description.',
            'price' => 149.99,
            'product_code' => generateProductCode(),
            'status' => 'approved',
            'vendor_id' => $vendor->id,
        ]);
    }
}