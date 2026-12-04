<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ApplicationController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\ContactController;


Route::view('/', 'index');
Route::view('/contact', 'contact');
Route::post('/contact', [ContactController::class, 'store']);

Route::middleware('auth')->group(function() {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/applications', [ApplicationController::class, 'index']);
    Route::get('/applications/create', [ApplicationController::class, 'create']);
    Route::post('/applications/create', [ApplicationController::class, 'store']);
    Route::post('/applications/{id}/review', [ApplicationController::class, 'storeReview']);
    Route::post('/applications/{id}/editReview', [ApplicationController::class, 'editReview']);
    Route::post('/applications/{id}/delete', [ApplicationController::class, 'delete']);
    Route::get('/applications/{id}/edit', [ApplicationController::class, 'showEdit']);
    Route::patch('/applications/{id}/edit', [ApplicationController::class, 'edit']);
});

Route::middleware('guest')->group(function() {
    Route::view('/login', 'auth.login')->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::view('/register', 'auth.register');
    // Route::post('/register', [AuthController::class, 'register']);
});

Route::middleware('СheckRole')->group(function() {
    Route::patch('/applications/{id}', [ApplicationController::class, 'update']);
    Route::get('/admin', [AdminController::class, 'index']);
    Route::get('/appeals', [AdminController::class, 'appealsIndex']);
    Route::get('/users', [AdminController::class, 'allUsers']);
    Route::delete('/users/{id}/delete', [AdminController::class, 'deleteUser']);
    Route::patch('/users/{id}/restore', [AdminController::class, 'restoreUser']);
    Route::patch('/applications/{id}/reject', [AdminController::class, 'rejectApp']);
    Route::patch('/applications/{id}/restore', [AdminController::class, 'restoreApp']);
});