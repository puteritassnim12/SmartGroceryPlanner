<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class Recipe extends Model
{
    protected $fillable = [
        'recipe_name',
        'ingredients',
        'instructions',
        'user_id',
    ];

    // Optional relationship kalau kau guna saved_recipes table
    public function savedByUser()
    {
        return $this->hasOne(SavedRecipe::class)
            ->where('user_id', Auth::id());
    }
}
