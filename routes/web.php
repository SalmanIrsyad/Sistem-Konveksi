<?php

use App\Http\Controllers\CuttingController;
use App\Http\Controllers\FinishingController;
use App\Http\Controllers\JahitController;
use App\Http\Controllers\PembelianController;
use App\Http\Controllers\PreOrderController;
use App\Http\Controllers\RekapController;
use App\Http\Controllers\StokController;
use App\Models\Cutting;
use App\Models\Finishing;
use App\Models\Jahit;
use App\Models\PreOrder;
use App\Models\Stok;
use Carbon\Carbon;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Arahkan URL utama '/' langsung ke halaman login
Route::get('/', function () {
    return redirect('/login');
});

// SEMUA RUTE DI BAWAH INI WAJIB LOGIN
Route::middleware(['auth'])->group(function () {

    // 1. Dashboard Utama
    Route::get('/dashboard', function () {

        // Total semua pesanan yang masuk
        $preorders = PreOrder::count();

        // Hitung sisa antrean
        $cuttingSudahDijahit = Jahit::pluck('produksi_cutting_id')->toArray();
        $cutting = Cutting::whereNotIn('id', $cuttingSudahDijahit)->count();

        $jahitSudahDiFinishing = Finishing::pluck('produksi_jahit_id')->toArray();
        $jahit = Jahit::whereNotIn('id', $jahitSudahDiFinishing)->count();

        $finishing = Finishing::count();

        // Ambil 5 data pesanan terbaru yang berstatus "Selesai"
        $pesananSelesai = PreOrder::where('status_order', 'Selesai')
            ->orderBy('updated_at', 'desc')
            ->take(5)
            ->get();

       // Ambil maksimal 5 data stok yang habis
        $stokHabis = \App\Models\Stok::where('stok_akhir', '<=', 0)
            ->take(5)
            ->get();

        $totalSelesai = PreOrder::where('status_order', 'Selesai')->count();

        $tahunIni = date('Y');
        $pesananPerBulan = \App\Models\PreOrder::selectRaw('MONTH(created_at) as bulan, COUNT(*) as total')
            ->whereYear('created_at', $tahunIni)
            ->groupBy('bulan')
            ->pluck('total', 'bulan')
            ->toArray();

        // Susun data menjadi array urut dari Jan (1) sampai Des (12)
        $grafikData = [];
        for ($i = 1; $i <= 12; $i++) {
            $grafikData[] = $pesananPerBulan[$i] ?? 0; // Jika tidak ada pesanan, isi dengan 0
        }

        // Lempar semua datanya ke view
        return view('dashboard', compact('preorders', 'cutting', 'jahit', 'finishing', 'pesananSelesai', 'totalSelesai', 'stokHabis', 'grafikData'));

    })->name('dashboard');

    // 2. Manajemen Pesanan
    Route::resource('preorders', PreOrderController::class);
    Route::get('/pesanan/export-semua', [PreOrderController::class, 'exportSemuaExcel'])->name('pesanan.export_semua');

    // 3. Alur Produksi
    Route::resource('cutting', CuttingController::class);
    Route::resource('jahit', JahitController::class);
    Route::resource('finishing', FinishingController::class);
    Route::resource('stok', StokController::class);

    // 4. Gudang & Keuangan (Pembelian)
    Route::resource('pembelian', PembelianController::class)->except(['show']);
    Route::get('/pembelian/export-semua', [PembelianController::class, 'exportSemuaExcel'])->name('pembelian.export_semua');

    // 5. Rekap Laporan
    Route::get('/rekap_pesanan', [RekapController::class, 'index'])->name('rekap.index');
    Route::get('/rekap_pembelian', [RekapController::class, 'pembelian'])->name('rekap.pembelian');
    Route::get('/rekap/export-pesanan', [RekapController::class, 'exportExcel'])->name('rekap.export_excel');
    Route::get('/rekap/export-pembelian', [RekapController::class, 'exportPembelianExcel'])->name('rekap.export_pembelian_excel');

});

// Memanggil rute otentikasi bawaan Breeze (Login, Logout, Register)
require __DIR__.'/auth.php';
