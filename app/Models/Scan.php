<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Scan extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'image_path',
        'ingredient_name',
        'category'
    ];

    // Hubungkan dengan user kalau nak
    public function user()
    {
        return $this->belongsTo(\App\Models\User::class);
    }
}
