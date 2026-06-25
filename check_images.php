<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

$images = DB::table('product_images')->get();
echo "Product Images in DB:\n";
foreach($images as $i) {
    echo "id:{$i->id} product_id:{$i->product_id} path:{$i->path} primary:{$i->is_primary}\n";
}

$products = DB::table('products')->get();
echo "\nProducts:\n";
foreach($products as $p) {
    echo "id:{$p->id} name:{$p->name}\n";
}
