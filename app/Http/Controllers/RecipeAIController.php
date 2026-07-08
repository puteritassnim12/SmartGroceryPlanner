<?php

namespace App\Http\Controllers;

use App\Models\Ingredient;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use OpenAI\Laravel\Facades\OpenAI;

class RecipeAIController extends Controller
{
    public function generate(Request $request)
    {
        $availableIngredients = Ingredient::where('user_id', Auth::id())
            ->where(function ($query) {
                $query->whereNull('expiry_date')
                    ->orWhereDate('expiry_date', '>=', Carbon::today());
            })
            ->pluck('ingredient_name')
            ->map(fn($item) => strtolower(trim($item)))
            ->filter()
            ->unique()
            ->values()
            ->toArray();

        $ingredients = collect($request->ingredients)
            ->map(fn($item) => strtolower(trim($item)))
            ->intersect($availableIngredients)
            ->values()
            ->toArray();

        if (!$ingredients || count($ingredients) < 2) {
            return back()->with('error', 'Select at least 2 available ingredients');
        }

        $ingredientsList = implode(', ', $ingredients);

        $prompt = "Create 3 recipes using MAINLY these ingredients: {$ingredientsList}.
You can add common pantry ingredients (salt, oil, sugar, water, etc.).
Focus on Malaysian or Southeast Asian cuisine where possible.

Return ONLY valid JSON in this format:
[
    {
        \"name\": \"Recipe Name\",
        \"description\": \"Short description\",
        \"ingredients\": [\"ingredient 1\", \"ingredient 2\"],
        \"steps\": [\"Step 1\", \"Step 2\"]
    }
]";

        try {
            $response = OpenAI::chat()->create([
                'model' => 'gpt-4o-mini',
                'messages' => [
                    ['role' => 'system', 'content' => 'You are a helpful expert chef assistant. Always respond with valid JSON only.'],
                    ['role' => 'user', 'content' => $prompt],
                ],
                'temperature' => 0.7,
            ]);

            $content = $response->choices[0]->message->content;

            // Clean markdown code blocks if present
            $content = str_replace(['```json', '```'], '', $content);
            $content = trim($content);

            $recipes = json_decode($content, true);

            if (json_last_error() !== JSON_ERROR_NONE || !is_array($recipes)) {
                Log::error('RecipeAIController: Invalid JSON from AI - ' . $content);
                return back()->with('error', 'AI response was invalid. Please try again.');
            }

            return view('recipes.ai-result', compact('recipes'));

        } catch (\Exception $e) {
            Log::error('RecipeAIController: ' . $e->getMessage());
            return back()->with('error', 'Failed to generate recipes. Please try again.');
        }
    }
}
