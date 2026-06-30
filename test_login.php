<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

$request = \Illuminate\Http\Request::create('/login', 'POST', [
    'email' => 'admin@kopimiring.id',
    'password' => 'password',
    'role' => 'admin'
]);

$response = app()->handle($request);
echo "Status: " . $response->getStatusCode() . "\n";
echo "Location: " . $response->headers->get('Location') . "\n";
if ($response->getStatusCode() >= 400) {
    echo "Content: " . $response->getContent() . "\n";
}
