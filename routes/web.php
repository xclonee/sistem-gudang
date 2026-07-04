<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('auth.login');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';

use App\Http\Controllers\SupplierController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\BarangController;
use App\Http\Controllers\BarangMasukController;
use App\Http\Controllers\BarangKeluarController;
use App\Http\Controllers\LaporanController;

Route ::middleware(['auth'])->group(function(){
    Route::resource('suppliers', SupplierController::class);
    Route::resource('customers', CustomerController::class);
    Route::resource('barangs', BarangController::class);
    Route::get('/barang-masuks-export', [BarangMasukController::class, 'export'])->name('barang-masuks.export');
    Route::resource('barang-masuks', BarangMasukController::class);
    Route::get('/barang-keluars-export', [BarangKeluarController::class, 'export'])->name('barang-keluars.export');
    Route::resource('barang-keluars', BarangKeluarController::class);
    Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan.index');
});