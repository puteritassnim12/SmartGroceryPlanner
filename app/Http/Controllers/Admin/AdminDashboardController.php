<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Ingredient;
use App\Models\EmailAlertLog;
use App\Models\Recipe;
use App\Models\User;
use Carbon\Carbon;

class AdminDashboardController extends Controller
{
    public function index()
    {
        $today = Carbon::today();
        $soon = Carbon::today()->addDays(3);

        $totalUsers = User::where('role', 'user')->count();
        $emailUsers = User::where('role', 'user')
            ->whereNotNull('email')
            ->count();
        $emailsSentToday = EmailAlertLog::whereDate('alert_date', $today)
            ->where('status', 'sent')
            ->count();
        $totalIngredients = Ingredient::count();
        $expiredIngredients = Ingredient::whereNotNull('expiry_date')
            ->whereDate('expiry_date', '<', $today)
            ->count();
        $expiringSoonIngredients = Ingredient::whereNotNull('expiry_date')
            ->whereBetween('expiry_date', [$today, $soon])
            ->count();
        $freshIngredients = max($totalIngredients - $expiredIngredients - $expiringSoonIngredients, 0);
        $totalRecipes = Recipe::count();
        $activeInventoryUsers = Ingredient::distinct('user_id')->count('user_id');

        $recentIngredients = Ingredient::with('user')
            ->latest('updated_at')
            ->take(5)
            ->get();

        $recentUsers = User::where('role', 'user')
            ->latest()
            ->take(5)
            ->get();

        $topInventoryUsers = User::where('role', 'user')
            ->withCount('ingredients')
            ->orderByDesc('ingredients_count')
            ->take(5)
            ->get();

        return view('admin.dashboard', [
            'totalUsers' => $totalUsers,
            'emailUsers' => $emailUsers,
            'emailRate' => $totalUsers > 0 ? round(($emailUsers / $totalUsers) * 100) : 0,
            'emailsSentToday' => $emailsSentToday,
            'totalIngredients' => $totalIngredients,
            'expiredIngredients' => $expiredIngredients,
            'expiringSoonIngredients' => $expiringSoonIngredients,
            'freshIngredients' => $freshIngredients,
            'totalRecipes' => $totalRecipes,
            'activeInventoryUsers' => $activeInventoryUsers,
            'recentIngredients' => $recentIngredients,
            'recentUsers' => $recentUsers,
            'topInventoryUsers' => $topInventoryUsers,
        ]);
    }
}
