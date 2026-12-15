<?php

namespace App\Filament\Widgets;

use App\Models\Order;
use Filament\Widgets\ChartWidget;
use Illuminate\Support\Carbon;

class RevenueOrdersChart extends ChartWidget
{
    protected static ?string $heading = 'Son 7 Günlük Ciro (TL) ve Sipariş Sayısı';

    protected static ?int $sort = 2;

    protected function getData(): array
    {
        $labels = [];
        $revenues = [];
        $counts = [];

        for ($i = 6; $i >= 0; $i--) {
            $day = Carbon::today()->subDays($i);
            $labels[] = $day->format('d.m');

            $dayOrders = Order::whereDate('created_at', $day)
                ->where('payment_status', 'odendi');

            $revenues[] = round((float) (clone $dayOrders)->sum('total'), 2);
            $counts[] = (clone $dayOrders)->count();
        }

        return [
            'datasets' => [
                [
                    'label' => 'Günlük Ciro (TL)',
                    'data' => $revenues,
                    'borderColor' => '#4f46e5',
                    'backgroundColor' => 'rgba(79, 70, 229, 0.15)',
                    'fill' => true,
                ],
                [
                    'label' => 'Sipariş Adedi',
                    'data' => $counts,
                    'borderColor' => '#10b981',
                    'backgroundColor' => 'rgba(16, 185, 129, 0.15)',
                ],
            ],
            'labels' => $labels,
        ];
    }

    protected function getType(): string
    {
        return 'line';
    }
}
