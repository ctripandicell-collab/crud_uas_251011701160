<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\HewanController;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;

// ===== Publik (tanpa login) =====
Route::get('/', [HomeController::class, 'index'])->name('home');

// Fallback penyajian file upload saat symlink public/storage belum dibuat (mis. di cloud deploy)
Route::get('/storage/{path}', function (string $path) {
    abort_if(str_contains($path, '..') || ! Storage::disk('public')->exists($path), 404);
    return response()->file(Storage::disk('public')->path($path));
})->where('path', '.*');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.process');
});

// ===== Backend (wajib login) =====
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Harus di atas resource agar tidak bentrok dengan hewan/{hewan}
    Route::get('/hewan/export-pdf', [HewanController::class, 'exportPdf'])->name('hewan.pdf');
    Route::resource('hewan', HewanController::class);
});
