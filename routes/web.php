<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ApplicationController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\ContactController;

Route::get('/', function () {
    return view('index');
});

Route::get('/contact', [ContactController::class, 'index']);
Route::post('/contact', [ContactController::class, 'store']);

Route::middleware('auth')->group(function() {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/applications', [ApplicationController::class, 'index']);
    Route::get('/applications/create', [ApplicationController::class, 'create']);
    Route::post('/applications/create', [ApplicationController::class, 'store']);
    Route::post('/applications/{id}/review', [ApplicationController::class, 'storeReview']);
});

Route::middleware('guest')->group(function() {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister']);
    Route::post('/register', [AuthController::class, 'register']);
});

Route::middleware('checkRole')->group(function() {
    Route::patch('/applications/{id}', [ApplicationController::class, 'update']);
    Route::get('/admin', [AdminController::class, 'index']);
});