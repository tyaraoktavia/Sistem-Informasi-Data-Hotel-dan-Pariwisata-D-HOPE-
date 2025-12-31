<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Cviebrock\EloquentSluggable\Sluggable;

class Pariwisata extends Model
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
        'ticket_price',
        'is_active',
        'created_by',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'latitude' => 'decimal:8',
        'longitude' => 'decimal:8',
        'ticket_price' => 'decimal:2',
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
        return $this->hasMany(PariwisataImage::class)->orderBy('order');
    }

    public function primaryImage()
    {
        return $this->hasOne(PariwisataImage::class)->where('is_primary', true);
    }

    public function facilities()
    {
        return $this->hasMany(PariwisataFacility::class);
    }

    public function reviews()
    {
        return $this->morphMany(Review::class, 'reviewable');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function admins()
    {
        return $this->hasMany(User::class);
    }

    // Helper methods
    public function getFormattedTicketPriceAttribute()
    {
        if (!$this->ticket_price) return 'Gratis';
        return 'Rp ' . number_format($this->ticket_price, 0, ',', '.');
    }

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
}
