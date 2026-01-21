<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\EvaluationController;
use App\Http\Controllers\BadanPublikController;
use App\Http\Controllers\AuthController;

// --- RUTE LOGIN (Tanpa Login) ---
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// --- RUTE UTAMA (Butuh Login) ---
Route::middleware(['auth'])->group(function () {
    
    // Redirect Halaman Utama ke Dashboard
    Route::redirect('/', '/admin/dashboard');

    // ---------------------------------------------------------
    // 1. GRUP ADMIN (Prefix /admin)
    // ---------------------------------------------------------
    Route::prefix('/admin')->name('admin.')->group(function () {
        
        // Dashboard Admin
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

        // --- Sub-Grup Evaluasi (Prefix /admin/evaluasi) ---
        Route::prefix('/evaluasi')->name('evaluasi.')->group(function () {
            Route::get('/', [EvaluationController::class, 'index'])->name('index');
            Route::get('/{id}', [EvaluationController::class, 'show'])->name('show');
            
            // Perbaikan ini (Ganti 'name()' dengan 'update')
            Route::post('/update/{id}', [EvaluationController::class, 'updateVerification'])->name('update');
            Route::post('/reject/{id}', [EvaluationController::class, 'rejectVerification'])->name('reject');
            Route::post('/finalize/{id}', [EvaluationController::class, 'finalizeScore'])->name('finalize');
        });

    }); // Penutup Grup Admin

    // ---------------------------------------------------------
    // 2. GRUP BADAN PUBLIK (Prefix /bp)
    // ---------------------------------------------------------
    Route::prefix('/bp')->name('bp.')->group(function () {
        Route::get('/dashboard', [BadanPublikController::class, 'index'])->name('dashboard');
        Route::get('/kuesioner', [BadanPublikController::class, 'kuesioner'])->name('kuesioner');
        Route::post('/submit', [BadanPublikController::class, 'submit'])->name('submit');
    });

}); // Penutup Grup Auth Middleware