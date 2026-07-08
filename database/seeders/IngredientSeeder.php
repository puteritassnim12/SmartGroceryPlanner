<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Ingredient;

class IngredientSeeder extends Seeder
{
    public function run(): void
    {
        $ingredients = [
            [
                'ingredient_name' => 'Rice',
                'unit' => 'kg',
                'quantity' => 5,
                'expiry_date' => '2026-06-01',
            ],
            [
                'ingredient_name' => 'Chicken',
                'unit' => 'kg',
                'quantity' => 2,
                'expiry_date' => '2026-01-10',
            ],
            [
                'ingredient_name' => 'Onion',
                'unit' => 'pcs',
                'quantity' => 10,
                'expiry_date' => '2026-01-20',
            ],
            [
                'ingredient_name' => 'Garlic',
                'unit' => 'pcs',
                'quantity' => 8,
                'expiry_date' => '2026-02-01',
            ],
            [
                'ingredient_name' => 'Cooking Oil',
                'unit' => 'liter',
                'quantity' => 2,
                'expiry_date' => '2026-12-31',
            ],
        ];

        foreach ($ingredients as $ingredient) {
            Ingredient::create($ingredient);
        }
    }
}
