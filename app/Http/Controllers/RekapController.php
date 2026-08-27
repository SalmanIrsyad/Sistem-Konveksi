<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\PreOrder;
use App\Exports\RekapPesananExport;
use App\Exports\RekapPembelianExport;
use Maatwebsite\Excel\Facades\Excel;
use Carbon\Carbon;

class RekapController extends Controller
{
    public function index(Request $request)
    {
        // Menangkap input bulan dari form (Format dari HTML type="month" adalah YYYY-MM)
        $filterBulan = $request->input('bulan');

        $query = PreOrder::query();

        // Jika user memilih bulan, lakukan filter data
        if ($filterBulan) {
            $parts = explode('-', $filterBulan); // Pecah jadi [0 => Tahun, 1 => Bulan]
            if (count($parts) == 2) {
                $query->whereYear('tanggal_terima', $parts[0])
                      ->whereMonth('tanggal_terima', $parts[1]);
            }
        } else {
            // Opsional: Jika tidak ada filter, tampilkan data bulan ini secara default
            $query->whereYear('tanggal_terima', Carbon::now()->year)
                  ->whereMonth('tanggal_terima', Carbon::now()->month);
        }

        $pesanan = $query->latest()->get();

        return view('rekap.index', compact('pesanan', 'filterBulan'));
    }

     public function pembelian(Request $request)
    {
        $filterBulan = $request->input('bulan');

        $query = \App\Models\Pembelian::query(); // Pastikan panggil model Pembelian

        if ($filterBulan) {
            $parts = explode('-', $filterBulan);
            if (count($parts) == 2) {
                // Filter berdasarkan kolom created_at
                $query->whereYear('created_at', $parts[0])
                      ->whereMonth('created_at', $parts[1]);
            }
        } else {
            // Default: Tampilkan bulan ini
            $query->whereYear('created_at', \Carbon\Carbon::now()->year)
                  ->whereMonth('created_at', \Carbon\Carbon::now()->month);
        }

        $pembelians = $query->latest()->get();

        return view('rekap.pembelian', compact('pembelians', 'filterBulan'));
    }

   public function exportExcel(Request $request)
    {
        $bulanInput = $request->bulan; // Menangkap parameter dari URL
        $bulan = null;
        $tahun = null;

        if ($bulanInput) {
            // Cek apakah formatnya YYYY-MM (misal dari input type="month" seperti "2026-08")
            if (str_contains($bulanInput, '-')) {
                $bulan = date('m', strtotime($bulanInput)); // Mengambil angka 08
                $tahun = date('Y', strtotime($bulanInput)); // Mengambil angka 2026
            } else {
                // Jika formatnya murni angka bulan saja (misal "08")
                $bulan = $bulanInput;
                $tahun = $request->tahun ?? date('Y');
            }
        }

        return Excel::download(new RekapPesananExport($bulan, $tahun), 'Laporan_Rekap_Pesanan.xlsx');
    }

    public function exportPembelianExcel(Request $request)
    {
        $bulanInput = $request->bulan; // Menangkap parameter dari URL form filter Anda
        $bulan = null;
        $tahun = null;

        if ($bulanInput) {
            // Cek apakah format input menggunakan tahun-bulan (misal: 2026-08)
            if (str_contains($bulanInput, '-')) {
                $bulan = date('m', strtotime($bulanInput));
                $tahun = date('Y', strtotime($bulanInput));
            } else {
                // Jika hanya angka bulan (misal: 08)
                $bulan = $bulanInput;
                $tahun = $request->tahun ?? date('Y');
            }
        }

        // Kirim $bulan dan $tahun ke class Export
        return Excel::download(new RekapPembelianExport($bulan, $tahun), 'Laporan_Rekap_Pembelian.xlsx');
    }

}
