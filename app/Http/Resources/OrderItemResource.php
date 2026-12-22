<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class OrderItemResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'product_name' => $this->product_name,
            'price' => (float) $this->price,
            'quantity' => (int) $this->quantity,
            'line_total' => round((float) $this->price * (int) $this->quantity, 2),
        ];
    }
}
