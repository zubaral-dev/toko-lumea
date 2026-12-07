<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SavedCombination extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'name',
        'product_ids',
        'total_price',
    ];

    protected $casts = [
        'product_ids' => 'array',
        'total_price' => 'float',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get product models corresponding to product_ids.
     */
    public function getProductsAttribute()
    {
        if (empty($this->product_ids)) {
            return collect();
        }
        return Product::whereIn('id', $this->product_ids)->get();
    }
}
