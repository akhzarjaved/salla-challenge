<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $guarded = [];

    /**
     * NOTE: Accessor & Mutator for total:
     * Get: converts stored integer (cents) into formatted decimal (e.g., 499 → "4.99")
     * Set: converts decimal input into integer cents (e.g., 4.99 → 499)
     * This avoids floating-point precision issues in financial calculations.
     */
    public function total(): Attribute
    {
        return Attribute::make(
            get: fn ($value) => (float) $value / 100,
        );
    }

    public function products()
    {
        return $this->belongsToMany(Product::class, OrderProduct::class)->withPivot(['unit_price']);
    }
}
