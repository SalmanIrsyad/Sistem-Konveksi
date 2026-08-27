<?php

namespace App\Http\Controllers;

use App\Models\Finishing;
use App\Models\Jahit;
use App\Models\PreOrder;
use App\Models\Stok;
use App\Models\PemakaianBahan;
use Illuminate\Http\Request;

class FinishingController extends Controller
{
    public function index(Request $request)
    {
        $finishings = Finishing::with(['preorder', 'jahit'])->latest()->get();

        // Panggil model Finishing beserta relasinya (preorder)
        $query = Finishing::with('preorder');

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
        $finishings = $query->latest()->paginate(10)->withQueryString();

        return view('finishing.index', compact('finishings'));
    }

    public function create()
    {
        $existingJahitIds = Finishing::pluck('produksi_jahit_id')->toArray();

        // Hanya tampilkan Jahit yang belum masuk Finishing DAN hasilnya sudah disetor
        $jahits = Jahit::with('preorder')
                       ->whereNotIn('id', $existingJahitIds)
                       ->whereNotNull('hasil_pcs')
                       ->get();

        return view('finishing.create', compact('jahits'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'produksi_jahit_id' => 'required|exists:jahits,id',
            'nama_operator'     => 'required|string|max:255',
            'tanggal_produksi'  => 'required|date',
            'hasil_pcs'         => 'nullable|integer|min:0',
            'keterangan'        => 'nullable|string',
        ]);

        $jahitData = Jahit::with('preorder')->findOrFail($validated['produksi_jahit_id']);

        // Otomatisasi target dari pesanan awal
        $validated['order_id'] = $jahitData->order_id;
        $validated['target_pcs'] = $jahitData->preorder->jumlah_barang;

        $finishing = Finishing::create($validated);

        // OTOMATISASI STATUS PESANAN (Jika saat create langsung disetor)
        if ($finishing->hasil_pcs !== null && $finishing->hasil_pcs >= $finishing->target_pcs) {
            $finishing->preorder->update(['status_order' => 'Selesai']);
        }

        return redirect()->route('finishing.index')
                         ->with('success', 'Data berhasil dipindahkan ke proses Finishing!');
    }

    public function edit(Finishing $finishing)
    {
        $stoks = Stok::where('stok_akhir', '>', 0)->get();
        return view('finishing.edit', compact('finishing', 'stoks'));
    }

    public function update(Request $request, Finishing $finishing)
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
        $oldPemakaian = PemakaianBahan::where('tahap_produksi', 'Finishing')->where('produksi_id', $finishing->id)->get();
        foreach ($oldPemakaian as $old) {
            $stok = Stok::find($old->stok_id);
            if ($stok) {
                $stok->stok_terpakai -= $old->jumlah;
                $stok->stok_akhir += $old->jumlah;
                $stok->save();
            }
        }

        // 2. HAPUS PIVOT LAMA
        PemakaianBahan::where('tahap_produksi', 'Finishing')->where('produksi_id', $finishing->id)->delete();

        // 3. CATAT PEMAKAIAN BARU & POTONG STOK
        if ($request->has('stok_id') && $request->has('bahan_terpakai')) {
            $stokIds = $request->stok_id;
            $jumlahs = $request->bahan_terpakai;
            foreach ($stokIds as $index => $s_id) {
                if (!empty($s_id) && !empty($jumlahs[$index])) {
                    $qty = $jumlahs[$index];
                    PemakaianBahan::create([
                        'tahap_produksi' => 'Finishing',
                        'produksi_id'    => $finishing->id,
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
        $finishing->update([
            'nama_operator'    => $validated['nama_operator'],
            'tanggal_produksi' => $validated['tanggal_produksi'],
            'hasil_pcs'        => $validated['hasil_pcs'],
            'keterangan'       => $validated['keterangan'],
        ]);

        // OTOMATISASI STATUS PESANAN JIKA TARGET TERCAPAI (Prosedur Tetap)
        if ($finishing->hasil_pcs !== null && $finishing->hasil_pcs >= $finishing->target_pcs) {
            $finishing->preorder->update(['status_order' => 'Selesai']);
        }

        return redirect()->route('finishing.index')->with('success', 'Hasil Finishing dan Pemakaian Bahan berhasil dicatat!');
    }

    public function destroy(Finishing $finishing)
    {
        $finishing->delete();
        return redirect()->route('finishing.index')->with('success', 'Data berhasil dihapus.');
    }
}
