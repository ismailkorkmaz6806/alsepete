<?php

namespace App\Http\Controllers;

use App\Models\OrderItem;
use App\Models\Review;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class ReviewController extends Controller
{
    /**
     * Müşteri için ürün puanlama ve yorum formunu görüntüler.
     */
    public function create(OrderItem $orderItem): View
    {
        $orderItem->load(['subOrder.order', 'variant.product.media']);

        $response = Gate::inspect('create', [Review::class, $orderItem]);
        if ($response->denied()) {
            abort(403, $response->message());
        }

        return view('reviews.create', compact('orderItem'));
    }

    /**
     * Yorum ve puanı kaydeder.
     */
    public function store(Request $request, OrderItem $orderItem): RedirectResponse
    {
        $orderItem->load(['subOrder.order', 'variant.product']);

        $response = Gate::inspect('create', [Review::class, $orderItem]);
        if ($response->denied()) {
            abort(403, $response->message());
        }

        $validated = $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'nullable|string|min:3|max:1000',
        ], [
            'rating.required' => 'Lütfen 1 ile 5 arasında bir puan seçiniz.',
            'rating.min' => 'Puan en az 1 yıldız olmalıdır.',
            'rating.max' => 'Puan en fazla 5 yıldız olabilir.',
            'comment.min' => 'Yorumunuz en az 3 karakter olmalıdır.',
        ]);

        $productId = $orderItem->variant?->product_id;

        Review::create([
            'user_id' => Auth::id(),
            'product_id' => $productId,
            'order_item_id' => $orderItem->id,
            'rating' => $validated['rating'],
            'comment' => $validated['comment'] ?? null,
            'is_approved' => true,
        ]);

        return redirect()->route('orders.show', $orderItem->subOrder->order->order_number)
            ->with('success', 'Ürün değerlendirmeniz ve puanınız başarıyla kaydedildi!');
    }
}
