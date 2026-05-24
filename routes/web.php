<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DictionaryController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\WordController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// ==========================================
// 1. PUBLIC ROUTES (Halaman Depan)
// ==========================================
Route::get('/', [DictionaryController::class, 'index'])->name('home');
Route::get('/word/{id}', [DictionaryController::class, 'show'])->name('dictionary.show');

// ==========================================
// 2. ADMIN ROUTES (Dashboard & Kelola Data)
// ==========================================
Route::middleware(['auth', 'verified'])->prefix('admin')->name('admin.')->group(function () {
    
    // Dashboard Admin
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    // CRUD Kosakata
    Route::post('words/import', [WordController::class, 'import'])->name('words.import');
    Route::delete('words/destroy-all', [WordController::class, 'destroyAll'])->name('words.destroyAll');
    Route::resource('words', WordController::class);
});

// ==========================================
// 3. PROFILE ROUTES (BAGIAN INI YANG HILANG)
// ==========================================
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// ==========================================
// 4. AUTH ROUTES (Login, Register, Logout)
// ==========================================
require __DIR__.'/auth.php';