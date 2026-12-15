<?php

namespace App\Services;

use App\Models\Category;
use App\Models\Seller;
use App\Models\SubOrder;
use Carbon\CarbonInterface;
use Illuminate\Support\Collection;

class CommissionService
{
    public const DEFAULT_COMMISSION_RATE = 10.00;

    /**
     * Kategori hiyerarşisine göre geçerli komisyon oranını (%) döndürür.
     *
     * Öncelik sırası:
     * 1. Ürünün kendi kategorisinde tanımlı pozitif komisyon oranı
     * 2. Üst kategorisinde (parent) tanımlı pozitif komisyon oranı
     * 3. Satıcıya özel tanımlı pozitif komisyon oranı
     * 4. Platform varsayılan komisyon oranı (%10.00)
     */
    public function resolveRate(?Category $category, ?Seller $seller = null): float
    {
        if ($category !== null) {
            $categoryRate = (float) ($category->commission_rate ?? 0);
            if ($categoryRate > 0) {
                return round($categoryRate, 2);
            }

            $parent = $category->parent;
            while ($parent !== null) {
                $parentRate = (float) ($parent->commission_rate ?? 0);
                if ($parentRate > 0) {
                    return round($parentRate, 2);
                }
                $parent = $parent->parent;
            }
        }

        if ($seller !== null && (float) ($seller->commission_rate ?? 0) > 0) {
            return round((float) $seller->commission_rate, 2);
        }

        return self::DEFAULT_COMMISSION_RATE;
    }

    /**
     * Tek bir sipariş kalemi için brüt tutar, komisyon ve satıcı net hakedişini hesaplar.
     *
     * @return array{gross: float, commission_rate: float, commission_amount: float, net_amount: float}
     */
    public function calculateLine(float $unitPrice, int $quantity, ?Category $category, ?Seller $seller = null): array
    {
        $gross = round(max(0, $unitPrice) * max(0, $quantity), 2);
        $rate = $this->resolveRate($category, $seller);
        $commission = round($gross * ($rate / 100), 2);
        $net = round(max(0, $gross - $commission), 2);

        return [
            'gross' => $gross,
            'commission_rate' => $rate,
            'commission_amount' => $commission,
            'net_amount' => $net,
        ];
    }

    /**
     * Bir alt sipariş (SubOrder) için brüt tutar, komisyon ve net hakediş özetini döndürür.
     *
     * @return array{gross: float, commission: float, net: float}
     */
    public function summarizeSubOrder(SubOrder $subOrder): array
    {
        $subOrder->loadMissing('items');

        $gross = round((float) $subOrder->items->sum(
            fn ($item) => (float) $item->price * (int) $item->quantity
        ), 2);

        $commission = round((float) $subOrder->commission_amount, 2);
        $net = round(max(0, $gross - $commission), 2);

        return [
            'gross' => $gross,
            'commission' => $commission,
            'net' => $net,
        ];
    }

    /**
     * Satıcının belirli tarih aralığındaki brüt satış, komisyon kesintisi, net hakediş
     * ve kategori bazlı dağılım raporunu hesaplar.
     *
     * @return array{
     *   gross_sales: float,
     *   total_commission: float,
     *   net_earnings: float,
     *   delivered_net: float,
     *   pending_net: float,
     *   cancelled_or_returned_count: int,
     *   active_order_count: int,
     *   category_breakdown: array<int, array{category: string, rate: float, gross: float, commission: float, net: float, qty: int}>,
     *   sub_orders: Collection
     * }
     */
    public function buildSellerReport(Seller $seller, ?CarbonInterface $from = null, ?CarbonInterface $to = null): array
    {
        $query = SubOrder::where('seller_id', $seller->id)
            ->with(['order.user', 'items.variant.product.category.parent'])
            ->latest();

        if ($from) {
            $query->where('created_at', '>=', $from->copy()->startOfDay());
        }

        if ($to) {
            $query->where('created_at', '<=', $to->copy()->endOfDay());
        }

        $subOrders = $query->get();

        $grossSales = 0.0;
        $totalCommission = 0.0;
        $deliveredNet = 0.0;
        $pendingNet = 0.0;
        $cancelledCount = 0;
        $activeCount = 0;
        $categoryMap = [];

        foreach ($subOrders as $subOrder) {
            if (in_array($subOrder->status, ['iptal', 'iade'], true)) {
                $cancelledCount++;

                continue;
            }

            $activeCount++;
            $summary = $this->summarizeSubOrder($subOrder);
            $grossSales += $summary['gross'];
            $totalCommission += $summary['commission'];

            if ($subOrder->status === 'teslim_edildi') {
                $deliveredNet += $summary['net'];
            } else {
                $pendingNet += $summary['net'];
            }

            foreach ($subOrder->items as $item) {
                $category = $item->variant?->product?->category;
                $catName = $category?->name ?? 'Genel';
                $line = $this->calculateLine((float) $item->price, (int) $item->quantity, $category, $seller);

                if (! isset($categoryMap[$catName])) {
                    $categoryMap[$catName] = [
                        'category' => $catName,
                        'rate' => $line['commission_rate'],
                        'gross' => 0.0,
                        'commission' => 0.0,
                        'net' => 0.0,
                        'qty' => 0,
                    ];
                }

                $categoryMap[$catName]['gross'] = round($categoryMap[$catName]['gross'] + $line['gross'], 2);
                $categoryMap[$catName]['commission'] = round($categoryMap[$catName]['commission'] + $line['commission_amount'], 2);
                $categoryMap[$catName]['net'] = round($categoryMap[$catName]['net'] + $line['net_amount'], 2);
                $categoryMap[$catName]['qty'] += (int) $item->quantity;
            }
        }

        $grossSales = round($grossSales, 2);
        $totalCommission = round($totalCommission, 2);
        $netEarnings = round(max(0, $grossSales - $totalCommission), 2);

        return [
            'gross_sales' => $grossSales,
            'total_commission' => $totalCommission,
            'net_earnings' => $netEarnings,
            'delivered_net' => round($deliveredNet, 2),
            'pending_net' => round($pendingNet, 2),
            'cancelled_or_returned_count' => $cancelledCount,
            'active_order_count' => $activeCount,
            'category_breakdown' => array_values($categoryMap),
            'sub_orders' => $subOrders,
        ];
    }
}
