<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DataIndikator extends Model
{
    use HasFactory;

    protected $fillable = [
        'jenis',
        'tahun',
        'bulan',
        'bintang',
        'non_bintang',
        'gabungan',
        'jumlah_wisnus',
    ];

    /**
     * Get the name of the month.
     */
    public function getNamaBulanAttribute()
    {
        return date('F', mktime(0, 0, 0, $this->bulan, 10));
    }
}
