<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\MahasiswaController;
use App\Http\Controllers\Admin\JadwalController;
use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

// ==========================================
// GROUP ROUTE UNTUK MAHASISWA
// ==========================================
Route::middleware(['auth', 'role:mahasiswa'])->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard'); // View bawaan Breeze (untuk Mahasiswa)
    })->name('dashboard');

    // CRUD Profil Sendiri (Gunakan bawaan Breeze)
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    
    // Lihat Jadwal (Nanti arahkan ke Controller Jadwal)
    Route::get('/jadwal', [JadwalController::class, 'index'])->name('mahasiswa.jadwal');
});

// ==========================================
// GROUP ROUTE UNTUK ADMIN (Pakai Prefix 'admin')
// ==========================================
Route::middleware(['auth', 'role:admin'])->prefix('admin')->group(function () {
    Route::get('/dashboard', function(){
        return view('admin.dashboard');
    })->name('admin.dashboard');

    // CRUD Mahasiswa & Jadwal (Resource)
    Route::resource('mahasiswa', MahasiswaController::class);    
    Route::resource('jadwal', JadwalController::class);
});

require __DIR__.'/auth.php';
