<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LoyaltyController;
use App\Http\Controllers\ShipmentController;
use App\Http\Controllers\ProjectController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/loyalty', [LoyaltyController::class, 'index']);
Route::get('/shipment', [ShipmentController::class, 'index']);
Route::get('/project', [ProjectController::class, 'index']);
