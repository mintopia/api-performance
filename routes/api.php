<?php

use App\Http\Middleware\ContextMiddleware;
use Illuminate\Support\Facades\Route;

Route::prefix('platform1')->middleware(ContextMiddleware::class)->group(function () {
    require(__DIR__ . '/api.platform1.php');
});
