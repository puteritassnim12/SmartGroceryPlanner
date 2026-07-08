<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EmailAlertLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'alert_date',
        'status',
        'sent_at',
        'error_message',
    ];

    protected $casts = [
        'alert_date' => 'date',
        'sent_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
