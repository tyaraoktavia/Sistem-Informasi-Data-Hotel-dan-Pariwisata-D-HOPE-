<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $fillable = [
        'username',
        'name',
        'email',
        'password',
        'phone',
        'role',
        'is_active',
        'hotel_id',
        'pariwisata_id',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'is_active' => 'boolean',
    ];

    // Relationships
    public function hotel()
    {
        return $this->belongsTo(Hotel::class);
    }

    public function pariwisata()
    {
        return $this->belongsTo(Pariwisata::class);
    }

    // Helper methods untuk cek role
    public function isSuperAdmin()
    {
        return $this->role === 'super_admin';
    }

    public function isHotelAdmin()
    {
        return $this->role === 'hotel_admin';
    }

    public function isPariwisataAdmin()
    {
        return $this->role === 'pariwisata_admin';
    }

    // Scope untuk filter berdasarkan role
    public function scopeSuperAdmins($query)
    {
        return $query->where('role', 'super_admin');
    }

    public function scopeHotelAdmins($query)
    {
        return $query->where('role', 'hotel_admin');
    }

    public function scopePariwisataAdmins($query)
    {
        return $query->where('role', 'pariwisata_admin');
    }
}
