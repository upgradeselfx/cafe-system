<?php

namespace App\Filament\Resources;

use App\Filament\Resources\MenuResource\Pages;
use App\Models\Menu;
use App\Models\Category;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Str;
//use Filament\Tables\Columns\SpatieMediaLibraryImageColumn;
use Filament\Tables\Columns\SpatieMediaLibraryImageColumn;

class MenuResource extends Resource
{
    protected static ?string $model = Menu::class;
    protected static ?string $navigationIcon = 'heroicon-o-book-open';
    protected static ?string $navigationLabel = 'Menu';
    protected static ?string $navigationGroup = 'Manajemen Menu';
    protected static ?int $navigationSort = 2;

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Grid::make(3)->schema([

                // Kolom kiri (2/3)
                Forms\Components\Group::make()->schema([

                    Forms\Components\Section::make('Informasi Menu')
                        ->schema([
                            Forms\Components\Grid::make(2)->schema([
                                Forms\Components\TextInput::make('name')
                                    ->label('Nama Menu')
                                    ->required()
                                    ->maxLength(150)
                                    ->live(onBlur: true)
                                    ->afterStateUpdated(fn($state, Forms\Set $set) =>
                                        $set('slug', Str::slug($state))),

                                Forms\Components\TextInput::make('slug')
                                    ->label('Slug')
                                    ->required()
                                    ->unique(ignoreRecord: true),
                            ]),

                            Forms\Components\Select::make('category_id')
                                ->label('Kategori')
                                ->options(Category::where('is_active', true)
                                    ->orderBy('sort_order')
                                    ->pluck('name', 'id'))
                                ->required()
                                ->searchable(),

                            Forms\Components\Textarea::make('description')
                                ->label('Deskripsi')
                                ->rows(4),

                            Forms\Components\Grid::make(3)->schema([
                                Forms\Components\TextInput::make('calories')
                                    ->label('Kalori (kkal)')
                                    ->numeric(),
                                Forms\Components\TextInput::make('preparation_time')
                                    ->label('Estimasi Waktu')
                                    ->default('10-15 menit'),
                                Forms\Components\TextInput::make('sort_order')
                                    ->label('Urutan')
                                    ->numeric()
                                    ->default(0),
                            ]),
                        ]),

                    Forms\Components\Section::make('Harga & Promo')
                        ->schema([
                            Forms\Components\Grid::make(2)->schema([
                                Forms\Components\TextInput::make('base_price')
                                    ->label('Harga Normal (Rp)')
                                    ->required()
                                    ->numeric()
                                    ->prefix('Rp')
                                    ->minValue(0),

                                Forms\Components\TextInput::make('promo_price')
                                    ->label('Harga Promo (Rp)')
                                    ->numeric()
                                    ->prefix('Rp')
                                    ->minValue(0),
                            ]),

                            Forms\Components\Grid::make(2)->schema([
                                Forms\Components\DatePicker::make('promo_start')
                                    ->label('Promo Mulai'),
                                Forms\Components\DatePicker::make('promo_end')
                                    ->label('Promo Berakhir'),
                            ]),
                        ]),

                    Forms\Components\Section::make('Varian Menu')
                        ->description('Tambahkan pilihan ukuran, suhu, atau topping')
                        ->schema([
                            Forms\Components\Repeater::make('variants')
                                ->relationship()
                                ->label('')
                                ->schema([
                                    Forms\Components\Grid::make(4)->schema([
                                        Forms\Components\Select::make('type')
                                            ->label('Tipe')
                                            ->options([
                                                'size'        => 'Ukuran',
                                                'temperature' => 'Suhu',
                                                'topping'     => 'Topping',
                                                'addon'       => 'Tambahan',
                                            ])
                                            ->required(),

                                        Forms\Components\TextInput::make('name')
                                            ->label('Nama')
                                            ->placeholder('Large, Panas, dll')
                                            ->required(),

                                        Forms\Components\TextInput::make('price_adjustment')
                                            ->label('Tambahan Harga')
                                            ->numeric()
                                            ->prefix('Rp')
                                            ->default(0)
                                            ->helperText('Negatif = diskon'),

                                        Forms\Components\Toggle::make('is_default')
                                            ->label('Default')
                                            ->inline(false),
                                    ]),
                                ])
                                ->addActionLabel('+ Tambah Varian')
                                ->collapsible()
                                ->defaultItems(0),
                        ]),

                ])->columnSpan(2),

                // Kolom kanan (1/3)
                Forms\Components\Group::make()->schema([

                    Forms\Components\Section::make('Foto Menu')
                        ->schema([
                            Forms\Components\SpatieMediaLibraryFileUpload::make('images')
                                ->collection('images')
                                ->label('')
                                ->multiple()
                                ->maxFiles(5)
                                ->image()
                                ->imageEditor()
                                ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp']),
                        ]),

                    Forms\Components\Section::make('Status')
                        ->schema([
                            Forms\Components\Toggle::make('is_available')
                                ->label('Tersedia')
                                ->default(true),
                            Forms\Components\Toggle::make('is_featured')
                                ->label('Menu Unggulan')
                                ->helperText('Tampil di landing page'),
                            Forms\Components\Toggle::make('is_recommended')
                                ->label('Direkomendasikan'),
                            Forms\Components\TextInput::make('stock')
                                ->label('Stok')
                                ->numeric()
                                ->placeholder('Kosongkan = unlimited'),
                        ]),

                ])->columnSpan(1),
            ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\SpatieMediaLibraryImageColumn::make('images')
                    ->collection('images')
                    ->label('Foto')
                    ->conversion('thumb')
                    ->circular()
                    ->width(50)
                    ->height(50),

                Tables\Columns\TextColumn::make('name')
                    ->label('Nama Menu')
                    ->searchable()
                    ->sortable()
                    ->weight('bold'),

                Tables\Columns\TextColumn::make('category.name')
                    ->label('Kategori')
                    ->badge()
                    ->color('info'),

                Tables\Columns\TextColumn::make('base_price')
                    ->label('Harga')
                    ->formatStateUsing(fn($state) => 'Rp ' . number_format($state, 0, ',', '.'))
                    ->sortable(),

                Tables\Columns\IconColumn::make('is_available')
                    ->label('Tersedia')
                    ->boolean(),

                Tables\Columns\IconColumn::make('is_featured')
                    ->label('Unggulan')
                    ->boolean(),

                Tables\Columns\TextColumn::make('stock')
                    ->label('Stok')
                    ->formatStateUsing(fn($state) => $state ?? '∞')
                    ->color(fn($state) => $state !== null && $state < 5 ? 'danger' : 'success'),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('category_id')
                    ->label('Kategori')
                    ->relationship('category', 'name'),
                Tables\Filters\TernaryFilter::make('is_available')
                    ->label('Ketersediaan'),
                Tables\Filters\TernaryFilter::make('is_featured')
                    ->label('Unggulan'),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('sort_order');
    }

    public static function getPages(): array
    {
        return [
            'index'  => Pages\ListMenus::route('/'),
            'create' => Pages\CreateMenu::route('/create'),
            'edit'   => Pages\EditMenu::route('/{record}/edit'),
        ];
    }
}
