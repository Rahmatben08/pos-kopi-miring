<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'status',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
        'role' => \App\Enums\UserRole::class,
        'status' => \App\Enums\UserStatus::class,
    ];

    public function sellerProfile()
    {
        return $this->hasOne(SellerProfile::class);
    }

    public function sales(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(Sale::class, 'seller_id');
    }

    public function isAdmin(): bool
    {
        return in_array($this->role, [\App\Enums\UserRole::SuperAdmin, \App\Enums\UserRole::Admin]);
    }

    public function isSuperAdmin(): bool
    {
        return $this->role === \App\Enums\UserRole::SuperAdmin;
    }

    public function isSeller(): bool
    {
        return $this->role === \App\Enums\UserRole::Seller;
    }

    public function isManager(): bool
    {
        return $this->role === \App\Enums\UserRole::Manager;
    }

    public function isProduksi(): bool
    {
        return $this->role === \App\Enums\UserRole::Produksi;
    }
}
