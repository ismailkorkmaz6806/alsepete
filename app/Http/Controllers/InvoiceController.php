<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\SubOrder;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Gate;

class InvoiceController extends Controller
{
    /**
     * Satıcı için kendi alt siparişine ait PDF fatura üretir.
     */
    public function sellerInvoice(SubOrder $subOrder): Response
    {
        $response = Gate::inspect('view', $subOrder);
        if ($response->denied()) {
            abort(403, $response->message() ?: 'Bu fatura belgesine erişim yetkiniz bulunmamaktadır.');
        }

        $subOrder->load(['order.user', 'seller', 'items']);

        $gross = round((float) $subOrder->items->sum(fn ($i) => (float) $i->price * (int) $i->quantity), 2);
        $commission = round((float) $subOrder->commission_amount, 2);
        $net = round(max(0, $gross - $commission), 2);

        $pdf = Pdf::loadView('invoices.sub-order', [
            'subOrder' => $subOrder,
            'gross' => $gross,
            'commission' => $commission,
            'net' => $net,
        ]);

        $orderNumber = $subOrder->order?->order_number ?? 'siparis';

        return $pdf->download("fatura-{$orderNumber}-alt-{$subOrder->id}.pdf");
    }

    /**
     * Müşteri için kendi ana siparişine ait PDF fatura üretir.
     */
    public function customerInvoice(string $orderNumber): Response
    {
        $order = Order::with(['user', 'subOrders.seller', 'subOrders.items', 'payments'])
            ->where('order_number', $orderNumber)
            ->firstOrFail();

        $response = Gate::inspect('view', $order);
        if ($response->denied()) {
            abort(403, $response->message() ?: 'Bu fatura belgesine erişim yetkiniz bulunmamaktadır.');
        }

        $pdf = Pdf::loadView('invoices.order', [
            'order' => $order,
        ]);

        return $pdf->download("fatura-{$order->order_number}.pdf");
    }
}
