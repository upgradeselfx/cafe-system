<?php

namespace App\Filament\Resources;

use App\Filament\Resources\OrderResource\Pages;
use App\Models\Order;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Infolists;
use Filament\Infolists\Infolist;

class OrderResource extends Resource
{
    protected static ?string $model = Order::class;
    protected static ?string $navigationIcon = 'heroicon-o-shopping-bag';
    protected static ?string $navigationLabel = 'Pesanan';
    protected static ?string $navigationGroup = 'Operasional';
    protected static ?int $navigationSort = 1;

    // Badge jumlah pesanan pending di sidebar
    public static function getNavigationBadge(): ?string
    {
        return static::getModel()::whereIn('status', ['pending', 'confirmed'])->count() ?: null;
    }

    public static function getNavigationBadgeColor(): ?string
    {
        return 'warning';
    }

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Section::make('Info Pesanan')
                ->schema([
                    Forms\Components\Grid::make(3)->schema([
                        Forms\Components\TextInput::make('order_number')
                            ->label('No. Pesanan')
                            ->disabled(),
                        Forms\Components\Select::make('status')
                            ->label('Status')
                            ->options(Order::STATUS_LABELS)
                            ->required(),
                        Forms\Components\Select::make('order_type')
                            ->label('Tipe Pesanan')
                            ->options([
                                'dine_in'   => 'Dine In',
                                'take_away' => 'Take Away',
                                'delivery'  => 'Delivery',
                            ])
                            ->disabled(),
                    ]),

                    Forms\Components\Grid::make(3)->schema([
                        Forms\Components\TextInput::make('customer_name')
                            ->label('Nama Pelanggan')
                            ->disabled(),
                        Forms\Components\TextInput::make('customer_phone')
                            ->label('Telepon')
                            ->disabled(),
                        Forms\Components\TextInput::make('payment_method')
                            ->label('Metode Bayar')
                            ->disabled(),
                    ]),

                    Forms\Components\Textarea::make('notes')
                        ->label('Catatan')
                        ->disabled(),
                ]),

            Forms\Components\Section::make('Info Pengiriman')
                ->schema([
                    Forms\Components\Grid::make(3)->schema([
                        Forms\Components\TextInput::make('courier_name')
                            ->label('Nama Kurir'),
                        Forms\Components\TextInput::make('courier_phone')
                            ->label('HP Kurir'),
                        Forms\Components\TextInput::make('tracking_number')
                            ->label('No. Resi'),
                    ]),
                ])
                ->visible(fn($record) => $record?->order_type === 'delivery'),

            Forms\Components\Section::make('Pembatalan')
                ->schema([
                    Forms\Components\Textarea::make('cancellation_reason')
                        ->label('Alasan Pembatalan')
                        ->rows(3),
                ])
                ->visible(fn($record) => $record?->status === 'cancelled'),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('order_number')
                    ->label('No. Pesanan')
                    ->searchable()
                    ->weight('bold')
                    ->copyable(),

                Tables\Columns\TextColumn::make('customer_name')
                    ->label('Pelanggan')
                    ->searchable(),

                Tables\Columns\BadgeColumn::make('order_type')
                    ->label('Tipe')
                    ->formatStateUsing(fn($state) => match($state) {
                        'dine_in'   => 'Dine In',
                        'take_away' => 'Take Away',
                        'delivery'  => 'Delivery',
                        default     => $state,
                    })
                    ->colors([
                        'info'    => 'dine_in',
                        'warning' => 'take_away',
                        'success' => 'delivery',
                    ]),

                Tables\Columns\BadgeColumn::make('status')
                    ->label('Status')
                    ->formatStateUsing(fn($state) => Order::STATUS_LABELS[$state] ?? $state)
                    ->colors([
                        'info'    => 'pending',
                        'primary' => 'confirmed',
                        'warning' => fn($state) => in_array($state, ['processing', 'cooking']),
                        'success' => fn($state) => in_array($state, ['ready', 'delivering', 'completed']),
                        'danger'  => 'cancelled',
                    ]),

                Tables\Columns\TextColumn::make('total_amount')
                    ->label('Total')
                    ->formatStateUsing(fn($state) => 'Rp ' . number_format($state, 0, ',', '.'))
                    ->sortable(),

                Tables\Columns\BadgeColumn::make('payment_status')
                    ->label('Bayar')
                    ->colors([
                        'danger'  => 'unpaid',
                        'success' => 'paid',
                        'warning' => 'refunded',
                    ]),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('Waktu')
                    ->dateTime('d M Y H:i')
                    ->sortable(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->label('Status')
                    ->options(Order::STATUS_LABELS),

                Tables\Filters\SelectFilter::make('order_type')
                    ->label('Tipe')
                    ->options([
                        'dine_in'   => 'Dine In',
                        'take_away' => 'Take Away',
                        'delivery'  => 'Delivery',
                    ]),

                Tables\Filters\SelectFilter::make('payment_status')
                    ->label('Status Bayar')
                    ->options([
                        'unpaid'   => 'Belum Bayar',
                        'paid'     => 'Sudah Bayar',
                        'refunded' => 'Refund',
                    ]),

                Tables\Filters\Filter::make('today')
                    ->label('Hari Ini')
                    ->query(fn($query) => $query->whereDate('created_at', today()))
                    ->default(),
            ])
            ->actions([
                // Tombol update status cepat
                Tables\Actions\Action::make('updateStatus')
                    ->label('Update Status')
                    ->icon('heroicon-o-arrow-path')
                    ->color('warning')
                    ->form([
                        Forms\Components\Select::make('status')
                            ->label('Status Baru')
                            ->options(Order::STATUS_LABELS)
                            ->required(),
                        Forms\Components\Textarea::make('cancellation_reason')
                            ->label('Alasan (jika batal)')
                            ->rows(2),
                    ])
                    ->action(function (Order $record, array $data): void {
                        $record->update([
                            'status'               => $data['status'],
                            'cancellation_reason'  => $data['cancellation_reason'] ?? null,
                            'completed_at'         => $data['status'] === 'completed' ? now() : null,
                        ]);

                        // Update status meja jika dine in selesai
                        if ($data['status'] === 'completed' && $record->table_id) {
                            $record->table->update(['status' => 'available']);
                        }
                    }),

                Tables\Actions\ViewAction::make(),
                Tables\Actions\EditAction::make(),
            ])
            ->defaultSort('created_at', 'desc')
            ->poll('30s'); // auto-refresh setiap 30 detik
    }

    public static function infolist(Infolist $infolist): Infolist
    {
        return $infolist->schema([
            Infolists\Components\Section::make('Detail Pesanan')
                ->schema([
                    Infolists\Components\Grid::make(3)->schema([
                        Infolists\Components\TextEntry::make('order_number')
                            ->label('No. Pesanan')
                            ->weight('bold')
                            ->size('lg'),
                        Infolists\Components\TextEntry::make('status')
                            ->label('Status')
                            ->formatStateUsing(fn($state) => Order::STATUS_LABELS[$state] ?? $state)
                            ->badge(),
                        Infolists\Components\TextEntry::make('order_type')
                            ->label('Tipe')
                            ->formatStateUsing(fn($state) => match($state) {
                                'dine_in'   => 'Dine In',
                                'take_away' => 'Take Away',
                                'delivery'  => 'Delivery',
                                default     => $state,
                            }),
                    ]),
                ]),

            Infolists\Components\Section::make('Item Pesanan')
                ->schema([
                    Infolists\Components\RepeatableEntry::make('items')
                        ->label('')
                        ->schema([
                            Infolists\Components\TextEntry::make('menu_name')
                                ->label('Menu'),
                            Infolists\Components\TextEntry::make('quantity')
                                ->label('Qty'),
                            Infolists\Components\TextEntry::make('unit_price')
                                ->label('Harga')
                                ->formatStateUsing(fn($state) => 'Rp ' . number_format($state, 0, ',', '.')),
                            Infolists\Components\TextEntry::make('subtotal')
                                ->label('Subtotal')
                                ->formatStateUsing(fn($state) => 'Rp ' . number_format($state, 0, ',', '.')),
                        ])
                        ->columns(4),
                ]),

            Infolists\Components\Section::make('Ringkasan Biaya')
                ->schema([
                    Infolists\Components\Grid::make(2)->schema([
                        Infolists\Components\TextEntry::make('subtotal')
                            ->label('Subtotal')
                            ->formatStateUsing(fn($state) => 'Rp ' . number_format($state, 0, ',', '.')),
                        Infolists\Components\TextEntry::make('tax_amount')
                            ->label('Pajak')
                            ->formatStateUsing(fn($state) => 'Rp ' . number_format($state, 0, ',', '.')),
                        Infolists\Components\TextEntry::make('service_charge')
                            ->label('Biaya Layanan')
                            ->formatStateUsing(fn($state) => 'Rp ' . number_format($state, 0, ',', '.')),
                        Infolists\Components\TextEntry::make('discount_amount')
                            ->label('Diskon')
                            ->formatStateUsing(fn($state) => '- Rp ' . number_format($state, 0, ',', '.')),
                        Infolists\Components\TextEntry::make('total_amount')
                            ->label('TOTAL')
                            ->formatStateUsing(fn($state) => 'Rp ' . number_format($state, 0, ',', '.'))
                            ->weight('bold')
                            ->size('lg')
                            ->color('success'),
                    ]),
                ]),
        ]);
    }

    public static function getPages(): array
    {
        return [
            'index'  => Pages\ListOrders::route('/'),
            'view'   => Pages\ViewOrder::route('/{record}'),
            'edit'   => Pages\EditOrder::route('/{record}/edit'),
        ];
    }
}
