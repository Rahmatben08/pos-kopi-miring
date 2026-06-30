<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\ProductImage;
use App\Models\SellerProfile;
use App\Models\Sale;
use App\Models\ProductReturn;
use App\Models\Payment;
use App\Models\Notification;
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

        $seller2 = User::create([
            'name' => 'Kopi Gandaria',
            'email' => 'kopigandaria@kopimiring.id',
            'password' => Hash::make('password'),
            'role' => 'seller',
            'status' => 'active',
        ]);

        $produksi = User::create([
            'name' => 'Tim Produksi',
            'email' => 'produksi@kopimiring.id',
            'password' => Hash::make('password'),
            'role' => 'produksi',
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

        SellerProfile::create([
            'user_id' => $seller2->id,
            'store_name' => 'Kopi Gandaria',
            'address' => 'Jl. Gandaria Raya No. 15, Kebayoran Baru',
            'city' => 'Jakarta',
            'whatsapp' => '081345678901',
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
                    ['weight_grams' => 100, 'hpp' => 35000, 'selling_price' => 55000, 'stock_quantity' => 200, 'created_at' => now(), 'updated_at' => now()],
                    ['weight_grams' => 250, 'hpp' => 75000, 'selling_price' => 120000, 'stock_quantity' => 150, 'created_at' => now(), 'updated_at' => now()],
                    ['weight_grams' => 500, 'hpp' => 140000, 'selling_price' => 220000, 'stock_quantity' => 100, 'created_at' => now(), 'updated_at' => now()],
                ],
                'images' => [['path' => 'products/placeholder.jpg', 'is_primary' => true]],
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
                    ['weight_grams' => 100, 'hpp' => 32000, 'selling_price' => 50000, 'stock_quantity' => 180, 'created_at' => now(), 'updated_at' => now()],
                    ['weight_grams' => 250, 'hpp' => 70000, 'selling_price' => 110000, 'stock_quantity' => 120, 'created_at' => now(), 'updated_at' => now()],
                ],
                'images' => [['path' => 'products/placeholder.jpg', 'is_primary' => true]],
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
                    ['weight_grams' => 250, 'hpp' => 45000, 'selling_price' => 75000, 'stock_quantity' => 300, 'created_at' => now(), 'updated_at' => now()],
                    ['weight_grams' => 500, 'hpp' => 85000, 'selling_price' => 140000, 'stock_quantity' => 200, 'created_at' => now(), 'updated_at' => now()],
                ],
                'images' => [['path' => 'products/placeholder.jpg', 'is_primary' => true]],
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
                    ['weight_grams' => 250, 'hpp' => 50000, 'selling_price' => 85000, 'stock_quantity' => 250, 'created_at' => now(), 'updated_at' => now()],
                    ['weight_grams' => 500, 'hpp' => 95000, 'selling_price' => 160000, 'stock_quantity' => 150, 'created_at' => now(), 'updated_at' => now()],
                ],
                'images' => [['path' => 'products/placeholder.jpg', 'is_primary' => true]],
            ],
            [
                'sku' => 'KOP-AR-003',
                'name' => 'Kopi Arabika Flores Bajawa',
                'category' => 'arabika',
                'origin' => 'Flores, NTT',
                'description' => 'Kopi Flores dengan rasa fruity dan floral yang khas.',
                'roast_level' => 'light',
                'is_active' => true,
                'variants' => [
                    ['weight_grams' => 100, 'hpp' => 38000, 'selling_price' => 60000, 'stock_quantity' => 160, 'created_at' => now(), 'updated_at' => now()],
                    ['weight_grams' => 250, 'hpp' => 80000, 'selling_price' => 130000, 'stock_quantity' => 100, 'created_at' => now(), 'updated_at' => now()],
                ],
                'images' => [['path' => 'products/placeholder.jpg', 'is_primary' => true]],
            ],
            [
                'sku' => 'KOP-RB-002',
                'name' => 'Kopi Robusta Temanggung',
                'category' => 'robusta',
                'origin' => 'Temanggung, Jawa Tengah',
                'description' => 'Kopi robusta lokal dengan rasa earthy dan chocolate.',
                'roast_level' => 'medium_dark',
                'is_active' => true,
                'variants' => [
                    ['weight_grams' => 250, 'hpp' => 40000, 'selling_price' => 65000, 'stock_quantity' => 280, 'created_at' => now(), 'updated_at' => now()],
                    ['weight_grams' => 500, 'hpp' => 75000, 'selling_price' => 120000, 'stock_quantity' => 180, 'created_at' => now(), 'updated_at' => now()],
                ],
                'images' => [['path' => 'products/placeholder.jpg', 'is_primary' => true]],
            ],
        ];

        foreach ($products as $productData) {
            $variants = $productData['variants'];
            $images = $productData['images'] ?? [];
            unset($productData['variants'], $productData['images']);

            $product = Product::create($productData);

            foreach ($variants as $variant) {
                $product->variants()->create($variant);
            }

            foreach ($images as $image) {
                $product->images()->create($image);
            }
        }

        $arabikaGayo = Product::where('sku', 'KOP-AR-001')->first();
        $toraja = Product::where('sku', 'KOP-AR-002')->first();
        $robusta = Product::where('sku', 'KOP-RB-001')->first();
        $blend = Product::where('sku', 'KOP-BL-001')->first();

        $sales = [
            ['seller_id' => $seller->id, 'variant_id' => $arabikaGayo->variants()->where('weight_grams', 250)->first()->id, 'quantity' => 10, 'total_price' => 1200000, 'sale_date' => now()->subDays(5), 'status' => 'paid', 'created_at' => now()->subDays(5), 'updated_at' => now()->subDays(5)],
            ['seller_id' => $seller->id, 'variant_id' => $toraja->variants()->where('weight_grams', 250)->first()->id, 'quantity' => 5, 'total_price' => 550000, 'sale_date' => now()->subDays(3), 'status' => 'paid', 'created_at' => now()->subDays(3), 'updated_at' => now()->subDays(3)],
            ['seller_id' => $seller->id, 'variant_id' => $robusta->variants()->where('weight_grams', 500)->first()->id, 'quantity' => 8, 'total_price' => 1120000, 'sale_date' => now()->subDays(1), 'status' => 'recorded', 'created_at' => now()->subDays(1), 'updated_at' => now()->subDays(1)],
            ['seller_id' => $seller2->id, 'variant_id' => $blend->variants()->where('weight_grams', 250)->first()->id, 'quantity' => 15, 'total_price' => 1275000, 'sale_date' => now()->subDays(4), 'status' => 'paid', 'created_at' => now()->subDays(4), 'updated_at' => now()->subDays(4)],
            ['seller_id' => $seller2->id, 'variant_id' => $arabikaGayo->variants()->where('weight_grams', 100)->first()->id, 'quantity' => 20, 'total_price' => 1100000, 'sale_date' => now()->subDays(2), 'status' => 'recorded', 'created_at' => now()->subDays(2), 'updated_at' => now()->subDays(2)],
        ];

        foreach ($sales as $saleData) {
            $sale = Sale::create([
                'seller_id' => $saleData['seller_id'],
                'total_price' => $saleData['total_price'],
                'sale_date' => $saleData['sale_date'],
                'status' => $saleData['status'],
                'created_at' => $saleData['created_at'],
                'updated_at' => $saleData['updated_at'],
            ]);

            \App\Models\SaleDetail::create([
                'sale_id' => $sale->id,
                'variant_id' => $saleData['variant_id'],
                'quantity' => $saleData['quantity'],
                'subtotal' => $saleData['total_price'],
            ]);
        }

        ProductReturn::create([
            'seller_id' => $seller->id,
            'variant_id' => $arabikaGayo->variants()->where('weight_grams', 250)->first()->id,
            'quantity' => 2,
            'reason' => 'Kopi tidak sesuai pesanan, terlalu pahit',
            'status' => 'pending',
            'created_at' => now()->subDay(),
            'updated_at' => now()->subDay(),
        ]);

        Payment::create([
            'seller_id' => $seller->id,
            'amount' => 2000000,
            'due_date' => now()->addDays(7),
            'status' => 'unpaid',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        Payment::create([
            'seller_id' => $seller2->id,
            'amount' => 1500000,
            'due_date' => now()->subDays(3),
            'status' => 'overdue',
            'created_at' => now()->subDays(10),
            'updated_at' => now()->subDays(10),
        ]);

        Notification::create([
            'id' => \Illuminate\Support\Str::uuid(),
            'user_id' => $superAdmin->id,
            'type' => 'sale_verification',
            'title' => 'Penjualan Baru Perlu Diverifikasi',
            'message' => 'Toko Kopi Nusantara mengajukan penjualan baru senilai Rp 1.120.000',
            'is_read' => false,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        Notification::create([
            'id' => \Illuminate\Support\Str::uuid(),
            'user_id' => $superAdmin->id,
            'type' => 'return_request',
            'title' => 'Retur Barang Masuk',
            'message' => 'Toko Kopi Nusantara mengajukan retur 2 unit Kopi Arabika Gayo 250g',
            'is_read' => false,
            'created_at' => now()->subDay(),
            'updated_at' => now()->subDay(),
        ]);
    }
}
