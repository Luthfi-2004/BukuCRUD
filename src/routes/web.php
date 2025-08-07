<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BookController;
use App\Http\Controllers\DashboardController;

// Dashboard route
Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

// Resource routes untuk Books CRUD
Route::resource('books', BookController::class);