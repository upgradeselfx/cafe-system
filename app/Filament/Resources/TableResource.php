<?php

namespace App\Filament\Resources;

use App\Filament\Resources\TableResource\Pages;
use App\Models\Table;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables as FilamentTables;
use Filament\Tables\Table as FilamentTable;

class TableResource extends Resource
{
    protected static ?string $model = Table::class;
    protected static ?string $navigationIcon = 'heroicon-o-squares-2x2';
    protected static ?string $navigationLabel = 'Meja';
    protected static ?string $navigationGroup = 'Operasional';
    protected static ?int $navigationSort = 2;

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Section::make()->schema([
                Forms\Components\Grid::make(2)->schema([
                    Forms\Components\TextInput::make('number')
                        ->label('Nomor Meja')
                        ->placeholder('A1, B2, VIP-1')
                        ->required()
                        ->unique(ignoreRecord: true),

                    Forms\Components\TextInput::make('name')
                        ->label('Nama Meja')
                        ->placeholder('Meja Pojok, Meja Teras'),
                ]),

                Forms\Components\Grid::make(3)->schema([
                    Forms\Components\TextInput::make('capacity')
                        ->label('Kapasitas (orang)')
                        ->numeric()
                        ->default(4)
                        ->required(),

                    Forms\Components\Select::make('location')
                        ->label('Lokasi')
                        ->options([
                            'Indoor'  => 'Indoor',
                            'Outdoor' => 'Outdoor',
                            'VIP'     => 'VIP',
                        ]),

                    Forms\Components\Select::make('status')
                        ->label('Status')
                        ->options([
                            'available'   => 'Tersedia',
                            'occupied'    => 'Terisi',
                            'reserved'    => 'Dipesan',
                            'maintenance' => 'Maintenance',
                        ])
                        ->default('available'),
                ]),

                Forms\Components\Toggle::make('is_active')
                    ->label('Aktif')
                    ->default(true),
            ]),
        ]);
    }

    public static function table(FilamentTable $table): FilamentTable
    {
        return $table
            ->columns([
                FilamentTables\Columns\TextColumn::make('number')
                    ->label('No. Meja')
                    ->searchable()
                    ->sortable()
                    ->weight('bold'),

                FilamentTables\Columns\TextColumn::make('name')
                    ->label('Nama')
                    ->searchable(),

                FilamentTables\Columns\TextColumn::make('location')
                    ->label('Lokasi')
                    ->badge()
                    ->color(fn($state) => match($state) {
                        'Indoor'  => 'info',
                        'Outdoor' => 'success',
                        'VIP'     => 'warning',
                        default   => 'gray',
                    }),

                FilamentTables\Columns\TextColumn::make('capacity')
                    ->label('Kapasitas')
                    ->suffix(' orang')
                    ->sortable(),

                FilamentTables\Columns\BadgeColumn::make('status')
                    ->label('Status')
                    ->formatStateUsing(fn($state) => match($state) {
                        'available'   => 'Tersedia',
                        'occupied'    => 'Terisi',
                        'reserved'    => 'Dipesan',
                        'maintenance' => 'Maintenance',
                        default       => $state,
                    })
                    ->colors([
                        'success' => 'available',
                        'danger'  => 'occupied',
                        'warning' => 'reserved',
                        'gray'    => 'maintenance',
                    ]),

                FilamentTables\Columns\IconColumn::make('is_active')
                    ->label('Aktif')
                    ->boolean(),
            ])
            ->filters([
                FilamentTables\Filters\SelectFilter::make('location')
                    ->options([
                        'Indoor'  => 'Indoor',
                        'Outdoor' => 'Outdoor',
                        'VIP'     => 'VIP',
                    ]),
                FilamentTables\Filters\SelectFilter::make('status')
                    ->options([
                        'available'   => 'Tersedia',
                        'occupied'    => 'Terisi',
                        'reserved'    => 'Dipesan',
                        'maintenance' => 'Maintenance',
                    ]),
            ])
            ->actions([
                // Ubah status cepat
                FilamentTables\Actions\Action::make('toggleStatus')
                    ->label(fn(Table $record) => $record->status === 'available' ? 'Set Terisi' : 'Set Tersedia')
                    ->icon('heroicon-o-arrow-path')
                    ->color(fn(Table $record) => $record->status === 'available' ? 'danger' : 'success')
                    ->action(fn(Table $record) => $record->update([
                        'status' => $record->status === 'available' ? 'occupied' : 'available',
                    ])),

                FilamentTables\Actions\EditAction::make(),

                FilamentTables\Actions\Action::make('generateQR')
                    ->label('QR Code')
                    ->icon('heroicon-o-qr-code')
                    ->color('info')
                    ->url(fn(Table $record) => route('table.qr', $record->number))
                    ->openUrlInNewTab(),
                    ])
            ->defaultSort('number');
    }

    public static function getPages(): array
    {
        return [
            'index'  => Pages\ListTables::route('/'),
            'create' => Pages\CreateTable::route('/create'),
            'edit'   => Pages\EditTable::route('/{record}/edit'),
        ];
    }
}
