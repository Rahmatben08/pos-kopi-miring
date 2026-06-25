<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

$users = \App\Models\User::all();
foreach ($users as $u) {
    $u->password = bcrypt('password');
    $u->save();
    echo $u->id . ' | ' . $u->name . ' | ' . $u->email . ' | password reset to: password' . PHP_EOL;
}
