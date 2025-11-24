<?php

use App\Http\Controllers\StaticPagesController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\TaskController;

Route::get('/', [StaticPagesController::class, 'home'])->name('home');

// Authentication routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'show'])->name('login.show');
    Route::post('/login', [LoginController::class, 'login'])->name('login.perform');
});

Route::get('/logout', [LoginController::class, 'logout'])->middleware('auth')->name('logout');

// Tasks CRUD
Route::resource('tasks', TaskController::class);

Route::fallback(function () {
    return response()->view('notfound', [], 404);
});
