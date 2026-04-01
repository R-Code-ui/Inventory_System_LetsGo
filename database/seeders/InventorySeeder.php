<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Inventory;
use App\Models\Product;

class InventorySeeder extends Seeder
{
    public function run(): void
    {
        // Ensure each product gets exactly one inventory
        Product::all()->each(function ($product) {
            Inventory::factory()->create(['product_id' => $product->id]);
        });
    }
}
