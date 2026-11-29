<?php

namespace App\Http\Controllers;

use App\Models\OrderItem;
use App\Models\OrderReturn;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class ReturnController extends Controller
{
    /**
     * Müşteri için iade talep formunu görüntüler.
     */
    public function create(OrderItem $orderItem): View
    {
        $orderItem->load(['subOrder.order', 'subOrder.seller', 'variant']);

        $response = Gate::inspect('create', [OrderReturn::class, $orderItem]);
        if ($response->denied()) {
            abort(403, $response->message());
        }

        return view('returns.create', compact('orderItem'));
    }

    /**
     * İade talebini veritabanına kaydeder.
     */
    public function store(Request $request, OrderItem $orderItem): RedirectResponse
    {
        $orderItem->load(['subOrder.order', 'variant']);

        $response = Gate::inspect('create', [OrderReturn::class, $orderItem]);
        if ($response->denied()) {
            abort(403, $response->message());
        }

        $validated = $request->validate([
            'reason' => 'required|string|min:5|max:1000',
        ], [
            'reason.required' => 'Lütfen iade talebinizin nedenini açıklayınız.',
            'reason.min' => 'İade nedeni en az 5 karakter olmalıdır.',
        ]);

        $refundAmount = (float) ($orderItem->price * $orderItem->quantity);

        OrderReturn::create([
            'order_item_id' => $orderItem->id,
            'reason' => $validated['reason'],
            'status' => 'beklemede',
            'refund_amount' => $refundAmount,
        ]);

        return redirect()->route('orders.show', $orderItem->subOrder->order->order_number)
            ->with('success', 'İade talebiniz başarıyla oluşturuldu ve satıcı incelemesine gönderildi.');
    }
}
