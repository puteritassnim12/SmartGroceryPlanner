<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Ingredient;
use App\Models\Notification;
use Carbon\Carbon;

class AdminIngredientController extends Controller
{
    // STEP 1: Pilih user
    public function index()
    {
        $users = User::where('role', 'user')->get();
        return view('admin.ingredients.index', compact('users'));
    }

    // STEP 2: Tunjuk inventory user
    public function show(User $user)
    {
        $ingredients = Ingredient::where('user_id', $user->id)
            ->orderByDesc('updated_at')
            ->get();

        $today = Carbon::today();
        $expiringSoonDate = Carbon::today()->addDays(3);

        $totalIngredients = $ingredients->count();
        $expiredCount = $ingredients
            ->filter(fn ($item) => $item->expiry_date && Carbon::parse($item->expiry_date)->lt($today))
            ->count();
        $expiringSoonCount = $ingredients
            ->filter(fn ($item) => $item->expiry_date
                && Carbon::parse($item->expiry_date)->betweenIncluded($today, $expiringSoonDate))
            ->count();
        $freshCount = $ingredients
            ->filter(fn ($item) => !$item->expiry_date || Carbon::parse($item->expiry_date)->gt($expiringSoonDate))
            ->count();
        $lastUpdated = optional($ingredients->sortByDesc('updated_at')->first())->updated_at;
        $lastAdded = optional($ingredients->sortByDesc('created_at')->first())->created_at;

        return view('admin.ingredients.show', compact(
            'user',
            'ingredients',
            'totalIngredients',
            'expiredCount',
            'expiringSoonCount',
            'freshCount',
            'lastUpdated',
            'lastAdded'
        ));
    }

    // STEP 3: Notify user (DASHBOARD, BUKAN TELEGRAM)
    public function notifyExpired(Ingredient $ingredient)
    {
        Notification::create([
            'user_id' => $ingredient->user_id,
            'title'   => 'Expired Ingredient Alert',
            'message' => "Your ingredient '{$ingredient->ingredient_name}' has expired on {$ingredient->expiry_date}. Please check your inventory.",
        ]);

        return back()->with('success', 'User notified successfully.');
    }
}
