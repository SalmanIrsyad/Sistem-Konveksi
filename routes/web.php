<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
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

Route::middleware('auth')->group(function () {
    
    // Pindahkan SEMUA rute sistem Anda ke dalam sini
    Route::resource('pesanan', \App\Http\Controllers\PreOrderController::class);
    Route::resource('pembelian', \App\Http\Controllers\PembelianController::class);
    
    // Rute Master Export
    Route::get('/pesanan/export-semua', [\App\Http\Controllers\PreOrderController::class, 'exportSemuaExcel'])->name('pesanan.export_semua');
    Route::get('/pembelian/export-semua', [\App\Http\Controllers\PembelianController::class, 'exportSemuaExcel'])->name('pembelian.export_semua');
    
    // Rute Rekap (Bulan)
    Route::get('/rekap-pesanan', [\App\Http\Controllers\RekapController::class, 'index'])->name('rekap.index');
    // ... dan rute-rute lainnya ...

});
