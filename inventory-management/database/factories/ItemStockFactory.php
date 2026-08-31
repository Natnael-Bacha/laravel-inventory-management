<?php

namespace Database\Factories;

use App\Models\Item;
use App\Models\ItemStock;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<ItemStock>
 */
class ItemStockFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'item_id' => Item::factory(),
            'qr_code' => Str::ulid(),
            'amount' => fake()->randomFloat(2, 1, 500),
            'unit_cost' => fake()->randomFloat(2, 1, 300),
            'supplier' => fake()->company(),
            'received_date' => fake()->date(),
            'received_by' => fake()->name(),
            'status' => 'in_stock',
        ];
    }
}
