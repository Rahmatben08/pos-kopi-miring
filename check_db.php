<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

$images = DB::table('product_images')->get();
foreach($images as $img) {
    echo 'Product ID: ' . $img->product_id . ' | Path: ' . substr($img->path, 0, 80) . '...' . PHP_EOL;
}
