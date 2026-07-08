<?php

namespace App\Http\Controllers;

use App\Models\Recipe;
use App\Models\Ingredient;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class ShoppingListController extends Controller
{
    /**
     * Show all recipes for shopping list selection
     */
    public function index()
{
    $recipes = Recipe::where('user_id', Auth::id())
        ->latest()
        ->get();

    return view('shopping.index', compact('recipes'));
}


    /**
     * Generate AI-powered shopping list for a recipe
     * Compares recipe ingredients with user's inventory
     */
    public function show(Recipe $recipe)
    {
        if ($recipe->user_id !== Auth::id()) {
        abort(403, 'Unauthorized access');
    }
        // Get user's current inventory
        $userIngredients = Ingredient::where('user_id', Auth::id())
            ->pluck('ingredient_name')
            ->map(fn($item) => strtolower(trim($item)))
            ->toArray();

        // Parse recipe ingredients
        $recipeIngredients = array_filter(
            array_map('trim', explode(',', (string) $recipe->ingredients))
        );

        // Determine what's missing vs what user already has
        $shoppingList = [];
        $alreadyHave = [];

        foreach ($recipeIngredients as $ingredient) {
            $ingredientLower = strtolower($ingredient);
            $found = false;

            foreach ($userIngredients as $userItem) {
                if (str_contains($userItem, $ingredientLower) || str_contains($ingredientLower, $userItem)) {
                    $alreadyHave[] = [
                        'name' => ucwords($ingredient),
                        'status' => 'in_inventory'
                    ];
                    $found = true;
                    break;
                }
            }

            if (!$found) {
                $shoppingList[] = [
                    'name' => ucwords($ingredient),
                    'qty' => $this->estimateQuantity($ingredient),
                    'status' => 'need_to_buy'
                ];
            }
        }

        // If no specific ingredients, generate from recipe name using AI
        if (empty($recipeIngredients)) {
            $shoppingList = $this->generateAIShoppingList($recipe->recipe_name);
        }

        return view('shopping.show', compact('recipe', 'shoppingList', 'alreadyHave'));
    }

    /**
     * Generate shopping list using AI for recipes without ingredient lists
     */
    private function generateAIShoppingList(string $recipeName): array
    {
        $apiKey = config('services.openai.key');
        
        if (!$apiKey) {
            return $this->getDefaultShoppingList($recipeName);
        }

        try {
            $response = Http::timeout(30)
                ->withHeaders([
                    'Authorization' => 'Bearer ' . $apiKey,
                    'Content-Type'  => 'application/json',
                ])
                ->post('https://api.openai.com/v1/chat/completions', [
                    'model' => 'gpt-4o-mini',
                    'messages' => [[
                        'role' => 'user',
                        'content' => "Generate a shopping list for making \"{$recipeName}\".

Return ONLY a JSON array of ingredients with quantities. No other text.
Format: [{\"name\": \"Ingredient\", \"qty\": \"amount with unit\"}]

Example: [{\"name\": \"Chicken Breast\", \"qty\": \"500g\"}, {\"name\": \"Garlic\", \"qty\": \"4 cloves\"}]"
                    ]],
                    'max_tokens' => 300,
                    'temperature' => 0.3,
                ]);

            if ($response->successful()) {
                $content = $response->json('choices.0.message.content');
                
                // Extract JSON from response
                preg_match('/\[.*\]/s', $content, $matches);
                if (!empty($matches[0])) {
                    $items = json_decode($matches[0], true);
                    if (is_array($items)) {
                        return array_map(fn($item) => [
                            'name' => $item['name'] ?? 'Unknown',
                            'qty' => $item['qty'] ?? '1 unit',
                            'status' => 'need_to_buy'
                        ], $items);
                    }
                }
            }
        } catch (\Throwable $e) {
            Log::error("ShoppingListController: AI generation failed - " . $e->getMessage());
        }

        return $this->getDefaultShoppingList($recipeName);
    }

    /**
     * Get default shopping list based on recipe name patterns
     */
    private function getDefaultShoppingList(string $recipeName): array
    {
        $name = strtolower($recipeName);

        $defaults = [
            'fried rice' => [
                ['name' => 'Rice', 'qty' => '2 cups'],
                ['name' => 'Eggs', 'qty' => '2 pcs'],
                ['name' => 'Garlic', 'qty' => '3 cloves'],
                ['name' => 'Soy Sauce', 'qty' => '2 tbsp'],
                ['name' => 'Cooking Oil', 'qty' => '3 tbsp'],
            ],
            'chicken soup' => [
                ['name' => 'Chicken', 'qty' => '500g'],
                ['name' => 'Onion', 'qty' => '1 pc'],
                ['name' => 'Carrot', 'qty' => '2 pcs'],
                ['name' => 'Celery', 'qty' => '2 stalks'],
                ['name' => 'Salt', 'qty' => '1 tsp'],
            ],
            'spaghetti' => [
                ['name' => 'Spaghetti Pasta', 'qty' => '200g'],
                ['name' => 'Tomato Sauce', 'qty' => '1 cup'],
                ['name' => 'Ground Beef', 'qty' => '300g'],
                ['name' => 'Garlic', 'qty' => '3 cloves'],
                ['name' => 'Parmesan', 'qty' => '50g'],
            ],
            'omelette' => [
                ['name' => 'Eggs', 'qty' => '3 pcs'],
                ['name' => 'Butter', 'qty' => '1 tbsp'],
                ['name' => 'Salt', 'qty' => '1/4 tsp'],
                ['name' => 'Pepper', 'qty' => '1/4 tsp'],
            ],
            'salad' => [
                ['name' => 'Lettuce', 'qty' => '1 head'],
                ['name' => 'Tomato', 'qty' => '2 pcs'],
                ['name' => 'Cucumber', 'qty' => '1 pc'],
                ['name' => 'Olive Oil', 'qty' => '2 tbsp'],
                ['name' => 'Lemon', 'qty' => '1 pc'],
            ],
        ];

        foreach ($defaults as $key => $list) {
            if (str_contains($name, $key)) {
                return array_map(fn($item) => $item + ['status' => 'need_to_buy'], $list);
            }
        }

        // Generic default
        return [
            ['name' => 'Salt', 'qty' => '1 tsp', 'status' => 'need_to_buy'],
            ['name' => 'Cooking Oil', 'qty' => '2 tbsp', 'status' => 'need_to_buy'],
            ['name' => 'Garlic', 'qty' => '2 cloves', 'status' => 'need_to_buy'],
        ];
    }

    /**
     * Estimate quantity for an ingredient
     */
    private function estimateQuantity(string $ingredient): string
    {
        $ingredient = strtolower($ingredient);

        $quantities = [
            'egg' => '2 pcs',
            'onion' => '1 pc',
            'garlic' => '3 cloves',
            'chicken' => '500g',
            'beef' => '500g',
            'fish' => '400g',
            'rice' => '2 cups',
            'pasta' => '200g',
            'oil' => '2 tbsp',
            'salt' => '1 tsp',
            'pepper' => '1/2 tsp',
            'butter' => '2 tbsp',
            'milk' => '1 cup',
            'cheese' => '100g',
            'tomato' => '2 pcs',
            'potato' => '3 pcs',
            'carrot' => '2 pcs',
        ];

        foreach ($quantities as $key => $qty) {
            if (str_contains($ingredient, $key)) {
                return $qty;
            }
        }

        return '1 unit';
    }
}
