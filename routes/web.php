<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\BarangController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\TransaksiController;
use App\Http\Controllers\ApiController;
use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect('/login');
});

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth'])
    ->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// ============ ROUTE UNTUK SEMUA USER (READ) ============
Route::middleware(['auth'])->group(function () { 
    // Barang - semua user bisa lihat
    Route::get('/barang', [BarangController::class, 'index'])->name('barang.index');
    Route::get('/barang-data', [BarangController::class, 'getData'])->name('barang.data');
    Route::get('/barang/search', [BarangController::class, 'search'])->name('barang.search');
    
    // Kategori - semua user bisa lihat
    Route::get('/kategori', [KategoriController::class, 'index'])->name('kategori.index');
    
    // Supplier - semua user bisa lihat
    Route::get('/supplier', [SupplierController::class, 'index'])->name('supplier.index');
    
    // Transaksi - semua user bisa lihat
    Route::get('/transaksi/masuk', [TransaksiController::class, 'masuk'])->name('transaksi.masuk');
    Route::get('/transaksi/keluar', [TransaksiController::class, 'keluar'])->name('transaksi.keluar');
    
    // API Public
    Route::get('/api/public', [ApiController::class, 'publicPage'])->name('api.public');
});

// ============ ROUTE UNTUK ADMIN (WRITE - FULL AKSES) ============
Route::middleware(['auth', 'role:admin'])->group(function () {
    // Barang CRUD
    Route::post('/ajax/barang', [BarangController::class, 'ajaxStore'])->name('ajax.barang.store');
    Route::post('/ajax/barang/update/{id}', [BarangController::class, 'ajaxUpdate'])->name('ajax.barang.update');
    Route::post('/ajax/barang/{id}/delete', [BarangController::class, 'ajaxDelete'])->name('ajax.barang.delete');
    Route::get('/barang/{id}/edit', [BarangController::class, 'edit'])->name('barang.edit');
    
    // Kategori API
    Route::get('/api/kategori', [KategoriController::class, 'getData']);
    Route::post('/api/kategori', [KategoriController::class, 'store']);
    Route::delete('/api/kategori/{id}', [KategoriController::class, 'destroy']);
    
    // Supplier API
    Route::get('/api/supplier', [SupplierController::class, 'getData']);
    Route::post('/api/supplier', [SupplierController::class, 'store']);
    Route::delete('/api/supplier/{id}', [SupplierController::class, 'destroy']);
    
    // Transaksi API
    Route::get('/api/transaksi', [TransaksiController::class, 'getData']);
    Route::post('/api/transaksi', [TransaksiController::class, 'store']);
    Route::get('/api/barang-list', [TransaksiController::class, 'getBarang']);
});

// ============ ROUTE KHUSUS PEMBELI ============
Route::middleware(['auth', 'role:pembeli'])->group(function () {
    Route::post('/api/pembeli/beli', [TransaksiController::class, 'beli'])->name('pembeli.beli');
});

// ============ API ROUTES ============
Route::middleware(['auth'])->group(function () {
    Route::get('/api/dashboard/stats', [ApiController::class, 'stats']);
    Route::get('/api/barang/stok-menipis', [ApiController::class, 'stokMenipis']);
    Route::get('/api/barang/chart', [ApiController::class, 'chart']);
    Route::get('/api/kurs-dollar', [ApiController::class, 'kursDollar']);
    Route::get('/api/emas', [ApiController::class, 'emas']);
});

require __DIR__.'/auth.php';