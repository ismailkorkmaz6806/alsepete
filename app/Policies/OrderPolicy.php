<?php

namespace App\Policies;

use App\Models\Order;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class OrderPolicy
{
    /**
     * Müşteri yalnızca kendi siparişinin detayını görüntüleyebilir.
     * Admin her siparişi görüntüleyebilir.
     */
    public function view(User $user, Order $order): Response
    {
        if ($user->hasRole('admin')) {
            return Response::allow();
        }

        return (int) $user->id === (int) $order->user_id
            ? Response::allow()
            : Response::deny('Bu siparişe erişim yetkiniz bulunmamaktadır.');
    }
}
