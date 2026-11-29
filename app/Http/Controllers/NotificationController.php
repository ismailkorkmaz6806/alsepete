<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class NotificationController extends Controller
{
    /**
     * Müşterinin bildirimlerini listeler.
     */
    public function index(): View
    {
        $user = Auth::user();
        $notifications = $user->notifications()->paginate(15);

        return view('notifications.index', compact('notifications'));
    }

    /**
     * Tüm bildirimleri okundu olarak işaretler.
     */
    public function markAllAsRead(): RedirectResponse
    {
        Auth::user()->unreadNotifications->markAsRead();

        return redirect()->back()->with('success', 'Tüm bildirimler okundu olarak işaretlendi.');
    }

    /**
     * Tekil bildirimi okundu yapar ve ilgili sipariş detayına yönlendirir.
     */
    public function show(string $id): RedirectResponse
    {
        $notification = Auth::user()->notifications()->findOrFail($id);
        $notification->markAsRead();

        $orderNumber = $notification->data['order_number'] ?? null;
        if ($orderNumber) {
            return redirect()->route('orders.show', $orderNumber);
        }

        return redirect()->route('notifications.index');
    }
}
