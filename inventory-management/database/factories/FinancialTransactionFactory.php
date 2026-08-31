<?php

namespace Database\Factories;

use App\Models\FinanceCategory;
use App\Models\FinancialTransaction;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<FinancialTransaction>
 */
class FinancialTransactionFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'finance_category_id' => FinanceCategory::factory(),
            'amount' => fake()->randomFloat(2, 10, 50000),
            'transaction_date' => fake()->date(),
            'description' => fake()->sentence(),
            'reference_number' => 'REF-' . strtoupper(Str::random(8)),
            'payment_method' => FinancialTransaction::PAYMENT_CASH,
            'recorded_by' => User::factory(),
            'attachment' => null,
        ];
    }
}
