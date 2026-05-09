<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'title', 'slug', 'description', 'address', 'district', 'city',
    'price', 'property_type', 'bedrooms', 'bathrooms', 'carports',
    'land_area', 'building_area', 'image', 'image_2', 'image_3',
    'eco_badge', 'is_new_launch', 'is_featured',
    'agent_name', 'agent_title', 'status',
])]
class Property extends Model
{
    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'is_new_launch' => 'boolean',
            'is_featured' => 'boolean',
        ];
    }

    /**
     * Get the formatted price in IDR.
     */
    public function getFormattedPriceAttribute(): string
    {
        return 'Rp ' . number_format($this->price, 0, ',', '.');
    }

    /**
     * Scope for available properties only.
     */
    public function scopeAvailable($query)
    {
        return $query->where('status', 'available');
    }

    /**
     * Scope for filtering by property type.
     */
    public function scopeOfType($query, string $type)
    {
        return $query->where('property_type', $type);
    }

    /**
     * Scope for filtering by district.
     */
    public function scopeInDistrict($query, string $district)
    {
        return $query->where('district', $district);
    }
}
