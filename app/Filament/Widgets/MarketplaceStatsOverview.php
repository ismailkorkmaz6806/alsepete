<?php

namespace App\Filament\Widgets;

use App\Models\Order;
use App\Models\Seller;
use App\Models\SubOrder;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class MarketplaceStatsOverview extends BaseWidget
{
    protected static ?int $sort = 1;

    protected function getStats(): array
    {
        $totalRevenue = (float) Order::where('payment_status', 'odendi')->sum('total');
        $totalOrders = Order::count();
        $totalCommission = (float) SubOrder::whereNotIn('status', ['iptal', 'iade'])->sum('commission_amount');
        $pendingSellers = Seller::where('status', 'beklemede')->count();

        return [
            Stat::make('Toplam Ciro', number_format($totalRevenue, 2, ',', '.').' TL')
                ->description('Ödemesi onaylanmış tüm siparişler')
                ->descriptionIcon('heroicon-m-banknotes')
                ->color('success'),

            Stat::make('Toplam Sipariş', (string) $totalOrders)
                ->description('Alt sipariş: '.SubOrder::count().' adet')
                ->descriptionIcon('heroicon-m-shopping-bag')
                ->color('primary'),

            Stat::make('Platform Komisyon Geliri', number_format($totalCommission, 2, ',', '.').' TL')
                ->description('Kategori & satıcı bazlı kesintiler')
                ->descriptionIcon('heroicon-m-chart-pie')
                ->color('info'),

            Stat::make('Bekleyen Satıcı Başvurusu', (string) $pendingSellers)
                ->description('Onaylı mağaza: '.Seller::where('status', 'onayli')->count())
                ->descriptionIcon('heroicon-m-building-storefront')
                ->color($pendingSellers > 0 ? 'warning' : 'success'),
        ];
    }
}
