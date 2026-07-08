<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use App\Models\Ingredient;

class ScanController extends Controller
{
    /**
     * Show scan page
     */
    public function index()
    {
        return view('scan.index');
    }

    /**
     * Process ingredient image with AI
     * Uses OpenAI GPT-4o-mini Vision API for accurate detection
     */
    public function process(Request $request)
    {
        $request->validate([
            'ingredient_image' => 'required|image|max:10240', // Up to 10MB
        ]);

        // 1) Prepare image
        $file = $request->file('ingredient_image');
        $mimeType = $file->getMimeType();
        $image = base64_encode(file_get_contents($file->getRealPath()));
        
        // Determine correct mime type for data URL
        $imageDataUrl = "data:{$mimeType};base64,{$image}";

        // 2) Default fallback from filename
        $fallback = $this->fallbackDetectFromFilename($file->getClientOriginalName());

        // 3) Try OpenAI Vision API
        $apiKey = config('services.openai.key');
        
        if (!$apiKey) {
            Log::warning('ScanController: No OpenAI API key configured');
            return $this->fallbackResponse($fallback['ingredient'], 'No OpenAI API key configured');
        }

        try {
            Log::info('ScanController: Sending image to OpenAI for analysis');
            
            $response = Http::timeout(60)
                ->retry(2, 500)
                ->withHeaders([
                    'Authorization' => 'Bearer ' . $apiKey,
                    'Content-Type'  => 'application/json',
                ])
                ->post('https://api.openai.com/v1/chat/completions', [
                    'model' => 'gpt-4o-mini',
                    'messages' => [[
                        'role' => 'user',
                        'content' => [
                            [
                                'type' => 'text', 
                                'text' => 'You are a food ingredient recognition expert. Analyze this image and identify the main food ingredient shown.

INSTRUCTIONS:
1. Identify the single most prominent food ingredient in the image
2. Be specific (e.g., "chicken breast" not just "meat", "red onion" not just "onion")
3. If multiple ingredients are visible, identify only the main one
4. If no food ingredient is visible, respond with "unknown"

RESPOND WITH ONLY THE INGREDIENT NAME IN 1-3 WORDS. NO OTHER TEXT.'
                            ],
                            [
                                'type' => 'image_url', 
                                'image_url' => [
                                    'url' => $imageDataUrl,
                                    'detail' => 'low' // Use low detail for faster processing
                                ]
                            ],
                        ],
                    ]],
                    'max_tokens' => 20,
                    'temperature' => 0.1, // Low temperature for more consistent results
                ]);

            // Check for API errors
            if ($response->failed()) {
                $errorMsg = $response->json('error.message') ?? 'Unknown API error';
                Log::error("ScanController: OpenAI API failed - Status {$response->status()}: {$errorMsg}");
                
                return $this->fallbackResponse(
                    $fallback['ingredient'],
                    "OpenAI API error (Status {$response->status()}): {$errorMsg}"
                );
            }

            $raw = $response->json('choices.0.message.content');
            Log::info("ScanController: OpenAI raw response: {$raw}");
            
            $ingredient = $this->cleanIngredientName($raw);

            // Check for invalid/empty response
            if (!$ingredient || strtolower($ingredient) === 'unknown') {
                Log::warning('ScanController: OpenAI returned unknown/empty response');
                return $this->fallbackResponse(
                    $fallback['ingredient'],
                    'Could not identify ingredient in image'
                );
            }

            // Success - get category and expiry estimate
            [$category, $days] = $this->categoryAndDays($ingredient);

            Log::info("ScanController: Successfully detected ingredient: {$ingredient}");

            return response()->json([
                'success' => true,
                'ingredient' => ucwords($ingredient),
                'category' => $category,
                'expiry' => now()->addDays($days)->format('Y-m-d'),
                'confidence' => 'high',
                'source' => 'AI Vision',
            ]);

        } catch (\Throwable $e) {
            Log::error("ScanController: Exception during AI scan - " . $e->getMessage());
            
            return $this->fallbackResponse(
                $fallback['ingredient'],
                "Processing error: " . $e->getMessage()
            );
        }
    }

    /**
     * Add scanned ingredient to user's inventory
     */
    public function addToInventory(Request $request, \App\Services\TelegramService $telegram)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'category' => 'nullable|string|max:255',
            'expiry' => 'nullable|date',
        ]);

        $data = [
            'ingredient_name' => $request->name,
            'category' => $request->category ?? 'Other',
            'expiry_date' => $request->expiry,
            'user_id' => Auth::id(),
        ];

        try {
            $ingredient = Ingredient::create($data);
            
            Log::info("ScanController: Ingredient added to inventory - {$request->name}");

            // Send Telegram Notification
            if (Auth::user()->telegram_chat_id) {
                $message = "📸 <b>Scanned Item Added</b>\n\n";
                $message .= "🛒 <b>{$ingredient->ingredient_name}</b>\n";
                $message .= "📅 Expiry: " . ($ingredient->expiry_date ?? 'Not set') . "\n";
                $message .= "📂 Category: " . ($ingredient->category ?? 'None');

                $telegram->sendMessage(Auth::user()->telegram_chat_id, $message);
            }
            
            return response()->json([
                'success' => true,
                'message' => 'Ingredient added to inventory ✅'
            ]);
        } catch (\Throwable $e) {
            Log::error("ScanController: Failed to add ingredient - " . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Failed to add ingredient: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Bulk add multiple ingredients to inventory
     */
    public function bulkAddToInventory(Request $request, \App\Services\TelegramService $telegram)
    {
        $request->validate([
            'ingredients' => 'required|array|min:1',
            'ingredients.*.name' => 'required|string|max:255',
            'ingredients.*.category' => 'nullable|string|max:255',
            'ingredients.*.expiry' => 'nullable|date',
        ]);

        $added = 0;
        $failed = 0;
        $addedItems = [];

        foreach ($request->ingredients as $item) {
            try {
                $ing = Ingredient::create([
                    'ingredient_name' => $item['name'],
                    'category' => $item['category'] ?? 'Other',
                    'expiry_date' => $item['expiry'] ?? null,
                    'user_id' => Auth::id(),
                ]);
                $added++;
                $addedItems[] = $ing;
            } catch (\Throwable $e) {
                $failed++;
                Log::error("ScanController: Bulk add failed for {$item['name']} - " . $e->getMessage());
            }
        }

        // Send Telegram Notification for Bulk Add
        if ($added > 0 && Auth::user()->telegram_chat_id) {
            $message = "📸 <b>Bulk Items Added</b>\n\n";
            $message .= "Added {$added} new items to inventory:\n\n";
            
            foreach ($addedItems as $ing) {
                $message .= "🛒 <b>{$ing->ingredient_name}</b>\n";
            }
            
            $telegram->sendMessage(Auth::user()->telegram_chat_id, $message);
        }

        return response()->json([
            'success' => true,
            'message' => "{$added} ingredients added to inventory" . ($failed > 0 ? " ({$failed} failed)" : " ✅"),
            'added' => $added,
            'failed' => $failed,
        ]);
    }

    /**
     * Get scan history for current user
     */
    public function history()
    {
        $ingredients = Ingredient::where('user_id', Auth::id())
            ->orderBy('created_at', 'desc')
            ->take(20)
            ->get();

        return view('scan.history', compact('ingredients'));
    }

    // =========================
    // Helper Methods
    // =========================

    /**
     * Clean and normalize ingredient name from AI response
     */
    private function cleanIngredientName($raw): ?string
    {
        if (!$raw || !is_string($raw)) return null;

        // Remove common prefixes and clean up
        $cleaned = strtolower(trim($raw));
        $cleaned = preg_replace('/^(a|an|the|some|fresh|raw|cooked|fried|grilled|baked|roasted)\s+/i', '', $cleaned);
        $cleaned = preg_replace('/[.!?,;:\'"()]/', '', $cleaned); // Remove punctuation
        $cleaned = trim($cleaned);

        // Take only the first 3 words max (for compound names like "red bell pepper")
        $words = preg_split('/\s+/', $cleaned);
        $words = array_slice($words, 0, 3);
        $ingredient = implode(' ', $words);

        return !empty($ingredient) ? $ingredient : null;
    }

    /**
     * Determine category and default expiry days for an ingredient
     */
    private function categoryAndDays(string $ingredient): array
    {
        $ingredient = strtolower($ingredient);
        
        // Expanded category mapping
        $categories = [
            'Vegetable' => [
                'items' => ['carrot', 'potato', 'onion', 'tomato', 'cabbage', 'lettuce', 'spinach', 
                           'broccoli', 'cauliflower', 'celery', 'cucumber', 'pepper', 'bell pepper',
                           'zucchini', 'eggplant', 'mushroom', 'garlic', 'ginger', 'corn', 'peas',
                           'green bean', 'asparagus', 'kale', 'bok choy', 'radish', 'turnip',
                           'sweet potato', 'squash', 'pumpkin', 'leek', 'scallion', 'chili'],
                'days' => 7
            ],
            'Fruit' => [
                'items' => ['apple', 'banana', 'orange', 'lemon', 'lime', 'grape', 'strawberry',
                           'blueberry', 'raspberry', 'mango', 'pineapple', 'watermelon', 'melon',
                           'peach', 'pear', 'plum', 'cherry', 'kiwi', 'papaya', 'avocado',
                           'coconut', 'pomegranate', 'fig', 'date', 'passion fruit'],
                'days' => 5
            ],
            'Meat' => [
                'items' => ['chicken', 'beef', 'pork', 'lamb', 'turkey', 'duck', 'goat',
                           'chicken breast', 'chicken thigh', 'ground beef', 'steak', 'bacon',
                           'ham', 'sausage', 'salami', 'prosciutto', 'veal', 'ribs'],
                'days' => 3
            ],
            'Seafood' => [
                'items' => ['fish', 'salmon', 'tuna', 'shrimp', 'prawn', 'crab', 'lobster',
                           'squid', 'octopus', 'mussel', 'clam', 'oyster', 'scallop', 'cod',
                           'tilapia', 'mackerel', 'sardine', 'anchovy', 'catfish'],
                'days' => 2
            ],
            'Dairy' => [
                'items' => ['milk', 'cheese', 'butter', 'yogurt', 'cream', 'sour cream',
                           'cottage cheese', 'mozzarella', 'cheddar', 'parmesan', 'feta',
                           'cream cheese', 'whipped cream', 'ice cream'],
                'days' => 7
            ],
            'Eggs' => [
                'items' => ['egg', 'eggs', 'quail egg', 'duck egg'],
                'days' => 21
            ],
            'Grain' => [
                'items' => ['rice', 'bread', 'pasta', 'noodle', 'flour', 'oat', 'cereal',
                           'quinoa', 'barley', 'wheat', 'corn', 'tortilla', 'bagel', 'croissant'],
                'days' => 14
            ],
            'Herbs & Spices' => [
                'items' => ['basil', 'parsley', 'cilantro', 'mint', 'rosemary', 'thyme',
                           'oregano', 'dill', 'chive', 'bay leaf', 'sage', 'tarragon'],
                'days' => 5
            ],
            'Condiment' => [
                'items' => ['sauce', 'ketchup', 'mustard', 'mayonnaise', 'soy sauce', 'vinegar',
                           'olive oil', 'sesame oil', 'honey', 'maple syrup', 'jam', 'peanut butter'],
                'days' => 90
            ],
            'Legume' => [
                'items' => ['bean', 'lentil', 'chickpea', 'tofu', 'tempeh', 'edamame',
                           'black bean', 'kidney bean', 'navy bean', 'pinto bean'],
                'days' => 5
            ],
        ];

        foreach ($categories as $category => $data) {
            foreach ($data['items'] as $item) {
                if (str_contains($ingredient, $item)) {
                    return [$category, $data['days']];
                }
            }
        }

        // Default fallback
        return ['Other', 7];
    }

    /**
     * Try to detect ingredient from filename as fallback
     */
    private function fallbackDetectFromFilename(string $filename): array
    {
        $name = strtolower($filename);

        $commonIngredients = [
            'egg', 'carrot', 'chicken', 'onion', 'tomato', 'potato', 'beef',
            'fish', 'salmon', 'milk', 'cheese', 'butter', 'apple', 'banana',
            'orange', 'lettuce', 'spinach', 'broccoli', 'rice', 'bread',
            'garlic', 'ginger', 'lemon', 'pepper', 'mushroom', 'shrimp', 'pork'
        ];

        foreach ($commonIngredients as $ingredient) {
            if (str_contains($name, $ingredient)) {
                return ['ingredient' => $ingredient];
            }
        }

        // Default fallback
        return ['ingredient' => 'vegetable'];
    }

    /**
     * Return a fallback response with demo data
     */
    private function fallbackResponse(string $ingredient, string $reason)
    {
        [$category, $days] = $this->categoryAndDays($ingredient);

        Log::info("ScanController: Using fallback - {$reason}");

        return response()->json([
            'success' => true,
            'ingredient' => ucwords($ingredient),
            'category' => $category,
            'expiry' => now()->addDays($days)->format('Y-m-d'),
            'confidence' => 'medium',
            'source' => 'Fallback',
            'fallback_reason' => $reason,
        ]);
    }
}
