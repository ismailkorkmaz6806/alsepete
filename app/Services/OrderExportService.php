<?php

namespace App\Services;

use App\Models\Order;
use App\Models\Seller;
use App\Models\SubOrder;
use Carbon\CarbonInterface;
use Symfony\Component\HttpFoundation\StreamedResponse;

class OrderExportService
{
    /**
     * Admin için tüm siparişlerin (alt sipariş bazında) UTF-8 BOM'lu Excel uyumlu CSV çıktısını üretir.
     */
    public function exportAdminOrders(?string $status = null, ?CarbonInterface $from = null, ?CarbonInterface $to = null): StreamedResponse
    {
        $query = Order::with(['user', 'subOrders.seller', 'subOrders.items'])
            ->latest();

        if ($from) {
            $query->where('created_at', '>=', $from->copy()->startOfDay());
        }

        if ($to) {
            $query->where('created_at', '<=', $to->copy()->endOfDay());
        }

        if ($status && $status !== 'all') {
            $query->whereHas('subOrders', fn ($q) => $q->where('status', $status));
        }

        $orders = $query->get();
        $filename = 'alsepete-siparisler-'.now()->format('Ymd-His').'.csv';

        return response()->streamDownload(function () use ($orders, $status) {
            $handle = fopen('php://output', 'w');
            // UTF-8 BOM (Excel'de Türkçe karakterlerin bozulmaması için)
            fwrite($handle, "\xEF\xBB\xBF");

            fputcsv($handle, [
                'Sipariş No',
                'Tarih',
                'Müşteri',
                'E-Posta',
                'Satıcı Mağaza',
                'Durum',
                'Ödeme Durumu',
                'Ürün Sayısı',
                'Alt Sipariş Brüt (TL)',
                'Platform Komisyonu (TL)',
                'Satıcı Net Hakediş (TL)',
                'Kargo Firması',
                'Takip No',
            ], ';');

            foreach ($orders as $order) {
                foreach ($order->subOrders as $subOrder) {
                    if ($status && $status !== 'all' && $subOrder->status !== $status) {
                        continue;
                    }

                    $gross = round((float) $subOrder->items->sum(fn ($i) => (float) $i->price * (int) $i->quantity), 2);
                    $commission = round((float) $subOrder->commission_amount, 2);
                    $net = round(max(0, $gross - $commission), 2);
                    $qty = (int) $subOrder->items->sum('quantity');

                    fputcsv($handle, [
                        $order->order_number,
                        $order->created_at?->format('Y-m-d H:i'),
                        $order->user?->name ?? '-',
                        $order->user?->email ?? '-',
                        $subOrder->seller?->store_name ?? '-',
                        $subOrder->status,
                        $order->payment_status,
                        $qty,
                        number_format($gross, 2, '.', ''),
                        number_format($commission, 2, '.', ''),
                        number_format($net, 2, '.', ''),
                        $subOrder->cargo_company ?? '-',
                        $subOrder->tracking_number ?? '-',
                    ], ';');
                }
            }

            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    /**
     * Satıcı için yalnızca kendi mağazasına ait alt siparişlerin Excel uyumlu CSV çıktısını üretir.
     */
    public function exportSellerOrders(Seller $seller, ?string $status = null, ?CarbonInterface $from = null, ?CarbonInterface $to = null): StreamedResponse
    {
        $query = SubOrder::where('seller_id', $seller->id)
            ->with(['order.user', 'items'])
            ->latest();

        if ($status && $status !== 'all') {
            $query->where('status', $status);
        }

        if ($from) {
            $query->where('created_at', '>=', $from->copy()->startOfDay());
        }

        if ($to) {
            $query->where('created_at', '<=', $to->copy()->endOfDay());
        }

        $subOrders = $query->get();
        $filename = 'magaza-siparisler-'.$seller->slug.'-'.now()->format('Ymd-His').'.csv';

        return response()->streamDownload(function () use ($subOrders) {
            $handle = fopen('php://output', 'w');
            fwrite($handle, "\xEF\xBB\xBF");

            fputcsv($handle, [
                'Sipariş No',
                'Tarih',
                'Müşteri',
                'Durum',
                'Ürünler',
                'Brüt Tutar (TL)',
                'Komisyon Kesintisi (TL)',
                'Net Hakediş (TL)',
                'Kargo Firması',
                'Takip No',
            ], ';');

            foreach ($subOrders as $subOrder) {
                $gross = round((float) $subOrder->items->sum(fn ($i) => (float) $i->price * (int) $i->quantity), 2);
                $commission = round((float) $subOrder->commission_amount, 2);
                $net = round(max(0, $gross - $commission), 2);
                $itemsText = $subOrder->items
                    ->map(fn ($i) => "{$i->quantity}x {$i->product_name}")
                    ->implode(' | ');

                fputcsv($handle, [
                    $subOrder->order?->order_number ?? '-',
                    $subOrder->created_at?->format('Y-m-d H:i'),
                    $subOrder->order?->user?->name ?? '-',
                    $subOrder->status,
                    $itemsText,
                    number_format($gross, 2, '.', ''),
                    number_format($commission, 2, '.', ''),
                    number_format($net, 2, '.', ''),
                    $subOrder->cargo_company ?? '-',
                    $subOrder->tracking_number ?? '-',
                ], ';');
            }

            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }
}
