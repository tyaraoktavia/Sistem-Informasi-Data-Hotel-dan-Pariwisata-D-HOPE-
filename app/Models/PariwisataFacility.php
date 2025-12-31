<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PariwisataFacility extends Model
{
    use HasFactory;

    protected $fillable = [
        'pariwisata_id',
        'name',
        'icon',
    ];

    public function pariwisata()
    {
        return $this->belongsTo(Pariwisata::class);
    }
}
