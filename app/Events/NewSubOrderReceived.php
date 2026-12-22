<?php

namespace App\Events;

use App\Models\SubOrder;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class NewSubOrderReceived implements ShouldBroadcastNow
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public function __construct(public SubOrder $subOrder)
    {
        $this->subOrder->loadMissing(['order', 'items']);
    }

    public function broadcastOn(): array
    {
        return [
            new PrivateChannel('seller.'.$this->subOrder->seller_id),
        ];
    }

    public function broadcastAs(): string
    {
        return 'sub-order.created';
    }

    public function broadcastWith(): array
    {
        return [
            'sub_order_id' => $this->subOrder->id,
            'order_number' => $this->subOrder->order?->order_number,
            'items_count' => $this->subOrder->items->sum('quantity'),
            'status' => $this->subOrder->status,
            'created_at' => $this->subOrder->created_at?->toIso8601String(),
        ];
    }
}
