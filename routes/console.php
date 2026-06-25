<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Artisan;

Route::get('/artisan/{command}', function ($command) {
    $allowed = ['migrate', 'migrate:fresh', 'db:seed', 'storage:link', 'cache:clear', 'config:clear', 'route:clear', 'view:clear'];
    if (! in_array($command, $allowed)) {
        abort(403);
    }
    Artisan::call($command);
    return Artisan::output();
})->middleware('auth');
