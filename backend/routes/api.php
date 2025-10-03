<?php

use App\Http\Controllers\API\AuthController;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ResidentController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
| These routes are loaded by the RouteServiceProvider within a group 
| assigned the "api" middleware group. 
| Authentication is handled via Laravel Sanctum.
*/

// --------------------
// Public Routes
// --------------------
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// --------------------
// Protected Routes (Require Bearer Token)
// --------------------
Route::middleware(['auth:sanctum'])->group(function () {

    // Current logged-in user details
    Route::get('/me', [UserController::class, 'meDetails']);

    // Logout
    Route::post('/logout', [AuthController::class, 'logout']);

    // Tasks (example resource routes)
    Route::resource('task', TaskController::class);

    // Residents CRUD
    Route::get('/residents', [ResidentController::class, 'index']);     // List all residents
    Route::post('/residents', [ResidentController::class, 'store']);    // Add new resident
    Route::get('/residents/{id}', [ResidentController::class, 'show']); // Get single resident
    Route::put('/residents/{id}', [ResidentController::class, 'update']); // Update resident
    Route::delete('/residents/{id}', [ResidentController::class, 'destroy']); // Delete resident
});
