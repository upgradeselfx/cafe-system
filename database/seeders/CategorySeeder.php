<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'Kopi',       'slug' => 'kopi',       'icon' => '☕', 'sort_order' => 1],
            ['name' => 'Non-Kopi',   'slug' => 'non-kopi',   'icon' => '🧃', 'sort_order' => 2],
            ['name' => 'Makanan',    'slug' => 'makanan',    'icon' => '🍽️', 'sort_order' => 3],
            ['name' => 'Snack',      'slug' => 'snack',      'icon' => '🍿', 'sort_order' => 4],
            ['name' => 'Dessert',    'slug' => 'dessert',    'icon' => '🍰', 'sort_order' => 5],
            ['name' => 'Minuman',    'slug' => 'minuman',    'icon' => '🥤', 'sort_order' => 6],
        ];

        foreach ($categories as $cat) {
            Category::firstOrCreate(['slug' => $cat['slug']], $cat);
        }

        $this->command->info('✓ Kategori berhasil dibuat');
    }
}
