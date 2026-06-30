<?php

namespace App\Enums;

enum UserRole: string
{
    case SuperAdmin = 'super_admin';
    case Admin = 'admin';
    case Manager = 'manager';
    case Seller = 'seller';
    case Produksi = 'produksi';

    public function label(): string
    {
        return match ($this) {
            self::SuperAdmin => 'Super Admin',
            self::Admin => 'Admin Operasional',
            self::Manager => 'Manajer',
            self::Seller => 'Seller',
            self::Produksi => 'Tim Produksi',
        };
    }
}
