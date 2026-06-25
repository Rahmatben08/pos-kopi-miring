<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\SellerProfile;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $superAdmin = User::create([
            'name' => 'Super Admin',
            'email' => 'superadmin@kopimiring.id',
            'password' => Hash::make('password'),
            'role' => 'super_admin',
            'status' => 'active',
        ]);

        $admin = User::create([
            'name' => 'Admin Operasional',
            'email' => 'admin@kopimiring.id',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'status' => 'active',
        ]);

        $manager = User::create([
            'name' => 'Manajer Penjualan',
            'email' => 'manager@kopimiring.id',
            'password' => Hash::make('password'),
            'role' => 'manager',
            'status' => 'active',
        ]);

        $seller = User::create([
            'name' => 'Toko Kopi Nusantara',
            'email' => 'seller@kopimiring.id',
            'password' => Hash::make('password'),
            'role' => 'seller',
            'status' => 'active',
        ]);

        SellerProfile::create([
            'user_id' => $seller->id,
            'store_name' => 'Toko Kopi Nusantara',
            'address' => 'Jl. Kopi No. 42, Jakarta Selatan',
            'city' => 'Jakarta',
            'whatsapp' => '081234567890',
            'verified_at' => now(),
        ]);

        $products = [
            [
                'sku' => 'KOP-AR-001',
                'name' => 'Kopi Arabika Gayo Premium',
                'category' => 'arabika',
                'origin' => 'Gayo, Aceh',
                'description' => 'Kopi araseli dari dataran tinggi Gayo dengan cita rasa khas cokelat dan rempah.',
                'roast_level' => 'medium',
                'is_active' => true,
                'variants' => [
                    ['weight_grams' => 100, 'hpp' => 35000, 'selling_price' => 55000, 'stock_quantity' => 200],
                    ['weight_grams' => 250, 'hpp' => 75000, 'selling_price' => 120000, 'stock_quantity' => 150],
                    ['weight_grams' => 500, 'hpp' => 140000, 'selling_price' => 220000, 'stock_quantity' => 100],
                ],
            ],
            [
                'sku' => 'KOP-AR-002',
                'name' => 'Kopi Arabika Toraja',
                'category' => 'arabika',
                'origin' => 'Toraja, Sulawesi Selatan',
                'description' => 'Kopi Toraja dengan aroma rempah dan rasa earthy yang khas.',
                'roast_level' => 'medium_dark',
                'is_active' => true,
                'variants' => [
                    ['weight_grams' => 100, 'hpp' => 32000, 'selling_price' => 50000, 'stock_quantity' => 180],
                    ['weight_grams' => 250, 'hpp' => 70000, 'selling_price' => 110000, 'stock_quantity' => 120],
                ],
            ],
            [
                'sku' => 'KOP-RB-001',
                'name' => 'Kopi Robusta Lampung',
                'category' => 'robusta',
                'origin' => 'Lampung, Sumatera',
                'description' => 'Kopi robusta dengan rasa bold dan cocok untuk espresso.',
                'roast_level' => 'dark',
                'is_active' => true,
                'variants' => [
                    ['weight_grams' => 250, 'hpp' => 45000, 'selling_price' => 75000, 'stock_quantity' => 300],
                    ['weight_grams' => 500, 'hpp' => 85000, 'selling_price' => 140000, 'stock_quantity' => 200],
                ],
            ],
            [
                'sku' => 'KOP-BL-001',
                'name' => 'Blend Espresso Nusantara',
                'category' => 'blend',
                'origin' => 'Campuran',
                'description' => 'Perpaduan arabika dan robusta untuk espresso yang sempurna.',
                'roast_level' => 'dark',
                'is_active' => true,
                'variants' => [
                    ['weight_grams' => 250, 'hpp' => 50000, 'selling_price' => 85000, 'stock_quantity' => 250],
                    ['weight_grams' => 500, 'hpp' => 95000, 'selling_price' => 160000, 'stock_quantity' => 150],
                ],
            ],
        ];

        foreach ($products as $productData) {
            $variants = $productData['variants'];
            unset($productData['variants']);

            $product = Product::create($productData);

            foreach ($variants as $variant) {
                $product->variants()->create($variant);
            }
        }
    }
}
