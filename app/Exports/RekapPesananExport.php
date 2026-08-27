<?php

namespace App\Exports;

use App\Models\PreOrder; // Sesuaikan dengan model data Rekap Anda
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;

class RekapPesananExport implements FromCollection, WithHeadings, WithMapping, ShouldAutoSize
{
   // 1. Buat variabel untuk menampung bulan dan tahun
    protected $bulan;
    protected $tahun;

    // 2. Buat fungsi construct untuk menerima data dari controller
    public function __construct($bulan = null, $tahun = null)
    {
        $this->bulan = $bulan;
        $this->tahun = $tahun;
    }

    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection(): Collection
    {
        $query = PreOrder::query();

        // 3. Logika filternya: Jika ada filter bulan, maka saring datanya!
       if ($this->bulan) {
            $query->whereMonth('tanggal_terima', $this->bulan);
        }

        if ($this->tahun) {
            $query->whereYear('tanggal_terima', $this->tahun);
        }

        return $query->latest()->get();
    }
    public function headings(): array
    {
        return [
            'NO',
            'KODE ORDER',
            'NAMA KONSUMEN',
            'JENIS PRODUK',
            'JUMLAH (Pcs)',
            'KETERANGAN SIZE',
            'STATUS PESANAN',
            'TANGGAL TERIMA',
            'TENGGAT WAKTU (DEADLINE)',
        ];
    }

    /**
     * Memetakan data dari database ke masing-masing kolom Excel
     */
    private $rowNumber = 0;

    public function map($pesanan): array
    {
        return [
            ++$this->rowNumber,
            $pesanan->kode_order,
            $pesanan->nama_konsumen,
            $pesanan->nama_barang,
            $pesanan->jumlah_barang,
            // Mengubah format baris baru HTML (<br> dsb) menjadi teks Excel biasa
            strip_tags(str_replace(['<br />', '<br>', '<br/>'], "\n", $pesanan->keterangan_size ?? '-')),
            $pesanan->status_order,
            \Carbon\Carbon::parse($pesanan->tanggal_terima)->format('d-m-Y'),
            \Carbon\Carbon::parse($pesanan->deadline)->format('d-m-Y'),
        ];
    }
}
