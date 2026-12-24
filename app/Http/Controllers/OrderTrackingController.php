<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\View\View;

class OrderTrackingController extends Controller
{
    public function index(Request $request): View
    {
        $order = null;
        $notFound = false;
        $orderNumber = trim((string) $request->query('order_number', ''));
        $email = trim((string) $request->query('email', ''));

        if ($orderNumber !== '' && $email !== '') {
            $order = Order::with(['user', 'subOrders.seller', 'subOrders.items'])
                ->where('order_number', $orderNumber)
                ->whereHas('user', fn ($q) => $q->whereRaw('LOWER(email) = ?', [mb_strtolower($email)]))
                ->first();

            if (! $order) {
                $notFound = true;
            }
        }

        return view('orders.track', compact('order', 'notFound', 'orderNumber', 'email'));
    }
}
