<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

class Menu extends Model implements HasMedia
{
    use HasFactory, SoftDeletes, InteractsWithMedia;

    protected $fillable = [
        'category_id', 'name', 'slug', 'description',
        'base_price', 'promo_price', 'promo_start', 'promo_end',
        'is_available', 'is_featured', 'is_recommended',
        'stock', 'calories', 'preparation_time', 'sort_order',
    ];

    protected $casts = [
        'base_price'   => 'integer',
        'promo_price'  => 'integer',
        'promo_start'  => 'date',
        'promo_end'    => 'date',
        'is_available' => 'boolean',
        'is_featured'  => 'boolean',
        'is_recommended' => 'boolean',
    ];

    // Daftarkan koleksi media
    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('images')
             ->useFallbackUrl('/images/menu-placeholder.jpg');
    }

    public function registerMediaConversions(Media $media = null): void
    {
        $this->addMediaConversion('thumb')
             ->width(400)->height(400)->sharpen(10);
        $this->addMediaConversion('card')
             ->width(800)->height(600);
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function variants()
    {
        return $this->hasMany(MenuVariant::class)->orderBy('sort_order');
    }

    public function variantsByType(string $type)
    {
        return $this->variants()->where('type', $type)->where('is_available', true);
    }

    // Harga efektif (promo atau normal)
    public function getEffectivePriceAttribute(): int
    {
        if ($this->promo_price && $this->promo_start && $this->promo_end) {
            $today = now()->toDateString();
            if ($today >= $this->promo_start && $today <= $this->promo_end) {
                return $this->promo_price;
            }
        }
        return $this->base_price;
    }

    public function getIsOnPromoAttribute(): bool
    {
        if ($this->promo_price && $this->promo_start && $this->promo_end) {
            $today = now()->toDateString();
            return $today >= $this->promo_start && $today <= $this->promo_end;
        }
        return false;
    }

    // Format harga ke Rupiah
    public function getFormattedPriceAttribute(): string
    {
        return 'Rp ' . number_format($this->effective_price, 0, ',', '.');
    }
}
