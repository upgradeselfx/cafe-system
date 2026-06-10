<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Table;

class TableSeeder extends Seeder
{
    public function run(): void
    {
        $tables = [
            // Indoor
            ['number' => 'A1', 'name' => 'Meja Window',   'capacity' => 2, 'location' => 'Indoor'],
            ['number' => 'A2', 'name' => 'Meja Window',   'capacity' => 2, 'location' => 'Indoor'],
            ['number' => 'B1', 'name' => 'Meja Tengah',   'capacity' => 4, 'location' => 'Indoor'],
            ['number' => 'B2', 'name' => 'Meja Tengah',   'capacity' => 4, 'location' => 'Indoor'],
            ['number' => 'B3', 'name' => 'Meja Tengah',   'capacity' => 4, 'location' => 'Indoor'],
            ['number' => 'C1', 'name' => 'Meja Sofa',     'capacity' => 6, 'location' => 'Indoor'],
            // Outdoor
            ['number' => 'D1', 'name' => 'Meja Teras',    'capacity' => 4, 'location' => 'Outdoor'],
            ['number' => 'D2', 'name' => 'Meja Teras',    'capacity' => 4, 'location' => 'Outdoor'],
            // VIP
            ['number' => 'VIP-1', 'name' => 'Ruang VIP',  'capacity' => 10, 'location' => 'VIP'],
        ];

        foreach ($tables as $table) {
            Table::firstOrCreate(['number' => $table['number']], $table);
        }

        $this->command->info('✓ Data meja berhasil dibuat');
    }
}
