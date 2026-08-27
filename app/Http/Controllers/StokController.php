<?php

namespace App\Http\Controllers;

use App\Models\Stok;
use Illuminate\Http\Request;

class StokController extends Controller
{
    // READ: Menampilkan semua daftar stok di gudang
    public function index(Request $request)
    {
        $stoks = Stok::latest()->get();

        $query = Stok::query();

        // 1. Logika Search (Pencarian Nama Barang)
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where('nama_barang', 'like', "%{$search}%");
        }

        // 2. Logika Filter Status Ketersediaan Stok
        if ($request->filled('status')) {
            if ($request->status == 'Habis') {
                $query->where('stok_akhir', '<=', 0);
            } elseif ($request->status == 'Menipis') {
                $query->where('stok_akhir', '>', 0)->where('stok_akhir', '<=', 5);
            } elseif ($request->status == 'Aman') {
                $query->where('stok_akhir', '>', 5);
            }
        }

        // 3. Logika Pagination (Tampilkan 10 data per halaman)
        $stoks = $query->latest()->paginate(10)->withQueryString();

        return view('stok.index', compact('stoks'));
    }

    // EDIT: Menampilkan form untuk penyesuaian stok manual (Stock Opname)
    public function edit(Stok $stok)
    {
        return view('stok.edit', compact('stok'));
    }

    // UPDATE: Menyimpan hasil penyesuaian stok manual
    public function update(Request $request, Stok $stok)
    {
        $validated = $request->validate([
            'nama_barang'   => 'required|string|max:255',
            'satuan'        => 'required|string|max:50',
            'stok_masuk'    => 'required|numeric|min:0',
            'stok_terpakai' => 'required|numeric|min:0',
        ]);

        // Hitung ulang stok akhir berdasarkan inputan manual
        $validated['stok_akhir'] = $validated['stok_masuk'] - $validated['stok_terpakai'];

        $stok->update($validated);

        return redirect()->route('stok.index')
                         ->with('success', 'Data stok berhasil disesuaikan secara manual!');
    }

    // DESTROY: Menghapus item dari gudang
    public function destroy(Stok $stok)
    {
        $stok->delete();
        return redirect()->route('stok.index')
                         ->with('success', 'Barang berhasil dihapus dari daftar stok.');
    }
}
