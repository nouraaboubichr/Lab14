<?php

use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

Route::get('health', fn () => ['status' => 'ok']);
Route::apiResource('products', ProductController::class)->only(['index', 'show', 'store']);
