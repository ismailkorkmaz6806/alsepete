<?php

namespace App\Notifications;

use App\Models\SubOrder;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class SubOrderStatusNotification extends Notification
{
    use Queueable;

    public function __construct(public SubOrder $subOrder) {}

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        $statusLabels = [
            'onay_bekliyor' => 'Onay Bekliyor',
            'hazirlaniyor' => 'Hazırlanıyor',
            'kargoya_verildi' => 'Kargoya Verildi',
            'teslim_edildi' => 'Teslim Edildi',
            'iptal' => 'İptal Edildi',
            'iade' => 'İade Sürecinde',
        ];

        $storeName = $this->subOrder->seller->store_name ?? 'Satıcı';
        $statusLabel = $statusLabels[$this->subOrder->status] ?? $this->subOrder->status;

        $message = match ($this->subOrder->status) {
            'hazirlaniyor' => "{$storeName} mağazası siparişinizi hazırlamaya başladı.",
            'kargoya_verildi' => "{$storeName} mağazası siparişinizi kargoya verdi. ({$this->subOrder->cargo_company} - Takip No: {$this->subOrder->tracking_number})",
            'teslim_edildi' => "{$storeName} mağazasından siparişiniz başarıyla teslim edildi. Ürünü değerlendirebilirsiniz!",
            'iptal' => "{$storeName} mağazasından alt siparişiniz iptal edildi.",
            default => "{$storeName} alt sipariş durumunuz güncellendi: {$statusLabel}",
        };

        return [
            'sub_order_id' => $this->subOrder->id,
            'order_id' => $this->subOrder->order_id,
            'order_number' => $this->subOrder->order->order_number ?? null,
            'seller_name' => $storeName,
            'status' => $this->subOrder->status,
            'status_label' => $statusLabel,
            'cargo_company' => $this->subOrder->cargo_company,
            'tracking_number' => $this->subOrder->tracking_number,
            'message' => $message,
            'created_at' => now()->toIso8601String(),
        ];
    }
}
