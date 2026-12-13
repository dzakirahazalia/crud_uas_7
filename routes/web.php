<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TempatKulinerController;
use App\Http\Controllers\AdminAuthController;
use App\Http\Controllers\TentangController;

// ==========================================
// HALAMAN PUBLIK (TANPA LOGIN)
// ==========================================

Route::view('/', 'index')->name('home');

// Halaman Tentang
Route::get('/about', [
    TentangController::class,
    'show'
])->name('about');

Route::get('/kuliner', [
    TempatKulinerController::class,
    'publicIndex'
])->name('kuliner');

Route::get('/detail/{id}', [
    TempatKulinerController::class,
    'detail'
])->name('detail');

// ==========================================
// AUTENTIKASI ADMIN
// ==========================================

// Halaman login
Route::get('/login', [
    AdminAuthController::class,
    'showLogin'
])->name('login');

// Proses login
Route::post('/login', [
    AdminAuthController::class,
    'login'
])->name('login.process');

// Logout
Route::post('/logout', [
    AdminAuthController::class,
    'logout'
])->name('logout');

// ==========================================
// HALAMAN ADMIN (WAJIB LOGIN)
// ==========================================

Route::middleware('admin')->group(function () {

    // Dashboard admin
    Route::get('/admin/dashboard', [
        AdminAuthController::class,
        'dashboard'
    ])->name('admin.dashboard');

    // ======================================
    // KELOLA HALAMAN TENTANG
    // ======================================

    Route::get('/admin/tentang', [
        TentangController::class,
        'edit'
    ])->name('tentang.edit');

    Route::put('/admin/tentang', [
        TentangController::class,
        'update'
    ])->name('tentang.update');

    // ======================================
    // EXPORT PDF TEMPAT KULINER
    // ======================================

    Route::get('/admin/tempat-kuliner/pdf', [
        TempatKulinerController::class,
        'pdf'
    ])->name('tempat-kuliner.pdf');

    // ======================================
    // CRUD TEMPAT KULINER
    // ======================================

    Route::resource(
        '/admin/tempat-kuliner',
        TempatKulinerController::class
    )->names('tempat-kuliner');

});