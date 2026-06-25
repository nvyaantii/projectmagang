<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\LaporanController;
use Illuminate\Support\Facades\Route;

// 🏠 HALAMAN HOME
Route::get('/', function () {
    return view('home');
})->name('home');

// 🔄 Redirect dashboard ke home
Route::get('/dashboard', function () {
    return redirect('/');
})->middleware(['auth', 'verified'])->name('dashboard');

// 🔐 WAJIB LOGIN
Route::middleware('auth')->group(function () {

    // 📋 FORM LAPORAN
    Route::get('/lapor', [LaporanController::class, 'create'])->name('lapor');
    Route::post('/lapor', [LaporanController::class, 'store']);

    // 📜 HISTORI LAPORAN
    Route::get('/histori-laporan', [LaporanController::class, 'histori'])
        ->name('histori.laporan');

    // 👤 PROFILE
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// 🔑 LOGIN & REGISTER
require __DIR__.'/auth.php';