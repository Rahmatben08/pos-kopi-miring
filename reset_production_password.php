<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

$user = \App\Models\User::where('email', 'produksi@kopimiring.id')->first();

if ($user) {
    $user->password = bcrypt('password');
    $user->save();
    echo "Password updated for: " . $user->email . "\n";
    echo "Role: " . $user->role->value . "\n";
} else {
    echo "User not found\n";
}
