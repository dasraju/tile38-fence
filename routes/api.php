<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Tile38WebhookController;
use App\Http\Controllers\DriverLocationController;


Route::post('/tile38/webhook', [Tile38WebhookController::class, 'handle']);

Route::post('/drivers/{id}/location', [DriverLocationController::class, 'update']);
