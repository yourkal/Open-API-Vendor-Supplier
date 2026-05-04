<?php
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\VendorController;

// Auth Route
Route::post('/login', [AuthController::class, 'login']);

// Protected Routes (Butuh Bearer Token)[cite: 1]
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/vendor/po', [VendorController::class, 'getPo']);
    Route::post('/vendor/booking', [VendorController::class, 'storeBooking']);
});