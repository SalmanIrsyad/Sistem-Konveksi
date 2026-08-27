<?php

namespace App\Http\Controllers;

use App\Models\Cutting;
use App\Models\PreOrder;
use App\Models\Jahit;
use App\Models\Stok;
use App\Models\PemakaianBahan;
use Illuminate\Http\Request;

class CuttingController extends Controller
{
    public function index(Request $request)
    {
        // 2. Ambil semua ID cutting yang sudah ditarik ke tahap Jahit
        $cuttingSudahDijahit = Jahit::pluck('produksi_cutting_id')->toArray();

        // 3. Hanya tampilkan data cutting yang ID-nya BELUM ADA di tahap Jahit
        $cuttings = Cutting::with(['preorder'])
                           ->whereNotIn('id', $cuttingSudahDijahit)
                           ->latest()
                           ->get();

        // Panggil model Cutting beserta relasinya (preorder)
        $query = Cutting::with('preorder');

        // Logika Search (Pencarian Nama Operator atau Kode Order/Konsumen dari relasi)
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where('nama_operator', 'like', "%{$search}%")
                  ->orWhereHas('preorder', function($q) use ($search) {
                      $q->where('kode_order', 'like', "%{$search}%")
                        ->orWhere('nama_konsumen', 'like', "%{$search}%");
                  });
        }
        if ($request->filled('status')) {
            if ($request->status == 'Belum Setor') {
                $query->whereNull('hasil_pcs'); // Cari yang belum disetor
            } elseif ($request->status == 'Selesai') {
                $query->whereNotNull('hasil_pcs'); // Cari yang sudah disetor
            }
        }

        // Logika Pagination (10 data per halaman)
        $cuttings = $query->latest()->paginate(10)->withQueryString();

        return view('cutting.index', compact('cuttings'));
    }

    public function create()
    {
        // 1. Ambil semua ID pesanan (order_id) yang sudah masuk ke tahap cutting
        $pesananSudahDiCutting = Cutting::pluck('order_id')->toArray();

        // 2. Tampilkan pesanan (PreOrder) yang belum ada di daftar $pesananSudahDiCutting
        $preorders = PreOrder::whereIn('status_order', ['Pending', 'Proses'])
                             ->whereNotIn('id', $pesananSudahDiCutting)
                             ->get();

        return view('cutting.create', compact('preorders'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'order_id'         => 'required|exists:pre_orders,id',
            'nama_operator'    => 'required|string|max:255',
            'tanggal_produksi' => 'required|date',
            // target_pcs kita hapus dari validasi karena akan diisi otomatis
            'hasil_pcs'        => 'nullable|integer|min:0',
            'keterangan'       => 'nullable|string',
        ]);

        // OTOMATISASI TARGET: Ambil jumlah_barang dari tabel PreOrder awal
        $preorder = PreOrder::findOrFail($validated['order_id']);
        $validated['target_pcs'] = $preorder->jumlah_barang;

        Cutting::create($validated);

        return redirect()->route('cutting.index')
                         ->with('success', 'Jadwal cutting berhasil ditambahkan!');
    }

  // EDIT: Menampilkan form setor hasil cutting
    // EDIT: Menampilkan form setor dengan fitur multi-bahan
    public function edit(Cutting $cutting)
    {
        // Ambil stok gudang untuk pilihan dropdown
        $stoks = Stok::where('stok_akhir', '>', 0)->get();

        // Data $cutting->pemakaianBahans otomatis terambil karena relasi di Model
        return view('cutting.edit', compact('cutting', 'stoks'));
    }

    // UPDATE: Menyimpan hasil potong, kalkulasi pivot, dan memotong stok gudang
    public function update(Request $request, Cutting $cutting)
    {
        $validated = $request->validate([
            'nama_operator'    => 'required|string|max:255',
            'tanggal_produksi' => 'required|date',
            'hasil_pcs'        => 'nullable|integer|min:0',
            'keterangan'       => 'nullable|string',

            // Validasi untuk Array Input (Multi-barang)
            'stok_id'          => 'nullable|array',
            'stok_id.*'        => 'nullable|exists:stoks,id',
            'bahan_terpakai'   => 'nullable|array',
            'bahan_terpakai.*' => 'nullable|numeric|min:0.1',
        ]);

        // 1. KEMBALIKAN STOK LAMA (Jika ini proses edit ulang)
        $oldPemakaian = PemakaianBahan::where('tahap_produksi', 'Cutting')
                                      ->where('produksi_id', $cutting->id)
                                      ->get();
        foreach ($oldPemakaian as $old) {
            $stok = Stok::find($old->stok_id);
            if ($stok) {
                $stok->stok_terpakai -= $old->jumlah;
                $stok->stok_akhir += $old->jumlah;
                $stok->save();
            }
        }

        // 2. HAPUS CATATAN PEMAKAIAN LAMA DI PIVOT TABLE
        PemakaianBahan::where('tahap_produksi', 'Cutting')
                      ->where('produksi_id', $cutting->id)
                      ->delete();

        // 3. CATAT PEMAKAIAN BARU & POTONG STOK GUDANG
        if ($request->has('stok_id') && $request->has('bahan_terpakai')) {
            $stokIds = $request->stok_id;
            $jumlahs = $request->bahan_terpakai;

            foreach ($stokIds as $index => $s_id) {
                if (!empty($s_id) && !empty($jumlahs[$index])) {
                    $qty = $jumlahs[$index];

                    // Simpan ke tabel Pivot
                    PemakaianBahan::create([
                        'tahap_produksi' => 'Cutting',
                        'produksi_id'    => $cutting->id,
                        'stok_id'        => $s_id,
                        'jumlah'         => $qty,
                    ]);

                    // Potong stok gudang
                    $stokGudang = Stok::find($s_id);
                    if ($stokGudang) {
                        $stokGudang->stok_terpakai += $qty;
                        $stokGudang->stok_akhir -= $qty;
                        $stokGudang->save();
                    }
                }
            }
        }

        // 4. UPDATE DATA UTAMA CUTTING
        $cutting->update([
            'nama_operator'    => $validated['nama_operator'],
            'tanggal_produksi' => $validated['tanggal_produksi'],
            'hasil_pcs'        => $validated['hasil_pcs'],
            'keterangan'       => $validated['keterangan'],
        ]);

        return redirect()->route('cutting.index')
                         ->with('success', 'Hasil Cutting disetor dan Pemakaian Bahan berhasil dicatat!');
    }
    // DESTROY: Menghapus data cutting
    public function destroy(Cutting $cutting)
    {
        $cutting->delete();
        return redirect()->route('cutting.index')->with('success', 'Data cutting berhasil dihapus!');
    }
}
