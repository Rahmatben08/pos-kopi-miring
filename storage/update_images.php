<?php

$products = App\Models\Product::all();
foreach($products as $p) {
    $imgName = match($p->name) {
        'Kopi Arabika Gayo Premium' => 'kopi_arabika_gayo.jpg',
        'Kopi Arabika Toraja' => 'kopi_arabika_toraja.jpg',
        'Kopi Robusta Lampung' => 'kopi_robusta_lampung.jpg',
        'Blend Espresso Nusantara' => 'blend_espresso_nusantara.jpg',
        'Kopi Arabika Flores Bajawa' => 'kopi_arabika_flores.jpg',
        'Kopi Robusta Temanggung' => 'kopi_robusta_temanggung.jpg',
        default => 'kopi_arabika_generic.jpg'
    };
    
    $img = App\Models\ProductImage::where('product_id', $p->id)->first();
    if ($img) {
        $img->update(['path' => 'products/' . $imgName]);
    } else {
        App\Models\ProductImage::create([
            'product_id' => $p->id,
            'path' => 'products/' . $imgName,
            'is_primary' => true
        ]);
    }
    echo $p->name . ' -> products/' . $imgName . PHP_EOL;
}
