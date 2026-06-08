<?php

use App\Http\Controllers\Api\HealthController;
use App\Http\Controllers\Api\TenantCurrentController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function (): void {
    Route::get('/health', HealthController::class);

    Route::middleware('tenant')->group(function (): void {
        Route::get('/tenant/current', TenantCurrentController::class);
    });
});
