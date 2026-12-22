<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class SubOrderResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'seller_name' => $this->whenLoaded('seller', fn () => $this->seller->store_name),
            'status' => $this->status,
            'cargo_company' => $this->cargo_company,
            'tracking_number' => $this->tracking_number,
            'commission_amount' => (float) $this->commission_amount,
            'delivered_at' => $this->delivered_at?->toIso8601String(),
            'items' => OrderItemResource::collection($this->whenLoaded('items')),
        ];
    }
}
