<?php

use App\Http\Controllers\LoyaltyController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\ShipmentController;

Route::post('/calculate-loyalty', [LoyaltyController::class, 'calculateLoyalty']);
Route::post('/calculate-budget', [ProjectController::class, 'calculateTotalBudget']);
Route::post('/calculate-shipment', [ShipmentController::class, 'calculateGrandTotal']);
