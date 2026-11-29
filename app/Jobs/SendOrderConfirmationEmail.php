<?php

namespace App\Jobs;

use App\Mail\OrderConfirmationMail;
use App\Models\Order;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class SendOrderConfirmationEmail implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(public int $orderId) {}

    public function handle(): void
    {
        $order = Order::with('user')->find($this->orderId);
        if (! $order || ! $order->user || ! $order->user->email) {
            return;
        }

        try {
            Mail::to($order->user->email)->send(new OrderConfirmationMail($order));
        } catch (\Throwable $e) {
            Log::error('Sipariş onay e-postası gönderilemedi: '.$e->getMessage(), [
                'order_id' => $this->orderId,
            ]);
        }
    }
}
