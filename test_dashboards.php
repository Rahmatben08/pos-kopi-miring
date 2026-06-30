<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

function testRoute($role, $url) {
    echo "Testing $url for role $role...\n";
    $user = \App\Models\User::where('role', $role)->first();
    if (!$user) { echo "User with role $role not found.\n"; return; }
    
    $request = \Illuminate\Http\Request::create($url, 'GET');
    $request->setUserResolver(function() use ($user) { return $user; });
    \Illuminate\Support\Facades\Auth::login($user);
    
    try {
        $response = app()->handle($request);
        echo "Status: " . $response->getStatusCode() . "\n";
        if ($response->getStatusCode() == 500) {
            echo "Error 500 on $url\n";
            echo $response->getContent() . "\n";
        }
    } catch (\Exception $e) {
        echo "EXCEPTION on $url: " . $e->getMessage() . "\n";
        echo $e->getTraceAsString() . "\n";
    }
}

testRoute('super_admin', '/admin/dashboard');
testRoute('admin', '/admin/dashboard');
testRoute('manager', '/manager/dashboard');
testRoute('seller', '/seller/dashboard');
testRoute('produksi', '/production/dashboard');
testRoute('super_admin', '/admin/products');
testRoute('seller', '/seller/sales/create');
