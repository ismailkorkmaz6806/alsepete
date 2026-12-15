<?php

namespace App\Filament\Widgets;

use App\Models\OrderItem;
use Filament\Widgets\ChartWidget;
use Illuminate\Support\Facades\DB;

class TopSellingProductsChart extends ChartWidget
{
    protected static ?string $heading = 'En Çok Satan Ürünler (Adet)';

    protected static ?int $sort = 3;

    protected function getData(): array
    {
        $rows = OrderItem::select('product_name', DB::raw('SUM(quantity) as total_qty'))
            ->groupBy('product_name')
            ->orderByDesc('total_qty')
            ->limit(6)
            ->get();

        return [
            'datasets' => [
                [
                    'label' => 'Satış Adedi',
                    'data' => $rows->pluck('total_qty')->map(fn ($v) => (int) $v)->all(),
                    'backgroundColor' => [
                        '#4f46e5',
                        '#7c3aed',
                        '#0ea5e9',
                        '#10b981',
                        '#f59e0b',
                        '#ef4444',
                    ],
                ],
            ],
            'labels' => $rows->pluck('product_name')->map(fn ($name) => mb_strimwidth((string) $name, 0, 24, '...'))->all(),
        ];
    }

    protected function getType(): string
    {
        return 'bar';
    }
}
