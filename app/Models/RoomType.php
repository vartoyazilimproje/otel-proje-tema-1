<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class RoomType extends Model
{
    use HasFactory;

    protected $fillable = [
        'slug',
        'name',
        'subtitle',
        'description',
        'long_description',
        'price_per_night',
        'tax_fee',
        'size_sqm',
        'bed_type',
        'view_type',
        'capacity_adults',
        'capacity_children',
        'hero_image_url',
        'card_image_url',
        'gallery_images',
        'sort_order',
        'is_featured',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'gallery_images' => 'array',
            'is_featured' => 'boolean',
            'is_active' => 'boolean',
            'price_per_night' => 'integer',
            'tax_fee' => 'integer',
            'size_sqm' => 'integer',
            'capacity_adults' => 'integer',
            'capacity_children' => 'integer',
        ];
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function amenities(): BelongsToMany
    {
        return $this->belongsToMany(Amenity::class)->withTimestamps();
    }

    public function roomNumbers(): HasMany
    {
        return $this->hasMany(RoomNumber::class);
    }

    public function reservations(): HasMany
    {
        return $this->hasMany(Reservation::class);
    }

    public function availableRoomNumbers()
    {
        return $this->roomNumbers()->where('is_available', true)->orderBy('number');
    }

    public function formattedPrice(): string
    {
        return '₺'.number_format($this->price_per_night, 0, ',', '.');
    }
}
