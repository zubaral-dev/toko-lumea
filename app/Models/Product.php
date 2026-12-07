<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

#[Fillable([
    'category_id',
    'name',
    'slug',
    'description',
    'price',
    'stock',
    'image',
])]
class Product extends Model
{
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function flashSales(): HasMany
    {
        return $this->hasMany(FlashSale::class);
    }

    public function activeFlashSale(): HasOne
    {
        return $this->hasOne(FlashSale::class)
            ->where('is_active', true)
            ->where('start_time', '<=', now())
            ->where('end_time', '>=', now())
            ->whereColumn('stock_sold', '<', 'stock_promo');
    }

    /**
     * Get the final price after flash sale (if active) or regular price.
     */
    public function getEffectivePriceAttribute(): float
    {
        if ($this->relationLoaded('activeFlashSale')) {
            $sale = $this->activeFlashSale;
        } else {
            $sale = $this->activeFlashSale()->first();
        }

        if ($sale) {
            return (float) $sale->discounted_price;
        }

        return (float) $this->price;
    }
}
