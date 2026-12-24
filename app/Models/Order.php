<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'order_number',
        'address',
        'subtotal',
        'discount',
        'points_used',
        'shipping',
        'total',
        'points_earned',
        'payment_status',
        'is_gift',
        'gift_note',
        'hide_prices_on_invoice',
    ];

    protected function casts(): array
    {
        return [
            'address' => 'array',
            'subtotal' => 'decimal:2',
            'discount' => 'decimal:2',
            'points_used' => 'decimal:2',
            'shipping' => 'decimal:2',
            'total' => 'decimal:2',
            'points_earned' => 'decimal:2',
            'is_gift' => 'boolean',
            'hide_prices_on_invoice' => 'boolean',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function subOrders()
    {
        return $this->hasMany(SubOrder::class);
    }

    public function payments()
    {
        return $this->hasMany(Payment::class);
    }
}
