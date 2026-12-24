<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WheelSpin extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'prize_label',
        'prize_type',
        'coupon_code',
        'points_amount',
        'spun_date',
    ];

    protected $casts = [
        'points_amount' => 'decimal:2',
        'spun_date' => 'date',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
