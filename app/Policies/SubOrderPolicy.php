<?php

namespace App\Policies;

use App\Models\SubOrder;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class SubOrderPolicy
{
    /**
     * Alt siparişi görüntüleme yetkisi:
     * - Admin tüm alt siparişleri görebilir.
     * - Satıcı kendi mağazasına ait alt siparişi görebilir.
     * - Müşteri kendi ana siparişine ait alt siparişi görebilir.
     */
    public function view(User $user, SubOrder $subOrder): Response
    {
        if ($user->hasRole('admin')) {
            return Response::allow();
        }

        // Satıcı kontrolü
        if ($user->seller && (int) $user->seller->id === (int) $subOrder->seller_id) {
            return Response::allow();
        }

        // Müşteri kontrolü
        if ((int) $user->id === (int) $subOrder->order->user_id) {
            return Response::allow();
        }

        return Response::deny('Bu alt siparişe erişim yetkiniz bulunmamaktadır.');
    }

    /**
     * Alt sipariş durumunu ve kargo bilgisini güncelleme yetkisi:
     * - Sadece ilgili alt siparişin ait olduğu satıcı güncelleyebilir.
     * - Admin güncelleyebilir.
     */
    public function update(User $user, SubOrder $subOrder): Response
    {
        if ($user->hasRole('admin')) {
            return Response::allow();
        }

        if ($user->seller && (int) $user->seller->id === (int) $subOrder->seller_id) {
            return Response::allow();
        }

        return Response::deny('Bu siparişi güncelleme yetkiniz bulunmamaktadır.');
    }
}
