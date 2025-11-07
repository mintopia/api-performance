<?php

use App\Http\Controllers\Api\Platform1\WidgetController;
use Illuminate\Support\Facades\Route;

Route::apiResource('widgets', WidgetController::class)->only(['index']);
