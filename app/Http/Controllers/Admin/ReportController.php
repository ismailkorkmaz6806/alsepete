<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\OrderExportService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportController extends Controller
{
    /**
     * Admin için siparişlerin Excel/CSV çıktısını indirir.
     */
    public function exportOrders(Request $request, OrderExportService $exportService): StreamedResponse
    {
        $status = $request->query('status');
        $from = $request->filled('from') ? Carbon::parse($request->query('from')) : null;
        $to = $request->filled('to') ? Carbon::parse($request->query('to')) : null;

        return $exportService->exportAdminOrders($status, $from, $to);
    }
}
