<?php

namespace App\Filament\Pages;

use App\Models\Setting;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Pages\Page;
use Filament\Notifications\Notification;

class Settings extends Page
{
    protected static ?string $navigationIcon  = 'heroicon-o-cog-6-tooth';
    protected static ?string $navigationLabel = 'Pengaturan';
    protected static ?string $navigationGroup = 'Sistem';
    protected static ?int    $navigationSort  = 10;
    protected static string  $view = 'filament.pages.settings';

    public array $data = [];

    public function mount(): void
    {
        $keys = [
            'cafe_name', 'cafe_tagline', 'cafe_address', 'cafe_phone',
            'cafe_email', 'cafe_instagram', 'open_time', 'close_time',
            'open_days', 'tax_percentage', 'service_charge_pct',
            'delivery_fee', 'estimated_minutes', 'min_order_delivery',
            'midtrans_server_key', 'midtrans_client_key', 'midtrans_is_production',
            'wa_api_key', 'wa_sender', 'wa_provider', 'admin_phone',
        ];

        foreach ($keys as $key) {
            $this->data[$key] = Setting::get($key, '');
        }

        $this->form->fill($this->data);
    }

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Tabs::make('Settings')
                    ->tabs([

                        Forms\Components\Tabs\Tab::make('Info Cafe')
                            ->icon('heroicon-o-building-storefront')
                            ->schema([
                                Forms\Components\TextInput::make('cafe_name')
                                    ->label('Nama Cafe')->required(),
                                Forms\Components\TextInput::make('cafe_tagline')
                                    ->label('Tagline'),
                                Forms\Components\Textarea::make('cafe_address')
                                    ->label('Alamat')->rows(3),
                                Forms\Components\Grid::make(2)->schema([
                                    Forms\Components\TextInput::make('cafe_phone')
                                        ->label('Nomor Telepon'),
                                    Forms\Components\TextInput::make('cafe_email')
                                        ->label('Email'),
                                ]),
                                Forms\Components\TextInput::make('cafe_instagram')
                                    ->label('Instagram'),
                            ]),

                        Forms\Components\Tabs\Tab::make('Operasional')
                            ->icon('heroicon-o-clock')
                            ->schema([
                                Forms\Components\Grid::make(3)->schema([
                                    Forms\Components\TimePicker::make('open_time')
                                        ->label('Jam Buka')->seconds(false),
                                    Forms\Components\TimePicker::make('close_time')
                                        ->label('Jam Tutup')->seconds(false),
                                    Forms\Components\TextInput::make('open_days')
                                        ->label('Hari Buka')
                                        ->placeholder('Senin - Minggu'),
                                ]),
                                Forms\Components\Grid::make(2)->schema([
                                    Forms\Components\TextInput::make('estimated_minutes')
                                        ->label('Estimasi Default (menit)')
                                        ->numeric()->suffix('menit'),
                                    Forms\Components\TextInput::make('min_order_delivery')
                                        ->label('Min. Order Delivery (Rp)')
                                        ->numeric()->prefix('Rp'),
                                ]),
                            ]),

                        Forms\Components\Tabs\Tab::make('Keuangan')
                            ->icon('heroicon-o-banknotes')
                            ->schema([
                                Forms\Components\Grid::make(3)->schema([
                                    Forms\Components\TextInput::make('tax_percentage')
                                        ->label('Pajak (%)')->numeric()->suffix('%'),
                                    Forms\Components\TextInput::make('service_charge_pct')
                                        ->label('Biaya Layanan (%)')->numeric()->suffix('%'),
                                    Forms\Components\TextInput::make('delivery_fee')
                                        ->label('Biaya Pengiriman')->numeric()->prefix('Rp'),
                                ]),
                            ]),

                        Forms\Components\Tabs\Tab::make('Midtrans')
                            ->icon('heroicon-o-credit-card')
                            ->schema([
                                Forms\Components\Placeholder::make('midtrans_info')
                                    ->label('')
                                    ->content('Daftar di dashboard.sandbox.midtrans.com untuk mendapat key sandbox.'),
                                Forms\Components\TextInput::make('midtrans_server_key')
                                    ->label('Server Key')
                                    ->password()->revealable(),
                                Forms\Components\TextInput::make('midtrans_client_key')
                                    ->label('Client Key'),
                                Forms\Components\Toggle::make('midtrans_is_production')
                                    ->label('Mode Production (aktifkan hanya saat live)')
                                    ->helperText('Biarkan OFF untuk sandbox/testing'),
                            ]),

                        Forms\Components\Tabs\Tab::make('WhatsApp')
                            ->icon('heroicon-o-chat-bubble-left-ellipsis')
                            ->schema([
                                Forms\Components\Select::make('wa_provider')
                                    ->label('Provider WA')
                                    ->options([
                                        'fonnte' => 'Fonnte (fonnte.com)',
                                        'wablas' => 'Wablas (wablas.com)',
                                    ])
                                    ->default('fonnte'),
                                Forms\Components\TextInput::make('wa_api_key')
                                    ->label('API Key WA')
                                    ->password()->revealable()
                                    ->helperText('Dapatkan dari dashboard provider WA yang dipilih'),
                                Forms\Components\TextInput::make('wa_sender')
                                    ->label('Nomor Pengirim WA')
                                    ->placeholder('6281234567890'),
                                Forms\Components\TextInput::make('admin_phone')
                                    ->label('Nomor Admin (penerima notif)')
                                    ->placeholder('6281234567890'),
                            ]),

                    ])
                    ->columnSpanFull(),
            ])
            ->statePath('data');
    }

    public function save(): void
    {
        $data = $this->form->getState();

        $types = [
            'tax_percentage'         => 'integer',
            'service_charge_pct'     => 'integer',
            'delivery_fee'           => 'integer',
            'estimated_minutes'      => 'integer',
            'min_order_delivery'     => 'integer',
            'midtrans_is_production' => 'boolean',
        ];

        foreach ($data as $key => $value) {
            $type = $types[$key] ?? 'string';
            Setting::set($key, $value, $type);
        }

        Notification::make()
            ->title('Pengaturan berhasil disimpan!')
            ->success()
            ->send();
    }

    protected function getFormActions(): array
    {
        return [
            \Filament\Actions\Action::make('save')
                ->label('Simpan Pengaturan')
                ->action('save')
                ->color('success'),
        ];
    }
}
