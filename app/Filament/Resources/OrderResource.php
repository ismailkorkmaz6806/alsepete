<?php

namespace App\Filament\Resources;

use App\Filament\Resources\OrderResource\Pages;
use App\Models\Order;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class OrderResource extends Resource
{
    protected static ?string $model = Order::class;

    protected static ?string $navigationIcon = 'heroicon-o-shopping-bag';

    protected static ?string $navigationLabel = 'Siparişler';

    protected static ?string $modelLabel = 'Sipariş';

    protected static ?string $pluralModelLabel = 'Siparişler';

    protected static ?string $navigationGroup = 'Pazaryeri Yönetimi';

    protected static ?int $navigationSort = 2;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('order_number')
                    ->label('Sipariş No')
                    ->disabled(),
                Forms\Components\Select::make('payment_status')
                    ->label('Ödeme Durumu')
                    ->options([
                        'beklemede' => 'Beklemede',
                        'odendi' => 'Ödendi',
                        'basarisiz' => 'Başarısız',
                        'iade' => 'İade Edildi',
                    ])
                    ->required(),
                Forms\Components\TextInput::make('subtotal')
                    ->label('Ara Toplam (TL)')
                    ->numeric()
                    ->disabled(),
                Forms\Components\TextInput::make('discount')
                    ->label('İndirim (TL)')
                    ->numeric()
                    ->disabled(),
                Forms\Components\TextInput::make('shipping')
                    ->label('Kargo (TL)')
                    ->numeric()
                    ->disabled(),
                Forms\Components\TextInput::make('total')
                    ->label('Genel Toplam (TL)')
                    ->numeric()
                    ->disabled(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('order_number')
                    ->label('Sipariş No')
                    ->searchable()
                    ->sortable()
                    ->copyable()
                    ->weight('bold'),
                Tables\Columns\TextColumn::make('user.name')
                    ->label('Müşteri')
                    ->searchable(),
                Tables\Columns\TextColumn::make('sub_orders_count')
                    ->label('Satıcı Sayısı')
                    ->counts('subOrders')
                    ->badge(),
                Tables\Columns\TextColumn::make('total')
                    ->label('Toplam Tutar')
                    ->money('TRY')
                    ->sortable(),
                Tables\Columns\TextColumn::make('payment_status')
                    ->label('Ödeme')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'odendi' => 'success',
                        'beklemede' => 'warning',
                        'basarisiz', 'iade' => 'danger',
                        default => 'gray',
                    }),
                Tables\Columns\TextColumn::make('created_at')
                    ->label('Sipariş Tarihi')
                    ->dateTime('d.m.Y H:i')
                    ->sortable(),
            ])
            ->defaultSort('created_at', 'desc')
            ->filters([
                Tables\Filters\SelectFilter::make('payment_status')
                    ->label('Ödeme Durumu')
                    ->options([
                        'odendi' => 'Ödendi',
                        'beklemede' => 'Beklemede',
                        'basarisiz' => 'Başarısız',
                        'iade' => 'İade Edildi',
                    ]),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListOrders::route('/'),
            'edit' => Pages\EditOrder::route('/{record}/edit'),
        ];
    }
}
