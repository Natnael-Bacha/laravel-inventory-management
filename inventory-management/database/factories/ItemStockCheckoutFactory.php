<?php

namespace Database\Factories;

use App\Models\ItemStock;
use App\Models\ItemStockCheckout;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ItemStockCheckout>
 */
class ItemStockCheckoutFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'qr_code_id' => null,
            'item_stock_id' => ItemStock::factory(),
            'approved_by' => User::factory(),
            'checkout_date' => fake()->dateTime(),
            'notes' => fake()->sentence(),
        ];
    }
}
