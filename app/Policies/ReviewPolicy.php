<?php

namespace App\Policies;

use App\Models\OrderItem;
use App\Models\Review;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class ReviewPolicy
{
    /**
     * Müşterinin bir sipariş kalemine yorum yapabilme kuralı:
     * 1. Bu sipariş kalemi müşterinin kendi siparişi olmalı.
     * 2. İlgili satıcı alt siparişi 'teslim_edildi' durumunda olmalı.
     * 3. Bu sipariş kalemine daha önce yorum yapılmamış olmalı.
     */
    public function create(User $user, OrderItem $orderItem): Response
    {
        if ((int) $user->id !== (int) $orderItem->subOrder->order->user_id) {
            return Response::deny('Bu ürünü satın almadığınız için değerlendiremezsiniz.');
        }

        if ($orderItem->subOrder->status !== 'teslim_edildi') {
            return Response::deny('Henüz teslim edilmemiş ürünlere yorum yapılamaz.');
        }

        if ($orderItem->review()->exists()) {
            return Response::deny('Bu sipariş kalemi için zaten bir değerlendirme yaptınız.');
        }

        return Response::allow();
    }

    /**
     * Yorum sahibi kendi yorumunu silebilir.
     */
    public function delete(User $user, Review $review): Response
    {
        if ($user->hasRole('admin')) {
            return Response::allow();
        }

        return (int) $user->id === (int) $review->user_id
            ? Response::allow()
            : Response::deny('Bu yorumu silme yetkiniz bulunmamaktadır.');
    }
}
