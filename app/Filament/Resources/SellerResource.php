<?php

namespace App\Filament\Resources;

use App\Filament\Resources\SellerResource\Pages;
use App\Mail\SellerApplicationStatusMail;
use App\Models\Seller;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Mail;

class SellerResource extends Resource
{
    protected static ?string $model = Seller::class;

    protected static ?string $navigationIcon = 'heroicon-o-building-storefront';

    protected static ?string $navigationLabel = 'Satıcılar & Başvurular';

    protected static ?string $modelLabel = 'Satıcı';

    protected static ?string $pluralModelLabel = 'Satıcılar';

    protected static ?string $navigationGroup = 'Pazaryeri Yönetimi';

    protected static ?int $navigationSort = 1;

    public static function getNavigationBadge(): ?string
    {
        $pending = Seller::where('status', 'beklemede')->count();

        return $pending > 0 ? (string) $pending : null;
    }

    public static function getNavigationBadgeColor(): ?string
    {
        return 'warning';
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Select::make('user_id')
                    ->label('Kullanıcı')
                    ->relationship('user', 'name')
                    ->searchable()
                    ->preload()
                    ->required(),
                Forms\Components\TextInput::make('store_name')
                    ->label('Mağaza Adı')
                    ->required()
                    ->maxLength(255),
                Forms\Components\TextInput::make('slug')
                    ->label('Slug')
                    ->required()
                    ->maxLength(255),
                Forms\Components\TextInput::make('tax_number')
                    ->label('Vergi No')
                    ->maxLength(50),
                Forms\Components\TextInput::make('iban')
                    ->label('IBAN')
                    ->maxLength(34),
                Forms\Components\TextInput::make('commission_rate')
                    ->label('Özel Komisyon Oranı (%)')
                    ->numeric()
                    ->step(0.01)
                    ->default(10.00),
                Forms\Components\Select::make('status')
                    ->label('Başvuru Durumu')
                    ->options([
                        'beklemede' => 'Beklemede',
                        'onayli' => 'Onaylı',
                        'reddedildi' => 'Reddedildi',
                        'askida' => 'Askıda',
                    ])
                    ->required(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('store_name')
                    ->label('Mağaza Adı')
                    ->searchable()
                    ->sortable()
                    ->weight('bold'),
                Tables\Columns\TextColumn::make('user.name')
                    ->label('Yetkili')
                    ->searchable(),
                Tables\Columns\TextColumn::make('user.email')
                    ->label('E-Posta')
                    ->searchable(),
                Tables\Columns\TextColumn::make('tax_number')
                    ->label('Vergi No'),
                Tables\Columns\TextColumn::make('commission_rate')
                    ->label('Komisyon')
                    ->suffix('%')
                    ->sortable(),
                Tables\Columns\TextColumn::make('status')
                    ->label('Durum')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'onayli' => 'success',
                        'beklemede' => 'warning',
                        'reddedildi', 'askida' => 'danger',
                        default => 'gray',
                    }),
                Tables\Columns\TextColumn::make('created_at')
                    ->label('Başvuru Tarihi')
                    ->dateTime('d.m.Y H:i')
                    ->sortable(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->label('Durum')
                    ->options([
                        'beklemede' => 'Beklemede',
                        'onayli' => 'Onaylı',
                        'reddedildi' => 'Reddedildi',
                        'askida' => 'Askıda',
                    ]),
            ])
            ->actions([
                Tables\Actions\Action::make('approve')
                    ->label('Onayla')
                    ->icon('heroicon-o-check-circle')
                    ->color('success')
                    ->visible(fn (Seller $record): bool => $record->status !== 'onayli')
                    ->requiresConfirmation()
                    ->action(function (Seller $record) {
                        $record->update(['status' => 'onayli']);
                        if ($record->user) {
                            if (! $record->user->hasRole('seller')) {
                                $record->user->assignRole('seller');
                            }
                            Mail::to($record->user->email)->send(new SellerApplicationStatusMail($record, 'onayli'));
                        }

                        Notification::make()
                            ->title("{$record->store_name} onaylandı ve e-posta gönderildi.")
                            ->success()
                            ->send();
                    }),
                Tables\Actions\Action::make('reject')
                    ->label('Reddet')
                    ->icon('heroicon-o-x-circle')
                    ->color('danger')
                    ->visible(fn (Seller $record): bool => $record->status === 'beklemede')
                    ->form([
                        Forms\Components\Textarea::make('reason')
                            ->label('Red Gerekçesi (İsteğe Bağlı)')
                            ->rows(3),
                    ])
                    ->action(function (Seller $record, array $data) {
                        $record->update(['status' => 'reddedildi']);
                        if ($record->user) {
                            Mail::to($record->user->email)->send(
                                new SellerApplicationStatusMail($record, 'reddedildi', $data['reason'] ?? null)
                            );
                        }

                        Notification::make()
                            ->title("{$record->store_name} reddedildi ve bilgilendirme e-postası gönderildi.")
                            ->warning()
                            ->send();
                    }),
                Tables\Actions\EditAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListSellers::route('/'),
            'create' => Pages\CreateSeller::route('/create'),
            'edit' => Pages\EditSeller::route('/{record}/edit'),
        ];
    }
}
