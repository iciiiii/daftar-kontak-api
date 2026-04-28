<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ContactController;

// Public API Routes (tanpa login)
Route::post('/register', [AuthController::class, 'apiRegister']);
Route::post('/login', [AuthController::class, 'apiLogin']);

// Protected API Routes (JWT)
Route::middleware('auth:api')->group(function () {
    
    Route::post('/logout', [AuthController::class, 'apiLogout']);

    // Contact API Endpoints
    Route::get('/contacts', [ContactController::class, 'apiIndex']);
    Route::post('/contacts', [ContactController::class, 'apiStore']);
    Route::get('/contacts/{id}', [ContactController::class, 'apiShow']);
    Route::put('/contacts/{id}', [ContactController::class, 'apiUpdate']);
    Route::delete('/contacts/{id}', [ContactController::class, 'apiDestroy']);
});