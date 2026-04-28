<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ContactController;

// ================= AUTH =================
Route::get('/', [AuthController::class, 'showLogin']);
Route::post('/login', [AuthController::class, 'login']);

Route::get('/register', [AuthController::class, 'showRegister']);
Route::post('/register', [AuthController::class, 'register']);

Route::get('/logout', [AuthController::class, 'logout']);

// ================= CONTACT =================
Route::middleware('auth')->group(function () {

    Route::get('/welcome', [ContactController::class, 'index']);

    Route::post('/contact', [ContactController::class, 'store']);

    Route::get('/contact/delete/{id}', [ContactController::class, 'destroy']);

    Route::get('/contact/edit/{id}', [ContactController::class, 'edit']);

    Route::post('/contact/update/{id}', [ContactController::class, 'update']);

    // Tambahkan route dengan method DELETE
Route::delete('/contact/delete/{id}', [ContactController::class, 'destroy'])->name('contact.destroy');

// Atau jika pakai resource controller:
Route::resource('contact', ContactController::class);

    });