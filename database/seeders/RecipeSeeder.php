<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Recipe;

class RecipeSeeder extends Seeder
{
    public function run(): void
    {
        Recipe::insert([
            [
                'recipe_name' => 'Fried Egg',
                'instructions' => "1. Heat pan\n2. Crack egg\n3. Fry until cooked",
                'user_id' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'recipe_name' => 'Chicken Soup',
                'instructions' => "1. Boil chicken\n2. Add vegetables\n3. Season and serve",
                'user_id' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'recipe_name' => 'Vegetable Stir Fry',
                'instructions' => "1. Cut vegetables\n2. Stir fry with oil\n3. Add sauce",
                'user_id' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
            'recipe_name' => 'Spaghetti Bolognese',
            'instructions' => "1. Boil spaghetti\n2. Cook beef with onion and garlic\n3. Add tomato sauce\n4. Mix and serve",
            'user_id' => null,
            'created_at' => now(),
            'updated_at' => now(),
        ],
        ]);
    }
}
