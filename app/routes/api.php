<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\WebhookController;

Route::post('/webhook/timer/start', [WebhookController::class, 'start']);
Route::post('/webhook/timer/pause', [WebhookController::class, 'pause']);
Route::post('/webhook/timer/resume', [WebhookController::class, 'resume']);
Route::post('/webhook/timer/stop', [WebhookController::class, 'stop']);

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');
