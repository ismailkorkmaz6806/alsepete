<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class OrderController extends Controller
{
    /**
     * Müşterinin geçmiş siparişlerini listeler (veya sipariş no ile filtreler).
     */
    public function index(Request $request): View
    {
        $query = Auth::user()
            ->orders()
            ->with(['subOrders.seller', 'subOrders.items']);

        if ($request->filled('search')) {
            $search = trim($request->input('search'));
            $query->where('order_number', 'like', "%{$search}%");
        }

        $orders = $query->latest()
            ->paginate(10)
            ->withQueryString();

        return view('orders.index', compact('orders'));
    }

    /**
     * Sipariş detay sayfasını görüntüler (OrderPolicy ile korunur).
     */
    public function show(string $orderNumber): View
    {
        $order = Order::with([
            'subOrders.seller',
            'subOrders.items.returnRequest',
            'subOrders.items.review',
            'payments',
        ])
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
