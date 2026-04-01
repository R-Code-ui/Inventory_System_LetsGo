<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create a test user
        \App\Models\User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);

        // Call seeders in the correct order (respecting foreign key constraints)
        $this->call(SupplierSeeder::class);   // First: create suppliers
        $this->call(ProductSeeder::class);    // Second: create products (depends on suppliers)
        $this->call(InventorySeeder::class);  // Third: create inventories (depends on products)
    }
}
