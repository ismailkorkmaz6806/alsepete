<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use App\Models\OrderReturn;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class ReturnController extends Controller
{
    /**
     * Satıcının mağazasına gelen iade taleplerini listeler.
     */
    public function index(): View
    {
        $seller = Auth::user()->seller;
        abort_unless($seller, 403, 'Satıcı profili bulunamadı.');

        $returns = OrderReturn::whereHas('orderItem.subOrder', function ($q) use ($seller) {
            $q->where('seller_id', $seller->id);
        })
            ->with(['orderItem.subOrder.order.user', 'orderItem.variant'])
            ->latest()
            ->paginate(10);

        return view('seller.returns.index', compact('returns'));
    }

    /**
     * İade talebini onaylar veya reddeder.
     */
    public function update(Request $request, OrderReturn $return): RedirectResponse
    {
        $response = Gate::inspect('update', $return);
        if ($response->denied()) {
            abort(403, $response->message() ?: 'Bu iade talebini yönetme yetkiniz bulunmamaktadır.');
        }

        $validated = $request->validate([
            'status' => 'required|in:onaylandi,reddedildi',
        ]);

        $return->status = $validated['status'];
        $return->save();

        if ($validated['status'] === 'onaylandi') {
            $return->orderItem->subOrder->update(['status' => 'iade']);
        }

        $message = $validated['status'] === 'onaylandi'
            ? 'İade talebi onaylandı ve alt sipariş iade durumuna alındı.'
            : 'İade talebi reddedildi.';

        return redirect()->back()->with('success', $message);
    }
}
