<?php

namespace App\Http\Controllers;

use App\Models\Recipe;
use App\Models\SavedRecipe;
use App\Models\Ingredient;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Carbon\Carbon;
use OpenAI;

class RecipeController extends Controller
{
    private function availableIngredientQuery()
    {
        return Ingredient::where('user_id', Auth::id())
            ->where(function ($query) {
                $query->whereNull('expiry_date')
                    ->orWhereDate('expiry_date', '>=', Carbon::today());
            });
    }

    private function availableIngredientNames()
    {
        return $this->availableIngredientQuery()
            ->pluck('ingredient_name')
            ->map(fn($item) => strtolower(trim($item)))
            ->filter()
            ->unique()
            ->values()
            ->toArray();
    }

    private function availableIngredientsByCategory()
    {
        return $this->availableIngredientQuery()
            ->select('ingredient_name', 'category')
            ->orderByRaw("COALESCE(category, 'Other')")
            ->orderBy('ingredient_name')
            ->get()
            ->map(function ($ingredient) {
                $ingredient->ingredient_name = strtolower(trim($ingredient->ingredient_name));
                $ingredient->category = $ingredient->category ?: 'Other';

                return $ingredient;
            })
            ->filter(fn($ingredient) => $ingredient->ingredient_name !== '')
            ->unique('ingredient_name')
            ->groupBy('category');
    }

    /**
     * Show all recipes
     */
    public function index()
    {
        $recipes = Recipe::where('user_id', Auth::id())
        ->latest()
        ->get();
        $savedIds = SavedRecipe::where('user_id', Auth::id())
            ->pluck('recipe_id')
            ->toArray();

        return view('recipes.index', compact('recipes', 'savedIds'));
    }

    /**
     * Show recipe detail
     */
    public function show(Recipe $recipe)
{
    if ($recipe->user_id !== Auth::id()) {
        abort(403);
    }

    return view('recipes.show', compact('recipe'));
}


    /**
     * Toggle save / unsave recipe
     */
    public function toggleFavorite(Recipe $recipe)
    {
        $userId = Auth::id();

        $saved = SavedRecipe::where('user_id', $userId)
            ->where('recipe_id', $recipe->id)
            ->first();

        if ($saved) {
            $saved->delete();
            return back()->with('success', 'Recipe removed from favorites ❤️');
        } else {
            SavedRecipe::create([
                'user_id' => $userId,
                'recipe_id' => $recipe->id,
            ]);
            return back()->with('success', 'Recipe added to favorites ❤️');
        }
    }

    /**
     * Show user favorite recipes
     */
    public function favorites()
    {
        $recipes = Recipe::whereIn('id', function ($q) {
            $q->select('recipe_id')
              ->from('saved_recipes')
              ->where('user_id', Auth::id());
        })->get();

        return view('recipes.favorites', compact('recipes'));
    }

    /**
     * Delete from favorites
     */
    public function deleteFavorite(Recipe $recipe)
    {
        SavedRecipe::where('user_id', Auth::id())
            ->where('recipe_id', $recipe->id)
            ->delete();

        return redirect()
            ->route('recipes.favorites')
            ->with('success', 'Recipe removed from favorites ❌');
    }

    /**
     * Delete recipe (user can delete their own)
     */
    public function destroy(Recipe $recipe)
    {
        // Optional: only allow owner to delete their own recipes
        // Uncomment if you have user_id column in recipes table
        // if ($recipe->user_id != Auth::id()) {
        //     return back()->with('error', 'You cannot delete this recipe.');
        // }

        $recipe->delete();

        return redirect()->route('recipes.index')
            ->with('success', 'Recipe deleted successfully!');
    }

    /**
     * Generate shopping list for ONE recipe
     * Redirects to ShoppingListController which compares with user inventory
     */
    public function generateShoppingList(Recipe $recipe)
    {
        return redirect()->route('shopping.show', $recipe);
    }


    /**
     * Show page for selecting ingredients for recommendations
     */
    public function selectIngredients()
    {
        $ingredientsByCategory = $this->availableIngredientsByCategory();
        $userIngredients = $ingredientsByCategory->flatten(1)
            ->pluck('ingredient_name')
            ->values()
            ->toArray();

        return view('recipes.select-ingredients', compact('userIngredients', 'ingredientsByCategory'));
    }

    /**
     * Process selected ingredients and show recommendations
     */
    public function getRecommendations(Request $request)
    {
        $request->validate([
            'selected_ingredients' => 'required|array|min:2',
        ]);

        $availableIngredients = $this->availableIngredientNames();
        $userIngredients = collect($request->selected_ingredients)
            ->map(fn($item) => strtolower(trim($item)))
            ->intersect($availableIngredients)
            ->values()
            ->toArray();

        if (count($userIngredients) < 2) {
            return back()->with('error', 'Select at least 2 available ingredients.');
        }

        $ingredientsList = implode(', ', $userIngredients);
        $ingredientsByCategory = $this->availableIngredientsByCategory();
        
        Log::info('User selected ingredients for AI recommendation: ', $userIngredients);

        // OpenAI Prompt
        $prompt = "
        Create 3 distinct recipes using MAINLY these ingredients: {$ingredientsList}.
        You can add common pantry ingredients (salt, oil, sugar, water, etc.).
        
        Return ONLY valid JSON in this format:
        [
            {
                \"recipe_name\": \"Recipe Name\",
                \"ingredients\": [\"ingredient 1\", \"ingredient 2\"],
                \"instructions\": \"Step 1. Step 2 ...\" (as a single string or array of steps),
                \"match_percentage\": 95 (estimate based on ingredients used),
                \"missing_ingredients\": [\"missing item 1\"]
            }
        ]
        ";

        try {
            // Using OpenAI Facade if available, or Client
            // Assuming OpenAI\Laravel\Facades\OpenAI is alias or we use the client directly like in aiGenerate
            // But here I'll use the Http client for maximum compatibility / ease if facade isn't imported
            
            $apiKey = config('services.openai.key');
            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $apiKey,
                'Content-Type' => 'application/json',
            ])->post('https://api.openai.com/v1/chat/completions', [
                'model' => 'gpt-4o-mini',
                'messages' => [
                    ['role' => 'system', 'content' => 'You are a helpful expert chef assistant.'],
                    ['role' => 'user', 'content' => $prompt],
                ],
                'temperature' => 0.7,
            ]);

            if ($response->failed()) {
                Log::error('OpenAI API Error: ' . $response->body());
                return back()->with('error', 'Failed to get recommendations execution from AI. please try again.');
            }

            $content = $response->json()['choices'][0]['message']['content'];
            
            // Clean JSON if it has markdown block
            $content = str_replace(['```json', '```'], '', $content);
            
            $recommendedRecipes = json_decode($content, true);

            if (json_last_error() !== JSON_ERROR_NONE) {
                Log::error('JSON Decode Error: ' . json_last_error_msg());
                return back()->with('error', 'AI response was invalid. Please try again.');
            }

        } catch (\Exception $e) {
            Log::error('AI Recommendation Error: ' . $e->getMessage());
            return back()->with('error', 'An error occurred while generating recommendations.');
        }
        
        return view('recipes.recommend', compact('recommendedRecipes', 'userIngredients', 'ingredientsByCategory'));
    }

    /**
     * Quick recommendations from inventory
     */
   public function quickRecommend()
{
    $ingredientsByCategory = $this->availableIngredientsByCategory();
    $userIngredients = $ingredientsByCategory->flatten(1)
        ->pluck('ingredient_name')
        ->values()
        ->toArray();

    $allRecipes = Recipe::where('user_id', Auth::id())->get();

    $recommendedRecipes = [];

    foreach ($allRecipes as $recipe) {
        $recipeIngredients = array_map(
            fn($item) => strtolower(trim($item)),
            explode(',', $recipe->ingredients)
        );

        $matchingIngredients = array_intersect($recipeIngredients, $userIngredients);
        $totalRecipeIngredients = count($recipeIngredients);

        if ($totalRecipeIngredients > 0) {
            $matchPercentage = (count($matchingIngredients) / $totalRecipeIngredients) * 100;

            if ($matchPercentage >= 30) {
                $recommendedRecipes[] = [
                    'recipe' => $recipe,
                    'match_percentage' => round($matchPercentage, 1),
                    'matching_ingredients' => $matchingIngredients,
                    'missing_ingredients' => array_diff($recipeIngredients, $userIngredients),
                ];
            }
        }
    }

    usort($recommendedRecipes, fn($a, $b) =>
        $b['match_percentage'] <=> $a['match_percentage']
    );

    $recommendedRecipes = array_slice($recommendedRecipes, 0, 5);

    return view('recipes.recommend', compact('recommendedRecipes', 'userIngredients', 'ingredientsByCategory'));
}


    /**
     * Get smart recommendations with expiration consideration
     */
    public function smartRecommend()
    {
        // Untuk sementara redirect ke recommend biasa
        return redirect()->route('recipes.quickRecommend')
            ->with('info', 'Smart recommendations will be available soon!');
    }

    /**
     * Save recipe (legacy method - now using toggleFavorite)
     */
    public function save(Recipe $recipe)
    {
        return $this->toggleFavorite($recipe);
    }

    /**
 * Store recipe from recommendation page
 */
    public function storeFromRecommendation(Request $request)
{
    $request->validate([
        'recipe_name' => 'required|string|max:255',
        'ingredients' => 'nullable|string',
        'instructions' => 'required|string',
    ]);

    // ❗ PREVENT DUPLICATE
    $exists = Recipe::where('user_id', Auth::id())
        ->where('recipe_name', $request->recipe_name)
        ->first();

    if ($exists) {
        if ($request->expectsJson()) {
            return response()->json([
                'success' => false,
                'message' => 'Recipe already exists in your list.',
            ], 409);
        }

        return redirect()
            ->route('recipes.index')
            ->with('error', 'Recipe already exists in your list.');
    }

    Recipe::create([
        'recipe_name' => $request->recipe_name,
        'ingredients' => $request->ingredients,
        'instructions' => $request->instructions,
        'user_id' => Auth::id(),
    ]);

    if ($request->expectsJson()) {
        return response()->json([
            'success' => true,
            'message' => 'Recipe saved successfully! You can view it in the Recipes page.',
        ]);
    }

    return redirect()
        ->route('recipes.index')
        ->with('success', 'Recipe saved successfully!');
}

    
public function aiGenerateRecipe(Request $request)
{
    $request->validate([
        'ingredients' => 'required|array|min:1',
    ]);

    // Convert ingredient array to string
    $ingredientsList = implode(', ', $request->ingredients);

    // Prompt untuk AI
    $prompt = "
    Create ONE simple recipe using ONLY these ingredients:
    {$ingredientsList}

    Respond STRICTLY in JSON format:
    {
        \"recipe_name\": \"\",
        \"ingredients\": [],
        \"instructions\": []
    }
    ";

    // Call OpenAI API
    $response = Http::withHeaders([
        'Authorization' => 'Bearer ' . config('services.openai.key'),
        'Content-Type' => 'application/json',
    ])->post('https://api.openai.com/v1/chat/completions', [
        'model' => 'gpt-4o-mini',
        'messages' => [
            [
                'role' => 'user',
                'content' => $prompt
            ]
        ],
        'temperature' => 0.7,
    ]);

    // Kalau API gagal
    if ($response->failed()) {
        return back()->with('error', 'AI failed to generate recipe.');
    }

    // Ambil response AI
    $content = $response->json()['choices'][0]['message']['content'];

    // Convert JSON string → PHP array
    $recipe = json_decode($content, true);

    // Safety check
    if (!$recipe || !isset($recipe['recipe_name'])) {
        return back()->with('error', 'Invalid AI response.');
    }

    return view('recipes.ai-result', compact('recipe'));
}
public function aiGenerate(Request $request)
    {
        // 1️⃣ Validate
        $ingredients = $request->input('ingredients');

        if (!$ingredients || count($ingredients) < 2) {
            return back()->with('error', 'Select at least 2 ingredients');
        }

        // 2️⃣ OpenAI Client
        $client = OpenAI::client(config('services.openai.key'));

        // 3️⃣ Prompt (STRICT JSON)
        $prompt = "
Create 3 cooking recipes using ONLY these ingredients:
" . implode(', ', $ingredients) . "

Return ONLY valid JSON in this format:

[
  {
    \"name\": \"Recipe name\",
    \"description\": \"Short description\",
    \"ingredients\": [\"ingredient 1\", \"ingredient 2\"],
    \"steps\": [\"step 1\", \"step 2\"]
  }
]
";

        // 4️⃣ Call AI
        $result = $client->chat()->create([
            'model' => 'gpt-4o-mini',
            'messages' => [
                ['role' => 'user', 'content' => $prompt],
            ],
            'temperature' => 0.7,
        ]);

        // 5️⃣ Extract content
        $content = $result->choices[0]->message->content;

        $recipes = json_decode($content, true);

        if (!$recipes) {
            dd($content); // DEBUG AI response
        }

        // 6️⃣ Send to view
        return view('recipes.ai-result', compact('recipes'));
    }
}
