<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HealthController;
use App\Http\Controllers\Api\Agent\HeartbeatController;
use App\Http\Controllers\Api\Agent\MetricsController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::get('/health', HealthController::class);

Route::middleware('agent')->group(function () {
    Route::post('/agent/heartbeat', HeartbeatController::class);
    Route::post('/agent/metrics', MetricsController::class);
});



