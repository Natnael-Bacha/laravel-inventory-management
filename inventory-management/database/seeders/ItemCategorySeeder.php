<?php

namespace Database\Seeders;

use App\Models\ItemCategory;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ItemCategorySeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * The item categories to seed.
     *
     * @var array<int, array{name: string, unit_type: string}>
     */
    protected array $categories = [
        ['name' => 'Fabrics', 'unit_type' => 'Meter'],
        ['name' => 'Threads', 'unit_type' => 'Piece'],
        ['name' => 'Trims', 'unit_type' => 'Piece'],
        ['name' => 'Buttons', 'unit_type' => 'Piece'],
        ['name' => 'Zippers', 'unit_type' => 'Piece'],
        ['name' => 'Labels', 'unit_type' => 'Piece'],
        ['name' => 'Accessories', 'unit_type' => 'Piece'],
        ['name' => 'Packaging', 'unit_type' => 'Piece'],
        ['name' => 'Finished Garments', 'unit_type' => 'Piece'],
    ];

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        foreach ($this->categories as $category) {
            ItemCategory::firstOrCreate(
                ['name' => $category['name']],
                ['unit_type' => $category['unit_type']],
            );
        }
    }
}
