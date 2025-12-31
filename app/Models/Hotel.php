<?php

// ========================================
// File: app/Models/Hotel.php
// ========================================

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Cviebrock\EloquentSluggable\Sluggable;

class Hotel extends Model
{
    use HasFactory, Sluggable;

    protected $fillable = [
        'name',
        'slug',
        'description',
        'address',
        'latitude',
        'longitude',
        'phone',
        'email',
        'website',
        'facebook',
        'instagram',
        'twitter',
        'youtube',
        'is_active',
        'created_by',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'latitude' => 'decimal:8',
        'longitude' => 'decimal:8',
    ];

    public function sluggable(): array
    {
        return [
            'slug' => [
                'source' => 'name'
            ]
        ];
    }

    // Relationships
    public function images()
    {
        return $this->hasMany(HotelImage::class)->orderBy('order');
    }

    public function primaryImage()
    {
        return $this->hasOne(HotelImage::class)->where('is_primary', true);
    }

    public function roomTypes()
    {
        return $this->hasMany(HotelRoomType::class);
    }

    public function generalFacilities()
    {
        return $this->hasMany(HotelGeneralFacility::class);
    }

    public function roomFacilities()
    {
        return $this->hasMany(HotelRoomFacility::class);
    }

    public function reviews()
    {
        return $this->morphMany(Review::class, 'reviewable');
    }
    // public function reviews()
    // {
    //     return $this->hasMany(Review::class, 'reviewable_id')
    //         ->where('reviewable_type', 'hotel');
    // }


    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function admins()
    {
        return $this->hasMany(User::class);
    }

    // Helper methods
    public function getAverageRatingAttribute()
    {
        $reviews = $this->reviews;
        if ($reviews->count() === 0) return 0;

        $totalRating = $reviews->sum(function ($review) {
            return ($review->rating_pelayanan +
                $review->rating_fasilitas +
                $review->rating_aksesibilitas +
                $review->rating_kebersihan +
                $review->rating_keamanan) / 5;
        });

        return round($totalRating / $reviews->count(), 1);
    }

        // 🔢 Count review
        public function getReviewCountAttribute()
        {
            return $this->reviews()
                ->where('is_approved', true)
                ->count();
        }
        // 💵 Harga termurah dari semua tipe kamar
public function getMinPriceAttribute()
{
    return $this->roomTypes()->min('price') ?? 0;
}

// 💵 Harga termahal
public function getMaxPriceAttribute()
{
    return $this->roomTypes()->max('price') ?? 0;
}

// 💵 Semua harga (array)
public function getAllPricesAttribute()
{
    return $this->roomTypes()->pluck('price')->toArray();
}
}
