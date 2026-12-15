<?php

namespace App\Filament\Resources\OrderResource\Pages;

use App\Filament\Resources\OrderResource;
use App\Services\OrderExportService;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListOrders extends ListRecords
{
    protected static string $resource = OrderResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\Action::make('exportCsv')
                ->label('Excel / CSV İndir')
                ->icon('heroicon-o-arrow-down-tray')
                ->color('success')
                ->action(fn () => app(OrderExportService::class)->exportAdminOrders()),
        ];
    }
}
