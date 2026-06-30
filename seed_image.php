<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$product = App\Models\Product::first();
if ($product) {
    App\Models\ProductImage::firstOrCreate([
        'product_id' => $product->id,
        'path' => 'products/coffee_bag_arabica.png',
        'is_primary' => true
    ]);
    echo "Image seeded to product ID {$product->id}\n";
} else {
    echo "No product found\n";
}
