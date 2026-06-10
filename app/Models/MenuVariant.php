<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MenuVariant extends Model
{
    protected $fillable = [
        'menu_id', 'type', 'name',
        'price_adjustment', 'is_default',
        'is_available', 'sort_order',
    ];

    protected $casts = [
        'price_adjustment' => 'integer',
        'is_default'       => 'boolean',
        'is_available'     => 'boolean',
    ];

    public function menu()
    {
        return $this->belongsTo(Menu::class);
    }

    public function getFormattedPriceAdjustmentAttribute(): string
    {
        if ($this->price_adjustment === 0) return '';
        $prefix = $this->price_adjustment > 0 ? '+' : '';
        return $prefix . 'Rp ' . number_format(abs($this->price_adjustment), 0, ',', '.');
    }
}
