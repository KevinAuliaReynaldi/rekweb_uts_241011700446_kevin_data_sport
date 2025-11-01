<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PageController;
use App\Http\Controllers\ProfileController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

// Public Routes - Bisa diakses tanpa login
Route::get('/', function () {
    return view('welcome');
});

// Authentication Routes (from Breeze) - Public
require __DIR__.'/auth.php';

// Protected Routes (require login)
Route::middleware(['auth', 'verified'])->group(function () {
    // Breeze Default Dashboard
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    // Product Page
    Route::get('/product', [PageController::class, 'product'])->name('product');
    
    // About Page  
    Route::get('/about', [PageController::class, 'about'])->name('about');
    
    // Profile Routes (from Breeze)
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});