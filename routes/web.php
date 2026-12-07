<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\ForgotPasswordController;
use App\Http\Controllers\ProdukController;
use App\Http\Controllers\PublicController;
use App\Http\Controllers\BarangMasukController;
use App\Http\Controllers\ModerasiUlasanController;
use App\Http\Controllers\PenjualanController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\ProfilTokoController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\OwnerProfileController;

// Halaman Publik
Route::get('/', [PublicController::class, 'index'])
    ->name('publik.index');
Route::get('/publik', [PublicController::class, 'index']);
Route::get('/katalog', [PublicController::class, 'katalog'])
    ->name('publik.katalog');

// Kirim Ulasan dari Halaman Publik (Rate-limited + Validasi + Sanitasi XSS)
Route::post('/kirim-ulasan', [ModerasiUlasanController::class, 'storePublicReview'])
    ->middleware('throttle:10,60')
    ->name('ulasan.kirim');

// Autentikasi & Lupa Sandi
Route::get('/login', [LoginController::class, 'index'])
    ->name('login');
Route::post('/login', [LoginController::class, 'login'])
    ->name('login.post');

Route::get('/forgot-password', [ForgotPasswordController::class, 'showForgotForm'])
    ->name('password.request');
Route::post('/forgot-password', [ForgotPasswordController::class, 'sendResetLink'])
    ->name('password.email');
Route::get('/reset-password', [ForgotPasswordController::class, 'showResetForm'])
    ->name('password.reset');
Route::post('/reset-password', [ForgotPasswordController::class, 'resetPassword'])
    ->name('password.update');

// Rute Internal Khusus Owner (Dilindungi RBAC, Session Timeout, & Verifikasi Status Aktif)
Route::middleware(['owner.auth'])->group(function () {
    // Dashboard Owner
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    // Profil Toko
    Route::get('/profil-toko', [ProfilTokoController::class, 'index'])
        ->name('profil-toko');
    Route::post('/profil-toko', [ProfilTokoController::class, 'update'])
        ->name('profil-toko.update');

    // Edit Profil Owner (Modal Global di Semua Halaman Owner)
    Route::get('/profil-owner', [OwnerProfileController::class, 'show'])
        ->name('owner.profile.show');
    Route::post('/profil-owner', [OwnerProfileController::class, 'update'])
        ->name('owner.profile.update');

    // Data Produk
    Route::get('/data-produk', [ProdukController::class, 'index'])
        ->name('produk.index');
    Route::post('/data-produk', [ProdukController::class, 'store']);
    Route::put('/data-produk/{id}', [ProdukController::class, 'update'])
        ->name('produk.update');
    Route::delete('/data-produk/{id}', [ProdukController::class, 'destroy'])
        ->name('produk.destroy');

    // Barang Masuk
    Route::get('/barang-masuk', [BarangMasukController::class, 'create'])
        ->name('barang-masuk.create');
    Route::post('/barang-masuk', [BarangMasukController::class, 'store'])
        ->name('barang-masuk.store');

    // Penjualan
    Route::get('/penjualan', [PenjualanController::class, 'index'])
        ->name('penjualan.index');
    Route::post('/penjualan', [PenjualanController::class, 'store'])
        ->name('penjualan.store');
    Route::get('/penjualan/baru', [PenjualanController::class, 'reset'])
        ->name('penjualan.reset');

    // Laporan Stok & Penjualan
    Route::get('/laporan', [LaporanController::class, 'index'])
        ->name('laporan.index');

    // Moderasi Ulasan & Rating
    Route::get('/moderasi-ulasan', [ModerasiUlasanController::class, 'index'])
        ->name('moderasi-ulasan');
    Route::post('/moderasi-ulasan/{id}/status', [ModerasiUlasanController::class, 'updateStatus'])
        ->name('moderasi-ulasan.status');
    Route::delete('/moderasi-ulasan/{id}', [ModerasiUlasanController::class, 'destroy'])
        ->name('moderasi-ulasan.destroy');
    Route::get('/api/ulasan/pending-notif', [ModerasiUlasanController::class, 'pendingNotification'])
        ->name('moderasi-ulasan.pending-notif');

    // Logout
    Route::post('/logout', [LoginController::class, 'logout'])
        ->name('logout');
});
