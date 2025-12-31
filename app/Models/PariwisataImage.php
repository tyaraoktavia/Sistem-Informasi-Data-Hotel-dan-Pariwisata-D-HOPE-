<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class PariwisataImage extends Model
{
    use HasFactory;

    protected $fillable = [
        'pariwisata_id',
        'image_path',
        'is_primary',
        'order',
    ];

    protected $casts = [
        'is_primary' => 'boolean',
    ];

    public function pariwisata()
    {
        return $this->belongsTo(Pariwisata::class);
    }

    public function getImageUrlAttribute()
    {
        return Storage::url($this->image_path);
    }

    protected static function boot()
    {
        parent::boot();

        static::deleting(function ($image) {
            Storage::disk('public')->delete($image->image_path);
        });
    }
}
