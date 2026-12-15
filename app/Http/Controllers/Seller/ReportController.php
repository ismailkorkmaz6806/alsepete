<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use App\Models\SellerPayout;
use App\Services\CommissionService;
use App\Services\OrderExportService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportController extends Controller
{
    /**
     * Satıcı için Hakediş ve Komisyon Raporları ekranını gösterir.
     */
    public function index(Request $request, CommissionService $commissionService): View
    {
        $seller = Auth::user()->seller;
        abort_unless($seller, 403, 'Satıcı profili bulunamadı.');

        $from = $request->filled('from') ? Carbon::parse($request->query('from')) : null;
        $to = $request->filled('to') ? Carbon::parse($request->query('to')) : null;

        $report = $commissionService->buildSellerReport($seller, $from, $to);
        $payouts = SellerPayout::where('seller_id', $seller->id)
            ->latest()
            ->get();

        return view('seller.reports.index', compact('seller', 'report', 'payouts', 'from', 'to'));
    }

    /**
     * Satıcının kendi siparişlerini Excel/CSV olarak dışa aktarır.
     */
    public function exportOrders(Request $request, OrderExportService $exportService): StreamedResponse
    {
        $seller = Auth::user()->seller;
        abort_unless($seller, 403, 'Satıcı profili bulunamadı.');

        $status = $request->query('status');
        $from = $request->filled('from') ? Carbon::parse($request->query('from')) : null;
        $to = $request->filled('to') ? Carbon::parse($request->query('to')) : null;

        return $exportService->exportSellerOrders($seller, $status, $from, $to);
    }
}
