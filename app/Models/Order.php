<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Order extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'order_number', 'customer_id', 'table_id',
        'customer_name', 'customer_phone', 'customer_address',
        'order_type', 'status',
        'subtotal', 'tax_amount', 'service_charge',
        'delivery_fee', 'discount_amount', 'total_amount',
        'voucher_code', 'promotion_id',
        'payment_method', 'payment_status', 'paid_at',
        'courier_name', 'courier_phone', 'tracking_number',
        'estimated_minutes', 'estimated_ready_at', 'completed_at',
        'notes', 'cancellation_reason', 'served_by',
    ];

    protected $casts = [
        'subtotal'           => 'integer',
        'tax_amount'         => 'integer',
        'service_charge'     => 'integer',
        'delivery_fee'       => 'integer',
        'discount_amount'    => 'integer',
        'total_amount'       => 'integer',
        'paid_at'            => 'datetime',
        'estimated_ready_at' => 'datetime',
        'completed_at'       => 'datetime',
    ];

    // Status labels
    const STATUS_LABELS = [
        'pending'    => 'Pesanan Baru',
        'confirmed'  => 'Dikonfirmasi',
        'processing' => 'Diproses',
        'cooking'    => 'Dimasak',
        'ready'      => 'Siap Diambil',
        'delivering' => 'Dalam Pengiriman',
        'completed'  => 'Selesai',
        'cancelled'  => 'Dibatalkan',
    ];

    const STATUS_COLORS = [
        'pending'    => 'blue',
        'confirmed'  => 'indigo',
        'processing' => 'yellow',
        'cooking'    => 'orange',
        'ready'      => 'green',
        'delivering' => 'purple',
        'completed'  => 'gray',
        'cancelled'  => 'red',
    ];

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function payment()
    {
        return $this->hasOne(Payment::class)->latestOfMany();
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function table()
    {
        return $this->belongsTo(Table::class);
    }

    public function promotion()
    {
        return $this->belongsTo(Promotion::class);
    }

    public function servedBy()
    {
        return $this->belongsTo(User::class, 'served_by');
    }

    public function getStatusLabelAttribute(): string
    {
        return self::STATUS_LABELS[$this->status] ?? $this->status;
    }

    public function getStatusColorAttribute(): string
    {
        return self::STATUS_COLORS[$this->status] ?? 'gray';
    }

    // Generate nomor pesanan unik
    public static function generateOrderNumber(): string
    {
        $prefix = 'CAFE';
        $date   = now()->format('ymd');
        $last   = self::whereDate('created_at', today())->count() + 1;
        return $prefix . '-' . $date . str_pad($last, 3, '0', STR_PAD_LEFT);
    }
}
