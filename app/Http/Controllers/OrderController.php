<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class OrderController extends Controller
{
    /**
     * Müşterinin geçmiş siparişlerini listeler.
     */
    public function index(): View
    {
        $orders = Auth::user()
            ->orders()
            ->with(['subOrders.seller', 'subOrders.items'])
            ->latest()
            ->paginate(10);

        return view('orders.index', compact('orders'));
    }

    /**
     * Sipariş detay sayfasını görüntüler (OrderPolicy ile korunur).
     */
    public function show(string $orderNumber): View
    {
        $order = Order::with(['subOrders.seller', 'subOrders.items', 'payments'])
            ->where('order_number', $orderNumber)
            ->firstOrFail();

        // 403 Forbidden kontrolü (OrderPolicy)
        $response = Gate::inspect('view', $order);
        if ($response->denied()) {
            abort(403, $response->message() ?: __('Bu siparişe erişim yetkiniz bulunmamaktadır.'));
        }

        return view('orders.show', compact('order'));
    }
}
