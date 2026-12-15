<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Mail\SellerApplicationStatusMail;
use App\Models\Seller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\View\View;

class SellerManagementController extends Controller
{
    public function index(Request $request): View
    {
        $status = $request->query('status', 'beklemede');

        $query = Seller::with('user')->withCount('products');
        if ($status !== 'all') {
            $query->where('status', $status);
        }

        $sellers = $query->latest()->paginate(15)->withQueryString();
        $pendingCount = Seller::where('status', 'beklemede')->count();

        return view('admin.sellers.index', compact('sellers', 'status', 'pendingCount'));
    }

    public function approve(Seller $seller): RedirectResponse
    {
        $seller->update(['status' => 'onayli']);

        if ($seller->user) {
            if (! $seller->user->hasRole('seller')) {
                $seller->user->assignRole('seller');
            }

            Mail::to($seller->user->email)->send(new SellerApplicationStatusMail($seller, 'onayli'));
        }

        return redirect()->back()->with('success', "{$seller->store_name} mağaza başvurusu başarıyla onaylandı, satıcı paneli erişimi açıldı ve onay e-postası gönderildi.");
    }

    public function reject(Request $request, Seller $seller): RedirectResponse
    {
        $seller->update(['status' => 'reddedildi']);

        if ($seller->user) {
            Mail::to($seller->user->email)->send(
                new SellerApplicationStatusMail($seller, 'reddedildi', $request->input('reason'))
            );
        }

        return redirect()->back()->with('info', "{$seller->store_name} mağaza başvurusu reddedildi ve bilgilendirme e-postası gönderildi.");
    }
}
