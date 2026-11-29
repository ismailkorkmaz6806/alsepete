<?php

namespace App\Policies;

use App\Models\OrderItem;
use App\Models\OrderReturn;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class OrderReturnPolicy
{
    /**
     * Müşterinin bir sipariş kalemine iade talebi açabilme kuralı:
     * 1. Bu sipariş kalemi müşterinin kendi siparişi olmalı.
     * 2. İlgili satıcı alt siparişi 'teslim_edildi' durumunda olmalı.
     * 3. Teslim tarihi üzerinden 14 gün geçmemiş olmalı (Tüketici Kanunu).
     * 4. Bu sipariş kalemine daha önce açılmış bir iade talebi bulunmamalı.
     */
    public function create(User $user, OrderItem $orderItem): Response
    {
        if ((int) $user->id !== (int) $orderItem->subOrder->order->user_id) {
            return Response::deny('Bu sipariş kalemine erişim yetkiniz bulunmamaktadır.');
        }

        if ($orderItem->subOrder->status !== 'teslim_edildi') {
            return Response::deny('Yalnızca teslim edilmiş ürünler için iade talebi oluşturulabilir.');
        }

        $deliveredAt = $orderItem->subOrder->delivered_at ?? $orderItem->subOrder->updated_at;
        if ($deliveredAt && $deliveredAt->copy()->addDays(14)->isPast()) {
            return Response::deny('Teslimat üzerinden 14 gün geçtiği için yasal iade süresi dolmuştur.');
        }

        if ($orderItem->returnRequest()->exists()) {
            return Response::deny('Bu ürün için halihazırda bir iade talebiniz bulunmaktadır.');
        }

        return Response::allow();
    }

    /**
     * Satıcının veya adminin iade talebini onaylama/reddetme yetkisi:
     */
    public function update(User $user, OrderReturn $return): Response
    {
        if ($user->hasRole('admin')) {
            return Response::allow();
        }

        $sellerId = $return->orderItem->subOrder->seller_id;
        if ($user->seller && (int) $user->seller->id === (int) $sellerId) {
            return Response::allow();
        }

        return Response::deny('Bu iade talebini yönetme yetkiniz bulunmamaktadır.');
    }
}
