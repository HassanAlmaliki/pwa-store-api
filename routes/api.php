<?php

use App\Http\Controllers\Api\V1\AuthController;
use App\Http\Controllers\Api\V1\CategoryController;
use App\Http\Controllers\Api\V1\PwaController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->middleware('throttle:api')->group(function (): void {
    // Auth routes
    Route::prefix('auth')->group(function (): void {
        Route::post('register', [AuthController::class, 'register'])
            ->withoutMiddleware('throttle:api')
            ->middleware('throttle:register');

        Route::post('login', [AuthController::class, 'login'])
            ->withoutMiddleware('throttle:api')
            ->middleware('throttle:login');

        Route::middleware('auth:sanctum')->group(function (): void {
            Route::get('me', [AuthController::class, 'me']);
            Route::post('logout', [AuthController::class, 'logout']);
        });
    });

    // Public routes (No authentication required)
    Route::get('pwas', [PwaController::class, 'index']);
    Route::get('pwas/{slug}', [PwaController::class, 'show']);
    Route::get('pwas/{slug}/reviews', [PwaController::class, 'reviews']);

    Route::get('categories', [CategoryController::class, 'index']);
});
