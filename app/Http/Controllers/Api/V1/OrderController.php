<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\OrderResource;
use App\Models\Order;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\Gate;

class OrderController extends Controller
{
    public function index(Request $request): AnonymousResourceCollection
    {
        $orders = $request->user()
            ->orders()
            ->with(['subOrders.seller', 'subOrders.items'])
            ->latest()
            ->paginate(15);

        return OrderResource::collection($orders);
    }

    public function show(string $orderNumber): OrderResource
    {
        $order = Order::with(['subOrders.seller', 'subOrders.items'])
            ->where('order_number', $orderNumber)
            ->firstOrFail();

        $response = Gate::inspect('view', $order);
        if ($response->denied()) {
            throw new AuthorizationException($response->message() ?: 'Bu siparişe erişim yetkiniz bulunmamaktadır.');
        }

        return new OrderResource($order);
    }
}
