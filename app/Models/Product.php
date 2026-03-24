<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $guarded = [];

    public function vendor()
    {
        return $this->belongsTo(Vendor::class);
    }

    /**
     * NOTE: Accessor & Mutator for price:
     * Get: converts stored integer (cents) into formatted decimal (e.g., 499 → "4.99")
     * Set: converts decimal input into integer cents (e.g., 4.99 → 499)
     * This avoids floating-point precision issues in financial calculations.
     */
    public function price(): Attribute
    {
        return Attribute::make(
            get: fn ($value) => (float) $value / 100,
            set: fn ($value) => (int) ($value * 100),
        );
    }

    /**
     * NOTE: Accessor for computed field:
     * This combines the product name and vendor name into a single string.
     */
    public function computed(): Attribute
    {
        return Attribute::make(
            get: fn ($value, $attributes) => strtoupper($this->name) . ' - ' . ($this->vendor?->name ?? ''),
        );
    }
}
