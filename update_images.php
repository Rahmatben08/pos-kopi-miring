<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

// Alter column to TEXT to support URLs
DB::statement('ALTER TABLE product_images MODIFY path TEXT');
echo "Column altered to TEXT\n";

$images = [
    1 => 'https://lh3.googleusercontent.com/aida-public/AB6AXuAVnxQV00fIY0Etxsp1vnEgaQDt80Qvv8VSDgh-NeL6TK8L0lkZjVEeAgmT6zTyqesqJDgstVLFzxAu7WUVd7sAw94ApafyQ0Hk97DCZvuygW7_ZdcaLxvlK7oi3AYsWhkEL1IuWmF6DHEbWfGUgDpEL70AGum0yJW5UKUY8ZeZSo3w1XCy_kTj_sFCBJvKjrZfBx_qSAVWMReq6KCiYB_VxX4NpJEd2MV5fHpvu-umPRspeuvcIY29DUBWnFI_qggjd4ebPfPK5eE',
    2 => 'https://lh3.googleusercontent.com/aida-public/AB6AXuBuLEbuZ5MdLblenp6kUASQKiOHkJ6JrN2bR3jnYVkV_BeVlzpu58FHIwbFetP-mSzg5Ss7d6zFyFUZadAChR4WOCmErLhPjzJqYvfobR5AV2o-cS5FbieXfsDK1iNaiu7I9Qvh8nKEnQjJL4LZOkv6HT_ghcELiv-_h8VTuos7lN85J2GbXm2FbrBvbLV1UH4Y0iizB_17uLmPbatjpmDJo1erxv9Yvohup_qiHmvdM-p7fnAhTj8M_yK7hI69bkSvEIH7oI7kO6k',
    3 => 'https://lh3.googleusercontent.com/aida-public/AB6AXuAAnJQnPGp5NEVZtNnNbS5Athxeh6SVC9lzP-BXnrwe_VVDsb74ZX9XXbOEnbrTDD6AeLqMgSYK6KxX9NfwvYd0-vBnvOnJRoYuEctm1qgJ7ztCxxJJMxbzDn0Ec4xS-XDRMyVw_-_sfW3YVoBbd1uh11-TpwXNV2ZfZ7smF3sUX4hQS972TPZEl7-f2Pi5IEnAbu3ZcfA6sQ0gUuI-0BpB57Li5jXcjxya5i2OXoxljQfawYiuyWzoMAgkq8ktvRqBkTuxCGSkBbM',
    4 => 'https://lh3.googleusercontent.com/aida-public/AB6AXuDpSmTUvmire2KB2O8Bn7p1IQDu5kvJA-2o198DPoPZrvAsWc38AwtoQLTTCAM0Iy7IMkLHMwU2Lq7fXfXGG5VK6D9cnE-VL9L1jtpju6EDLcF9zz3HF_O8fFVIJ92FpyE1SGRVQOi-J1AxmlgbZBu0Dy2IINgtSwZwvDd1YGSe3mnjJrU-UV5NY1GWBu9j6h49jjVZakvsivkoRdszdov2VdeTEf6fIpx0ifOvQqt93x1NF0zvz41tI4-FTqz_fHpOBilhAKLWrSY',
    5 => 'https://lh3.googleusercontent.com/aida-public/AB6AXuC5eINB487GA_k81AkThK0YTsth2K-pRskKRqaHCRyRknRHErTOauCV6FXdULYZ_aJhyXJ0M4zVx6imTiXXCR_EqEIK9w3O_hVfuAn5mqBFacCg-hYoovXuG78yH5B3dcPHvQJTty6EFjgIbfsPNa3PdfB_9j0WePbNy6nW4gFXaUpBAE-pOwZo9K2Gt34ZOH3ELEBx--e1jMPftBFte7jD8xFuUSdREgqw3rVS2xyp7hMDXQUE01qst8ByJnyiUCqjuE1a9ZcdQb4',
    6 => 'https://lh3.googleusercontent.com/aida-public/AB6AXuAP_4heEw6i3WZqyGoN1-_Qb9Pp85hgT4yHxfH5TdVceQAh4fuvuTpRSR06zM2zzjLxyVJV7kjt0rduQsrqidLfkYgnUHczYA0mmI57U3YcSF994xhrayPCjYOLnjqslPQ43V2Fd8jmxONgQke4zKtMF51J3wGb8I1Bq-nlM3rtGS-ptO5y-NbMCKB78GeB_1VVEhSK9gSecaJpoJ7mMOMZ_KnS0vTwqf2c_eYXtjR_AmCYMuj_XQaHQzD08CoqPrDJzVHyDGA3Aig',
];

foreach ($images as $id => $url) {
    DB::table('product_images')->where('id', $id)->update(['path' => $url]);
    echo "Updated image ID {$id}\n";
}

echo "Done!\n";
