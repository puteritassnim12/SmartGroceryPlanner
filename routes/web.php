<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

use App\Models\Ingredient;
use Carbon\Carbon;

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\IngredientController;
use App\Http\Controllers\ScanController;
use App\Http\Controllers\RecipeController;
use App\Http\Controllers\RecipeAIController;
use App\Http\Controllers\ShoppingListController;
use App\Http\Controllers\TelegramController;
use App\Http\Controllers\EmailNotificationController;
use App\Http\Controllers\ShoppingListPdfController;

use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\AdminUserController;
use App\Http\Controllers\Admin\AdminIngredientController;
use App\Http\Controllers\Admin\AdminRecipeController;

/*
|--------------------------------------------------------------------------
| HOMEPAGE
|--------------------------------------------------------------------------
*/
Route::get('/', fn () => view('welcome'));

/*
|--------------------------------------------------------------------------
| AUTHENTICATED USER ROUTES
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {

    // ===== RECIPE RECOMMENDATIONS =====
    Route::get('/recipes/select-ingredients', [RecipeController::class, 'selectIngredients'])
        ->name('recipes.select-ingredients');

    Route::post('/recipes/get-recommendations', [RecipeController::class, 'getRecommendations'])
        ->name('recipes.get-recommendations');

    Route::get('/recipes/quick-recommend', [RecipeController::class, 'quickRecommend'])
        ->name('recipes.quick-recommend');

    Route::get('/recipes/recommendation', [RecipeController::class, 'quickRecommend'])
        ->name('recipes.recommend');

    Route::post('/recipes/store-from-recommendation', [RecipeController::class, 'storeFromRecommendation'])
        ->name('recipes.storeFromRecommendation');

    Route::post('/recipes/ai-generate', [RecipeController::class, 'aiGenerateRecipe'])
        ->name('recipes.ai-generate');

    Route::post('/recipes/ai', [RecipeAIController::class, 'generate'])
        ->name('recipes.ai');

    // ===== RECIPES =====
    Route::get('/recipes', [RecipeController::class, 'index'])
        ->name('recipes.index');

    Route::get('/recipes-favorites', [RecipeController::class, 'favorites'])
        ->name('recipes.favorites');

    Route::get('/recipes/{recipe}', [RecipeController::class, 'show'])
        ->name('recipes.show');

    Route::post('/recipes/{recipe}/toggle-favorite', [RecipeController::class, 'toggleFavorite'])
        ->name('recipes.toggleFavorite');

    Route::post('/recipes/{recipe}/shopping-list', [RecipeController::class, 'generateShoppingList'])
        ->name('recipes.shopping');

    Route::delete('/recipes/{recipe}/favorite', [RecipeController::class, 'deleteFavorite'])
        ->name('recipes.favorite.delete');

    Route::post('/recipes/{recipe}/save', [RecipeController::class, 'save'])
        ->name('recipes.save');

    Route::delete('/recipes/{recipe}', [RecipeController::class, 'destroy'])
        ->name('recipes.destroy');

    // ===== SHOPPING LIST =====
    Route::get('/shopping-list', [ShoppingListController::class, 'index'])
        ->name('shopping.index');

    Route::get('/shopping-list/{recipe}', [ShoppingListController::class, 'show'])
        ->name('shopping.show');

    Route::post('/shopping-list/pdf', [ShoppingListPdfController::class, 'download'])
    ->name('shopping.pdf');
    

    // ===== INGREDIENTS =====
    Route::resource('ingredients', IngredientController::class);

    // ===== SCAN =====
    Route::get('/scan', [ScanController::class, 'index'])->name('scan.index');
    Route::post('/scan/process', [ScanController::class, 'process'])->name('scan.process');
    Route::post('/scan/add-to-inventory', [ScanController::class, 'addToInventory'])->name('scan.addToInventory');
    Route::post('/scan/bulk-add', [ScanController::class, 'bulkAddToInventory'])->name('scan.bulkAdd');
    Route::get('/scan/history', [ScanController::class, 'history'])->name('scan.history');

    // ===== PROFILE =====
    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');

    // ===== TELEGRAM NOTIFICATIONS =====
    Route::get('/telegram/setup', [TelegramController::class, 'setup'])
        ->name('telegram.setup');

    Route::post('/telegram/test', [TelegramController::class, 'testNotification'])
        ->name('telegram.test');

    Route::post('/telegram/sync-updates', [TelegramController::class, 'syncUpdates'])
        ->name('telegram.sync');

    Route::delete('/telegram/disconnect', [TelegramController::class, 'disconnect'])
        ->name('telegram.disconnect');

    Route::post('/telegram/send-alerts', [TelegramController::class, 'sendExpiryAlert'])
        ->name('telegram.send-alerts');

    // ===== EMAIL NOTIFICATIONS =====
    Route::post('/email/test', [EmailNotificationController::class, 'test'])
        ->name('email.test');

});

Route::post('/telegram/webhook', [TelegramController::class, 'webhook'])
    ->name('telegram.webhook');


/*
|--------------------------------------------------------------------------
| DASHBOARD
|--------------------------------------------------------------------------
*/
Route::get('/dashboard', function () {

    if (Auth::user()->role === 'admin') {
        return redirect()->route('admin.dashboard');
    }

    $expiredCount = Ingredient::where('user_id', Auth::id())
        ->whereNotNull('expiry_date')
        ->whereDate('expiry_date', '<', Carbon::today())
        ->count();

    return view('dashboard', compact('expiredCount'));

})->middleware('auth')->name('dashboard');


/*
|--------------------------------------------------------------------------
| ADMIN ROUTES
|--------------------------------------------------------------------------
*/
Route::middleware('auth')
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        Route::get('/dashboard', [AdminDashboardController::class, 'index'])
            ->name('dashboard');

        Route::get('/profile', [ProfileController::class, 'adminEdit'])
            ->name('profile.edit');

        Route::get('/users', [AdminUserController::class, 'index'])
            ->name('users.index');

        Route::post('/users', [AdminUserController::class, 'store'])
            ->name('users.store');

        Route::put('/users/{user}', [AdminUserController::class, 'update'])
            ->name('users.update');

        Route::delete('/users/{user}', [AdminUserController::class, 'destroy'])
            ->name('users.destroy');

        Route::get('/ingredients', [AdminIngredientController::class, 'index'])
            ->name('ingredients.index');

        Route::get('/ingredients/{user}', [AdminIngredientController::class, 'show'])
            ->name('ingredients.show');

        Route::get('/recipes', [AdminRecipeController::class, 'index'])
            ->name('recipes.index');

    });
Route::prefix('admin')->middleware(['auth'])->group(function () {
    Route::get('/ingredients', [AdminIngredientController::class, 'index'])
        ->name('admin.ingredients.index');

    Route::get('/ingredients/{user}', [AdminIngredientController::class, 'show'])
        ->name('admin.ingredients.show');

    Route::post('/ingredients/{ingredient}/notify', 
        [AdminIngredientController::class, 'notifyExpired'])
        ->name('admin.ingredients.notify');
});
/*
|--------------------------------------------------------------------------
| AUTH (BREEZE)
|--------------------------------------------------------------------------
*/
require __DIR__ . '/auth.php';
