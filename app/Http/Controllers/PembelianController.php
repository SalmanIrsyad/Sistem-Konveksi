<?php

namespace App\Http\Controllers;

use App\Models\Pembelian;
use App\Models\Stok;
use App\Exports\RekapPembelianExport;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Http\Request;

class PembelianController extends Controller
{
    // READ: Menampilkan daftar riwayat pembelian
    public function index(Request $request)
    {
        $pembelians = Pembelian::latest()->get();

        $query = Pembelian::query();

        // 1. Logika Search (Pencarian Nama Barang)
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where('nama_barang', 'like', "%{$search}%");
        }

        // 2. Logika Pagination (Tampilkan 10 data per halaman)
        $pembelians = $query->latest()->paginate(10)->withQueryString();

        return view('pembelian.index', compact('pembelians'));
    }

    // CREATE: Menampilkan form tambah pembelian
    public function create()
    {
        return view('pembelian.create');
    }

    // STORE: Menyimpan data ke database dan menghitung subtotal otomatis
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_barang' => 'required|string|max:255',
            'jumlah'      => 'required|numeric|min:0.1',
            'satuan'      => 'required|string|max:50',
            'harga'       => 'required|numeric|min:0',
        ]);

        $validated['subtotal'] = $validated['jumlah'] * $validated['harga'];

        // 1. Simpan data ke riwayat pembelian
        Pembelian::create($validated);

        // 2. OTOMATISASI STOK: Cek apakah barang sudah ada di gudang
        $stok = Stok::where('nama_barang', $validated['nama_barang'])->first();

        if ($stok) {
            // Jika sudah ada, tambahkan stok_masuk dan stok_akhir
            $stok->stok_masuk += $validated['jumlah'];
            $stok->stok_akhir += $validated['jumlah'];
            $stok->save();
        } else {
            // Jika barang baru, buat data stok baru
            Stok::create([
                'nama_barang'   => $validated['nama_barang'],
                'satuan'        => $validated['satuan'],
                'stok_masuk'    => $validated['jumlah'],
                'stok_terpakai' => 0,
                'stok_akhir'    => $validated['jumlah'],
            ]);
        }

        return redirect()->route('pembelian.index')
                         ->with('success', 'Data pembelian dicatat dan Stok Gudang otomatis bertambah!');
    }
    // EDIT: Menampilkan form edit pembelian
    public function edit(Pembelian $pembelian)
    {
        return view('pembelian.edit', compact('pembelian'));
    }

    // UPDATE: Menyimpan perubahan dan menghitung ulang subtotal
    public function update(Request $request, Pembelian $pembelian)
    {
        $validated = $request->validate([
            'nama_barang' => 'required|string|max:255',
            'jumlah'      => 'required|numeric|min:0.1',
            'satuan'      => 'required|string|max:50',
            'harga'       => 'required|numeric|min:0',
        ]);

        // HITUNG ULANG SUBTOTAL jika jumlah atau harga diubah
        $validated['subtotal'] = $validated['jumlah'] * $validated['harga'];

        $pembelian->update($validated);

        return redirect()->route('pembelian.index')
                         ->with('success', 'Data pembelian berhasil diperbarui!');
    }

    public function show($id)
    {
        // Cari data pembelian berdasarkan ID
        // Sesuaikan 'Pembelian' dengan nama model Anda yang sebenarnya
        $pembelian = Pembelian::findOrFail($id);

        // Kirim data tersebut ke halaman view detail
        // (Pastikan Anda sudah membuat file view: resources/views/pembelian/show.blade.php)
        return view('pembelian.show', compact('pembelian'));
    }

    // DESTROY: Menghapus data pembelian
    public function destroy(Pembelian $pembelian)
    {
        $pembelian->delete();
        return redirect()->route('pembelian.index')
                         ->with('success', 'Data pembelian berhasil dihapus.');
    }

    public function exportSemuaExcel()
    {
        return Excel::download(new RekapPembelianExport(), 'Master_Data_Semua_Pembelian.xlsx');
    }
}
