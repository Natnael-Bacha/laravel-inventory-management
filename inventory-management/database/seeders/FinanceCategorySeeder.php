<?php

namespace Database\Seeders;

use App\Models\FinanceCategory;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class FinanceCategorySeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * The predefined cost categories to seed.
     *
     * @var array<int, array{name: string, description: string, is_predefined: bool}>
     */
    protected array $categories = [
        ['name' => 'Rent', 'description' => 'Costs for leasing office, factory, or storage space.', 'is_predefined' => true],
        ['name' => 'Salaries', 'description' => 'Employee wages and compensation.', 'is_predefined' => true],
        ['name' => 'Utilities', 'description' => 'Electricity, water, internet, and other service bills.', 'is_predefined' => true],
        ['name' => 'Transportation', 'description' => 'Shipping, fuel, and logistics costs.', 'is_predefined' => true],
        ['name' => 'Marketing', 'description' => 'Advertising, promotions, and branding expenses.', 'is_predefined' => true],
        ['name' => 'Maintenance', 'description' => 'Repairs and upkeep of equipment and facilities.', 'is_predefined' => true],
        ['name' => 'Materials', 'description' => 'Raw materials and supplies used in production.', 'is_predefined' => true],
        ['name' => 'Taxes', 'description' => 'Government levies, duties, and tax payments.', 'is_predefined' => true],
        ['name' => 'Other', 'description' => 'Miscellaneous and non-standard operational costs.', 'is_predefined' => true],
    ];

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        foreach ($this->categories as $category) {
            FinanceCategory::firstOrCreate(
                ['name' => $category['name']],
                [
                    'description' => $category['description'],
                    'is_predefined' => $category['is_predefined'],
                ],
            );
        }
    }
}
