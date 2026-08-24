<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BarangController;
use App\Http\Controllers\BarangKeluarController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LaporankeluarController;
use App\Http\Controllers\LaporanmasukController;
use App\Http\Controllers\StockBarangController;
use App\Http\Controllers\KasirController;
use App\Http\Controllers\PrediksiController;
use App\Http\Controllers\HistoriController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth'])->group(function () {
    Route::get('/histori', [HistoriController::class, 'index'])
        ->name('histori.index');
});

// Auth
Route::get('/', [AuthController::class, 'login']);
Route::post('/login', [AuthController::class, 'authenticate']);
Route::post('/logout', [AuthController::class, 'logout']);
Route::get('/akun', [\App\Http\Controllers\UserController::class, 'index'])->name('akun.index');
Route::post('/akun/update', [\App\Http\Controllers\UserController::class, 'update'])->name('akun.update');

Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/prediksi', [PrediksiController::class, 'index']);
    Route::post('/prediksi', [PrediksiController::class, 'hasil']);

    // Kelola Akun
    Route::get('/users/create', [UserController::class, 'create'])
        ->name('users.create');
    Route::get('/kelola-user', [UserController::class, 'kelolaUser'])
        ->name('kelola.user');
    Route::get('/users/{id}/edit', [UserController::class, 'edit'])
        ->name('users.edit');
    Route::post('/users/{id}/reset', [UserController::class, 'resetPassword'])
        ->name('users.reset');
    Route::delete('/users/{id}', [UserController::class, 'destroy'])
        ->name('users.destroy');
    Route::put('/users/{id}', [UserController::class, 'update'])
        ->name('users.update');
    Route::post('/update-profile', [UserController::class, 'updateProfile'])
        ->name('update.profile');
    Route::post('/users', [UserController::class, 'store'])
        ->name('user.store');

    // Stock Barang Tersedia
    Route::get('/stokbarang', [StockBarangController::class, 'index'])->name('stokbarang.index');
    Route::get('/stokbarang/create', [StockBarangController::class, 'create']);
    Route::get('/stokbarang/edit/{id}', [StockBarangController::class, 'edit']);
    Route::post('/stokbarang/store', [StockBarangController::class, 'store']);
    Route::put('/stokbarang/{id}', [StockBarangController::class, 'update'])->name('stokbarang.update');
    Route::delete('/stokbarang/{id}', [StockBarangController::class, 'destroy'])->name('stokbarang.destroy');

    // Barang Masuk
    Route::get('/barang', [BarangController::class, 'index'])->name('barang.index');
    Route::get('/barang/create', [BarangController::class, 'create']);
    Route::get('/barang/edit/{id}', [BarangController::class, 'edit']);
    Route::post('/barang/store', [BarangController::class, 'store']);
    Route::put('/barang/{id}', [BarangController::class, 'update'])->name('barang.update');
    Route::delete('/barang/{id}', [BarangController::class, 'destroy']);
    Route::delete('/barang/destroy-all', [BarangController::class, 'destroyAll'])->name('barang.destroyAll');

    // Barang Keluar
    Route::get('/barangkeluar', [BarangKeluarController::class, 'index'])->name('barangkeluar.index');
    Route::get('/barangkeluar/create', [BarangKeluarController::class, 'create'])->name('barangkeluar.create');
    Route::post('barangkeluar', [BarangKeluarController::class, 'store'])->name('barangkeluar.store');;
    Route::delete('/barangkeluar/{id}', [BarangKeluarController::class, 'destroy']);

    // Kategori
    Route::get('/categories', [CategoryController::class, 'index']);
    Route::get('/categories/create', [CategoryController::class, 'create']);
    Route::get('/categories/edit/{id}', [CategoryController::class, 'edit']);
    Route::post('/categories/store', [CategoryController::class, 'store']);
    Route::put('/categories/{id}', [CategoryController::class, 'update']);
    Route::delete('/categories/{id}', [CategoryController::class, 'destroy']);

    // Laporan Barang Masuk
    Route::get('/barangMasuk', [LaporanmasukController::class, 'barangmasuk']);
    Route::get('/barangMasuk/pdf', [LaporanmasukController::class, 'exportPdf']);
    Route::get('/barangMasuk/excel', [LaporanmasukController::class, 'exportExcel']);

    // Laporan Barang Keluar
    Route::get('/barangKeluar', [LaporankeluarController::class, 'barangkeluar']);
    Route::get('/barangKeluar/pdf', [LaporankeluarController::class, 'exportPdf']);
    Route::get('/barangKeluar/excel', [LaporankeluarController::class, 'exportExcel']);
});


Route::middleware(['auth', 'role:kasir'])->group(function () {
    Route::get('/kasir', [KasirController::class, 'index'])->name('kasir.index');
    Route::post('/kasir', [KasirController::class, 'store'])->name('kasir.store');
    Route::get('/kasir/struk/{id}', [KasirController::class, 'struk'])->name('kasir.struk');
});