<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\WorkshopController;
use Illuminate\Support\Facades\Route;

// Halaman Depan (Publik - Tanpa Login)
Route::get('/', [WorkshopController::class, 'publicIndex'])->name('home');

// Autentikasi Login Manual
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Halaman Admin (Wajib Login)
Route::middleware('auth')->prefix('admin')->group(function () {
    Route::get('/dashboard', [WorkshopController::class, 'index'])->name('admin.dashboard');
    Route::get('/workshops/create', [WorkshopController::class, 'create'])->name('workshops.create');
    Route::post('/workshops', [WorkshopController::class, 'store'])->name('workshops.store');
    Route::get('/workshops/{id}/edit', [WorkshopController::class, 'edit'])->name('workshops.edit');
    Route::put('/workshops/{id}', [WorkshopController::class, 'update'])->name('workshops.update');
    Route::delete('/workshops/{id}', [WorkshopController::class, 'destroy'])->name('workshops.destroy');
    Route::get('/workshops/export-pdf', [WorkshopController::class, 'exportPdf'])->name('workshops.pdf');
});

// Jalur sementara untuk membuat akun admin & storage link di Wasmer
Route::get('/buat-admin', function () {
    \App\Models\User::firstOrCreate(
        ['username' => 'admin'],
        [
            'name' => 'Administrator',
            'password' => \Illuminate\Support\Facades\Hash::make('admin123'),
        ]
    );
    \Illuminate\Support\Facades\Artisan::call('storage:link');
    return 'Akun admin (admin / admin123) berhasil dibuat! Silakan kembali ke halaman /login.';
});

