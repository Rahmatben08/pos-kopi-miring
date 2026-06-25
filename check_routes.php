<?php
require 'vendor/autoload.php';
$app = require 'bootstrap/app.php';
$app->boot();
$routes = app()->make('Illuminate\Routing\Router')->getRoutes();
foreach ($routes as $route) {
    if ($route->uri() === '/') {
        echo $route->getName() . ' => ' . $route->getActionName() . PHP_EOL;
    }
}
