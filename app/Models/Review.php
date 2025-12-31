<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Review extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    protected $casts = [
        'is_approved' => 'boolean',
    ];

    // Polymorphic relationship
    public function reviewable()
    {
        return $this->morphTo();
    }
    // public function hotel()
    // {
    //     return $this->belongsTo(Hotel::class, 'reviewable_id');
    // }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function hotel()
    {
        return $this->belongsTo(Hotel::class, 'reviewable_id')->where('reviewable_type', Hotel::class);
    }

    // Helper methods
    public function getAverageRatingAttribute()
    {
        return round(($this->rating_pelayanan +
            $this->rating_fasilitas +
            $this->rating_aksesibilitas +
            $this->rating_kebersihan +
            $this->rating_keamanan) / 5, 1);
    }
}
