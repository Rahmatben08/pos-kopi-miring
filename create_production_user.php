<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

$user = \App\Models\User::create([
    'name' => 'Tim Produksi',
    'email' => 'produksi@kopimiring.id',
    'password' => bcrypt('password'),
    'role' => \App\Enums\UserRole::Produksi,
    'status' => \App\Enums\UserStatus::Active,
    'email_verified_at' => now(),
]);

echo "User created: " . $user->email . " with role: " . $user->role->value . "\n";
