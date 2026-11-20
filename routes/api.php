<?php

use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\PortfolioController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::middleware('throttle:portfolio-api')->group(function () {
    Route::get('projects', [PortfolioController::class, 'projects']);
    Route::get('categories', [CategoryController::class, 'index']);
    
});

