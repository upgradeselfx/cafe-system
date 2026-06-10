<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Setting;

class SettingSeeder extends Seeder
{
    public function run(): void
    {
        $settings = [
            // Info cafe
            ['key' => 'cafe_name',         'value' => 'Kopi Nusantara',           'type' => 'string',  'group' => 'general'],
            ['key' => 'cafe_tagline',       'value' => 'Cita Rasa Asli Indonesia', 'type' => 'string',  'group' => 'general'],
            ['key' => 'cafe_address',       'value' => 'Jl. Sudirman No. 123',     'type' => 'string',  'group' => 'general'],
            ['key' => 'cafe_phone',         'value' => '08123456789',              'type' => 'string',  'group' => 'general'],
            ['key' => 'cafe_email',         'value' => 'hello@kopinusantara.id',   'type' => 'string',  'group' => 'general'],
            ['key' => 'cafe_instagram',     'value' => '@kopinusantara',           'type' => 'string',  'group' => 'general'],

            // Jam operasional
            ['key' => 'open_time',          'value' => '07:00',                    'type' => 'string',  'group' => 'operational'],
            ['key' => 'close_time',         'value' => '22:00',                    'type' => 'string',  'group' => 'operational'],
            ['key' => 'open_days',          'value' => 'Senin - Minggu',           'type' => 'string',  'group' => 'operational'],

            // Keuangan
            ['key' => 'tax_percentage',     'value' => '10',                       'type' => 'integer', 'group' => 'finance'],
            ['key' => 'service_charge_pct', 'value' => '5',                        'type' => 'integer', 'group' => 'finance'],
            ['key' => 'delivery_fee',       'value' => '5000',                     'type' => 'integer', 'group' => 'finance'],

            // Pesanan
            ['key' => 'estimated_minutes',  'value' => '15',                       'type' => 'integer', 'group' => 'order'],
            ['key' => 'min_order_delivery', 'value' => '30000',                    'type' => 'integer', 'group' => 'order'],

            // Payment gateway (isi nanti)
            ['key' => 'midtrans_server_key', 'value' => '',                        'type' => 'string',  'group' => 'payment'],
            ['key' => 'midtrans_client_key', 'value' => '',                        'type' => 'string',  'group' => 'payment'],
            ['key' => 'midtrans_is_production', 'value' => '0',                    'type' => 'boolean', 'group' => 'payment'],

            // WhatsApp
            ['key' => 'wa_api_key',         'value' => '',                         'type' => 'string',  'group' => 'notification'],
            ['key' => 'wa_sender',          'value' => '',                         'type' => 'string',  'group' => 'notification'],
        ];

        foreach ($settings as $setting) {
            Setting::firstOrCreate(['key' => $setting['key']], $setting);
        }

        $this->command->info('✓ Settings default berhasil dibuat');
    }
}
