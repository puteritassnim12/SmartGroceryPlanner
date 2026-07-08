<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Recipe;

class AdminRecipeController extends Controller
{
    public function index()
    {
        $recipes = Recipe::all();
        return view('admin.recipe.index', compact('recipes'));
    }
}
