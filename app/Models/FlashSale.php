<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FlashSale extends Model
{
    use HasFactory;

    protected $fillable = [
        'product_id',
        'discount_percentage',
        'discounted_price',
        'start_time',
        'end_time',
        'stock_promo',
        'stock_sold',
        'is_active',
    ];

    protected $casts = [
        'discount_percentage' => 'float',
        'discounted_price' => 'float',
        'start_time' => 'datetime',
        'end_time' => 'datetime',
        'stock_promo' => 'integer',
        'stock_sold' => 'integer',
        'is_active' => 'boolean',
    ];

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    /**
     * Check if the flash sale is currently active.
     */
    public function getIsOngoingAttribute(): bool
    {
        $now = now();
        return $this->is_active 
            && $this->start_time <= $now 
            && $this->end_time >= $now
            && ($this->stock_promo - $this->stock_sold) > 0;
    }

    /**
     * Remaining stock for this flash sale promo.
     */
    public function getStockRemainingAttribute(): int
    {
        return max(0, $this->stock_promo - $this->stock_sold);
    }

    /**
     * Sold percentage.
     */
    public function getSoldPercentageAttribute(): int
    {
        if ($this->stock_promo <= 0) {
            return 100;
        }
        return (int) min(100, round(($this->stock_sold / $this->stock_promo) * 100));
    }
}
