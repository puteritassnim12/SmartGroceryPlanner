<?php

namespace App\Http\Controllers;

use App\Models\Ingredient;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class IngredientController extends Controller
{
    public function index()
    {
        $ingredients = Ingredient::where('user_id', Auth::id())
            ->orderBy('id', 'asc')
            ->get();

        $expiredCount = Ingredient::where('user_id', Auth::id())
            ->whereNotNull('expiry_date')
            ->where('expiry_date', '<', Carbon::today())
            ->count();

        return view('ingredients.index', compact('ingredients', 'expiredCount'));
    }

    public function create()
    {
        return view('ingredients.create');
    }

    public function store(Request $request, \App\Services\TelegramService $telegram)
    {
        $request->validate([
            'ingredient_name' => 'required|string|max:255',
            'quantity' => 'nullable|numeric',
            'unit' => 'nullable|string|max:50',
            'expiry_date' => 'nullable|date',
            'category' => 'nullable|string',
            'notes' => 'nullable|string',
        ]);

        $ingredient = Ingredient::create([
            'ingredient_name' => $request->ingredient_name,
            'quantity' => $request->input('quantity', 0),
            'unit' => $request->unit,
            'expiry_date' => $request->expiry_date,
            'category' => $request->category,
            'notes' => $request->notes,
            'user_id' => Auth::id(), // 🔥 INI YANG BUAT MAGIC
        ]);

        // Send Telegram Notification
        if (Auth::user()->telegram_chat_id) {
            $message = "✅ <b>Item Added to Inventory</b>\n\n";
            $message .= "🛒 <b>{$ingredient->ingredient_name}</b>\n";
            $message .= "📅 Expiry: " . ($ingredient->expiry_date ?? 'Not set') . "\n";
            $message .= "📂 Category: " . ($ingredient->category ?? 'None');

            $telegram->sendMessage(Auth::user()->telegram_chat_id, $message);
        }

        return redirect()->route('ingredients.index')
            ->with('success', 'Ingredient added successfully!');
    }

    public function show(Ingredient $ingredient)
    {
        $this->authorizeIngredient($ingredient);
        return view('ingredients.show', compact('ingredient'));
    }

    public function edit(Ingredient $ingredient)
    {
        $this->authorizeIngredient($ingredient);
        return view('ingredients.edit', compact('ingredient'));
    }

    public function update(Request $request, Ingredient $ingredient)
    {
        $this->authorizeIngredient($ingredient);

        $request->validate([
            'ingredient_name' => 'required|string|max:255',
            'quantity' => 'nullable|numeric',
            'unit' => 'nullable|string|max:50',
            'expiry_date' => 'nullable|date',
            'category' => 'nullable|string',
            'notes' => 'nullable|string',
        ]);

        $data = $request->only(
            'ingredient_name',
            'expiry_date',
            'category',
            'notes'
        );

        if ($request->has('quantity')) {
            $data['quantity'] = $request->input('quantity', 0);
        }

        if ($request->has('unit')) {
            $data['unit'] = $request->unit;
        }

        $ingredient->update($data);

        return redirect()->route('ingredients.index')
            ->with('success', 'Ingredient updated successfully!');
    }

    public function destroy(Ingredient $ingredient)
    {
        $this->authorizeIngredient($ingredient);
        $ingredient->delete();

        return redirect()->route('ingredients.index')
            ->with('success', 'Ingredient deleted successfully!');
    }

    // 🔐 SECURITY
    private function authorizeIngredient(Ingredient $ingredient)
    {
        if ($ingredient->user_id !== Auth::id()) {
            abort(403);
        }
    }
}
