<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProfileController; // <--- PENTING: Jangan lupa import ini
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\OrderController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// 1. Halaman Depan (Katalog Menu)
Route::get('/', [HomeController::class, 'index'])->name('home');

// 2. Dashboard User (HANYA untuk role 'user' - mahasiswa)
Route::middleware(['auth', 'verified', 'role:user'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
});

// 3. Route Profile (untuk SEMUA role yang sudah login)
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// 4. Cart & Checkout (HANYA untuk role 'user' - mahasiswa)
// Admin/Canteen/Courier TIDAK BOLEH akses cart
Route::middleware(['auth', 'role:user'])->group(function () {
    Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
    Route::get('/add-to-cart/{id}', [CartController::class, 'addToCart'])->name('cart.add');
    Route::delete('/remove-from-cart', [CartController::class, 'remove'])->name('cart.remove');
    Route::patch('/update-cart', [CartController::class, 'update'])->name('cart.update');
    Route::get('/checkout', [OrderController::class, 'create'])->name('checkout.create');
    Route::post('/checkout', [OrderController::class, 'store'])->name('checkout.store');
});

// 4. Route Autentikasi Bawaan (Login, Register, Logout)
require __DIR__.'/auth.php';