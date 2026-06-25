<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

$user = \App\Models\User::where('email', 'manager@kopimiring.id')->first();
if ($user) {
    echo "User found: " . $user->name . "\n";
    echo "Role class: " . get_class($user->role) . "\n";
    echo "Role value: " . $user->role->value . "\n";
    echo "isManager(): " . ($user->isManager() ? 'true' : 'false') . "\n";
    echo "isAdmin(): " . ($user->isAdmin() ? 'true' : 'false') . "\n";
} else {
    echo "User not found\n";
}
