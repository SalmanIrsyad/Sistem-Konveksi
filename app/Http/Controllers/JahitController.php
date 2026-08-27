<?php

namespace App\Http\Controllers;

use App\Models\Jahit;
use App\Models\Cutting;
use App\Models\PreOrder;
use App\Models\Finishing;
use App\Models\Stok;
use App\Models\PemakaianBahan;
use Illuminate\Http\Request;

class JahitController extends Controller
{
    // READ: Menampilkan daftar produksi jahit
    public function index(Request $request)
    {
        // Ambil data yang sudah masuk Finishing
        $jahitSudahDiFinishing = Finishing::pluck('produksi_jahit_id')->toArray();

        // Tampilkan yang belum masuk Finishing saja
        $jahits = Jahit::with(['preorder', 'cutting'])
                       ->whereNotIn('id', $jahitSudahDiFinishing)
                       ->latest()
                       ->get();

        // Panggil model Jahit beserta relasinya (preorder)
        $query = Jahit::with('preorder');

        // 1. Logika Search
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where('nama_operator', 'like', "%{$search}%")
                  ->orWhereHas('preorder', function($q) use ($search) {
                      $q->where('kode_order', 'like', "%{$search}%")
                        ->orWhere('nama_konsumen', 'like', "%{$search}%");
                  });
        }

        // 2. Logika Filter Status
        if ($request->filled('status')) {
            if ($request->status == 'Belum Setor') {
                $query->whereNull('hasil_pcs'); // Cari yang belum disetor
            } elseif ($request->status == 'Selesai') {
                $query->whereNotNull('hasil_pcs'); // Cari yang sudah disetor
            }
        }

        // 3. Logika Pagination
        $jahits = $query->latest()->paginate(10)->withQueryString();

        return view('jahit.index', compact('jahits'));
    }

    // CREATE: Form tambah jahit (hanya mengambil data cutting yang belum masuk ke jahit)
    public function create()
    {
        // Mengambil ID cutting yang sudah diproses ke jahit agar tidak muncul dua kali
        $existingCuttingIds = Jahit::pluck('produksi_cutting_id')->toArray();

        // Tampilkan data cutting yang belum ada di tabel jahit DAN sudah disetor hasilnya
        $cuttings = Cutting::with('preorder')
                           ->whereNotIn('id', $existingCuttingIds)
                           ->whereNotNull('hasil_pcs') // <-- TAMBAHAN BARU: Pastikan hasil_pcs sudah diisi
                           ->get();

        return view('jahit.create', compact('cuttings'));
    }

    // STORE: Menyimpan data ke jahit (sekaligus memicu perpindahan antrean)
    // STORE
    public function store(Request $request)
    {
        $validated = $request->validate([
            'produksi_cutting_id' => 'required|exists:cuttings,id',
            'nama_operator'       => 'required|string|max:255',
            'tanggal_produksi'    => 'required|date',
            // target_pcs dihapus dari validasi input form
            'hasil_pcs'           => 'nullable|integer|min:0',
            'keterangan'          => 'nullable|string',
        ]);

        // Ambil data cutting beserta relasi preordernya
        $cuttingData = Cutting::with('preorder')->findOrFail($validated['produksi_cutting_id']);

        // 1. Ambil order_id dari cutting
        $validated['order_id'] = $cuttingData->order_id;

        // 2. OTOMATISASI TARGET: Ambil jumlah_barang langsung dari tabel PreOrder awal!
        $validated['target_pcs'] = $cuttingData->preorder->jumlah_barang;

        Jahit::create($validated);

        return redirect()->route('jahit.index')
                         ->with('success', 'Data berhasil dipindahkan ke proses Jahit!');
    }

    // EDIT: Menampilkan form edit hasil jahit
   public function edit(Jahit $jahit)
    {
        $stoks = Stok::where('stok_akhir', '>', 0)->get();
        return view('jahit.edit', compact('jahit', 'stoks'));
    }

    public function update(Request $request, Jahit $jahit)
    {
        $validated = $request->validate([
            'nama_operator'    => 'required|string|max:255',
            'tanggal_produksi' => 'required|date',
            'hasil_pcs'        => 'nullable|integer|min:0',
            'keterangan'       => 'nullable|string',
            'stok_id'          => 'nullable|array',
            'stok_id.*'        => 'nullable|exists:stoks,id',
            'bahan_terpakai'   => 'nullable|array',
            'bahan_terpakai.*' => 'nullable|numeric|min:0.1',
        ]);

        // 1. KEMBALIKAN STOK LAMA
        $oldPemakaian = PemakaianBahan::where('tahap_produksi', 'Jahit')->where('produksi_id', $jahit->id)->get();
        foreach ($oldPemakaian as $old) {
            $stok = Stok::find($old->stok_id);
            if ($stok) {
                $stok->stok_terpakai -= $old->jumlah;
                $stok->stok_akhir += $old->jumlah;
                $stok->save();
            }
        }

        // 2. HAPUS PIVOT LAMA
        PemakaianBahan::where('tahap_produksi', 'Jahit')->where('produksi_id', $jahit->id)->delete();

        // 3. CATAT PEMAKAIAN BARU & POTONG STOK
        if ($request->has('stok_id') && $request->has('bahan_terpakai')) {
            $stokIds = $request->stok_id;
            $jumlahs = $request->bahan_terpakai;
            foreach ($stokIds as $index => $s_id) {
                if (!empty($s_id) && !empty($jumlahs[$index])) {
                    $qty = $jumlahs[$index];
                    PemakaianBahan::create([
                        'tahap_produksi' => 'Jahit',
                        'produksi_id'    => $jahit->id,
                        'stok_id'        => $s_id,
                        'jumlah'         => $qty,
                    ]);
                    $stokGudang = Stok::find($s_id);
                    if ($stokGudang) {
                        $stokGudang->stok_terpakai += $qty;
                        $stokGudang->stok_akhir -= $qty;
                        $stokGudang->save();
                    }
                }
            }
        }

        // 4. UPDATE DATA UTAMA
        $jahit->update([
            'nama_operator'    => $validated['nama_operator'],
            'tanggal_produksi' => $validated['tanggal_produksi'],
            'hasil_pcs'        => $validated['hasil_pcs'],
            'keterangan'       => $validated['keterangan'],
        ]);

        return redirect()->route('jahit.index')->with('success', 'Hasil Jahit dan Pemakaian Bahan berhasil dicatat!');
    }


    // DESTROY: Menghapus data jahit (data cutting akan kembali muncul di antrean jika dihapus)
    public function destroy(Jahit $jahit)
    {
        $jahit->delete();
        return redirect()->route('jahit.index')
                         ->with('success', 'Data jahit berhasil dihapus.');
    }
}
