<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MiniGamePlay extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'game_key',
        'score',
        'prize_label',
        'prize_type',
        'coupon_code',
        'points_amount',
        'played_date',
    ];

    protected $casts = [
        'score' => 'integer',
        'points_amount' => 'decimal:2',
        'played_date' => 'date',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
