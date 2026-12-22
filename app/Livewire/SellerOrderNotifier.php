<?php

namespace App\Livewire;

use App\Models\SubOrder;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class SellerOrderNotifier extends Component
{
    public bool $open = false;

    public function toggle(): void
    {
        $this->open = ! $this->open;
    }

    public function render()
    {
        $seller = Auth::user()?->seller;

        $pendingOrders = $seller
            ? SubOrder::where('seller_id', $seller->id)
                ->where('status', 'onay_bekliyor')
                ->with(['order.user', 'items'])
                ->latest()
                ->take(5)
                ->get()
            : collect();

        $pendingCount = $seller
            ? SubOrder::where('seller_id', $seller->id)
                ->where('status', 'onay_bekliyor')
                ->count()
            : 0;

        return view('livewire.seller-order-notifier', compact('pendingOrders', 'pendingCount'));
    }
}
