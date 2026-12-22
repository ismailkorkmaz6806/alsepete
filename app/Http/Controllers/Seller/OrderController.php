<?php

namespace App\Http\Controllers\Seller;

use App\Enums\SubOrderStatus;
use App\Http\Controllers\Controller;
use App\Models\SubOrder;
use App\Notifications\SubOrderStatusNotification;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class OrderController extends Controller
{
    /**
     * Satıcının kendi mağazasına ait alt siparişleri listeler.
     */
    public function index(Request $request): View
    {
        $seller = Auth::user()->seller;
        abort_unless($seller, 403, 'Satıcı profili bulunamadı.');

        $query = SubOrder::where('seller_id', $seller->id)
            ->with(['order.user', 'items.variant.product'])
            ->latest();

        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        if ($request->filled('search')) {
            $search = trim($request->input('search'));
            $query->whereHas('order', function ($q) use ($search) {
                $q->where('order_number', 'like', "%{$search}%");
            });
        }

        $orders = $query->paginate(10)->withQueryString();

        // Sekmeler için durum sayıları
        $counts = [
            'all' => SubOrder::where('seller_id', $seller->id)->count(),
            'onay_bekliyor' => SubOrder::where('seller_id', $seller->id)->where('status', 'onay_bekliyor')->count(),
            'hazirlaniyor' => SubOrder::where('seller_id', $seller->id)->where('status', 'hazirlaniyor')->count(),
            'kargoya_verildi' => SubOrder::where('seller_id', $seller->id)->where('status', 'kargoya_verildi')->count(),
            'teslim_edildi' => SubOrder::where('seller_id', $seller->id)->where('status', 'teslim_edildi')->count(),
            'iptal' => SubOrder::where('seller_id', $seller->id)->whereIn('status', ['iptal', 'iade'])->count(),
        ];

        return view('seller.orders.index', compact('orders', 'counts'));
    }

    /**
     * Satıcının alt sipariş detayını görüntüler.
     */
    public function show(SubOrder $subOrder): View
    {
        $response = Gate::inspect('view', $subOrder);
        if ($response->denied()) {
            abort(403, $response->message() ?: 'Bu siparişe erişim yetkiniz bulunmamaktadır.');
        }

        $subOrder->load(['order.user', 'items.variant.product', 'seller']);

        return view('seller.orders.show', compact('subOrder'));
    }

    /**
     * Alt siparişin durumunu ve kargo takip bilgisini günceller.
     */
    public function updateStatus(Request $request, SubOrder $subOrder): RedirectResponse
    {
        $response = Gate::inspect('update', $subOrder);
        if ($response->denied()) {
            abort(403, $response->message() ?: 'Bu siparişi güncelleme yetkiniz bulunmamaktadır.');
        }

        $validated = $request->validate([
            'status' => 'required|in:onay_bekliyor,hazirlaniyor,kargoya_verildi,teslim_edildi,iptal',
            'cargo_company' => 'required_if:status,kargoya_verildi|nullable|string|max:100',
            'tracking_number' => 'required_if:status,kargoya_verildi|nullable|string|max:100',
        ], [
            'cargo_company.required_if' => 'Siparişi kargoya verildi durumuna alabilmek için kargo firması zorunludur.',
            'tracking_number.required_if' => 'Siparişi kargoya verildi durumuna alabilmek için kargo takip numarası zorunludur.',
        ]);

        $currentStatus = SubOrderStatus::tryFrom($subOrder->status);
        $nextStatus = SubOrderStatus::from($validated['status']);

        if ($currentStatus && ! $currentStatus->canTransitionTo($nextStatus)) {
            return redirect()->back()->withErrors([
                'status' => "Geçersiz durum geçişi: '{$currentStatus->label()}' durumundan '{$nextStatus->label()}' durumuna geçilemez.",
            ]);
        }

        $subOrder->status = $validated['status'];

        if ($validated['status'] === 'kargoya_verildi') {
            $subOrder->cargo_company = $validated['cargo_company'];
            $subOrder->tracking_number = $validated['tracking_number'];
        }

        if ($validated['status'] === 'teslim_edildi' && ! $subOrder->delivered_at) {
            $subOrder->delivered_at = now();
        }

        $subOrder->save();

        // Müşteriye bildirim gönder (Laravel Notifications)
        if ($subOrder->order && $subOrder->order->user) {
            $subOrder->order->user->notify(new SubOrderStatusNotification($subOrder));
        }

        return redirect()->back()->with('success', 'Sipariş durumu başarıyla güncellendi ve müşteriye bildirim iletildi.');
    }
}
