<?php

namespace App\Exports;

use App\Models\Pembelian; // Sesuaikan dengan model Pembelian Anda
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;

class RekapPembelianExport implements FromCollection, WithHeadings, WithMapping, ShouldAutoSize
{
    // 1. Siapkan variabel bulan dan tahun
    protected $bulan;
    protected $tahun;

    // 2. Buat construct untuk menerima data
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
        $query = Pembelian::query();

        // 3. Saring datanya sesuai bulan dan tahun
        if ($this->bulan) {
            // PASTIKAN: Jika kolom di tabel Anda bukan 'tanggal_pembelian',
            // silakan ganti menjadi 'created_at' atau nama kolom yang sesuai.
            $query->whereMonth('created_at', $this->bulan);
        }

        if ($this->tahun) {
            $query->whereYear('created_at', $this->tahun);
        }

        return $query->latest()->get();
    }
    public function headings(): array
    {
        return [
            'NO',
            'NAMA BARANG / MATERIAL',
            'JUMLAH',
            'SATUAN',
            'TOTAL HARGA (Rp)',
            'TANGGAL PEMBELIAN',
            'KETERANGAN',
        ];
    }

    /**
     * Memetakan data dari database ke masing-masing kolom Excel
     */
    private $rowNumber = 0;

    public function map($pembelian): array
    {
        return [
            ++$this->rowNumber,
            $pembelian->nama_barang,
            $pembelian->jumlah,
            $pembelian->satuan,
            $pembelian->subtotal, // Sesuaikan dengan nama kolom harga di database Anda
            \Carbon\Carbon::parse($pembelian->created_at)->format('d-m-Y'), // Sesuaikan nama kolom tanggal
            $pembelian->keterangan ?? '-',
        ];
    }
}
