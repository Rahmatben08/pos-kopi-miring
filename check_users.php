<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

$users = \App\Models\User::all();
foreach ($users as $u) {
    echo $u->id . ' | ' . $u->name . ' | ' . $u->email . ' | role: ' . $u->role->value . ' | pwd_empty: ' . (empty($u->password) ? 'YES' : 'NO') . ' | pwd_len: ' . strlen($u->password) . PHP_EOL;
}
