<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Ingredient extends Model
{
    use HasFactory;


    protected $fillable = [
        'ingredient_name',
        'quantity',
        'unit',
        'expiry_date',
        'category',
        'notes',
        'user_id', // 🔥 WAJIB
    ];

    // 🔗 Ingredient milik seorang user
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
