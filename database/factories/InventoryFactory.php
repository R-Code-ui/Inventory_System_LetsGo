<?php

namespace Database\Factories;

use App\Models\Inventory;
use Illuminate\Database\Eloquent\Factories\Factory;

class InventoryFactory extends Factory
{
    protected $model = Inventory::class;

    public function definition(): array
    {
        return [
            'product_id' => \App\Models\Product::factory(),
            'quantity' => $this->faker->numberBetween(0, 500),
            'reorder_level' => $this->faker->numberBetween(5, 50),
            'location' => $this->faker->randomElement(['Main Warehouse', 'Branch A', 'Storage B']),
            'last_count_date' => $this->faker->dateTimeBetween('-6 months', 'now'),
        ];
    }
}
