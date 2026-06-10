<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrderItem extends Model
{
    protected $fillable = [
        'order_id', 'menu_id', 'menu_name',
        'unit_price', 'quantity', 'subtotal', 'notes',
    ];

    protected $casts = [
        'unit_price' => 'integer',
        'subtotal'   => 'integer',
    ];

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function menu()
    {
        return $this->belongsTo(Menu::class);
    }

    public function variants()
    {
        return $this->hasMany(OrderItemVariant::class);
    }
}
