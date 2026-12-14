<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\WorkshopController;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;

Route::get('/', [WorkshopController::class, 'publicIndex'])->name('home');

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware('auth')->prefix('admin')->group(function () {
    Route::get('/dashboard', [WorkshopController::class, 'index'])->name('admin.dashboard');
    Route::get('/workshops/create', [WorkshopController::class, 'create'])->name('workshops.create');
    Route::post('/workshops', [WorkshopController::class, 'store'])->name('workshops.store');
    Route::get('/workshops/{id}/edit', [WorkshopController::class, 'edit'])->name('workshops.edit');
    Route::put('/workshops/{id}', [WorkshopController::class, 'update'])->name('workshops.update');
    Route::delete('/workshops/{id}', [WorkshopController::class, 'destroy'])->name('workshops.destroy');
    Route::get('/workshops/export-pdf', [WorkshopController::class, 'exportPdf'])->name('workshops.pdf');
});


Route::get('/fix-db', function () {
    DB::statement('ALTER TABLE workshops MODIFY gambar LONGTEXT');
    return 'Berhasil! Silakan kembali ke halaman login dan upload ulang gambar Anda.';
});
